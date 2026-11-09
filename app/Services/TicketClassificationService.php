<?php

namespace App\Services;

use App\Models\SystemSetting;
use App\Models\Ticket;
use App\Models\TicketCategory;
use Carbon\Carbon;

class TicketClassificationService
{
    /**
     * Kata kunci yang mengindikasikan kendala mendesak (urgent) sesuai Q31 & KN-01.
     */
    private const URGENT_KEYWORDS = [
        'ujian', 'kuis', 'uts', 'uas', 'sedang berlangsung', 'deadline', 'batas waktu',
        'tenggat', 'terkunci', 'akun terkunci', 'tidak bisa submit', 'gagal submit',
        'mendesak', 'darurat', 'segera', 'hari ini', 'sekarang', 'waktu habis',
        'exam', 'quiz', 'midterm', 'final exam', 'locked', 'urgent', 'emergency',
        'immediately', 'cannot submit', 'deadline today', 'time running out',
    ];

    /**
     * Kata kunci yang mengindikasikan prioritas tinggi (high).
     */
    private const HIGH_KEYWORDS = [
        'gagal unggah', 'gagal upload', 'tidak bisa upload', 'lupa password', 'reset password',
        'gagal login', 'tidak bisa login', 'mental', 'terkeluar', 'logout sendiri',
        'tidak terdaftar', 'mata kuliah tidak muncul', 'enroll', 'enrollment',
        'upload failed', 'cannot login', 'forgot password', 'logged out', 'not enrolled',
    ];

    /**
     * Kata kunci prioritas rendah (low).
     */
    private const LOW_KEYWORDS = [
        'cara menggunakan', 'bagaimana cara', 'panduan', 'tutorial', 'tanya fitur',
        'saran', 'masukan', 'how to', 'guide', 'suggestion',
    ];

    /**
     * Tabel 2.26 IPO KF-07:
     * Input: Teks keluhan (subject + description) dan kategori opsional yang dipilih pengguna.
     * Proses: Keyword matching dan aturan klasifikasi untuk menentukan kategori dan tingkat prioritas.
     * Output: Kategori, prioritas, alasan prioritas, kata kunci cocok, confidence score, dan target respon KN-01.
     */
    public function classify(string $subject, string $description, ?int $selectedCategoryId = null, ?Carbon $now = null): array
    {
        $now = $now ? $now->copy() : Carbon::now();
        $combinedText = mb_strtolower(trim($subject.' '.$description));

        $categories = TicketCategory::query()->where('is_active', true)->get();

        $bestCategory = null;
        $bestScore = 0;
        $matchedCategoryKeywords = [];

        foreach ($categories as $category) {
            $keywords = array_unique(array_merge(
                $category->keywords_id ?? [],
                $category->keywords_en ?? []
            ));

            $hits = [];
            $score = 0;

            foreach ($keywords as $keyword) {
                $kw = mb_strtolower(trim((string) $keyword));
                if ($kw === '') {
                    continue;
                }

                if (str_contains($combinedText, $kw)) {
                    $hits[] = $kw;
                    // Frase multi-kata diberi bobot lebih tinggi
                    $score += str_word_count($kw) > 1 ? 3 : 2;
                }
            }

            if ($score > $bestScore) {
                $bestScore = $score;
                $bestCategory = $category;
                $matchedCategoryKeywords = $hits;
            }
        }

        $autoClassified = true;
        if ($selectedCategoryId) {
            $userSelected = $categories->firstWhere('id', $selectedCategoryId);
            if ($userSelected) {
                if (! $bestCategory || $bestCategory->id === $userSelected->id) {
                    $bestCategory = $userSelected;
                    $autoClassified = $bestScore > 0;
                } else {
                    // Pengguna memilih kategori eksplisit, tetap hormati pilihan pengguna atau gunakan jika skor lemah
                    $bestCategory = $userSelected;
                    $autoClassified = false;
                }
            }
        }

        if (! $bestCategory) {
            $bestCategory = $categories->firstWhere('slug', 'lainnya') ?? $categories->first();
        }

        // Deteksi tingkat prioritas otomatis (KF-07)
        $urgentHits = $this->findMatchingKeywords($combinedText, self::URGENT_KEYWORDS);
        $highHits = $this->findMatchingKeywords($combinedText, self::HIGH_KEYWORDS);
        $lowHits = $this->findMatchingKeywords($combinedText, self::LOW_KEYWORDS);

        $priority = $bestCategory?->default_priority ?? Ticket::PRIORITY_MEDIUM;
        $priorityReason = 'Ditetapkan berdasarkan kategori bawaan: '.($bestCategory?->name_id ?? 'Umum');

        if (! empty($urgentHits)) {
            $priority = Ticket::PRIORITY_URGENT;
            $priorityReason = 'Terdeteksi kata kunci kendala mendesak (KF-07/KN-01): '.implode(', ', array_slice($urgentHits, 0, 4));
        } elseif (! empty($highHits) || $priority === Ticket::PRIORITY_HIGH) {
            $priority = Ticket::PRIORITY_HIGH;
            $priorityReason = ! empty($highHits)
                ? 'Terdeteksi kendala teknis utama: '.implode(', ', array_slice($highHits, 0, 4))
                : 'Prioritas tinggi berdasarkan kategori '.$bestCategory?->name_id;
        } elseif (! empty($lowHits) && empty($matchedCategoryKeywords)) {
            $priority = Ticket::PRIORITY_LOW;
            $priorityReason = 'Pertanyaan panduan penggunaan umum: '.implode(', ', array_slice($lowHits, 0, 3));
        }

        $allMatchedKeywords = array_values(array_unique(array_merge(
            $matchedCategoryKeywords,
            $urgentHits,
            $highHits
        )));

        $confidence = $bestScore > 0
            ? min(0.98, round(0.55 + ($bestScore * 0.08), 4))
            : 0.50;

        // KN-01: Target respon pertama < 15 menit (maksimal 60 menit) untuk kendala mendesak
        $urgentTargetMinutes = (int) SystemSetting::getValue('urgent_first_response_target_minutes', 15);
        $urgentMaxMinutes = (int) SystemSetting::getValue('urgent_first_response_max_minutes', 60);

        $targetMinutes = match ($priority) {
            Ticket::PRIORITY_URGENT => $urgentTargetMinutes,
            Ticket::PRIORITY_HIGH => min(30, $bestCategory?->sla_first_response_minutes ?? 15),
            Ticket::PRIORITY_MEDIUM => $bestCategory?->sla_first_response_minutes ?? 30,
            default => 60,
        };

        $maxMinutes = match ($priority) {
            Ticket::PRIORITY_URGENT, Ticket::PRIORITY_HIGH => $urgentMaxMinutes,
            default => max($urgentMaxMinutes, $targetMinutes * 2),
        };

        return [
            'category' => $bestCategory,
            'ticket_category_id' => $bestCategory?->id,
            'priority' => $priority,
            'priority_reason' => $priorityReason,
            'auto_classified' => $autoClassified,
            'classification_confidence' => $confidence,
            'matched_keywords' => $allMatchedKeywords,
            'first_response_due_at' => $now->copy()->addMinutes($targetMinutes),
            'first_response_max_due_at' => $now->copy()->addMinutes($maxMinutes),
            'sla_target_minutes' => $targetMinutes,
            'sla_max_minutes' => $maxMinutes,
        ];
    }

    private function findMatchingKeywords(string $text, array $dictionary): array
    {
        $found = [];
        foreach ($dictionary as $word) {
            if (str_contains($text, $word)) {
                $found[] = $word;
            }
        }

        return $found;
    }
}


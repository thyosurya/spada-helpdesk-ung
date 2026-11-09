<?php

namespace App\Services;

use App\Models\SystemSetting;
use Carbon\Carbon;

class OperationalHoursService
{
    public const TIMEZONE = 'Asia/Makassar'; // WITA (Universitas Negeri Gorontalo)

    /**
     * Mengecek apakah waktu saat ini berada di dalam jam kerja formal kampus (08.00 - 16.00 WITA, Senin-Jumat).
     * Mengacu pada Tabel 2.20 (Q32) dan KN-04.
     */
    public function isFormalWorkHours(?Carbon $time = null): bool
    {
        $now = ($time ? $time->copy() : Carbon::now())->setTimezone(self::TIMEZONE);

        if ($now->isWeekend()) {
            return false;
        }

        $startHour = (string) SystemSetting::getValue('work_hours_start', '08:00');
        $endHour = (string) SystemSetting::getValue('work_hours_end', '16:00');

        $start = Carbon::createFromFormat('Y-m-d H:i', $now->format('Y-m-d').' '.$startHour, self::TIMEZONE);
        $end = Carbon::createFromFormat('Y-m-d H:i', $now->format('Y-m-d').' '.$endHour, self::TIMEZONE);

        return $now->betweenIncluded($start, $end);
    }

    /**
     * Mengecek apakah waktu saat ini berada pada jam operasional diperpanjang (07.00 - 22.00 WITA).
     */
    public function isExtendedHours(?Carbon $time = null): bool
    {
        $now = ($time ? $time->copy() : Carbon::now())->setTimezone(self::TIMEZONE);

        $startHour = (string) SystemSetting::getValue('extended_hours_start', '07:00');
        $endHour = (string) SystemSetting::getValue('extended_hours_end', '22:00');

        $start = Carbon::createFromFormat('Y-m-d H:i', $now->format('Y-m-d').' '.$startHour, self::TIMEZONE);
        $end = Carbon::createFromFormat('Y-m-d H:i', $now->format('Y-m-d').' '.$endHour, self::TIMEZONE);

        return $now->betweenIncluded($start, $end);
    }

    /**
     * KN-04: Status layanan bantuan saat ini (dwibahasa id/en).
     */
    public function getOperationalStatus(string $locale = 'id', ?Carbon $time = null): array
    {
        $now = ($time ? $time->copy() : Carbon::now())->setTimezone(self::TIMEZONE);
        $isFormal = $this->isFormalWorkHours($now);
        $isExtended = $this->isExtendedHours($now);

        $mode = $isFormal ? 'formal_work_hours' : ($isExtended ? 'extended_hours' : 'night_self_service_24h');

        $messageId = match ($mode) {
            'formal_work_hours' => 'Petugas Helpdesk SPADA aktif (Jam Kerja 08.00–16.00 WITA) & AI Chatbot siap 24 jam. Target respon pertama kendala mendesak < 15 menit.',
            'extended_hours' => 'Layanan Jam Diperpanjang (07.00–22.00 WITA). AI Chatbot aktif penuh dan tiket mendesak dipantau oleh petugas piket.',
            default => 'Layanan Mandiri 24 Jam (Malam/Hari Libur). AI Chatbot siap membantu Anda saat ini, dan tiket yang diajukan akan langsung masuk antrean prioritas petugas.',
        };

        $messageEn = match ($mode) {
            'formal_work_hours' => 'SPADA Helpdesk Officers are online (Work Hours 08:00–16:00 WITA) & AI Chatbot is available 24/7. Urgent first response target is < 15 minutes.',
            'extended_hours' => 'Extended Operational Hours (07:00–22:00 WITA). AI Chatbot is active and urgent tickets are monitored by on-duty officers.',
            default => '24-Hour Self-Service Mode (Night/Weekend). AI Chatbot is ready to assist you right now, and submitted tickets are queued with automatic priority.',
        };

        return [
            'timezone' => self::TIMEZONE,
            'current_time_wita' => $now->format('Y-m-d H:i:s'),
            'mode' => $mode,
            'is_formal_work_hours' => $isFormal,
            'is_extended_hours' => $isExtended,
            'chatbot_24h_active' => true,
            'urgent_first_response_target_minutes' => (int) SystemSetting::getValue('urgent_first_response_target_minutes', 15),
            'urgent_first_response_max_minutes' => (int) SystemSetting::getValue('urgent_first_response_max_minutes', 60),
            'message' => $locale === 'en' ? $messageEn : $messageId,
        ];
    }
}


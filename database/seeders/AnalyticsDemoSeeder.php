<?php

namespace Database\Seeders;

use App\Models\ChatbotMessage;
use App\Models\ChatbotSession;
use App\Models\Faq;
use App\Models\Ticket;
use App\Models\TicketCategory;
use App\Models\TicketNotification;
use App\Models\TicketReply;
use App\Models\TicketStatusHistory;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class AnalyticsDemoSeeder extends Seeder
{
    /**
     * Seed data analitik lengkap lintas kategori, status, prioritas, serta interaksi
     * chatbot multi-hari (7–30 hari terakhir) agar dashboard analitik dan Word Cloud hidup.
     */
    public function run(): void
    {
        $users = User::query()->get()->keyBy('identity_number');
        $categories = TicketCategory::query()->get()->keyBy('slug');
        $faqs = Faq::query()->get()->keyBy('slug');

        $petugasL1 = User::query()->where('role', User::ROLE_PETUGAS_L1)->first();
        $adminL2 = User::query()->where('role', User::ROLE_ADMIN_L2)->first();

        if ($users->isEmpty() || $categories->isEmpty() || ! $petugasL1 || ! $adminL2) {
            return;
        }

        $this->seedTickets($users, $categories, $petugasL1, $adminL2);
        $this->seedChatbotConversations($users, $faqs);
    }

    /**
     * @param  Collection<string, User>  $users
     * @param  Collection<string, TicketCategory>  $categories
     */
    private function seedTickets(
        Collection $users,
        Collection $categories,
        User $petugasL1,
        User $adminL2,
    ): void {
        $said = $users->get('531424094');
        $nazwa = $users->get('531424095');
        $nurul = $users->get('531424097');
        $radithyo = $users->get('531424113');
        $yusuf = $users->get('531424114');
        $dosen = $users->get('198805122015041001');

        if (! $said || ! $nazwa || ! $nurul || ! $radithyo || ! $yusuf || ! $dosen) {
            return;
        }

        $ticketSpecs = [
            [
                'ticket_number' => 'SPD-2026-0010',
                'reporter' => $said,
                'category_slug' => 'kuis-ujian',
                'assignee' => $adminL2,
                'subject' => 'Attempt kuis praktikum terhenti dengan galat 504 saat ujian berlangsung',
                'description' => 'Saat mengerjakan kuis praktikum di jam sibuk, halaman menampilkan kode galat 504 gateway timeout sehingga attempt tertahan.',
                'course' => 'IF-4021 Implementasi dan Pengujian Perangkat Lunak (IPPL) - Kelas A',
                'priority' => Ticket::PRIORITY_URGENT,
                'priority_reason' => 'Terdeteksi kata kunci kendala mendesak: kuis, ujian, sedang berlangsung',
                'keywords' => ['kuis', 'ujian', '504', 'sedang berlangsung'],
                'status' => Ticket::STATUS_RESOLVED,
                'tier' => 'L2',
                'escalation_note' => 'Diteruskan ke Tim Teknis L2 untuk optimasi worker PHP-FPM dan membuka attempt mahasiswa.',
                'created_ago_minutes' => 2880,
                'first_response_minutes' => 8,
                'resolved_after_minutes' => 75,
                'outside_work_hours' => false,
                'reply' => 'Kapasitas worker server telah disesuaikan dan status attempt kuis Anda sudah dipulihkan.',
            ],
            [
                'ticket_number' => 'SPD-2026-0011',
                'reporter' => $nazwa,
                'category_slug' => 'upload-tugas',
                'assignee' => $petugasL1,
                'subject' => 'Tombol Submit Assignment gagal saat mengunggah laporan akhir PDF 8MB',
                'description' => 'Sudah memilih file PDF laporan akhir berukuran 8MB namun proses upload gagal terus dengan peringatan batas ukuran.',
                'course' => 'SI-3204 Rekayasa Perangkat Lunak — Kelas B',
                'priority' => Ticket::PRIORITY_HIGH,
                'priority_reason' => 'Terdeteksi kendala teknis utama: gagal upload, ukuran file',
                'keywords' => ['upload tugas', 'gagal upload', 'ukuran file'],
                'status' => Ticket::STATUS_IN_PROGRESS,
                'tier' => 'L1',
                'escalation_note' => null,
                'created_ago_minutes' => 1140,
                'first_response_minutes' => 11,
                'resolved_after_minutes' => null,
                'outside_work_hours' => true,
                'reply' => 'Sedang kami koordinasikan dengan dosen pengampu untuk menaikkan batas unggah menjadi 20 MB.',
            ],
            [
                'ticket_number' => 'SPD-2026-0012',
                'reporter' => $nurul,
                'category_slug' => 'upload-tugas',
                'assignee' => $petugasL1,
                'subject' => 'Batas maksimum ukuran berkas tugas proyek terlalu kecil di kelas RPL',
                'description' => 'Mohon bantuan penyesuaian batas unggah tugas proyek karena dokumen spesifikasi mencakup diagram resolusi tinggi.',
                'course' => 'SI-3204 Rekayasa Perangkat Lunak — Kelas A',
                'priority' => Ticket::PRIORITY_HIGH,
                'priority_reason' => 'Prioritas tinggi berdasarkan kategori Gagal Mengunggah / Submit Tugas',
                'keywords' => ['unggah tugas', 'batas upload'],
                'status' => Ticket::STATUS_RESOLVED,
                'tier' => 'L1',
                'escalation_note' => null,
                'created_ago_minutes' => 5760,
                'first_response_minutes' => 14,
                'resolved_after_minutes' => 95,
                'outside_work_hours' => false,
                'reply' => 'Batas berkas aktivitas tugas telah dinaikkan menjadi 25 MB. Silakan unggah ulang.',
            ],
            [
                'ticket_number' => 'SPD-2026-0013',
                'reporter' => $radithyo,
                'category_slug' => 'login-sesi',
                'assignee' => $petugasL1,
                'subject' => 'Sesi SPADA selalu kembali ke halaman login dengan pesan Anda sudah login',
                'description' => 'Setiap membuka aktivitas materi pada kursus Basis Data Lanjut, halaman langsung mental ke halaman login.',
                'course' => 'TI-2108 Basis Data Lanjut (Kelas B)',
                'priority' => Ticket::PRIORITY_HIGH,
                'priority_reason' => 'Terdeteksi kendala teknis utama: mental, anda sudah login',
                'keywords' => ['anda sudah login', 'mental ke login'],
                'status' => Ticket::STATUS_RESOLVED,
                'tier' => 'L1',
                'escalation_note' => null,
                'created_ago_minutes' => 4320,
                'first_response_minutes' => 10,
                'resolved_after_minutes' => 40,
                'outside_work_hours' => false,
                'reply' => 'Sesi cookie lama akun Anda telah dibersihkan dari sisi server. Silakan login kembali.',
            ],
            [
                'ticket_number' => 'SPD-2026-0014',
                'reporter' => $yusuf,
                'category_slug' => 'login-sesi',
                'assignee' => null,
                'subject' => 'Akun SPADA terkunci setelah salah sandi menjelang deadline kuis',
                'description' => 'Saya keliru memasukkan kata sandi tiga kali berturut-turut sehingga akun terkunci sementara sebelum kuis.',
                'course' => 'IF-4021 Ujian Tengah Semester (UTS) Daring — IPPL',
                'priority' => Ticket::PRIORITY_URGENT,
                'priority_reason' => 'Terdeteksi kata kunci kendala mendesak: akun terkunci, kuis, deadline',
                'keywords' => ['akun terkunci', 'kuis', 'deadline'],
                'status' => Ticket::STATUS_SUBMITTED,
                'tier' => 'L1',
                'escalation_note' => null,
                'created_ago_minutes' => 18,
                'first_response_minutes' => null,
                'resolved_after_minutes' => null,
                'outside_work_hours' => false,
                'reply' => null,
            ],
            [
                'ticket_number' => 'SPD-2026-0015',
                'reporter' => $radithyo,
                'category_slug' => 'reset-password',
                'assignee' => $petugasL1,
                'subject' => 'Email pemulihan lupa kata sandi akun SPADA belum masuk ke inbox',
                'description' => 'Sudah meminta tautan reset password dua kali namun pesan belum diterima baik di inbox maupun folder spam.',
                'course' => 'Portal SPADA UNG',
                'priority' => Ticket::PRIORITY_HIGH,
                'priority_reason' => 'Terdeteksi kendala teknis utama: reset password, lupa password',
                'keywords' => ['reset password', 'lupa password'],
                'status' => Ticket::STATUS_IN_REVIEW,
                'tier' => 'L1',
                'escalation_note' => null,
                'created_ago_minutes' => 360,
                'first_response_minutes' => 12,
                'resolved_after_minutes' => null,
                'outside_work_hours' => false,
                'reply' => 'Sedang kami verifikasi status alamat email mahasiswa Anda pada antrean mail relay.',
            ],
            [
                'ticket_number' => 'SPD-2026-0016',
                'reporter' => $nurul,
                'category_slug' => 'reset-password',
                'assignee' => $petugasL1,
                'subject' => 'Permintaan reset password akun SPADA karena email lama tidak aktif',
                'description' => 'Email mahasiswa lama saya sudah diganti oleh admin prodi, mohon reset kata sandi akun SPADA secara manual.',
                'course' => 'Portal SPADA UNG',
                'priority' => Ticket::PRIORITY_MEDIUM,
                'priority_reason' => 'Ditetapkan berdasarkan pembaruan identitas administratif',
                'keywords' => ['reset password', 'kata sandi'],
                'status' => Ticket::STATUS_CLOSED,
                'tier' => 'L1',
                'escalation_note' => null,
                'created_ago_minutes' => 17280,
                'first_response_minutes' => 19,
                'resolved_after_minutes' => 120,
                'outside_work_hours' => false,
                'reply' => 'Kata sandi sementara telah diperbarui dan email aktif baru Anda sudah ditautkan.',
            ],
            [
                'ticket_number' => 'SPD-2026-0017',
                'reporter' => $said,
                'category_slug' => 'sinkronisasi-kelas',
                'assignee' => $adminL2,
                'subject' => 'Mata kuliah KRS SIAT semester ini belum tersinkronisasi di SPADA',
                'description' => 'Dua mata kuliah yang baru disetujui pada KRS SIAT belum tampil pada daftar My courses SPADA saya.',
                'course' => 'TI-2108 Basis Data Lanjut (Kelas B)',
                'priority' => Ticket::PRIORITY_HIGH,
                'priority_reason' => 'Terdeteksi kendala teknis utama: mata kuliah tidak muncul, sinkronisasi kelas',
                'keywords' => ['mata kuliah tidak muncul', 'sinkronisasi kelas'],
                'status' => Ticket::STATUS_IN_PROGRESS,
                'tier' => 'L2',
                'escalation_note' => 'Eskalasi L2 untuk menarik ulang cron sinkronisasi enrollment SIAT ke Moodle.',
                'created_ago_minutes' => 980,
                'first_response_minutes' => 13,
                'resolved_after_minutes' => null,
                'outside_work_hours' => true,
                'reply' => 'Tim Teknis sedang menjalankan sinkronisasi ulang daftar peserta kelas dari SIAT.',
            ],
            [
                'ticket_number' => 'SPD-2026-0018',
                'reporter' => $dosen,
                'category_slug' => 'sinkronisasi-kelas',
                'assignee' => $petugasL1,
                'subject' => 'Penambahan 4 mahasiswa pindahan kelas ke peserta kursus IPPL Kelas A',
                'description' => 'Terdapat 4 mahasiswa yang baru pindah jadwal kelas di SIAT dan belum masuk otomatis ke grup SPADA.',
                'course' => 'IF-4021 Implementasi dan Pengujian Perangkat Lunak (IPPL) - Kelas A',
                'priority' => Ticket::PRIORITY_HIGH,
                'priority_reason' => 'Prioritas tinggi berdasarkan kategori Tidak Terdaftar pada Mata Kuliah',
                'keywords' => ['enrollment', 'sinkronisasi kelas'],
                'status' => Ticket::STATUS_RESOLVED,
                'tier' => 'L1',
                'escalation_note' => null,
                'created_ago_minutes' => 7200,
                'first_response_minutes' => 14,
                'resolved_after_minutes' => 55,
                'outside_work_hours' => false,
                'reply' => 'Keempat mahasiswa sudah didaftarkan ke kelas IPPL Kelas A beserta grup praktikumnya.',
            ],
            [
                'ticket_number' => 'SPD-2026-0019',
                'reporter' => $dosen,
                'category_slug' => 'nilai-feedback',
                'assignee' => $petugasL1,
                'subject' => 'Pengaturan visibilitas Gradebook masih tersembunyi setelah rekap nilai',
                'description' => 'Sebagian mahasiswa melaporkan nilai tugas belum terlihat padahal seluruh nilai sudah dimasukkan ke Gradebook.',
                'course' => 'IF-4021 Implementasi dan Pengujian Perangkat Lunak (IPPL) - Kelas A',
                'priority' => Ticket::PRIORITY_MEDIUM,
                'priority_reason' => 'Ditetapkan berdasarkan kategori bawaan: Nilai atau Feedback Dosen Tidak Tampil',
                'keywords' => ['gradebook', 'nilai tugas'],
                'status' => Ticket::STATUS_IN_REVIEW,
                'tier' => 'L1',
                'escalation_note' => null,
                'created_ago_minutes' => 2400,
                'first_response_minutes' => 22,
                'resolved_after_minutes' => null,
                'outside_work_hours' => false,
                'reply' => 'Kami sedang memeriksa status visibilitas kategori nilai pada Gradebook setup kursus Bapak.',
            ],
            [
                'ticket_number' => 'SPD-2026-0020',
                'reporter' => $yusuf,
                'category_slug' => 'panduan-fitur',
                'assignee' => $petugasL1,
                'subject' => 'Panduan melihat blok Timeline tenggat tugas pada antarmuka baru',
                'description' => 'Saya kesulitan menemukan daftar tugas yang mendekati tenggat waktu di tampilan dashboard SPADA terbaru.',
                'course' => 'Dashboard Kursus SPADA UNG',
                'priority' => Ticket::PRIORITY_LOW,
                'priority_reason' => 'Pertanyaan panduan penggunaan umum: panduan, cara pakai',
                'keywords' => ['panduan', 'halaman tugas'],
                'status' => Ticket::STATUS_CLOSED,
                'tier' => 'L1',
                'escalation_note' => null,
                'created_ago_minutes' => 12960,
                'first_response_minutes' => 28,
                'resolved_after_minutes' => 60,
                'outside_work_hours' => false,
                'reply' => 'Silakan klik ikon panah panel blok kanan atau pilih menu Course Index untuk melihat Timeline tugas.',
            ],
            [
                'ticket_number' => 'SPD-2026-0021',
                'reporter' => $nazwa,
                'category_slug' => 'panduan-fitur',
                'assignee' => $petugasL1,
                'subject' => 'Cara melihat rubrik penilaian dan catatan feedback tugas kelompok',
                'description' => 'Di mana posisi detail rubrik penilaian yang sudah dinilai oleh dosen pada halaman tugas?',
                'course' => 'SI-3204 Rekayasa Perangkat Lunak — Kelas B',
                'priority' => Ticket::PRIORITY_LOW,
                'priority_reason' => 'Pertanyaan panduan penggunaan umum: cara menggunakan',
                'keywords' => ['panduan', 'feedback'],
                'status' => Ticket::STATUS_RESOLVED,
                'tier' => 'L1',
                'escalation_note' => null,
                'created_ago_minutes' => 21600,
                'first_response_minutes' => 25,
                'resolved_after_minutes' => 50,
                'outside_work_hours' => true,
                'reply' => 'Gulir ke bagian Feedback di bawah status submission tugas untuk melihat rincian skor rubrik.',
            ],
            [
                'ticket_number' => 'SPD-2026-0022',
                'reporter' => $nurul,
                'category_slug' => 'kuis-ujian',
                'assignee' => $petugasL1,
                'subject' => 'Waktu hitung mundur kuis tidak sinkron dengan jadwal kelas',
                'description' => 'Durasi hitung mundur pada kuis evaluasi tampil lebih singkat 10 menit dibanding jadwal yang diumumkan dosen.',
                'course' => 'TI-2108 Basis Data Lanjut (Kelas B)',
                'priority' => Ticket::PRIORITY_URGENT,
                'priority_reason' => 'Terdeteksi kata kunci kendala mendesak: kuis, waktu ujian',
                'keywords' => ['kuis', 'waktu ujian'],
                'status' => Ticket::STATUS_RESOLVED,
                'tier' => 'L1',
                'escalation_note' => null,
                'created_ago_minutes' => 8640,
                'first_response_minutes' => 19,
                'resolved_after_minutes' => 45,
                'outside_work_hours' => false,
                'reply' => 'Pengaturan Close the quiz telah diperpanjang 10 menit sesuai konfirmasi dosen pengampu.',
            ],
            [
                'ticket_number' => 'SPD-2026-0023',
                'reporter' => $dosen,
                'category_slug' => 'lainnya',
                'assignee' => $adminL2,
                'subject' => 'Integrasi plugin LTI laboratorium virtual eksternal lambat merespon',
                'description' => 'Tautan aktivitas LTI praktikum membutuhkan waktu muat lama dan sesekali timeout saat diakses bersama satu kelas.',
                'course' => 'IF-4021 Implementasi dan Pengujian Perangkat Lunak (IPPL) - Kelas A',
                'priority' => Ticket::PRIORITY_MEDIUM,
                'priority_reason' => 'Ditetapkan berdasarkan kategori bawaan: Kendala Teknis Lainnya',
                'keywords' => ['error', 'kendala'],
                'status' => Ticket::STATUS_SUBMITTED,
                'tier' => 'L2',
                'escalation_note' => 'Eskalasi langsung ke Tim Teknis L2 untuk pengecekan koneksi webhook LTI eksternal.',
                'created_ago_minutes' => 185,
                'first_response_minutes' => null,
                'resolved_after_minutes' => null,
                'outside_work_hours' => false,
                'reply' => null,
            ],
        ];

        foreach ($ticketSpecs as $spec) {
            if (Ticket::query()->where('ticket_number', $spec['ticket_number'])->exists()) {
                continue;
            }

            $createdAt = Carbon::now()->subMinutes($spec['created_ago_minutes']);
            $category = $categories->get($spec['category_slug']);
            $slaTarget = $spec['priority'] === Ticket::PRIORITY_URGENT ? 15 : ($category?->sla_first_response_minutes ?? 30);
            $firstRespondedAt = $spec['first_response_minutes'] !== null
                ? $createdAt->copy()->addMinutes($spec['first_response_minutes'])
                : null;
            $resolvedAt = $spec['resolved_after_minutes'] !== null
                ? $createdAt->copy()->addMinutes($spec['resolved_after_minutes'])
                : null;
            $closedAt = $spec['status'] === Ticket::STATUS_CLOSED && $resolvedAt
                ? $resolvedAt->copy()->addMinutes(30)
                : null;
            $updatedAt = $closedAt ?? $resolvedAt ?? $firstRespondedAt ?? $createdAt;

            $ticket = Ticket::query()->create([
                'ticket_number' => $spec['ticket_number'],
                'reporter_id' => $spec['reporter']->id,
                'ticket_category_id' => $category?->id,
                'assigned_to_id' => $spec['assignee']?->id,
                'subject' => $spec['subject'],
                'description_encrypted' => $spec['description'],
                'spada_course_context' => $spec['course'],
                'priority' => $spec['priority'],
                'priority_reason' => $spec['priority_reason'],
                'auto_classified' => true,
                'classification_confidence' => 0.89,
                'matched_keywords' => $spec['keywords'],
                'status' => $spec['status'],
                'support_tier' => $spec['tier'],
                'escalation_note' => $spec['escalation_note'],
                'first_response_due_at' => $createdAt->copy()->addMinutes($slaTarget),
                'first_response_max_due_at' => $createdAt->copy()->addMinutes(60),
                'first_responded_at' => $firstRespondedAt,
                'resolved_at' => $resolvedAt,
                'closed_at' => $closedAt,
                'submitted_outside_work_hours' => $spec['outside_work_hours'],
                'created_at' => $createdAt,
                'updated_at' => $updatedAt,
            ]);

            TicketStatusHistory::query()->create([
                'ticket_id' => $ticket->id,
                'changed_by_id' => $spec['reporter']->id,
                'old_status' => null,
                'new_status' => Ticket::STATUS_SUBMITTED,
                'support_tier' => 'L1',
                'note' => 'Laporan kendala berhasil diajukan ke Helpdesk SPADA.',
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);

            if ($spec['status'] !== Ticket::STATUS_SUBMITTED) {
                $actor = $spec['assignee'] ?? $petugasL1;
                TicketStatusHistory::query()->create([
                    'ticket_id' => $ticket->id,
                    'changed_by_id' => $actor->id,
                    'old_status' => Ticket::STATUS_SUBMITTED,
                    'new_status' => $spec['status'],
                    'support_tier' => $spec['tier'],
                    'note' => $spec['escalation_note'] ?? ($spec['reply'] ?? 'Tiket sedang ditangani petugas.'),
                    'created_at' => $resolvedAt ?? $firstRespondedAt ?? $updatedAt,
                    'updated_at' => $resolvedAt ?? $firstRespondedAt ?? $updatedAt,
                ]);
            }

            if ($spec['reply']) {
                $replyActor = $spec['assignee'] ?? $petugasL1;
                TicketReply::query()->create([
                    'ticket_id' => $ticket->id,
                    'user_id' => $replyActor->id,
                    'message_encrypted' => $spec['reply'],
                    'is_internal_note' => false,
                    'created_at' => $firstRespondedAt ?? $updatedAt,
                    'updated_at' => $firstRespondedAt ?? $updatedAt,
                ]);
            }

            if ($spec['reporter']->id !== $yusuf->id && $spec['status'] !== Ticket::STATUS_SUBMITTED) {
                TicketNotification::query()->create([
                    'user_id' => $spec['reporter']->id,
                    'ticket_id' => $ticket->id,
                    'type' => 'status_changed',
                    'old_status' => Ticket::STATUS_SUBMITTED,
                    'new_status' => $spec['status'],
                    'title_id' => "Pembaruan Tiket {$spec['ticket_number']}: {$spec['status']}",
                    'title_en' => "Ticket {$spec['ticket_number']} Update: {$spec['status']}",
                    'message_id' => "Status laporan {$spec['ticket_number']} telah diperbarui menjadi {$spec['status']}.",
                    'message_en' => "Report {$spec['ticket_number']} status has been updated to {$spec['status']}.",
                    'is_read' => in_array($spec['status'], [Ticket::STATUS_RESOLVED, Ticket::STATUS_CLOSED], true),
                    'read_at' => in_array($spec['status'], [Ticket::STATUS_RESOLVED, Ticket::STATUS_CLOSED], true) ? $updatedAt : null,
                    'created_at' => $updatedAt,
                    'updated_at' => $updatedAt,
                ]);
            }
        }
    }

    /**
     * @param  Collection<string, User>  $users
     * @param  Collection<string, Faq>  $faqs
     */
    private function seedChatbotConversations(Collection $users, Collection $faqs): void
    {
        if (ChatbotSession::query()->where('created_at', '>=', Carbon::now()->subDays(5))->count() >= 5) {
            return;
        }

        $said = $users->get('531424094');
        $nazwa = $users->get('531424095');
        $nurul = $users->get('531424097');
        $radithyo = $users->get('531424113');
        $yusuf = $users->get('531424114');
        $dosen = $users->get('198805122015041001');

        if (! $said || ! $nazwa || ! $nurul || ! $radithyo || ! $yusuf || ! $dosen) {
            return;
        }

        $sampleConversations = [
            [
                'user' => $said,
                'page' => '/mod/quiz/view.php?id=882',
                'course' => 'IF-4021 Implementasi dan Pengujian Perangkat Lunak (IPPL) - Kelas A',
                'status' => ChatbotSession::STATUS_HANDED_OVER,
                'confidence' => 0.91,
                'ticket_number' => 'SPD-2026-0001',
                'offset_minutes' => 45,
                'turns' => [
                    [
                        'user' => 'Kak, kuis UTS mata kuliah IPPL tiba-tiba terkunci saat ujian sedang berlangsung karena koneksi terputus',
                        'bot' => 'Jawaban kuis di SPADA tersimpan otomatis (auto-save). Segera muat ulang halaman dan klik Continue the last attempt jika waktu ujian masih tersedia.',
                        'faq_slug' => 'kendala-kuis-dan-ujian-daring',
                        'confidence' => 0.91,
                        'handover' => false,
                        'helpful' => false,
                        'source' => 'faq_verified_gemini_hybrid',
                    ],
                    [
                        'user' => 'Sudah saya refresh tetap terkunci, tolong hubungi petugas segera karena waktu ujian tinggal 30 menit',
                        'bot' => 'Baik, Anda meminta terhubung langsung dengan petugas Helpdesk. Klik Hubungi Petugas agar attempt kuis UTS Anda segera dibuka kembali.',
                        'faq_slug' => null,
                        'confidence' => 0.88,
                        'handover' => true,
                        'helpful' => null,
                        'source' => 'handover_intent',
                    ],
                ],
            ],
            [
                'user' => $nazwa,
                'page' => '/mod/assign/view.php?id=441',
                'course' => 'SI-3204 Rekayasa Perangkat Lunak — Kelas B',
                'status' => ChatbotSession::STATUS_RESOLVED_BY_BOT,
                'confidence' => 0.94,
                'ticket_number' => null,
                'offset_minutes' => 210,
                'turns' => [
                    [
                        'user' => 'Bagaimana cara mengatasi gagal upload tugas karena ukuran file terlalu besar?',
                        'bot' => 'Jika ukuran file PDF melebihi batas maksimum mata kuliah (5 MB–20 MB), kompres dokumen terlebih dahulu atau unggah ke Google Drive UNG lalu lampirkan tautannya.',
                        'faq_slug' => 'cara-mengatasi-gagal-unggah-tugas',
                        'confidence' => 0.94,
                        'handover' => false,
                        'helpful' => true,
                        'source' => 'faq_verified_gemini_hybrid',
                    ],
                    [
                        'user' => 'Setelah simpan perubahan apakah harus klik tombol submit tugas lagi?',
                        'bot' => 'Ya, setelah klik Save changes pastikan Anda menekan tombol Submit assignment hingga status berubah menjadi Submitted for grading.',
                        'faq_slug' => 'cara-mengatasi-gagal-unggah-tugas',
                        'confidence' => 0.86,
                        'handover' => false,
                        'helpful' => true,
                        'source' => 'faq_verified_gemini_hybrid',
                    ],
                ],
            ],
            [
                'user' => $nurul,
                'page' => '/mod/assign/view.php?id=441',
                'course' => 'IF-4021 Implementasi dan Pengujian Perangkat Lunak (IPPL) - Kelas A',
                'status' => ChatbotSession::STATUS_RESOLVED_BY_BOT,
                'confidence' => 0.92,
                'ticket_number' => null,
                'offset_minutes' => 1320,
                'turns' => [
                    [
                        'user' => 'Bagaimana cara mengatasi gagal upload tugas karena ukuran file terlalu besar?',
                        'bot' => 'Silakan periksa keterangan Maximum file size pada halaman tugas, lalu kompres file PDF atau gunakan tautan Google Drive UNG sesuai ketentuan dosen.',
                        'faq_slug' => 'cara-mengatasi-gagal-unggah-tugas',
                        'confidence' => 0.92,
                        'handover' => false,
                        'helpful' => true,
                        'source' => 'faq_verified_gemini_hybrid',
                    ],
                ],
            ],
            [
                'user' => $yusuf,
                'page' => '/login/index.php',
                'course' => 'Portal SPADA UNG',
                'status' => ChatbotSession::STATUS_HANDED_OVER,
                'confidence' => 0.85,
                'ticket_number' => 'SPD-2026-0014',
                'offset_minutes' => 1480,
                'turns' => [
                    [
                        'user' => 'Akun login SPADA terkunci setelah salah password menjelang deadline kuis UTS',
                        'bot' => 'Untuk menjaga akses ujian Anda, segera klik Hubungi Petugas agar Helpdesk membuka kunci akun Anda (< 15 menit).',
                        'faq_slug' => 'mengatasi-sesi-logout-atau-mental-ke-halaman-login',
                        'confidence' => 0.85,
                        'handover' => true,
                        'helpful' => null,
                        'source' => 'faq_verified_gemini_hybrid',
                    ],
                ],
            ],
            [
                'user' => $said,
                'page' => '/mod/quiz/view.php?id=512',
                'course' => 'IF-4021 Ujian Tengah Semester (UTS) Daring — IPPL',
                'status' => ChatbotSession::STATUS_HANDED_OVER,
                'confidence' => 0.45,
                'ticket_number' => 'SPD-2026-0010',
                'offset_minutes' => 2890,
                'turns' => [
                    [
                        'user' => 'Kuis praktikum error 504 dan halaman lambat dibuka saat ujian berlangsung',
                        'bot' => 'Kode galat 504 saat ujian berlangsung menandakan lonjakan beban server. Segera teruskan ke petugas agar Tim Teknis memeriksa gateway dan attempt kuis Anda.',
                        'faq_slug' => null,
                        'confidence' => 0.45,
                        'handover' => true,
                        'helpful' => false,
                        'source' => 'gemini_open_assistant',
                    ],
                ],
            ],
            [
                'user' => $radithyo,
                'page' => '/grade/report/user/index.php?id=102',
                'course' => 'SI-3204 Rekayasa Perangkat Lunak — Buku Nilai (Gradebook)',
                'status' => ChatbotSession::STATUS_RESOLVED_BY_BOT,
                'confidence' => 0.90,
                'ticket_number' => null,
                'offset_minutes' => 2940,
                'turns' => [
                    [
                        'user' => 'Mengapa nilai tugas besar dan feedback dosen belum tampil di gradebook SPADA?',
                        'bot' => 'Nilai atau feedback belum tampil dapat terjadi apabila dosen masih menilai soal esai manual atau visibilitas nilai di Gradebook masih disembunyikan.',
                        'faq_slug' => 'nilai-atau-feedback-dosen-tidak-tampil',
                        'confidence' => 0.90,
                        'handover' => false,
                        'helpful' => true,
                        'source' => 'faq_verified_gemini_hybrid',
                    ],
                ],
            ],
            [
                'user' => $nazwa,
                'page' => '/grade/report/user/index.php?id=102',
                'course' => 'SI-3204 Rekayasa Perangkat Lunak — Buku Nilai (Gradebook)',
                'status' => ChatbotSession::STATUS_RESOLVED_BY_BOT,
                'confidence' => 0.89,
                'ticket_number' => null,
                'offset_minutes' => 4320,
                'turns' => [
                    [
                        'user' => 'Mengapa nilai tugas besar dan feedback dosen belum tampil di gradebook SPADA?',
                        'bot' => 'Periksa kolom Grading status pada halaman tugas; bila tertulis Graded tetapi skor belum muncul, visibilitas Gradebook masih dikunci sementara oleh dosen.',
                        'faq_slug' => 'nilai-atau-feedback-dosen-tidak-tampil',
                        'confidence' => 0.89,
                        'handover' => false,
                        'helpful' => true,
                        'source' => 'faq_verified_gemini_hybrid',
                    ],
                ],
            ],
            [
                'user' => $radithyo,
                'page' => '/course/view.php?id=205',
                'course' => 'TI-2108 Basis Data Lanjut (Kelas B)',
                'status' => ChatbotSession::STATUS_RESOLVED_BY_BOT,
                'confidence' => 0.88,
                'ticket_number' => null,
                'offset_minutes' => 4400,
                'turns' => [
                    [
                        'user' => 'Kenapa saat buka kursus selalu mental ke halaman login dan muncul Anda sudah login?',
                        'bot' => 'Masalah mental kembali ke halaman login disebabkan oleh bentrok cookie sesi Moodle. Bersihkan cookie browser atau gunakan jendela Incognito.',
                        'faq_slug' => 'mengatasi-sesi-logout-atau-mental-ke-halaman-login',
                        'confidence' => 0.88,
                        'handover' => false,
                        'helpful' => true,
                        'source' => 'faq_verified_gemini_hybrid',
                    ],
                ],
            ],
            [
                'user' => $yusuf,
                'page' => '/login/index.php',
                'course' => 'Portal SPADA UNG',
                'status' => ChatbotSession::STATUS_RESOLVED_BY_BOT,
                'confidence' => 0.91,
                'ticket_number' => null,
                'offset_minutes' => 5760,
                'turns' => [
                    [
                        'user' => 'Saya lupa password akun SPADA, bagaimana prosedur reset kata sandi?',
                        'bot' => 'Klik tautan Forgotten your username or password di halaman login, lalu masukkan NIM atau email resmi UNG Anda untuk menerima tautan pemulihan.',
                        'faq_slug' => 'lupa-dan-reset-password-spada',
                        'confidence' => 0.91,
                        'handover' => false,
                        'helpful' => true,
                        'source' => 'faq_verified_gemini_hybrid',
                    ],
                ],
            ],
            [
                'user' => $said,
                'page' => '/my/courses.php',
                'course' => 'TI-2108 Basis Data Lanjut (Kelas B)',
                'status' => ChatbotSession::STATUS_HANDED_OVER,
                'confidence' => 0.84,
                'ticket_number' => 'SPD-2026-0017',
                'offset_minutes' => 7200,
                'turns' => [
                    [
                        'user' => 'Mata kuliah yang saya ambil di SIAT belum muncul dan butuh enrollment key kelas',
                        'bot' => 'Pastikan filter My courses diatur ke In progress dan masukkan Enrollment key dari dosen. Jika tetap tidak terdaftar, teruskan ke petugas untuk sinkronisasi SIAT.',
                        'faq_slug' => 'tidak-terdaftar-mata-kuliah-sinkronisasi-kelas',
                        'confidence' => 0.84,
                        'handover' => true,
                        'helpful' => false,
                        'source' => 'faq_verified_gemini_hybrid',
                    ],
                ],
            ],
            [
                'user' => $nurul,
                'page' => '/mod/assign/view.php?id=441',
                'course' => 'IF-4021 Implementasi dan Pengujian Perangkat Lunak (IPPL) - Kelas A',
                'status' => ChatbotSession::STATUS_RESOLVED_BY_BOT,
                'confidence' => 0.93,
                'ticket_number' => null,
                'offset_minutes' => 8640,
                'turns' => [
                    [
                        'user' => 'Bagaimana cara mengatasi gagal upload tugas karena ukuran file terlalu besar?',
                        'bot' => 'Kompres file PDF Anda agar tidak melebihi batas ukuran maksimum atau unggah via Google Drive UNG lalu sematkan tautannya.',
                        'faq_slug' => 'cara-mengatasi-gagal-unggah-tugas',
                        'confidence' => 0.93,
                        'handover' => false,
                        'helpful' => true,
                        'source' => 'faq_verified_gemini_hybrid',
                    ],
                    [
                        'user' => 'Di mana letak halaman pengumpulan tugas dan blok Timeline deadline?',
                        'bot' => 'Buka panel Course index di sisi kiri halaman mata kuliah atau cek blok Timeline pada halaman utama Dashboard.',
                        'faq_slug' => 'panduan-menemukan-halaman-tugas-dan-materi',
                        'confidence' => 0.85,
                        'handover' => false,
                        'helpful' => true,
                        'source' => 'faq_verified_gemini_hybrid',
                    ],
                ],
            ],
            [
                'user' => $dosen,
                'page' => '/grade/report/grader/index.php?id=441',
                'course' => 'IF-4021 Implementasi dan Pengujian Perangkat Lunak (IPPL) - Kelas A',
                'status' => ChatbotSession::STATUS_ACTIVE,
                'confidence' => 0.83,
                'ticket_number' => null,
                'offset_minutes' => 300,
                'turns' => [
                    [
                        'user' => 'Bagaimana mengatur visibilitas nilai gradebook dan feedback tugas agar tampil ke mahasiswa?',
                        'bot' => 'Masuk ke tab Grades > Gradebook setup lalu pastikan ikon mata (Show) aktif pada item nilai tugas maupun kategori utama.',
                        'faq_slug' => 'nilai-atau-feedback-dosen-tidak-tampil',
                        'confidence' => 0.83,
                        'handover' => false,
                        'helpful' => true,
                        'source' => 'faq_verified_gemini_hybrid',
                    ],
                ],
            ],
            [
                'user' => $nazwa,
                'page' => '/mod/quiz/view.php?id=882',
                'course' => 'TI-2108 Basis Data Lanjut (Kelas B)',
                'status' => ChatbotSession::STATUS_CLOSED,
                'confidence' => 0.88,
                'ticket_number' => null,
                'offset_minutes' => 11520,
                'turns' => [
                    [
                        'user' => 'Kenapa halaman kuis lambat dibuka dan error 504 saat jam sibuk kuliah?',
                        'bot' => 'Coba muat ulang halaman dan bersihkan cache peramban Anda. Jika terjadi saat ujian aktif, segera klik Hubungi Petugas.',
                        'faq_slug' => 'kendala-kuis-dan-ujian-daring',
                        'confidence' => 0.88,
                        'handover' => false,
                        'helpful' => true,
                        'source' => 'faq_verified_gemini_hybrid',
                    ],
                ],
            ],
            [
                'user' => $yusuf,
                'page' => '/mod/assign/view.php?id=441',
                'course' => 'SI-3204 Rekayasa Perangkat Lunak — Kelas A',
                'status' => ChatbotSession::STATUS_RESOLVED_BY_BOT,
                'confidence' => 0.90,
                'ticket_number' => null,
                'offset_minutes' => 15840,
                'turns' => [
                    [
                        'user' => 'Gagal submit tugas pdf dan tidak bisa upload berkas praktikum',
                        'bot' => 'Pastikan ekstensi berkas sesuai ketentuan tugas, tidak mengandung simbol khusus pada nama file, dan ukuran tidak melampaui batas unggah.',
                        'faq_slug' => 'cara-mengatasi-gagal-unggah-tugas',
                        'confidence' => 0.90,
                        'handover' => false,
                        'helpful' => true,
                        'source' => 'faq_verified_gemini_hybrid',
                    ],
                ],
            ],
            [
                'user' => $radithyo,
                'page' => '/login/index.php',
                'course' => 'Portal SPADA UNG',
                'status' => ChatbotSession::STATUS_RESOLVED_BY_BOT,
                'confidence' => 0.89,
                'ticket_number' => null,
                'offset_minutes' => 23040,
                'turns' => [
                    [
                        'user' => 'Saya lupa password akun SPADA, bagaimana prosedur reset kata sandi?',
                        'bot' => 'Gunakan menu Forgotten your username or password pada halaman login dengan memasukkan NIM atau email kampus UNG.',
                        'faq_slug' => 'lupa-dan-reset-password-spada',
                        'confidence' => 0.89,
                        'handover' => false,
                        'helpful' => true,
                        'source' => 'faq_verified_gemini_hybrid',
                    ],
                ],
            ],
            [
                'user' => $said,
                'page' => '/course/view.php?id=441',
                'course' => 'IF-4021 Implementasi dan Pengujian Perangkat Lunak (IPPL) - Kelas A',
                'status' => ChatbotSession::STATUS_RESOLVED_BY_BOT,
                'confidence' => 0.87,
                'ticket_number' => null,
                'offset_minutes' => 30240,
                'turns' => [
                    [
                        'user' => 'Kenapa saat buka kursus selalu mental ke halaman login dan muncul Anda sudah login?',
                        'bot' => 'Bersihkan cookie dan cache browser untuk spada.ung.ac.id lalu login ulang melalui beranda utama SPADA.',
                        'faq_slug' => 'mengatasi-sesi-logout-atau-mental-ke-halaman-login',
                        'confidence' => 0.87,
                        'handover' => false,
                        'helpful' => true,
                        'source' => 'faq_verified_gemini_hybrid',
                    ],
                ],
            ],
        ];

        foreach ($sampleConversations as $conv) {
            $baseTime = Carbon::now()->subMinutes($conv['offset_minutes']);
            $escalatedTicket = null;
            if ($conv['ticket_number']) {
                $candidate = Ticket::query()->where('ticket_number', $conv['ticket_number'])->first();
                if ($candidate && ! ChatbotSession::query()->where('escalated_ticket_id', $candidate->id)->exists()) {
                    $escalatedTicket = $candidate;
                }
            }

            $sessionStatus = $conv['status'];
            if ($sessionStatus === ChatbotSession::STATUS_HANDED_OVER && ! $escalatedTicket && $conv['ticket_number']) {
                $sessionStatus = ChatbotSession::STATUS_CLOSED;
            }

            $session = ChatbotSession::query()->create([
                'session_uuid' => (string) Str::uuid(),
                'user_id' => $conv['user']->id,
                'spada_page_context' => $conv['page'],
                'spada_course_name' => $conv['course'],
                'locale' => 'id',
                'status' => $sessionStatus,
                'last_confidence_score' => $conv['confidence'],
                'escalated_ticket_id' => $escalatedTicket?->id,
                'handed_over_at' => $escalatedTicket ? $baseTime->copy()->addMinutes(2) : null,
                'created_at' => $baseTime,
                'updated_at' => $baseTime->copy()->addMinutes(count($conv['turns'])),
            ]);

            foreach ($conv['turns'] as $turnIdx => $turn) {
                $msgTime = $baseTime->copy()->addSeconds(($turnIdx * 20) + 5);
                $faq = $turn['faq_slug'] ? $faqs->get($turn['faq_slug']) : null;

                ChatbotMessage::query()->create([
                    'chatbot_session_id' => $session->id,
                    'sender_type' => 'user',
                    'message_encrypted' => $turn['user'],
                    'metadata' => ['locale' => 'id'],
                    'created_at' => $msgTime,
                    'updated_at' => $msgTime,
                ]);

                ChatbotMessage::query()->create([
                    'chatbot_session_id' => $session->id,
                    'sender_type' => 'bot',
                    'message_encrypted' => $turn['bot'],
                    'matched_faq_id' => $faq?->id,
                    'confidence_score' => $turn['confidence'],
                    'suggest_handover' => $turn['handover'],
                    'is_helpful' => $turn['helpful'],
                    'metadata' => [
                        'source' => $turn['source'],
                        'steps' => $faq?->steps_id ?? [],
                        'matched_faq_slug' => $faq?->slug,
                    ],
                    'created_at' => $msgTime->copy()->addSeconds(3),
                    'updated_at' => $msgTime->copy()->addSeconds(3),
                ]);

                if ($faq) {
                    $faq->increment('view_count');
                    if ($turn['helpful'] === true) {
                        $faq->increment('helpful_count');
                    } elseif ($turn['helpful'] === false) {
                        $faq->increment('not_helpful_count');
                    }
                }
            }
        }
    }
}

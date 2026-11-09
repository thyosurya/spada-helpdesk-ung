<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\SystemSetting;
use App\Models\Ticket;
use App\Models\TicketCategory;
use App\Models\TicketNotification;
use App\Models\TicketReply;
use App\Models\TicketStatusHistory;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed data berdasarkan Laporan Hasil Elisitasi Kebutuhan Perangkat Lunak SPADA UNG.
     */
    public function run(): void
    {
        $defaultPassword = Hash::make('password123');

        // 1. Seed Pengguna berdasarkan Peran pada Tabel 2.23 & Tim Penyusun Laporan
        $said = User::query()->updateOrCreate(
            ['identity_number' => '531424094'],
            [
                'name' => 'Said Katili',
                'email' => 'said.katili@mahasiswa.ung.ac.id',
                'role' => User::ROLE_MAHASISWA,
                'faculty' => 'Fakultas Teknik',
                'study_program' => 'Sistem Informasi',
                'preferred_locale' => 'id',
                'privacy_consent_at' => now(),
                'password' => $defaultPassword,
            ]
        );

        $nazwa = User::query()->updateOrCreate(
            ['identity_number' => '531424095'],
            [
                'name' => 'Nazwa Meutiah Lahabu',
                'email' => 'nazwa.lahabu@mahasiswa.ung.ac.id',
                'role' => User::ROLE_MAHASISWA,
                'faculty' => 'Fakultas Teknik',
                'study_program' => 'Sistem Informasi',
                'preferred_locale' => 'id',
                'privacy_consent_at' => now(),
                'password' => $defaultPassword,
            ]
        );

        User::query()->updateOrCreate(
            ['identity_number' => '531424097'],
            [
                'name' => 'Nurul Fadhilah Gobel',
                'email' => 'nurul.gobel@mahasiswa.ung.ac.id',
                'role' => User::ROLE_MAHASISWA,
                'faculty' => 'Fakultas Teknik',
                'study_program' => 'Sistem Informasi',
                'preferred_locale' => 'id',
                'privacy_consent_at' => now(),
                'password' => $defaultPassword,
            ]
        );

        User::query()->updateOrCreate(
            ['identity_number' => '531424113'],
            [
                'name' => 'Moh. Radithyo Surya Martuah',
                'email' => 'radithyo.martuah@mahasiswa.ung.ac.id',
                'role' => User::ROLE_MAHASISWA,
                'faculty' => 'Fakultas Teknik',
                'study_program' => 'Sistem Informasi',
                'preferred_locale' => 'id',
                'privacy_consent_at' => now(),
                'password' => $defaultPassword,
            ]
        );

        User::query()->updateOrCreate(
            ['identity_number' => '531424114'],
            [
                'name' => 'Muhammad Yusuf DJ Hasiru',
                'email' => 'yusuf.hasiru@mahasiswa.ung.ac.id',
                'role' => User::ROLE_MAHASISWA,
                'faculty' => 'Fakultas Teknik',
                'study_program' => 'Sistem Informasi',
                'preferred_locale' => 'id',
                'privacy_consent_at' => now(),
                'password' => $defaultPassword,
            ]
        );

        // Dosen Pengampu (Peran: dosen - Tabel 2.23)
        $dosen = User::query()->updateOrCreate(
            ['identity_number' => '198805122015041001'],
            [
                'name' => 'Rahmat Taufik R.L Bau, M.Kom.',
                'email' => 'rahmat.bau@ung.ac.id',
                'role' => User::ROLE_DOSEN,
                'faculty' => 'Fakultas Teknik',
                'study_program' => 'Sistem Informasi',
                'preferred_locale' => 'id',
                'privacy_consent_at' => now(),
                'password' => $defaultPassword,
            ]
        );

        // Petugas Helpdesk L1 (Peran: petugas_l1 - Tabel 2.23)
        $petugasL1 = User::query()->updateOrCreate(
            ['identity_number' => 'L1-SPADA-01'],
            [
                'name' => 'Rizky Pratama (Petugas Helpdesk L1)',
                'email' => 'helpdesk.l1@spada.ung.ac.id',
                'role' => User::ROLE_PETUGAS_L1,
                'faculty' => 'UPT TIK UNG',
                'study_program' => 'Unit Layanan Bantuan SPADA',
                'preferred_locale' => 'id',
                'privacy_consent_at' => now(),
                'password' => $defaultPassword,
            ]
        );

        // Administrator Server/Jaringan L2 (Peran: admin_l2 - Tabel 2.23)
        $adminL2 = User::query()->updateOrCreate(
            ['identity_number' => 'L2-SPADA-01'],
            [
                'name' => 'Hendra Wijaya (Admin Server/Jaringan L2)',
                'email' => 'admin.l2@spada.ung.ac.id',
                'role' => User::ROLE_ADMIN_L2,
                'faculty' => 'UPT TIK UNG',
                'study_program' => 'Infrastruktur & LMS Moodle',
                'preferred_locale' => 'id',
                'privacy_consent_at' => now(),
                'password' => $defaultPassword,
            ]
        );

        // Pimpinan / Pengelola SPADA (Peran: pimpinan - Tabel 2.23)
        User::query()->updateOrCreate(
            ['identity_number' => 'PMP-SPADA-01'],
            [
                'name' => 'Dr. Pengelola SPADA UNG (Pimpinan)',
                'email' => 'pimpinan@spada.ung.ac.id',
                'role' => User::ROLE_PIMPINAN,
                'faculty' => 'LP3M & UPT TIK UNG',
                'study_program' => 'Manajemen Eksekutif SPADA',
                'preferred_locale' => 'id',
                'privacy_consent_at' => now(),
                'password' => $defaultPassword,
            ]
        );

        // 2. Seed Konfigurasi Sistem & SLA (Tabel 2.19, Tabel 2.20, KN-01 s.d. KN-06)
        $settings = [
            [
                'key' => 'urgent_first_response_target_minutes',
                'value' => '15',
                'type' => 'integer',
                'description_id' => 'Target waktu respon pertama untuk kendala mendesak (< 15 menit, Q31 60% responden - KN-01)',
                'description_en' => 'First response time target for urgent issues (< 15 minutes, Q31 60% respondents - KN-01)',
            ],
            [
                'key' => 'urgent_first_response_max_minutes',
                'value' => '60',
                'type' => 'integer',
                'description_id' => 'Batas maksimal toleransi respon pertama kendala mendesak (< 1 jam, Q31 100% responden - KN-01)',
                'description_en' => 'Maximum tolerance for first response on urgent issues (< 1 hour, Q31 100% respondents - KN-01)',
            ],
            [
                'key' => 'chatbot_confidence_threshold',
                'value' => '0.55',
                'type' => 'float',
                'description_id' => 'Ambang batas tingkat keyakinan AI Chatbot sebelum menyarankan alih ke petugas (KF-05, KF-06, KN-03)',
                'description_en' => 'AI Chatbot confidence score threshold before recommending handover to human officer (KF-05, KF-06, KN-03)',
            ],
            [
                'key' => 'work_hours_start',
                'value' => '08:00',
                'type' => 'string',
                'description_id' => 'Jam mulai operasional kerja formal kampus WITA (Tabel 2.20 / KN-04)',
                'description_en' => 'Formal campus operational start time WITA (Table 2.20 / KN-04)',
            ],
            [
                'key' => 'work_hours_end',
                'value' => '16:00',
                'type' => 'string',
                'description_id' => 'Jam selesai operasional kerja formal kampus WITA (Tabel 2.20 / KN-04)',
                'description_en' => 'Formal campus operational end time WITA (Table 2.20 / KN-04)',
            ],
            [
                'key' => 'extended_hours_start',
                'value' => '07:00',
                'type' => 'string',
                'description_id' => 'Jam mulai operasional diperpanjang WITA (Tabel 2.20 / KN-04)',
                'description_en' => 'Extended operational start time WITA (Table 2.20 / KN-04)',
            ],
            [
                'key' => 'extended_hours_end',
                'value' => '22:00',
                'type' => 'string',
                'description_id' => 'Jam selesai operasional diperpanjang WITA (Tabel 2.20 / KN-04)',
                'description_en' => 'Extended operational end time WITA (Table 2.20 / KN-04)',
            ],
            [
                'key' => 'privacy_masking_enabled',
                'value' => 'true',
                'type' => 'boolean',
                'description_id' => 'Aktifkan penyamaran NIM/NIDN, Nama, dan Transkrip pada dashboard analitik & log (KN-05 / Q34)',
                'description_en' => 'Enable masking of NIM/NIDN, Name, and Transcripts on analytics dashboard & logs (KN-05 / Q34)',
            ],
            [
                'key' => 'default_locale',
                'value' => 'id',
                'type' => 'string',
                'description_id' => 'Bahasa antarmuka bawaan (id/en - KN-06)',
                'description_en' => 'Default interface language (id/en - KN-06)',
            ],
        ];

        foreach ($settings as $item) {
            SystemSetting::query()->updateOrCreate(
                ['key' => $item['key']],
                array_merge($item, ['updated_by' => $adminL2->id])
            );
        }

        // 3. Seed Kategori Tiket berdasarkan Tabel 2.6 (Q6 - Jenis Kendala yang Pernah Dialami) & KF-07
        $categoriesData = [
            [
                'slug' => 'upload-tugas',
                'name_id' => 'Gagal Mengunggah / Submit Tugas',
                'name_en' => 'Failed to Upload / Submit Assignment',
                'description_id' => 'Kendala saat mengunggah berkas tugas, ukuran file terlalu besar, atau tombol submit tidak berfungsi (Q6: 42,9%).',
                'description_en' => 'Issues uploading assignment files, file size limit exceeded, or submit button not working (Q6: 42.9%).',
                'default_priority' => Ticket::PRIORITY_HIGH,
                'keywords_id' => ['unggah tugas', 'upload tugas', 'submit tugas', 'gagal unggah', 'gagal upload', 'ukuran file', 'batas upload', 'file tugas', 'kumpul tugas'],
                'keywords_en' => ['upload assignment', 'submit assignment', 'file size', 'upload limit', 'cannot upload', 'submission'],
                'sla_first_response_minutes' => 15,
            ],
            [
                'slug' => 'nilai-feedback',
                'name_id' => 'Nilai atau Feedback Dosen Tidak Tampil',
                'name_en' => 'Grades or Lecturer Feedback Not Displayed',
                'description_id' => 'Nilai tugas/ujian atau umpan balik dari dosen belum muncul di buku nilai SPADA (Q6: 42,9%).',
                'description_en' => 'Assignment/exam grades or lecturer feedback are not showing in SPADA gradebook (Q6: 42.9%).',
                'default_priority' => Ticket::PRIORITY_MEDIUM,
                'keywords_id' => ['nilai tidak tampil', 'nilai belum muncul', 'feedback dosen', 'nilai kosong', 'buku nilai', 'gradebook', 'nilai tugas', 'nilai kuis'],
                'keywords_en' => ['grade not showing', 'grades missing', 'feedback not displayed', 'gradebook', 'score not visible'],
                'sla_first_response_minutes' => 30,
            ],
            [
                'slug' => 'reset-password',
                'name_id' => 'Lupa / Reset Password Akun SPADA',
                'name_en' => 'Forgot / Reset SPADA Account Password',
                'description_id' => 'Lupa kata sandi akun SPADA atau email pemulihan kata sandi tidak masuk (Q6: 28,6%).',
                'description_en' => 'Forgot SPADA password or password reset email not received (Q6: 28.6%).',
                'default_priority' => Ticket::PRIORITY_HIGH,
                'keywords_id' => ['lupa password', 'reset password', 'kata sandi', 'ganti password', 'ubah password', 'lupa sandi'],
                'keywords_en' => ['forgot password', 'reset password', 'change password', 'password recovery'],
                'sla_first_response_minutes' => 15,
            ],
            [
                'slug' => 'kuis-ujian',
                'name_id' => 'Kendala Kuis / Ujian Daring (UTS/UAS)',
                'name_en' => 'Online Quiz / Exam Issues (Midterm/Final)',
                'description_id' => 'Kendala mendesak saat mengerjakan kuis, UTS, atau UAS daring di SPADA (Q6: 28,6%).',
                'description_en' => 'Urgent issues while taking online quizzes, midterms, or final exams in SPADA (Q6: 28.6%).',
                'default_priority' => Ticket::PRIORITY_URGENT,
                'keywords_id' => ['kuis', 'ujian', 'uts', 'uas', 'ujian daring', 'soal tidak muncul', 'waktu ujian', 'terkeluar saat kuis', 'attempt kuis'],
                'keywords_en' => ['quiz', 'exam', 'midterm', 'final exam', 'online exam', 'quiz locked', 'exam timer'],
                'sla_first_response_minutes' => 15,
            ],
            [
                'slug' => 'panduan-fitur',
                'name_id' => 'Panduan Penggunaan Fitur SPADA',
                'name_en' => 'SPADA Feature Usage Guide',
                'description_id' => 'Ketidaktahuan cara menggunakan fitur tertentu atau navigasi mata kuliah di SPADA (Q6: 28,6%).',
                'description_en' => 'Guidance on how to use specific features or navigate courses in SPADA (Q6: 28.6%).',
                'default_priority' => Ticket::PRIORITY_LOW,
                'keywords_id' => ['cara menggunakan', 'panduan', 'bingung fitur', 'halaman tugas', 'akses video', 'cara pakai', 'tutorial', 'navigasi'],
                'keywords_en' => ['how to use', 'guide', 'tutorial', 'navigation', 'feature help', 'where to find'],
                'sla_first_response_minutes' => 45,
            ],
            [
                'slug' => 'login-sesi',
                'name_id' => 'Gagal Login / Akun Terkunci / Sesi Terkeluar',
                'name_en' => 'Login Failed / Account Locked / Session Logged Out',
                'description_id' => 'Gagal masuk ke SPADA, akun terkunci, atau sesi tiba-tiba logout/mental kembali ke halaman login (Q6: 14,3% & K4).',
                'description_en' => 'Unable to log in, account locked, or session suddenly logs out / redirects back to login (Q6: 14.3% & K4).',
                'default_priority' => Ticket::PRIORITY_HIGH,
                'keywords_id' => ['gagal login', 'akun terkunci', 'tidak bisa login', 'tiba tiba terkeluar', 'logout sendiri', 'anda sudah login', 'bingung login', 'mental ke login'],
                'keywords_en' => ['login failed', 'account locked', 'cannot login', 'suddenly logged out', 'already logged in', 'session expired'],
                'sla_first_response_minutes' => 15,
            ],
            [
                'slug' => 'sinkronisasi-kelas',
                'name_id' => 'Tidak Terdaftar pada Mata Kuliah (Enrollment)',
                'name_en' => 'Not Enrolled in Course (Class Synchronization)',
                'description_id' => 'Mata kuliah yang diambil di SIAT belum muncul atau tidak terdaftar di dashboard SPADA (Q6: 14,3%).',
                'description_en' => 'Courses registered in SIAT do not appear or cannot be enrolled in SPADA (Q6: 14.3%).',
                'default_priority' => Ticket::PRIORITY_HIGH,
                'keywords_id' => ['tidak terdaftar', 'mata kuliah tidak muncul', 'sinkronisasi kelas', 'enrollment', 'enrollment key', 'ikut kursus', 'belum masuk kelas'],
                'keywords_en' => ['not enrolled', 'course missing', 'class sync', 'enrollment key', 'join course'],
                'sla_first_response_minutes' => 30,
            ],
            [
                'slug' => 'lainnya',
                'name_id' => 'Kendala Teknis Lainnya',
                'name_en' => 'Other Technical Issues',
                'description_id' => 'Laporan kendala teknis SPADA lainnya di luar kategori utama.',
                'description_en' => 'Other SPADA technical issue reports outside the main categories.',
                'default_priority' => Ticket::PRIORITY_MEDIUM,
                'keywords_id' => ['lainnya', 'error', 'kendala', 'bantuan'],
                'keywords_en' => ['other', 'error', 'issue', 'help'],
                'sla_first_response_minutes' => 30,
            ],
        ];

        $categoryMap = [];
        foreach ($categoriesData as $catData) {
            $categoryMap[$catData['slug']] = TicketCategory::query()->updateOrCreate(
                ['slug' => $catData['slug']],
                array_merge($catData, ['is_active' => true])
            );
        }

        // 4. Seed Basis Pengetahuan FAQ (KF-05, KN-03, KN-06 Dwibahasa) sesuai Subbab 2.4 & Tabel 2.6
        $faqsData = [
            [
                'slug' => 'cara-mengatasi-gagal-unggah-tugas',
                'ticket_category_id' => $categoryMap['upload-tugas']->id,
                'question_id' => 'Bagaimana cara mengatasi gagal mengunggah (upload/submit) tugas di SPADA?',
                'question_en' => 'How do I fix failed assignment upload or submission in SPADA?',
                'answer_id' => 'Kendala gagal unggah tugas di SPADA umumnya disebabkan oleh ukuran berkas yang melebihi batas maksimum mata kuliah (biasanya 5 MB–20 MB), format ekstensi file yang dibatasi dosen, atau sesi login yang habis saat mengunggah.',
                'answer_en' => 'Assignment upload failures in SPADA are usually caused by file sizes exceeding the course limit (typically 5 MB–20 MB), restricted file extensions set by the lecturer, or an expired login session during upload.',
                'steps_id' => [
                    'Periksa keterangan "Maximum file size" dan "Accepted file types" pada halaman pengumpulan tugas.',
                    'Jika ukuran file PDF/dokumen melebihi batas, kompres file terlebih dahulu atau unggah ke Google Drive UNG lalu lampirkan tautannya (jika diizinkan dosen).',
                    'Pastikan nama file tidak mengandung karakter simbol khusus (gunakan huruf, angka, dan tanda hubung).',
                    'Klik tombol "Save changes" lalu pastikan Anda menekan tombol "Submit assignment" hingga status berubah menjadi "Submitted for grading".',
                ],
                'steps_en' => [
                    'Check the "Maximum file size" and "Accepted file types" notes on the assignment submission page.',
                    'If your PDF/document exceeds the limit, compress the file first or upload it to UNG Google Drive and attach the link (if allowed by your lecturer).',
                    'Ensure the filename does not contain special symbols (use letters, numbers, and hyphens).',
                    'Click "Save changes" and make sure to click "Submit assignment" until the status changes to "Submitted for grading".',
                ],
                'keywords_id' => ['unggah tugas', 'upload tugas', 'gagal upload', 'gagal unggah', 'submit tugas', 'ukuran file', 'batas ukuran upload', 'tidak bisa upload'],
                'keywords_en' => ['upload assignment', 'failed upload', 'submit assignment', 'file size limit', 'cannot upload file'],
            ],
            [
                'slug' => 'nilai-atau-feedback-dosen-tidak-tampil',
                'ticket_category_id' => $categoryMap['nilai-feedback']->id,
                'question_id' => 'Mengapa nilai tugas/ujian atau feedback dosen belum tampil di SPADA?',
                'question_en' => 'Why are my assignment/exam grades or lecturer feedback not showing in SPADA?',
                'answer_id' => 'Nilai atau feedback yang belum tampil dapat terjadi karena dosen pengampu masih dalam tahap penilaian (grading), pengaturan visibilitas nilai di buku nilai (Gradebook) masih disembunyikan sementara oleh dosen, atau kuis memiliki soal esai yang harus dinilai manual.',
                'answer_en' => 'Grades or feedback may not appear because the lecturer is still grading, the grade visibility in the Gradebook is temporarily hidden by the lecturer, or the quiz contains essay questions requiring manual grading.',
                'steps_id' => [
                    'Buka halaman mata kuliah terkait, lalu klik tab "Grades" (Nilai) pada menu navigasi atas/samping.',
                    'Periksa kolom "Grading status" pada halaman tugas: jika tertulis "Not graded", berarti dosen belum memasukkan nilai.',
                    'Jika tertulis "Graded" tetapi nilai tidak muncul, kemungkinan visibilitas nilai sedang disembunyikan hingga seluruh kelas selesai dinilai.',
                    'Apabila melewati batas masa penilaian, silakan buat tiket bantuan agar petugas mengonfirmasi sinkronisasi Gradebook mata kuliah tersebut.',
                ],
                'steps_en' => [
                    'Open the course page and click the "Grades" tab in the navigation menu.',
                    'Check the "Grading status" on the assignment page: if it says "Not graded", the lecturer has not entered the score yet.',
                    'If it says "Graded" but the score is hidden, grade visibility is temporarily locked until class grading is complete.',
                    'If the grading period has passed, please create a support ticket so our officers can verify the course Gradebook synchronization.',
                ],
                'keywords_id' => ['nilai tidak tampil', 'nilai belum muncul', 'feedback dosen', 'lihat nilai', 'nilai kosong', 'gradebook', 'nilai tugas'],
                'keywords_en' => ['grade not showing', 'feedback missing', 'view grades', 'score hidden', 'gradebook'],
            ],
            [
                'slug' => 'lupa-dan-reset-password-spada',
                'ticket_category_id' => $categoryMap['reset-password']->id,
                'question_id' => 'Bagaimana prosedur reset password jika lupa kata sandi akun SPADA UNG?',
                'question_en' => 'How do I reset my password if I forgot my SPADA UNG account password?',
                'answer_id' => 'Anda dapat melakukan reset password mandiri melalui fitur "Forgotten your username or password?" di halaman login SPADA menggunakan NIM/NIDN atau email resmi UNG, atau mengajukan reset melalui tiket Petugas Helpdesk L1.',
                'answer_en' => 'You can reset your password via the "Forgotten your username or password?" link on the SPADA login page using your NIM/NIDN or official UNG email, or request a reset ticket via L1 Helpdesk.',
                'steps_id' => [
                    'Klik tautan "Lupa nama pengguna atau kata sandi?" (Forgotten your username or password?) di halaman login SPADA UNG.',
                    'Masukkan username (NIM/NIDN) atau alamat email mahasiswa/dosen UNG Anda, lalu klik "Search".',
                    'Buka kotak masuk (atau folder Spam) email Anda dan klik tautan konfirmasi reset password yang berlaku selama 30 menit.',
                    'Jika email sudah tidak aktif, klik tombol "Beralih ke Petugas" di bawah untuk meminta reset password manual oleh Petugas Helpdesk L1.',
                ],
                'steps_en' => [
                    'Click "Forgotten your username or password?" on the SPADA UNG login page.',
                    'Enter your username (NIM/NIDN) or your official UNG email address, then click "Search".',
                    'Check your email inbox (or Spam folder) and click the password reset confirmation link valid for 30 minutes.',
                    'If your email is inactive, click "Switch to Human Officer" below to request a manual password reset by an L1 Helpdesk Officer.',
                ],
                'keywords_id' => ['lupa password', 'reset password', 'lupa kata sandi', 'ganti password', 'tidak bisa masuk password salah'],
                'keywords_en' => ['forgot password', 'reset password', 'lost password', 'wrong password'],
            ],
            [
                'slug' => 'kendala-kuis-dan-ujian-daring',
                'ticket_category_id' => $categoryMap['kuis-ujian']->id,
                'question_id' => 'Apa yang harus dilakukan jika terkendala saat kuis atau ujian daring (UTS/UAS) sedang berlangsung?',
                'question_en' => 'What should I do if I experience issues during a live online quiz or exam (Midterm/Final)?',
                'answer_id' => 'Jawaban kuis di SPADA tersimpan otomatis (auto-save) setiap kali Anda berpindah halaman soal. Jika koneksi terputus atau halaman tertutup, Anda dapat masuk kembali selama waktu ujian masih tersedia.',
                'answer_en' => 'Quiz answers in SPADA are automatically saved every time you navigate between question pages. If your connection drops or the page closes, you can re-enter as long as exam time remains.',
                'steps_id' => [
                    'Jangan panik; segera muat ulang (refresh) halaman atau login kembali ke SPADA dan klik tombol "Continue the last attempt".',
                    'Jika muncul pesan bahwa attempt terkunci atau habis karena gangguan sistem, catat nama mata kuliah dan waktu kejadian.',
                    'Segera klik tombol "Beralih ke Petugas" agar laporan Anda diklasifikasikan sebagai prioritas MENDESAK (Urgent) dengan target respon pertama < 15 menit (KN-01).',
                ],
                'steps_en' => [
                    'Do not panic; immediately refresh the page or log back into SPADA and click "Continue the last attempt".',
                    'If your attempt is locked due to a system glitch, note the course name and time of occurrence.',
                    'Immediately click "Switch to Human Officer" so your report is classified as URGENT with a < 15 minute first response target (KN-01).',
                ],
                'keywords_id' => ['kendala kuis', 'ujian daring', 'uts', 'uas', 'keluar saat ujian', 'waktu kuis habis', 'soal tidak tampil', 'kuis terkunci'],
                'keywords_en' => ['quiz issue', 'online exam', 'midterm', 'final exam', 'kicked out of exam', 'quiz locked'],
            ],
            [
                'slug' => 'mengatasi-sesi-logout-atau-mental-ke-halaman-login',
                'ticket_category_id' => $categoryMap['login-sesi']->id,
                'question_id' => 'Mengapa saat membuka kursus selalu dikembalikan ke halaman login ("Anda sudah login") atau tiba-tiba logout?',
                'question_en' => 'Why does opening a course redirect me back to login ("You are already logged in") or suddenly log me out?',
                'answer_id' => 'Masalah mental kembali ke halaman login dengan pesan "Anda sudah login" (You are already logged in) disebabkan oleh bentrok cookie sesi Moodle pada peramban (browser) atau penggunaan tab ganda.',
                'answer_en' => 'Being redirected to the login page with the message "You are already logged in" is caused by conflicting Moodle session cookies in your browser or multiple old tabs.',
                'steps_id' => [
                    'Klik tombol "Cancel" atau "Log out" terlebih dahulu pada kotak peringatan tersebut.',
                    'Bersihkan cache dan cookie khusus situs spada.ung.ac.id pada pengaturan browser Anda (atau gunakan mode Incognito/Private Window).',
                    'Pastikan pengaturan waktu dan zona waktu (WITA) pada HP/Laptop Anda sudah otomatis.',
                    'Login kembali melalui halaman utama https://spada.ung.ac.id.',
                ],
                'steps_en' => [
                    'Click "Cancel" or "Log out" on the warning dialog first.',
                    'Clear browser cache and cookies specifically for spada.ung.ac.id (or use an Incognito/Private window).',
                    'Ensure the date and timezone (WITA) on your phone/laptop are set to automatic.',
                    'Log back in via the main page https://spada.ung.ac.id.',
                ],
                'keywords_id' => ['anda sudah login', 'dikembalikan ke halaman login', 'tiba tiba terkeluar', 'logout sendiri', 'gagal login', 'bingung login', 'mental login'],
                'keywords_en' => ['already logged in', 'redirected to login', 'suddenly logged out', 'login loop', 'session error'],
            ],
            [
                'slug' => 'tidak-terdaftar-mata-kuliah-sinkronisasi-kelas',
                'ticket_category_id' => $categoryMap['sinkronisasi-kelas']->id,
                'question_id' => 'Bagaimana jika mata kuliah saya belum muncul atau saya tidak terdaftar di kelas SPADA?',
                'question_en' => 'What if my course does not appear or I am not enrolled in a SPADA class?',
                'answer_id' => 'Jika mata kuliah yang sudah diprogram di KRS SIAT belum tampil di dashboard SPADA ("My courses"), Anda dapat mendaftar mandiri menggunakan Enrollment Key dari dosen atau meminta sinkronisasi peserta kelas.',
                'answer_en' => 'If a course registered in your SIAT study plan does not appear in your SPADA dashboard ("My courses"), you can self-enroll using the lecturer\'s Enrollment Key or request class participant synchronization.',
                'steps_id' => [
                    'Pastikan filter pada menu "My courses" diatur ke "All" atau "In progress" (bukan "Past" atau "Future").',
                    'Gunakan kolom pencarian kursus untuk mencari kode atau nama mata kuliah dan kelas Anda.',
                    'Jika diminta "Enrollment key", masukkan kode akses yang diberikan oleh dosen pengampu.',
                    'Jika kursus dikunci tanpa kode, buat tiket bantuan dengan menyebutkan Kode MK, Nama MK, Kelas, dan NIM Anda.',
                ],
                'steps_en' => [
                    'Make sure the filter in "My courses" is set to "All" or "In progress" (not "Past" or "Future").',
                    'Use the course search bar to find your course code, name, and class section.',
                    'If prompted for an "Enrollment key", enter the access key provided by your lecturer.',
                    'If self-enrollment is disabled, create a support ticket stating the Course Code, Course Name, Class, and your NIM.',
                ],
                'keywords_id' => ['tidak terdaftar', 'mata kuliah tidak muncul', 'sinkronisasi kelas', 'enrollment key', 'ikut kursus', 'kelas tidak ada'],
                'keywords_en' => ['not enrolled', 'course not showing', 'class synchronization', 'enrollment key', 'missing course'],
            ],
            [
                'slug' => 'panduan-menemukan-halaman-tugas-dan-materi',
                'ticket_category_id' => $categoryMap['panduan-fitur']->id,
                'question_id' => 'Bagaimana cara menemukan halaman pengumpulan tugas dan materi kuliah dengan mudah di SPADA?',
                'question_en' => 'How can I easily find assignment submission pages and course materials in SPADA?',
                'answer_id' => 'Setiap mata kuliah di SPADA disusun per topik/pertemuan mingguan. Aktivitas pengumpulan tugas ditandai dengan ikon tangan memegang kertas (Assignment), sedangkan kuis ditandai dengan ikon centang (Quiz).',
                'answer_en' => 'Each course in SPADA is organized by weekly topics/sessions. Assignment submissions are marked with an Assignment icon, while quizzes are marked with a checkmark icon.',
                'steps_id' => [
                    'Masuk ke menu "My courses" (Kursus Saya) lalu pilih mata kuliah yang ingin diakses.',
                    'Buka panel "Course index" di sisi kiri layar untuk melihat daftar cepat seluruh pertemuan dan tugas.',
                    'Perhatikan blok "Timeline" di halaman Dashboard untuk melihat daftar tugas yang mendekati batas waktu (deadline).',
                ],
                'steps_en' => [
                    'Go to "My courses" and select the course you want to access.',
                    'Open the "Course index" drawer on the left side of the screen for a quick list of all sessions and assignments.',
                    'Check the "Timeline" block on your Dashboard to see upcoming assignment deadlines.',
                ],
                'keywords_id' => ['halaman tugas', 'cari tugas', 'tampilan membingungkan', 'fitur membingungkan', 'cara menggunakan spada', 'panduan'],
                'keywords_en' => ['find assignment', 'confusing layout', 'how to use spada', 'course navigation', 'guide'],
            ],
        ];

        foreach ($faqsData as $faqData) {
            Faq::query()->updateOrCreate(
                ['slug' => $faqData['slug']],
                array_merge($faqData, [
                    'is_published' => true,
                    'created_by' => $adminL2->id,
                ])
            );
        }

        // 5. Seed Sampel Tiket & Riwayat Penanganan (KF-03, KF-04, KF-07, KN-01)
        if (Ticket::query()->count() === 0) {
            $t1Created = Carbon::now()->subMinutes(40);
            $t1Responded = Carbon::now()->subMinutes(31); // 9 menit (< 15 menit target KN-01!)

            $ticket1 = Ticket::query()->create([
                'ticket_number' => 'SPD-2026-0001',
                'reporter_id' => $said->id,
                'ticket_category_id' => $categoryMap['kuis-ujian']->id,
                'assigned_to_id' => $petugasL1->id,
                'subject' => 'Halaman kuis UTS tiba-tiba terkunci saat ujian sedang berlangsung',
                'description_encrypted' => 'Saat saya sedang mengerjakan kuis UTS mata kuliah IPPL, koneksi sempat terputus 10 detik dan ketika masuk lagi attempt kuis terkunci. Mohon bantuan segera karena waktu ujian tinggal 30 menit.',
                'spada_course_context' => 'Implementasi dan Pengujian Perangkat Lunak (IPPL) - Kelas A',
                'priority' => Ticket::PRIORITY_URGENT,
                'priority_reason' => 'Terdeteksi kata kunci kendala mendesak (KF-07/KN-01): kuis, ujian, uts, sedang berlangsung, terkunci',
                'auto_classified' => true,
                'classification_confidence' => 0.95,
                'matched_keywords' => ['kuis', 'ujian', 'uts', 'sedang berlangsung', 'terkunci'],
                'status' => Ticket::STATUS_IN_PROGRESS,
                'support_tier' => 'L1',
                'first_response_due_at' => $t1Created->copy()->addMinutes(15),
                'first_response_max_due_at' => $t1Created->copy()->addMinutes(60),
                'first_responded_at' => $t1Responded,
                'submitted_outside_work_hours' => false,
                'created_at' => $t1Created,
                'updated_at' => $t1Responded,
            ]);

            TicketStatusHistory::query()->create([
                'ticket_id' => $ticket1->id,
                'changed_by_id' => $said->id,
                'old_status' => null,
                'new_status' => Ticket::STATUS_SUBMITTED,
                'support_tier' => 'L1',
                'note' => 'Tiket dibuat dan diklasifikasikan otomatis sebagai URGENT (KF-07).',
                'created_at' => $t1Created,
            ]);

            TicketStatusHistory::query()->create([
                'ticket_id' => $ticket1->id,
                'changed_by_id' => $petugasL1->id,
                'old_status' => Ticket::STATUS_SUBMITTED,
                'new_status' => Ticket::STATUS_IN_PROGRESS,
                'support_tier' => 'L1',
                'note' => 'Petugas L1 sedang mereset status attempt kuis mahasiswa (Respon pertama: 9 menit - memenuhi KN-01 < 15 menit).',
                'created_at' => $t1Responded,
            ]);

            TicketReply::query()->create([
                'ticket_id' => $ticket1->id,
                'user_id' => $petugasL1->id,
                'message_encrypted' => 'Halo Saudara Said, sesi attempt kuis UTS IPPL Anda sedang kami buka kembali. Silakan muat ulang halaman kuis dalam 1 menit.',
                'is_internal_note' => false,
                'created_at' => $t1Responded,
            ]);

            TicketNotification::query()->create([
                'user_id' => $said->id,
                'ticket_id' => $ticket1->id,
                'type' => 'status_changed',
                'old_status' => Ticket::STATUS_SUBMITTED,
                'new_status' => Ticket::STATUS_IN_PROGRESS,
                'title_id' => 'Pembaruan Status Tiket SPD-2026-0001: In Progress',
                'title_en' => 'Ticket SPD-2026-0001 Status Update: In Progress',
                'message_id' => 'Status laporan Anda berubah dari Submitted menjadi In Progress. Petugas L1 sedang membuka kembali attempt kuis Anda.',
                'message_en' => 'Your report status changed from Submitted to In Progress. L1 Officer is unlocking your quiz attempt.',
                'is_read' => false,
                'created_at' => $t1Responded,
            ]);

            // Tiket sampel ke-2 (Nilai / Feedback Dosen Tidak Tampil - Resolved)
            $t2Created = Carbon::now()->subHours(5);
            $t2Responded = Carbon::now()->subHours(4)->subMinutes(48);
            $t2Resolved = Carbon::now()->subHours(3);

            $ticket2 = Ticket::query()->create([
                'ticket_number' => 'SPD-2026-0002',
                'reporter_id' => $nazwa->id,
                'ticket_category_id' => $categoryMap['nilai-feedback']->id,
                'assigned_to_id' => $petugasL1->id,
                'subject' => 'Nilai tugas besar dan feedback dosen belum muncul di Gradebook',
                'description_encrypted' => 'Status pengumpulan tugas sudah Graded sejak kemarin namun nilai angka dan catatan feedback dosen belum tampil di halaman Grades.',
                'spada_course_context' => 'Rekayasa Perangkat Lunak - Kelas B',
                'priority' => Ticket::PRIORITY_MEDIUM,
                'priority_reason' => 'Ditetapkan berdasarkan kategori bawaan: Nilai atau Feedback Dosen Tidak Tampil',
                'auto_classified' => true,
                'classification_confidence' => 0.87,
                'matched_keywords' => ['nilai tugas', 'feedback dosen'],
                'status' => Ticket::STATUS_RESOLVED,
                'support_tier' => 'L1',
                'first_response_due_at' => $t2Created->copy()->addMinutes(30),
                'first_response_max_due_at' => $t2Created->copy()->addMinutes(60),
                'first_responded_at' => $t2Responded,
                'resolved_at' => $t2Resolved,
                'submitted_outside_work_hours' => false,
                'created_at' => $t2Created,
                'updated_at' => $t2Resolved,
            ]);

            TicketStatusHistory::query()->create([
                'ticket_id' => $ticket2->id,
                'changed_by_id' => $nazwa->id,
                'old_status' => null,
                'new_status' => Ticket::STATUS_SUBMITTED,
                'support_tier' => 'L1',
                'note' => 'Tiket dibuat oleh mahasiswa.',
                'created_at' => $t2Created,
            ]);

            TicketStatusHistory::query()->create([
                'ticket_id' => $ticket2->id,
                'changed_by_id' => $petugasL1->id,
                'old_status' => Ticket::STATUS_SUBMITTED,
                'new_status' => Ticket::STATUS_RESOLVED,
                'support_tier' => 'L1',
                'note' => 'Sinkronisasi visibilitas Gradebook telah diperbarui bersama dosen pengampu.',
                'created_at' => $t2Resolved,
            ]);
        }
    }
}

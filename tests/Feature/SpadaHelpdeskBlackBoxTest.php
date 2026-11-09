<?php

namespace Tests\Feature;

use App\Models\Ticket;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class SpadaHelpdeskBlackBoxTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    /**
     * Black-Box Test KF-01 (IPO Tabel 2.26):
     * Input: Klik pengguna pada widget di halaman SPADA.
     * Proses: Membuka layanan bantuan dengan identitas pengguna yang sedang login.
     * Output: Halaman bantuan tanpa keluar dari SPADA beserta status operasional 24 jam (KN-04).
     */
    public function test_kf01_widget_opens_with_authenticated_spada_user_session_and_context(): void
    {
        $mahasiswa = User::query()->where('identity_number', '531424094')->firstOrFail();
        Sanctum::actingAs($mahasiswa);

        $response = $this->postJson('/api/widget/open', [
            'spada_page_context' => '/mod/assign/view.php?id=441',
            'spada_course_name' => 'Implementasi dan Pengujian Perangkat Lunak (IPPL)',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.spada_session_user.identity_number', '531424094')
            ->assertJsonPath('data.spada_session_user.name', 'Said Katili')
            ->assertJsonPath('data.spada_context.embedded_in_spada', true)
            ->assertJsonPath('data.spada_context.page_url', '/mod/assign/view.php?id=441')
            ->assertJsonPath('data.operational_status.chatbot_24h_active', true)
            ->assertJsonStructure([
                'data' => [
                    'spada_session_user',
                    'spada_context',
                    'operational_status',
                    'active_chatbot_session' => ['session_uuid', 'status'],
                    'recent_tickets',
                    'unread_notifications_count',
                    'categories',
                    'popular_faqs',
                ],
            ]);
    }

    /**
     * Black-Box Test KF-07 & KN-01 (IPO Tabel 2.26):
     * Input: Teks keluhan dan kategori opsional yang dipilih pengguna.
     * Proses: Keyword matching dan aturan klasifikasi menentukan kategori, prioritas otomatis, dan SLA < 15 menit.
     * Output: Tiket dengan ID (SPD-YYYY-XXXX), kategori, prioritas, dan target waktu respon pertama.
     */
    public function test_kf07_and_kn01_automatic_category_and_priority_classification_on_ticket_creation(): void
    {
        $mahasiswa = User::query()->where('identity_number', '531424095')->firstOrFail();
        Sanctum::actingAs($mahasiswa);

        $response = $this->postJson('/api/tickets', [
            'subject' => 'Tidak bisa submit kuis UTS karena halaman terkunci saat ujian sedang berlangsung',
            'description' => 'Mohon bantuan segera, saat mengerjakan kuis UTS daring waktu masih ada 20 menit tetapi tombol submit terkunci.',
            'spada_course_context' => 'Pemrograman Web - Kelas A',
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.category.slug', 'kuis-ujian')
            ->assertJsonPath('data.priority', Ticket::PRIORITY_URGENT)
            ->assertJsonPath('data.auto_classified', true)
            ->assertJsonPath('data.status', Ticket::STATUS_SUBMITTED);

        $ticketNumber = $response->json('data.ticket_number');
        $this->assertMatchesRegularExpression('/^SPD-\d{4}-\d{4}$/', $ticketNumber);

        // Pastikan target respon pertama KN-01 adalah 15 menit dari waktu pembuatan
        $ticket = Ticket::query()->where('ticket_number', $ticketNumber)->firstOrFail();
        $this->assertEquals(15, (int) round($ticket->created_at->diffInMinutes($ticket->first_response_due_at)));
        $this->assertEquals(60, (int) round($ticket->created_at->diffInMinutes($ticket->first_response_max_due_at)));
    }

    /**
     * Black-Box Test KF-05 & KN-03 (IPO Tabel 2.26):
     * Input: Pertanyaan pengguna dengan bahasa sehari-hari.
     * Proses: Pencocokan teks dengan basis FAQ dan pengecekan tingkat keyakinan jawaban.
     * Output: Langkah penyelesaian mandiri yang akurat (confidence >= threshold, suggest_handover = false).
     */
    public function test_kf05_and_kn03_chatbot_answers_common_faq_with_high_confidence_and_steps(): void
    {
        $mahasiswa = User::query()->where('identity_number', '531424097')->firstOrFail();
        Sanctum::actingAs($mahasiswa);

        $sessionResp = $this->postJson('/api/chatbot/sessions', [
            'spada_course_name' => 'Rekayasa Perangkat Lunak',
        ])->assertStatus(201);

        $sessionUuid = $sessionResp->json('data.session_uuid');

        $chatResp = $this->postJson("/api/chatbot/sessions/{$sessionUuid}/messages", [
            'message' => 'Bagaimana cara mengatasi gagal upload tugas karena ukuran file terlalu besar?',
        ]);

        $chatResp->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.bot_reply.suggest_handover', false)
            ->assertJsonPath('data.bot_reply.matched_faq.slug', 'cara-mengatasi-gagal-unggah-tugas');

        $this->assertGreaterThanOrEqual(0.55, $chatResp->json('data.bot_reply.confidence_score'));
        $this->assertNotEmpty($chatResp->json('data.bot_reply.steps'));

        // Uji umpan balik akurasi jawaban (KN-03)
        $botMsgId = $chatResp->json('data.bot_reply.id');
        $this->postJson("/api/chatbot/messages/{$botMsgId}/feedback", [
            'is_helpful' => true,
        ])->assertStatus(200)
            ->assertJsonPath('data.is_helpful', true);
    }

    /**
     * Black-Box Test KF-06 (IPO Tabel 2.26):
     * Input: Pertanyaan di luar basis pengetahuan FAQ atau permintaan alih ke petugas manusia.
     * Proses: Pengecekan tingkat keyakinan rendah -> menyarankan handover -> membuat tiket otomatis dari sesi chat.
     * Output: Tiket resmi berstatus Submitted lengkap dengan kategori dan prioritas otomatis.
     */
    public function test_kf06_chatbot_suggests_and_executes_handover_to_human_officer_when_unconfident(): void
    {
        $mahasiswa = User::query()->where('identity_number', '531424113')->firstOrFail();
        Sanctum::actingAs($mahasiswa);

        $sessionUuid = $this->postJson('/api/chatbot/sessions')->json('data.session_uuid');

        // Pertanyaan spesifik yang jarang terjadi / di luar FAQ standar
        $lowConfResp = $this->postJson("/api/chatbot/sessions/{$sessionUuid}/messages", [
            'message' => 'Mengapa integrasi plugin LTI eksternal laboratorium virtual menampilkan kode galat 504 gateway?',
        ]);

        $lowConfResp->assertStatus(200)
            ->assertJsonPath('data.bot_reply.suggest_handover', true);

        // Mahasiswa menekan tombol Beralih ke Petugas Manusia (KF-06)
        $handoverResp = $this->postJson("/api/chatbot/sessions/{$sessionUuid}/handover", [
            'subject' => 'Galat 504 pada modul praktikum saat ujian sedang berlangsung',
            'additional_description' => 'Terjadi saat mahasiswa sedang mengakses kuis praktikum.',
        ]);

        $handoverResp->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.session_status', 'handed_over_to_ticket')
            ->assertJsonPath('data.ticket.status', Ticket::STATUS_SUBMITTED)
            ->assertJsonPath('data.ticket.priority', Ticket::PRIORITY_URGENT);
    }

    /**
     * Black-Box Test KF-03, KF-04 & KN-01 (IPO Tabel 2.26):
     * Input: Perubahan status tiket oleh Petugas Helpdesk L1.
     * Proses: Menyimpan riwayat status, mencatat waktu respon pertama (KN-01), dan mengirim notifikasi ke pelapor.
     * Output: Status terbaru pada tiket dan notifikasi belum dibaca di akun mahasiswa pelapor.
     */
    public function test_kf03_and_kf04_officer_status_update_records_history_first_response_time_and_sends_notification(): void
    {
        $mahasiswa = User::query()->where('identity_number', '531424114')->firstOrFail();
        $petugasL1 = User::query()->where('role', User::ROLE_PETUGAS_L1)->firstOrFail();

        Sanctum::actingAs($mahasiswa);
        $ticketNumber = $this->postJson('/api/tickets', [
            'subject' => 'Gagal login akun SPADA terkunci',
            'description' => 'Saya gagal login 3 kali dan akun terkunci.',
        ])->json('data.ticket_number');

        // Petugas L1 mengubah status tiket menjadi In Progress
        Sanctum::actingAs($petugasL1);
        $updateResp = $this->patchJson("/api/tickets/{$ticketNumber}/status", [
            'status' => Ticket::STATUS_IN_PROGRESS,
            'note' => 'Akun sedang kami buka kuncinya dari panel autentikasi.',
        ]);

        $updateResp->assertStatus(200)
            ->assertJsonPath('data.ticket.status', Ticket::STATUS_IN_PROGRESS)
            ->assertJsonPath('data.generated_notification.new_status', Ticket::STATUS_IN_PROGRESS);

        $this->assertNotNull($updateResp->json('data.ticket.sla_kn01.first_responded_at'));

        // Mahasiswa memeriksa riwayat status (KF-03) dan notifikasi (KF-04)
        Sanctum::actingAs($mahasiswa);
        $detailResp = $this->getJson("/api/tickets/{$ticketNumber}");
        $detailResp->assertStatus(200)
            ->assertJsonCount(2, 'data.status_histories');

        $notifResp = $this->getJson('/api/notifications?unread_only=1');
        $notifResp->assertStatus(200);
        $this->assertGreaterThanOrEqual(2, $notifResp->json('data.unread_count'));
    }

    /**
     * Black-Box Test KN-05 & Tabel 2.23:
     * Menguji perlindungan privasi (enkripsi database & penyamaran NIM/Nama/Transkrip pada analitik)
     * serta penegakan Matriks Hak Akses (RBAC) untuk ke-5 peran.
     */
    public function test_kn05_and_tabel_2_23_rbac_and_privacy_protection_across_all_five_roles(): void
    {
        $said = User::query()->where('identity_number', '531424094')->firstOrFail();
        $nazwa = User::query()->where('identity_number', '531424095')->firstOrFail();
        $petugasL1 = User::query()->where('role', User::ROLE_PETUGAS_L1)->firstOrFail();
        $adminL2 = User::query()->where('role', User::ROLE_ADMIN_L2)->firstOrFail();
        $pimpinan = User::query()->where('role', User::ROLE_PIMPINAN)->firstOrFail();

        // 1. Mahasiswa tidak boleh melihat tiket milik mahasiswa lain (KN-05 & Tabel 2.23)
        Sanctum::actingAs($nazwa);
        $this->getJson('/api/tickets/SPD-2026-0001')->assertStatus(403);

        // 2. Mahasiswa tidak boleh mengakses dashboard analitik atau mengubah status tiket
        $this->getJson('/api/analytics/dashboard')->assertStatus(403);
        $this->patchJson('/api/tickets/SPD-2026-0001/status', ['status' => 'Resolved'])->assertStatus(403);

        // 3. Pimpinan BISA melihat dashboard analitik dengan identitas tersamar, tapi TIDAK BISA membuat tiket / melihat tiket individu
        Sanctum::actingAs($pimpinan);
        $this->postJson('/api/tickets', [
            'subject' => 'Tes',
            'description' => 'Tes pimpinan buat tiket',
        ])->assertStatus(403);

        $analyticsResp = $this->getJson('/api/analytics/dashboard');
        $analyticsResp->assertStatus(200)
            ->assertJsonPath('success', true);

        $firstAnonTicket = $analyticsResp->json('data.anonymized_recent_tickets.0');
        $this->assertStringContainsString('*', $firstAnonTicket['reporter_masked']['identity_number']);
        $this->assertStringContainsString('*', $firstAnonTicket['reporter_masked']['name']);
        $this->assertEquals('[Isi Pesan Aduan Dilindungi KN-05]', $firstAnonTicket['description_masked']);

        // 4. Petugas L1 bisa menambah FAQ tapi TIDAK BISA menghapus FAQ (Akses Terbatas) & TIDAK BISA mengubah setting SLA
        Sanctum::actingAs($petugasL1);
        $faqCreate = $this->postJson('/api/faqs', [
            'question_id' => 'Bagaimana cara melihat jadwal kuis?',
            'question_en' => 'How to view quiz schedule?',
            'answer_id' => 'Lihat pada blok Timeline di Dashboard.',
            'answer_en' => 'Check the Timeline block on Dashboard.',
            'keywords_id' => ['jadwal kuis'],
            'keywords_en' => ['quiz schedule'],
        ])->assertStatus(201);

        $newFaqId = $faqCreate->json('data.id');
        $this->deleteJson("/api/faqs/{$newFaqId}")->assertStatus(403);
        $this->patchJson('/api/system/settings', ['urgent_first_response_target_minutes' => 10])->assertStatus(403);

        // 5. Admin L2 memiliki akses penuh untuk menghapus FAQ dan mengatur konfigurasi SLA
        Sanctum::actingAs($adminL2);
        $this->patchJson('/api/system/settings', ['urgent_first_response_target_minutes' => 12])->assertStatus(200);
        $this->deleteJson("/api/faqs/{$newFaqId}")->assertStatus(200);

        // 6. Verifikasi isi keluhan di tabel database benar-benar terenkripsi at-rest (KN-05)
        $rawRow = DB::table('tickets')->where('ticket_number', 'SPD-2026-0001')->first();
        $this->assertNotNull($rawRow);
        $this->assertStringNotContainsString('koneksi sempat terputus', $rawRow->description_encrypted);
    }

    /**
     * Black-Box Test KN-04 & KN-06:
     * Menguji dukungan antarmuka dwibahasa (Indonesia & Inggris) serta ketersediaan status operasional 24 jam.
     */
    public function test_kn04_and_kn06_bilingual_interface_and_24_hour_self_service_availability(): void
    {
        $idResp = $this->getJson('/api/faqs?lang=id')->assertStatus(200);
        $enResp = $this->getJson('/api/faqs?lang=en')->assertStatus(200);

        $this->assertEquals('id', $idResp->headers->get('Content-Language'));
        $this->assertEquals('en', $enResp->headers->get('Content-Language'));

        $this->assertStringContainsString('Bagaimana', $idResp->json('data.0.question'));
        $this->assertStringContainsString('How', $enResp->json('data.0.question'));

        $opEn = $this->getJson('/api/system/operational-status?lang=en')->assertStatus(200);
        $opEn->assertJsonPath('data.chatbot_24h_active', true);
    }
}


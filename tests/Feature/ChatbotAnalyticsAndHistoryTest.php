<?php

namespace Tests\Feature;

use App\Models\ChatbotMessage;
use App\Models\ChatbotSession;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ChatbotAnalyticsAndHistoryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_admin_dashboard_returns_chatbot_query_trends_daily_activity_and_word_cloud(): void
    {
        $adminL2 = User::query()->where('role', User::ROLE_ADMIN_L2)->firstOrFail();
        Sanctum::actingAs($adminL2);

        $response = $this->getJson('/api/analytics/dashboard?days=7');

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonStructure([
                'data' => [
                    'chatbot_query_trends' => [
                        'summary' => [
                            'total_sessions',
                            'interactive_sessions',
                            'total_user_queries',
                            'unique_users_count',
                            'resolved_by_bot_count',
                            'handed_over_count',
                            'bot_resolution_rate_percent',
                            'handover_rate_percent',
                            'average_confidence_score',
                            'helpful_feedback_count',
                            'not_helpful_feedback_count',
                        ],
                        'top_topics',
                        'top_queries',
                        'daily_trend',
                        'word_cloud' => [
                            '*' => ['text', 'count', 'weight', 'tier', 'tone', 'share_percent'],
                        ],
                    ],
                ],
            ]);

        $trends = $response->json('data.chatbot_query_trends');
        $this->assertGreaterThan(0, $trends['summary']['total_user_queries']);
        $this->assertCount(7, $trends['daily_trend']);
        $this->assertNotEmpty($trends['top_topics']);
        $this->assertNotEmpty($trends['top_queries']);
        $this->assertNotEmpty($trends['word_cloud']);

        $wordTexts = array_column($trends['word_cloud'], 'text');
        $this->assertContains('kuis', $wordTexts);
        $this->assertContains('tugas', $wordTexts);
        $this->assertNotContains('bagaimana', $wordTexts);
        $this->assertNotContains('saya', $wordTexts);
    }

    public function test_admin_can_inspect_and_filter_student_chatbot_interaction_history(): void
    {
        $petugasL1 = User::query()->where('role', User::ROLE_PETUGAS_L1)->firstOrFail();
        Sanctum::actingAs($petugasL1);

        $allResp = $this->getJson('/api/analytics/chatbot-interactions');
        $allResp->assertStatus(200)
            ->assertJsonPath('success', true);

        $sessions = $allResp->json('data.sessions');
        $this->assertNotEmpty($sessions);
        $this->assertArrayHasKey('messages', $sessions[0]);
        $this->assertArrayHasKey('student', $sessions[0]);

        // Filter by Word Cloud keyword
        $kwResp = $this->getJson('/api/analytics/chatbot-interactions?keyword=gradebook');
        $kwResp->assertStatus(200);
        $kwSessions = $kwResp->json('data.sessions');
        $this->assertNotEmpty($kwSessions);
        foreach ($kwSessions as $session) {
            $userText = strtolower(implode(' ', array_column(
                array_filter($session['messages'], fn (array $m) => $m['sender_type'] === 'user'),
                'message'
            )));
            $this->assertStringContainsString('gradebook', $userText);
        }

        // Filter by status & search student name
        $searchResp = $this->getJson('/api/analytics/chatbot-interactions?search=Nazwa&status=resolved_by_bot');
        $searchResp->assertStatus(200);
        $searchSessions = $searchResp->json('data.sessions');
        $this->assertNotEmpty($searchSessions);
        $this->assertEquals('531424095', $searchSessions[0]['student']['identity_number']);
        $this->assertEquals('resolved_by_bot', $searchSessions[0]['status']);
    }

    public function test_rbac_prevents_students_and_pimpinan_from_reading_full_student_chat_transcripts(): void
    {
        $mahasiswa = User::query()->where('role', User::ROLE_MAHASISWA)->firstOrFail();
        Sanctum::actingAs($mahasiswa);
        $this->getJson('/api/analytics/chatbot-interactions')->assertStatus(403);

        // Pimpinan dapat melihat tren agregat & Word Cloud di dashboard (KN-05), tetapi tidak transkrip individu mahasiswa
        $pimpinan = User::query()->where('role', User::ROLE_PIMPINAN)->firstOrFail();
        Sanctum::actingAs($pimpinan);
        $dashResp = $this->getJson('/api/analytics/dashboard');
        $dashResp->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'chatbot_query_trends' => ['word_cloud', 'top_topics', 'daily_trend'],
                ],
            ]);

        $this->getJson('/api/analytics/chatbot-interactions')->assertStatus(403);
    }

    public function test_word_cloud_excludes_numeric_nim_pii_while_retaining_error_codes_and_keywords(): void
    {
        $mahasiswa = User::query()->where('identity_number', '531424094')->firstOrFail();
        $session = ChatbotSession::query()->create([
            'session_uuid' => (string) Str::uuid(),
            'user_id' => $mahasiswa->id,
            'status' => ChatbotSession::STATUS_ACTIVE,
            'locale' => 'id',
        ]);

        ChatbotMessage::query()->create([
            'chatbot_session_id' => $session->id,
            'sender_type' => 'user',
            'message_encrypted' => 'NIM saya 531499888 error 504 tidak bisa login kuis',
            'metadata' => ['locale' => 'id'],
        ]);

        $adminL2 = User::query()->where('role', User::ROLE_ADMIN_L2)->firstOrFail();
        Sanctum::actingAs($adminL2);

        $resp = $this->getJson('/api/analytics/dashboard');
        $resp->assertStatus(200);

        $wordTexts = array_column($resp->json('data.chatbot_query_trends.word_cloud'), 'text');
        $this->assertNotContains('531499888', $wordTexts);
        $this->assertContains('504', $wordTexts);
        $this->assertContains('kuis', $wordTexts);
    }
}

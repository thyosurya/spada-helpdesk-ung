<?php

namespace App\Services;

use App\Models\ChatbotMessage;
use App\Models\ChatbotSession;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class ChatbotAnalyticsService
{
    private const STOPWORDS_ID = [
        'yang', 'dan', 'di', 'ke', 'dari', 'untuk', 'pada', 'dengan', 'ini', 'itu',
        'saya', 'aku', 'kami', 'kita', 'anda', 'kamu', 'dia', 'mereka', 'kak', 'pak',
        'bu', 'min', 'admin', 'bang', 'mas', 'mbak', 'dong', 'sih', 'kok', 'tuh',
        'deh', 'ya', 'iya', 'hai', 'halo', 'hei', 'selamat', 'pagi', 'siang', 'sore',
        'malam', 'apa', 'apakah', 'siapa', 'kapan', 'dimana', 'mana', 'kenapa',
        'mengapa', 'bagaimana', 'gimana', 'tolong', 'bantu', 'mohon', 'minta',
        'kasih', 'cara', 'mengatasi', 'melakukan', 'membuat', 'adalah', 'ada',
        'tidak', 'bisa', 'dapat', 'belum', 'sudah', 'telah', 'akan', 'sedang',
        'masih', 'lagi', 'juga', 'hanya', 'saja', 'atau', 'tapi', 'tetapi', 'namun',
        'karena', 'sebab', 'kalau', 'jika', 'bila', 'saat', 'ketika', 'waktu',
        'terus', 'lalu', 'kemudian', 'selalu', 'sering', 'tiba', 'nya', 'lah',
        'kah', 'pun', 'sama', 'oleh', 'sebagai', 'tentang', 'mengenai', 'dalam',
        'luar', 'atas', 'bawah', 'sangat', 'terlalu', 'sekali', 'agak', 'lebih',
        'kurang', 'paling', 'semua', 'setiap', 'beberapa', 'satu', 'dua', 'tiga',
        'kali', 'padahal', 'sekarang', 'hari', 'kemarin', 'tadi', 'baru', 'lain',
        'lainnya', 'punya', 'buat', 'mau', 'ingin', 'perlu', 'harus', 'wajib',
        'boleh', 'spada', 'ung', 'coba', 'agar', 'supaya', 'bukan', 'yaa', 'nih',
    ];

    private const STOPWORDS_EN = [
        'the', 'and', 'for', 'with', 'this', 'that', 'how', 'why', 'what', 'when',
        'where', 'who', 'can', 'not', 'are', 'you', 'your', 'my', 'me', 'from',
        'into', 'have', 'has', 'had', 'was', 'were', 'will', 'would', 'could',
        'should', 'about', 'help', 'please', 'hello', 'hi', 'hey', 'do', 'does',
        'did', 'still', 'already', 'always', 'back', 'getting', 'having', 'issue',
        'issues', 'problem', 'fix', 'make', 'get', 'use', 'during', 'because',
        'but', 'too', 'very', 'page', 'just', 'like', 'been', 'being',
    ];

    private const SHORT_TERM_WHITELIST = ['ai', 'qr', 'ip', 'l1', 'l2'];

    private const ALLOWED_ERROR_CODES = ['401', '403', '404', '500', '502', '503', '504'];

    private const URGENT_TERMS = [
        'kuis', 'quiz', 'ujian', 'exam', 'uts', 'uas', 'midterm', 'final',
        'terkunci', 'locked', 'error', 'galat', '504', '502', '500', '403', '404',
        'deadline', 'tenggat', 'berlangsung', 'submit', 'gagal', 'failed',
    ];

    private const HIGH_TERMS = [
        'upload', 'unggah', 'tugas', 'assignment', 'login', 'logout', 'mental',
        'terkeluar', 'password', 'sandi', 'reset', 'terdaftar', 'enrollment',
        'enroll', 'siat', 'sinkronisasi', 'sync', 'lambat', 'slow', 'berkas',
        'file', 'ukuran', 'size', 'batas',
    ];

    private const MEDIUM_TERMS = [
        'nilai', 'grade', 'grades', 'gradebook', 'feedback', 'dosen', 'lecturer',
        'kursus', 'course', 'materi', 'kelas', 'panduan', 'guide', 'presensi',
        'absensi', 'browser', 'cookie', 'cache', 'incognito', 'video', 'forum',
    ];

    /**
     * Menghitung tren query pengguna chatbot, distribusi topik, tren harian, dan data Word Cloud.
     */
    public function getQueryTrends(string $locale = 'id', int $days = 7): array
    {
        $days = max(3, min(30, $days));
        $sessions = $this->loadSessionsWithRelations();

        $allUserMessages = collect();
        $topicBuckets = [];
        $queryBuckets = [];
        $wordCounts = [];
        $confidenceValues = [];
        $helpfulCount = 0;
        $notHelpfulCount = 0;
        $interactiveSessionsCount = 0;
        $studentIds = [];

        foreach ($sessions as $session) {
            $messages = $session->messages->sortBy('id')->values();
            $sessionHasUserQuery = false;

            foreach ($messages as $idx => $msg) {
                if ($msg->sender_type === 'bot') {
                    $source = $msg->metadata['source'] ?? null;
                    if ($source !== 'welcome_greeting' && $msg->confidence_score !== null) {
                        $confidenceValues[] = (float) $msg->confidence_score;
                    }
                    if ($msg->is_helpful === true) {
                        $helpfulCount++;
                    } elseif ($msg->is_helpful === false) {
                        $notHelpfulCount++;
                    }

                    continue;
                }

                if ($msg->sender_type !== 'user') {
                    continue;
                }

                $text = $this->safeReadMessage($msg);
                if ($text === '') {
                    continue;
                }

                $sessionHasUserQuery = true;
                $allUserMessages->push([
                    'message' => $msg,
                    'session' => $session,
                    'text' => $text,
                ]);

                // Cari balasan bot langsung setelah pesan pengguna ini
                $nextBot = $this->findImmediateBotReply($messages, $idx);
                $topicMeta = $this->resolveTopicMeta($nextBot, $locale);
                $topicKey = $topicMeta['key'];

                if (! isset($topicBuckets[$topicKey])) {
                    $topicBuckets[$topicKey] = [
                        'topic_slug' => $topicMeta['slug'],
                        'topic_title' => $topicMeta['title'],
                        'category_name' => $topicMeta['category_name'],
                        'query_count' => 0,
                        'confidence_sum' => 0.0,
                        'confidence_count' => 0,
                        'handover_count' => 0,
                    ];
                }

                $topicBuckets[$topicKey]['query_count']++;
                if ($nextBot?->confidence_score !== null) {
                    $topicBuckets[$topicKey]['confidence_sum'] += (float) $nextBot->confidence_score;
                    $topicBuckets[$topicKey]['confidence_count']++;
                }
                if ($nextBot?->suggest_handover) {
                    $topicBuckets[$topicKey]['handover_count']++;
                }

                // Pengelompokan frasa query yang sama/mirip (normalisasi spasi & huruf kecil)
                $normalizedQuery = preg_replace('/\s+/u', ' ', mb_strtolower(trim($text)));
                if (! isset($queryBuckets[$normalizedQuery])) {
                    $queryBuckets[$normalizedQuery] = [
                        'query_text' => $text,
                        'count' => 0,
                        'matched_topic' => $topicMeta['title'],
                        'category_name' => $topicMeta['category_name'],
                        'confidence_sum' => 0.0,
                        'confidence_count' => 0,
                        'handover_suggested_count' => 0,
                        'last_asked_at' => $msg->created_at?->toIso8601String(),
                    ];
                }

                $queryBuckets[$normalizedQuery]['count']++;
                if ($nextBot?->confidence_score !== null) {
                    $queryBuckets[$normalizedQuery]['confidence_sum'] += (float) $nextBot->confidence_score;
                    $queryBuckets[$normalizedQuery]['confidence_count']++;
                }
                if ($nextBot?->suggest_handover) {
                    $queryBuckets[$normalizedQuery]['handover_suggested_count']++;
                }
                if ($msg->created_at && ($queryBuckets[$normalizedQuery]['last_asked_at'] === null || $msg->created_at->toIso8601String() > $queryBuckets[$normalizedQuery]['last_asked_at'])) {
                    $queryBuckets[$normalizedQuery]['last_asked_at'] = $msg->created_at->toIso8601String();
                }

                // Ekstraksi token untuk Word Cloud (Tag Cloud)
                foreach ($this->extractTokens($text) as $token) {
                    $wordCounts[$token] = ($wordCounts[$token] ?? 0) + 1;
                }
            }

            if ($sessionHasUserQuery) {
                $interactiveSessionsCount++;
                if ($session->user_id) {
                    $studentIds[$session->user_id] = true;
                }
            }
        }

        $totalQueries = $allUserMessages->count();
        $totalSessions = $sessions->count();
        $resolvedSessions = $sessions->where('status', ChatbotSession::STATUS_RESOLVED_BY_BOT)->count();
        $handedOverSessions = $sessions->where('status', ChatbotSession::STATUS_HANDED_OVER)->count();
        $activeSessions = $sessions->where('status', ChatbotSession::STATUS_ACTIVE)->count();

        $topTopics = collect($topicBuckets)
            ->sortByDesc('query_count')
            ->take(8)
            ->map(function (array $item) use ($totalQueries) {
                $avgConf = $item['confidence_count'] > 0
                    ? round($item['confidence_sum'] / $item['confidence_count'], 2)
                    : null;

                return [
                    'topic_slug' => $item['topic_slug'],
                    'topic_title' => $item['topic_title'],
                    'category_name' => $item['category_name'],
                    'query_count' => $item['query_count'],
                    'share_percent' => $totalQueries > 0
                        ? round(($item['query_count'] / $totalQueries) * 100, 1)
                        : 0.0,
                    'avg_confidence' => $avgConf,
                    'handover_count' => $item['handover_count'],
                ];
            })
            ->values()
            ->all();

        $topQueries = collect($queryBuckets)
            ->sort(function (array $a, array $b) {
                if ($a['count'] !== $b['count']) {
                    return $b['count'] <=> $a['count'];
                }

                return strcmp((string) $b['last_asked_at'], (string) $a['last_asked_at']);
            })
            ->take(10)
            ->map(function (array $item) use ($totalQueries) {
                return [
                    'query_text' => $item['query_text'],
                    'count' => $item['count'],
                    'share_percent' => $totalQueries > 0
                        ? round(($item['count'] / $totalQueries) * 100, 1)
                        : 0.0,
                    'matched_topic' => $item['matched_topic'],
                    'category_name' => $item['category_name'],
                    'avg_confidence' => $item['confidence_count'] > 0
                        ? round($item['confidence_sum'] / $item['confidence_count'], 2)
                        : null,
                    'handover_suggested_count' => $item['handover_suggested_count'],
                    'last_asked_at' => $item['last_asked_at'],
                ];
            })
            ->values()
            ->all();

        return [
            'summary' => [
                'total_sessions' => $totalSessions,
                'interactive_sessions' => $interactiveSessionsCount,
                'total_user_queries' => $totalQueries,
                'unique_users_count' => count($studentIds),
                'active_sessions_count' => $activeSessions,
                'resolved_by_bot_count' => $resolvedSessions,
                'handed_over_count' => $handedOverSessions,
                'bot_resolution_rate_percent' => $interactiveSessionsCount > 0
                    ? round(($resolvedSessions / $interactiveSessionsCount) * 100, 1)
                    : 0.0,
                'handover_rate_percent' => $interactiveSessionsCount > 0
                    ? round(($handedOverSessions / $interactiveSessionsCount) * 100, 1)
                    : 0.0,
                'average_confidence_score' => count($confidenceValues) > 0
                    ? round(array_sum($confidenceValues) / count($confidenceValues), 2)
                    : null,
                'helpful_feedback_count' => $helpfulCount,
                'not_helpful_feedback_count' => $notHelpfulCount,
            ],
            'top_topics' => $topTopics,
            'top_queries' => $topQueries,
            'daily_trend' => $this->buildDailyTrend($sessions, $allUserMessages, $days, $locale),
            'word_cloud' => $this->buildWordCloud($wordCounts, $totalQueries),
        ];
    }

    /**
     * Mengambil riwayat interaksi mahasiswa/dosen dengan AI Chatbot untuk konsol Admin Helpdesk L1 & L2.
     */
    public function getStudentChatbotInteractions(array $filters = [], string $locale = 'id'): array
    {
        $sessions = $this->loadSessionsWithRelations();

        $search = mb_strtolower(trim((string) ($filters['search'] ?? '')));
        $keyword = mb_strtolower(trim((string) ($filters['keyword'] ?? '')));
        $statusFilter = trim((string) ($filters['status'] ?? ''));
        $feedbackFilter = trim((string) ($filters['feedback'] ?? ''));
        $roleFilter = trim((string) ($filters['role'] ?? ''));

        $formatted = $sessions
            ->map(fn (ChatbotSession $session) => $this->formatSessionInteraction($session, $locale))
            ->filter(fn (array $item) => $item['user_queries_count'] > 0)
            ->filter(function (array $item) use ($statusFilter, $roleFilter, $feedbackFilter, $keyword, $search) {
                if ($statusFilter !== '' && $item['status'] !== $statusFilter) {
                    return false;
                }

                if ($roleFilter !== '' && ($item['student']['role'] ?? '') !== $roleFilter) {
                    return false;
                }

                if ($feedbackFilter === 'helpful' && $item['helpful_count'] === 0) {
                    return false;
                }
                if ($feedbackFilter === 'not_helpful' && $item['not_helpful_count'] === 0) {
                    return false;
                }
                if ($feedbackFilter === 'none' && ($item['helpful_count'] > 0 || $item['not_helpful_count'] > 0)) {
                    return false;
                }

                if ($keyword !== '') {
                    $userTextCombined = mb_strtolower(implode(' ', array_map(
                        fn (array $m) => $m['message'],
                        array_filter($item['messages'], fn (array $m) => $m['sender_type'] === 'user')
                    )));
                    if (! str_contains($userTextCombined, $keyword)) {
                        return false;
                    }
                }

                if ($search !== '') {
                    $haystackParts = [
                        $item['student']['name'] ?? '',
                        $item['student']['identity_number'] ?? '',
                        $item['student']['study_program'] ?? '',
                        $item['spada_course_name'] ?? '',
                        $item['escalated_ticket']['ticket_number'] ?? '',
                    ];
                    foreach ($item['messages'] as $msg) {
                        $haystackParts[] = $msg['message'];
                    }
                    $haystack = mb_strtolower(implode(' ', $haystackParts));
                    if (! str_contains($haystack, $search)) {
                        return false;
                    }
                }

                return true;
            })
            ->sortByDesc('last_interaction_at')
            ->values();

        return [
            'sessions' => $formatted->all(),
            'total' => $formatted->count(),
        ];
    }

    /**
     * Memecah teks pertanyaan pengguna menjadi kata kunci bermakna (stopword & angka PII disaring).
     */
    public function extractTokens(string $text): array
    {
        $lower = mb_strtolower($text);
        $rawTokens = preg_split('/[^\p{L}\p{N}]+/u', $lower, -1, PREG_SPLIT_NO_EMPTY) ?: [];

        $stopwords = array_flip(array_merge(self::STOPWORDS_ID, self::STOPWORDS_EN));
        $result = [];

        foreach ($rawTokens as $token) {
            if (isset($stopwords[$token])) {
                continue;
            }

            // Cegah kebocoran NIM/angka panjang ke Word Cloud; hanya izinkan kode error HTTP dikenal
            if (preg_match('/^\d+$/', $token)) {
                if (! in_array($token, self::ALLOWED_ERROR_CODES, true)) {
                    continue;
                }
            } elseif (mb_strlen($token) < 3 && ! in_array($token, self::SHORT_TERM_WHITELIST, true)) {
                continue;
            }

            $result[] = $token;
        }

        return $result;
    }

    private function loadSessionsWithRelations(): Collection
    {
        return ChatbotSession::query()
            ->with([
                'user:id,identity_number,name,role,faculty,study_program',
                'escalatedTicket:id,ticket_number,status,priority,support_tier',
                'messages.matchedFaq.category',
            ])
            ->orderByDesc('updated_at')
            ->get();
    }

    private function safeReadMessage(ChatbotMessage $message): string
    {
        try {
            return trim((string) $message->message);
        } catch (\Throwable) {
            return '';
        }
    }

    private function findImmediateBotReply(Collection $messages, int $userIndex): ?ChatbotMessage
    {
        for ($j = $userIndex + 1; $j < $messages->count(); $j++) {
            $candidate = $messages[$j];
            if ($candidate->sender_type === 'bot') {
                return $candidate;
            }
            if ($candidate->sender_type === 'user') {
                break;
            }
        }

        return null;
    }

    private function resolveTopicMeta(?ChatbotMessage $botReply, string $locale): array
    {
        if ($botReply?->matchedFaq) {
            $faq = $botReply->matchedFaq;

            return [
                'key' => 'faq:'.$faq->slug,
                'slug' => $faq->slug,
                'title' => $faq->localizedQuestion($locale),
                'category_name' => $faq->category?->localizedName($locale) ?? ($locale === 'en' ? 'General' : 'Umum'),
            ];
        }

        $source = $botReply?->metadata['source'] ?? null;
        if ($source === 'handover_intent') {
            return [
                'key' => 'intent:handover',
                'slug' => 'handover-intent',
                'title' => $locale === 'en' ? 'Direct Request for Human Officer' : 'Permintaan Langsung ke Petugas',
                'category_name' => $locale === 'en' ? 'Officer Escalation' : 'Alih Petugas',
            ];
        }

        return [
            'key' => 'open-ended',
            'slug' => 'open-ended',
            'title' => $locale === 'en' ? 'General / Outside Standard FAQ' : 'Pertanyaan Terbuka / Di Luar FAQ Baku',
            'category_name' => $locale === 'en' ? 'Open Query' : 'Konsultasi Umum',
        ];
    }

    private function buildDailyTrend(Collection $sessions, Collection $allUserMessages, int $days, string $locale): array
    {
        $tz = 'Asia/Makassar';
        $today = Carbon::now($tz)->startOfDay();
        $buckets = [];

        for ($i = $days - 1; $i >= 0; $i--) {
            $day = $today->copy()->subDays($i);
            $dateKey = $day->format('Y-m-d');
            $buckets[$dateKey] = [
                'date' => $dateKey,
                'label' => $day->locale($locale === 'en' ? 'en' : 'id')->translatedFormat('d M'),
                'queries_count' => 0,
                'session_ids' => [],
                'handover_count' => 0,
                'resolved_count' => 0,
            ];
        }

        foreach ($allUserMessages as $row) {
            $createdAt = $row['message']->created_at;
            if (! $createdAt) {
                continue;
            }
            $dateKey = $createdAt->copy()->timezone($tz)->format('Y-m-d');
            if (isset($buckets[$dateKey])) {
                $buckets[$dateKey]['queries_count']++;
                $buckets[$dateKey]['session_ids'][$row['session']->id] = true;
            }
        }

        foreach ($sessions as $session) {
            $refTime = $session->handed_over_at ?: $session->updated_at ?: $session->created_at;
            if (! $refTime) {
                continue;
            }
            $dateKey = $refTime->copy()->timezone($tz)->format('Y-m-d');
            if (! isset($buckets[$dateKey])) {
                continue;
            }
            if ($session->status === ChatbotSession::STATUS_HANDED_OVER) {
                $buckets[$dateKey]['handover_count']++;
            } elseif ($session->status === ChatbotSession::STATUS_RESOLVED_BY_BOT) {
                $buckets[$dateKey]['resolved_count']++;
            }
        }

        return collect($buckets)
            ->map(fn (array $b) => [
                'date' => $b['date'],
                'label' => $b['label'],
                'queries_count' => $b['queries_count'],
                'sessions_count' => count($b['session_ids']),
                'handover_count' => $b['handover_count'],
                'resolved_count' => $b['resolved_count'],
            ])
            ->values()
            ->all();
    }

    private function buildWordCloud(array $wordCounts, int $totalQueries): array
    {
        if (empty($wordCounts)) {
            return [];
        }

        arsort($wordCounts);
        $topWords = array_slice($wordCounts, 0, 40, true);
        $maxCount = max($topWords);
        $minCount = min($topWords);

        $cloud = [];
        foreach ($topWords as $term => $count) {
            $termText = (string) $term;
            if ($maxCount === $minCount) {
                $weight = 0.65;
                $tier = 3;
            } else {
                $weight = round(($count - $minCount) / ($maxCount - $minCount), 3);
                $tier = (int) min(5, max(1, 1 + floor($weight * 4.99)));
            }

            $cloud[] = [
                'text' => $termText,
                'count' => $count,
                'weight' => $weight,
                'tier' => $tier,
                'tone' => $this->classifyTermTone($termText),
                'share_percent' => $totalQueries > 0
                    ? round(($count / $totalQueries) * 100, 1)
                    : 0.0,
            ];
        }

        return $cloud;
    }

    private function classifyTermTone(string $term): string
    {
        if (in_array($term, self::URGENT_TERMS, true)) {
            return 'urgent';
        }
        if (in_array($term, self::HIGH_TERMS, true)) {
            return 'high';
        }
        if (in_array($term, self::MEDIUM_TERMS, true)) {
            return 'medium';
        }

        return 'general';
    }

    private function formatSessionInteraction(ChatbotSession $session, string $locale): array
    {
        $sortedMessages = $session->messages->sortBy('id')->values();
        $userQueries = [];
        $matchedTopics = [];
        $keywordsSet = [];
        $helpfulCount = 0;
        $notHelpfulCount = 0;
        $formattedMessages = [];
        $lastMessageAt = $session->updated_at ?? $session->created_at;

        foreach ($sortedMessages as $msg) {
            $text = $this->safeReadMessage($msg);
            if ($text === '') {
                continue;
            }

            if ($msg->sender_type === 'user') {
                $userQueries[] = $text;
                foreach ($this->extractTokens($text) as $tok) {
                    $keywordsSet[$tok] = true;
                }
            }

            if ($msg->is_helpful === true) {
                $helpfulCount++;
            } elseif ($msg->is_helpful === false) {
                $notHelpfulCount++;
            }

            $matchedFaqTitle = $msg->matchedFaq?->localizedQuestion($locale);
            $categoryName = $msg->matchedFaq?->category?->localizedName($locale);
            if ($matchedFaqTitle) {
                $matchedTopics[$matchedFaqTitle] = true;
            }

            if ($msg->created_at && (! $lastMessageAt || $msg->created_at->gt($lastMessageAt))) {
                $lastMessageAt = $msg->created_at;
            }

            $formattedMessages[] = [
                'id' => $msg->id,
                'sender_type' => $msg->sender_type,
                'message' => $text,
                'confidence_score' => $msg->confidence_score,
                'suggest_handover' => (bool) $msg->suggest_handover,
                'is_helpful' => $msg->is_helpful,
                'matched_faq_question' => $matchedFaqTitle,
                'category_name' => $categoryName,
                'source' => $msg->metadata['source'] ?? null,
                'steps' => $msg->metadata['steps'] ?? [],
                'created_at' => $msg->created_at?->toIso8601String(),
            ];
        }

        return [
            'id' => $session->id,
            'session_uuid' => $session->session_uuid,
            'status' => $session->status,
            'locale' => $session->locale,
            'spada_page_context' => $session->spada_page_context,
            'spada_course_name' => $session->spada_course_name,
            'last_confidence_score' => $session->last_confidence_score,
            'handed_over_at' => $session->handed_over_at?->toIso8601String(),
            'created_at' => $session->created_at?->toIso8601String(),
            'last_interaction_at' => $lastMessageAt?->toIso8601String(),
            'student' => $session->user ? [
                'id' => $session->user->id,
                'identity_number' => $session->user->identity_number,
                'name' => $session->user->name,
                'role' => $session->user->role,
                'faculty' => $session->user->faculty,
                'study_program' => $session->user->study_program,
            ] : null,
            'escalated_ticket' => $session->escalatedTicket ? [
                'ticket_number' => $session->escalatedTicket->ticket_number,
                'status' => $session->escalatedTicket->status,
                'priority' => $session->escalatedTicket->priority,
                'support_tier' => $session->escalatedTicket->support_tier,
            ] : null,
            'user_queries_count' => count($userQueries),
            'total_messages_count' => count($formattedMessages),
            'helpful_count' => $helpfulCount,
            'not_helpful_count' => $notHelpfulCount,
            'first_query_preview' => $userQueries[0] ?? null,
            'last_query_preview' => ! empty($userQueries) ? end($userQueries) : null,
            'matched_topics' => array_keys($matchedTopics),
            'keywords_detected' => array_keys($keywordsSet),
            'messages' => $formattedMessages,
        ];
    }
}

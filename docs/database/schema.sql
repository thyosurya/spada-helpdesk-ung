-- =====================================================================
-- SPADA UNG Helpdesk & Asisten Virtual - Skema Database Lengkap
-- Dialek: SQLite (default proyek). Untuk MySQL/MariaDB ganti:
--   INTEGER PRIMARY KEY AUTOINCREMENT -> BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY
--   datetime -> TIMESTAMP, varchar -> VARCHAR, tinyint(1) -> BOOLEAN
-- =====================================================================

PRAGMA foreign_keys = ON;

-- ---------------------------------------------------------------------
-- 1. Pengguna & Autentikasi
-- ---------------------------------------------------------------------
CREATE TABLE users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    identity_number VARCHAR(255) NOT NULL UNIQUE,   -- NIM / NIP / ID Petugas
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    role VARCHAR(255) NOT NULL DEFAULT 'mahasiswa', -- mahasiswa|dosen|petugas_l1|admin_l2|pimpinan
    faculty VARCHAR(255),
    study_program VARCHAR(255),
    preferred_locale VARCHAR(5) NOT NULL DEFAULT 'id', -- id|en
    privacy_consent_at DATETIME,
    email_verified_at DATETIME,
    password VARCHAR(255) NOT NULL,
    remember_token VARCHAR(100),
    created_at DATETIME,
    updated_at DATETIME
);
CREATE INDEX users_role_index ON users(role);

CREATE TABLE password_reset_tokens (
    email VARCHAR(255) PRIMARY KEY,
    token VARCHAR(255) NOT NULL,
    created_at DATETIME
);

CREATE TABLE sessions (
    id VARCHAR(255) PRIMARY KEY,
    user_id INTEGER,
    ip_address VARCHAR(45),
    user_agent TEXT,
    payload TEXT NOT NULL,
    last_activity INTEGER NOT NULL
);
CREATE INDEX sessions_user_id_index ON sessions(user_id);
CREATE INDEX sessions_last_activity_index ON sessions(last_activity);

CREATE TABLE personal_access_tokens (               -- Laravel Sanctum
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    tokenable_type VARCHAR(255) NOT NULL,
    tokenable_id INTEGER NOT NULL,
    name TEXT NOT NULL,
    token VARCHAR(64) NOT NULL UNIQUE,
    abilities TEXT,
    last_used_at DATETIME,
    expires_at DATETIME,
    created_at DATETIME,
    updated_at DATETIME
);
CREATE INDEX personal_access_tokens_tokenable_index ON personal_access_tokens(tokenable_type, tokenable_id);
CREATE INDEX personal_access_tokens_expires_at_index ON personal_access_tokens(expires_at);

-- ---------------------------------------------------------------------
-- 2. Infrastruktur Laravel (cache & queue)
-- ---------------------------------------------------------------------
CREATE TABLE cache (
    key VARCHAR(255) PRIMARY KEY,
    value TEXT NOT NULL,
    expiration INTEGER NOT NULL
);
CREATE INDEX cache_expiration_index ON cache(expiration);

CREATE TABLE cache_locks (
    key VARCHAR(255) PRIMARY KEY,
    owner VARCHAR(255) NOT NULL,
    expiration INTEGER NOT NULL
);
CREATE INDEX cache_locks_expiration_index ON cache_locks(expiration);

CREATE TABLE jobs (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    queue VARCHAR(255) NOT NULL,
    payload TEXT NOT NULL,
    attempts INTEGER NOT NULL,
    reserved_at INTEGER,
    available_at INTEGER NOT NULL,
    created_at INTEGER NOT NULL
);
CREATE INDEX jobs_queue_index ON jobs(queue);

CREATE TABLE job_batches (
    id VARCHAR(255) PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    total_jobs INTEGER NOT NULL,
    pending_jobs INTEGER NOT NULL,
    failed_jobs INTEGER NOT NULL,
    failed_job_ids TEXT NOT NULL,
    options TEXT,
    cancelled_at INTEGER,
    created_at INTEGER NOT NULL,
    finished_at INTEGER
);

CREATE TABLE failed_jobs (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    uuid VARCHAR(255) NOT NULL UNIQUE,
    connection TEXT NOT NULL,
    queue TEXT NOT NULL,
    payload TEXT NOT NULL,
    exception TEXT NOT NULL,
    failed_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- ---------------------------------------------------------------------
-- 3. Basis Pengetahuan & Kategori
-- ---------------------------------------------------------------------
CREATE TABLE ticket_categories (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    slug VARCHAR(255) NOT NULL UNIQUE,
    name_id VARCHAR(255) NOT NULL,
    name_en VARCHAR(255) NOT NULL,
    description_id TEXT,
    description_en TEXT,
    default_priority VARCHAR(255) NOT NULL DEFAULT 'medium', -- urgent|high|medium|low
    keywords_id TEXT NOT NULL,                               -- JSON array
    keywords_en TEXT NOT NULL,                               -- JSON array
    sla_first_response_minutes INTEGER NOT NULL DEFAULT 15,
    is_active BOOLEAN NOT NULL DEFAULT 1,
    created_at DATETIME,
    updated_at DATETIME
);

CREATE TABLE faqs (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    ticket_category_id INTEGER,
    slug VARCHAR(255) NOT NULL UNIQUE,
    question_id VARCHAR(255) NOT NULL,
    question_en VARCHAR(255) NOT NULL,
    answer_id TEXT NOT NULL,
    answer_en TEXT NOT NULL,
    steps_id TEXT,                                           -- JSON array
    steps_en TEXT,                                           -- JSON array
    keywords_id TEXT NOT NULL,                               -- JSON array
    keywords_en TEXT NOT NULL,                               -- JSON array
    view_count INTEGER NOT NULL DEFAULT 0,
    helpful_count INTEGER NOT NULL DEFAULT 0,
    not_helpful_count INTEGER NOT NULL DEFAULT 0,
    is_published BOOLEAN NOT NULL DEFAULT 1,
    created_by INTEGER,
    created_at DATETIME,
    updated_at DATETIME,
    FOREIGN KEY (ticket_category_id) REFERENCES ticket_categories(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
);

-- ---------------------------------------------------------------------
-- 4. Asisten Virtual (Chatbot)
-- ---------------------------------------------------------------------
CREATE TABLE chatbot_sessions (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    session_uuid CHAR(36) NOT NULL UNIQUE,
    user_id INTEGER NOT NULL,
    spada_page_context VARCHAR(255),
    spada_course_name VARCHAR(255),
    locale VARCHAR(5) NOT NULL DEFAULT 'id',
    status VARCHAR(255) NOT NULL DEFAULT 'active', -- active|resolved_by_bot|handed_over_to_ticket|closed
    last_confidence_score NUMERIC(5,4),
    escalated_ticket_id INTEGER,
    handed_over_at DATETIME,
    created_at DATETIME,
    updated_at DATETIME,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
CREATE INDEX chatbot_sessions_status_index ON chatbot_sessions(status);
CREATE INDEX chatbot_sessions_escalated_ticket_id_index ON chatbot_sessions(escalated_ticket_id);

CREATE TABLE chatbot_messages (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    chatbot_session_id INTEGER NOT NULL,
    sender_type VARCHAR(255) NOT NULL,             -- user|bot|system
    message_encrypted TEXT NOT NULL,               -- terenkripsi AES-256 (APP_KEY)
    matched_faq_id INTEGER,
    confidence_score NUMERIC(5,4),
    suggest_handover BOOLEAN NOT NULL DEFAULT 0,
    is_helpful BOOLEAN,
    metadata TEXT,                                 -- JSON
    created_at DATETIME,
    updated_at DATETIME,
    FOREIGN KEY (chatbot_session_id) REFERENCES chatbot_sessions(id) ON DELETE CASCADE,
    FOREIGN KEY (matched_faq_id) REFERENCES faqs(id) ON DELETE SET NULL
);

-- ---------------------------------------------------------------------
-- 5. Tiket Laporan
-- ---------------------------------------------------------------------
CREATE TABLE tickets (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    ticket_number VARCHAR(255) NOT NULL UNIQUE,    -- SPD-YYYY-XXXX
    reporter_id INTEGER NOT NULL,
    ticket_category_id INTEGER,
    assigned_to_id INTEGER,
    chatbot_session_id INTEGER,
    subject VARCHAR(255) NOT NULL,
    description_encrypted TEXT NOT NULL,           -- terenkripsi AES-256
    spada_course_context VARCHAR(255),
    priority VARCHAR(255) NOT NULL DEFAULT 'medium', -- urgent|high|medium|low
    priority_reason VARCHAR(255),
    auto_classified BOOLEAN NOT NULL DEFAULT 1,
    classification_confidence NUMERIC(5,4),
    matched_keywords TEXT,                         -- JSON array
    status VARCHAR(255) NOT NULL DEFAULT 'Submitted', -- Submitted|In Review|In Progress|Resolved|Closed
    support_tier VARCHAR(255) NOT NULL DEFAULT 'L1',  -- L1|L2
    escalation_note TEXT,
    first_response_due_at DATETIME,
    first_response_max_due_at DATETIME,
    first_responded_at DATETIME,
    resolved_at DATETIME,
    closed_at DATETIME,
    submitted_outside_work_hours BOOLEAN NOT NULL DEFAULT 0,
    created_at DATETIME,
    updated_at DATETIME,
    FOREIGN KEY (reporter_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (ticket_category_id) REFERENCES ticket_categories(id) ON DELETE SET NULL,
    FOREIGN KEY (assigned_to_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (chatbot_session_id) REFERENCES chatbot_sessions(id) ON DELETE SET NULL
);
CREATE INDEX tickets_priority_index ON tickets(priority);
CREATE INDEX tickets_status_index ON tickets(status);
CREATE INDEX tickets_support_tier_index ON tickets(support_tier);

CREATE TABLE ticket_replies (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    ticket_id INTEGER NOT NULL,
    user_id INTEGER NOT NULL,
    message_encrypted TEXT NOT NULL,
    is_internal_note BOOLEAN NOT NULL DEFAULT 0,
    created_at DATETIME,
    updated_at DATETIME,
    FOREIGN KEY (ticket_id) REFERENCES tickets(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE ticket_status_histories (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    ticket_id INTEGER NOT NULL,
    changed_by_id INTEGER NOT NULL,
    old_status VARCHAR(255),
    new_status VARCHAR(255) NOT NULL,
    support_tier VARCHAR(255) NOT NULL DEFAULT 'L1',
    note TEXT,
    created_at DATETIME,
    updated_at DATETIME,
    FOREIGN KEY (ticket_id) REFERENCES tickets(id) ON DELETE CASCADE,
    FOREIGN KEY (changed_by_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE ticket_notifications (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    ticket_id INTEGER NOT NULL,
    type VARCHAR(255) NOT NULL,                    -- status_changed|ticket_replied|ticket_escalated|ticket_created
    old_status VARCHAR(255),
    new_status VARCHAR(255),
    title_id VARCHAR(255) NOT NULL,
    title_en VARCHAR(255) NOT NULL,
    message_id TEXT NOT NULL,
    message_en TEXT NOT NULL,
    is_read BOOLEAN NOT NULL DEFAULT 0,
    read_at DATETIME,
    created_at DATETIME,
    updated_at DATETIME,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (ticket_id) REFERENCES tickets(id) ON DELETE CASCADE
);
CREATE INDEX ticket_notifications_is_read_index ON ticket_notifications(is_read);

-- ---------------------------------------------------------------------
-- 6. Konfigurasi Sistem
-- ---------------------------------------------------------------------
CREATE TABLE system_settings (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    key VARCHAR(255) NOT NULL UNIQUE,
    value TEXT NOT NULL,
    type VARCHAR(255) NOT NULL DEFAULT 'string',   -- string|integer|float|boolean|json
    description_id VARCHAR(255),
    description_en VARCHAR(255),
    updated_by INTEGER,
    created_at DATETIME,
    updated_at DATETIME,
    FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL
);

-- =====================================================================
-- KUMPULAN QUERY BERGUNA
-- =====================================================================

-- Daftar tiket aktif beserta pelapor & kategori
SELECT t.ticket_number, t.subject, t.priority, t.status, t.support_tier,
       u.name AS pelapor, u.identity_number, c.name_id AS kategori, t.created_at
FROM tickets t
JOIN users u ON u.id = t.reporter_id
LEFT JOIN ticket_categories c ON c.id = t.ticket_category_id
WHERE t.status NOT IN ('Resolved', 'Closed')
ORDER BY CASE t.priority WHEN 'urgent' THEN 1 WHEN 'high' THEN 2 WHEN 'medium' THEN 3 ELSE 4 END,
         t.created_at ASC;

-- Rata-rata waktu respon pertama (menit) & kepatuhan SLA mendesak < 15 menit
SELECT ROUND(AVG((julianday(first_responded_at) - julianday(created_at)) * 1440), 1) AS rata_rata_menit,
       ROUND(100.0 * SUM(CASE WHEN first_responded_at <= first_response_due_at THEN 1 ELSE 0 END) / COUNT(*), 1) AS kepatuhan_persen
FROM tickets
WHERE priority = 'urgent' AND first_responded_at IS NOT NULL;

-- Jumlah tiket per kategori
SELECT COALESCE(c.name_id, 'Tanpa Kategori') AS kategori, COUNT(t.id) AS jumlah
FROM ticket_categories c
LEFT JOIN tickets t ON t.ticket_category_id = c.id
GROUP BY c.id ORDER BY jumlah DESC;

-- Jumlah tiket per status dan prioritas
SELECT status, priority, COUNT(*) AS jumlah FROM tickets GROUP BY status, priority;

-- Riwayat perubahan status satu tiket
SELECT h.created_at, h.old_status, h.new_status, h.support_tier, h.note, u.name AS diubah_oleh
FROM ticket_status_histories h
JOIN users u ON u.id = h.changed_by_id
WHERE h.ticket_id = (SELECT id FROM tickets WHERE ticket_number = 'SPD-2026-0001')
ORDER BY h.created_at;

-- Notifikasi belum dibaca per pengguna
SELECT u.name, COUNT(n.id) AS belum_dibaca
FROM users u LEFT JOIN ticket_notifications n ON n.user_id = u.id AND n.is_read = 0
GROUP BY u.id;

-- Efektivitas FAQ (paling membantu)
SELECT question_id, view_count, helpful_count, not_helpful_count
FROM faqs WHERE is_published = 1 ORDER BY helpful_count DESC, view_count DESC;

-- Performa chatbot: status sesi
SELECT status, COUNT(*) AS jumlah FROM chatbot_sessions GROUP BY status;

-- Tiket hasil handover chatbot
SELECT t.ticket_number, t.subject, s.session_uuid, s.handed_over_at
FROM tickets t JOIN chatbot_sessions s ON s.id = t.chatbot_session_id;

-- Pengaturan sistem saat ini
SELECT key, value, type FROM system_settings ORDER BY key;

-- Pengguna per peran
SELECT role, COUNT(*) AS jumlah FROM users GROUP BY role;

-- CATATAN: kolom *_encrypted (isi tiket, balasan, pesan chatbot) tersimpan
-- terenkripsi, jadi tidak terbaca lewat SQL; gunakan Eloquent/API untuk dekripsi.


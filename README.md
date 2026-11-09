# Sistem Layanan Bantuan Terpadu dan Asisten Cerdas (AI Chatbot & Ticketing Helpdesk) SPADA UNG

Implementasi *Full-Stack* (**Laravel 12 REST API + Next.js App Router**) berdasarkan dokumen **Laporan Hasil Elisitasi Kebutuhan Perangkat Lunak** (*Mata Kuliah Implementasi dan Pengujian Perangkat Lunak / IPPL — Universitas Negeri Gorontalo*).

---

## 1. Ketertelusuran Kebutuhan (*Requirements Traceability*)

### Kebutuhan Fungsional yang Diterima (`KF`)
| Kode | Nama Kebutuhan | Prioritas | Implementasi Utama |
| :--- | :--- | :--- | :--- |
| **KF-01** | Widget Bantuan di dalam Halaman SPADA | Tinggi | `WidgetController`, `SpadaWidgetDrawer.tsx` |
| **KF-03** | Pelacakan Status Laporan & Riwayat Penanganan | Tinggi | `TicketController`, `TicketStatusHistory` |
| **KF-04** | Notifikasi Saat Status Laporan Berubah | Tinggi | `TicketNotificationService`, `NotificationController` |
| **KF-05** | Asisten Penjawab Otomatis (AI Chatbot) untuk Pertanyaan Umum | Tinggi | `ChatbotService`, `ChatbotController`, `FaqController` |
| **KF-06** | Pengalihan Percakapan dari Chatbot ke Petugas Manusia | Tinggi | `ChatbotService::escalateToTicket`, `ChatbotController::handoverToOfficer` |
| **KF-07** | Pengelompokan Otomatis Kategori dan Tingkat Kepentingan Laporan | Sedang | `TicketClassificationService` |

### Kebutuhan Non-Fungsional yang Diterima (`KN`)
| Kode | Nama Kebutuhan | Parameter Target | Implementasi Utama |
| :--- | :--- | :--- | :--- |
| **KN-01** | Kecepatan Tanggap untuk Kendala Mendesak | Respon pertama `< 15 menit` (maks `1 jam`) | `TicketClassificationService`, SLA Deadline Tracker |
| **KN-03** | Kecepatan Balasan Asisten Otomatis | Waktu respon `3–5 detik` (`<= 5000 ms`) | `ChatbotService` (`response_time_ms` telemetry) |
| **KN-04** | Jam Operasional & Ketersediaan Layanan Mandiri 24 Jam | Jam kerja `08.00–16.00 WITA` + Chatbot 24/7 | `OperationalHoursService` |
| **KN-05** | Perlindungan Privasi dan Kerahasiaan Data Pelapor | RBAC 5 Peran + Anonimisasi laporan analitik | `EnsureRolePermissionMiddleware`, `Ticket::anonymizeIdentifier` |
| **KN-06** | Kemudahan Penggunaan & Dukungan Bahasa | Bahasa Indonesia (`id`) & Bahasa Inggris (`en`) | `SetLocaleMiddleware`, Bilingual UI & FAQ |
| **KN-07** | Kemudahan Pemeliharaan dan Pengembangan ke Depan | Arsitektur modular berbasis Service & API | `app/Services/*`, `SystemSetting` |

---

## 2. Matriks Hak Akses Pengguna (RBAC — Tabel 2.23)

| Akun Simulasi Demo | Identifier (NIM/NIP) | Peran Sistem | Hak Akses Utama |
| :--- | :--- | :--- | :--- |
| **Mahasiswa** | `531423001` | `mahasiswa` | Menggunakan AI Chatbot, membuat tiket, melacak tiket milik sendiri |
| **Dosen** | `198504122010121002` | `dosen` | Menggunakan AI Chatbot, membuat tiket (auto-boost prioritas kuis/ujian aktif), melacak tiket sendiri |
| **Admin Helpdesk (L1)** | `L1-SPADA-01` | `petugas_l1` | Melihat seluruh tiket, membalas & mengubah status tiket, eskalasi ke L2, kelola FAQ terbatas, analitik |
| **Tim Teknis (L2)** | `L2-TIK-01` | `admin_l2` | Akses penuh tiket & eskalasi L2, hak penuh FAQ & kategori, konfigurasi SLA/sistem, analitik |
| **Pimpinan Unit** | `PIMPINAN-UPA-01` | `pimpinan` | Akses khusus Dashboard Analitik & Kepatuhan SLA dengan identitas pelapor disamarkan (`KN-05`) |

*(Kata sandi seluruh akun demo: `password123`)*

---

## 3. Cara Menjalankan Proyek

### A. Backend (Laravel 12 API — Port `8000`)
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve --host=127.0.0.1 --port=8000
```

### B. Frontend (Next.js App Router — Port `3000`)
```bash
cd frontend
npm install
npm run dev
```
Buka **`http://localhost:3000`** di peramban.

---

## 4. Pengujian Otomatis (*Black-Box Testing*)
Seluruh spesifikasi `KF` dan `KN` diuji menggunakan *Feature Test* otomatis pada `tests/Feature/SpadaHelpdeskBlackBoxTest.php`:
```bash
php artisan test
```

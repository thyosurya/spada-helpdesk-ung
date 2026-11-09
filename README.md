# Pusat Bantuan & Layanan Terpadu SPADA — Universitas Negeri Gorontalo

Aplikasi web *Full-Stack* (**Laravel 12 REST API + Next.js App Router**) untuk layanan bantuan terpadu, manajemen tiket kendala pembelajaran daring, dan Asisten Virtual 24 jam pada ekosistem **SPADA Universitas Negeri Gorontalo**.

Panduan lengkap alur penggunaan tiap peran dapat dilihat pada dokumen **[PANDUAN_PENGGUNAAN.md](./PANDUAN_PENGGUNAAN.md)**.

---

## 1. Fitur Utama Sistem

- **Autentikasi Berbasis Peran (*Role-Based Access Control*)**: Pemisahan antarmuka kerja secara otomatis untuk **Mahasiswa**, **Dosen Pengampu**, **Admin Helpdesk**, **Tim Teknis & Server**, serta **Pimpinan Unit**.
- **Pusat Panduan Mandiri (FAQ) & Asisten Virtual 24 Jam**: Pencarian solusi mandiri langkah demi langkah dan percakapan interaktif yang dapat diteruskan langsung ke petugas Helpdesk dalam satu klik.
- **Pengelompokan & Prioritas Laporan Otomatis**: Deteksi kategori layanan, tingkat prioritas (*Mendesak / Tinggi / Sedang / Rendah*), dan target waktu tanggap pertama (`< 15 menit` untuk kendala ujian/mendesak) secara *real-time*.
- **Pelacakan Status & Pemberitahuan**: Pemantauan tahapan penanganan tiket (*Diajukan → Ditinjau → Diproses → Selesai → Ditutup*), ruang diskusi terenkripsi dengan petugas, serta notifikasi perubahan status.
- **Dashboard Eksekutif dengan Perlindungan Privasi**: Statistik kinerja layanan, kepatuhan waktu tanggap, dan rekapitulasi laporan dengan penyamaran identitas pelapor otomatis bagi pimpinan unit.
- **Dukungan Dwibahasa**: Tersedia dalam Bahasa Indonesia (`ID`) dan Bahasa Inggris (`EN`).

---

## 2. Daftar Akun Login untuk Uji Coba Tiap Peran

Buka aplikasi pada **`http://localhost:3000`** dan masuk menggunakan salah satu akun berikut (Kata Sandi seluruh akun: **`password123`**):

| Peran Pengguna | Nama Pengguna | NIM / NIP / ID Login | Email Alternatif Login | Kata Sandi |
| :--- | :--- | :--- | :--- | :--- |
| **Mahasiswa** | Said Katili | `531424094` | `said.katili@mahasiswa.ung.ac.id` | `password123` |
| **Mahasiswa** | Nazwa Meutiah Lahabu | `531424095` | `nazwa.lahabu@mahasiswa.ung.ac.id` | `password123` |
| **Mahasiswa** | Nurul Fadhilah Gobel | `531424097` | `nurul.gobel@mahasiswa.ung.ac.id` | `password123` |
| **Mahasiswa** | Moh. Radithyo Surya Martuah | `531424113` | `radithyo.martuah@mahasiswa.ung.ac.id` | `password123` |
| **Mahasiswa** | Muhammad Yusuf DJ Hasiru | `531424114` | `yusuf.hasiru@mahasiswa.ung.ac.id` | `password123` |
| **Dosen Pengampu** | Rahmat Taufik R.L Bau, M.Kom. | `198805122015041001` | `rahmat.bau@ung.ac.id` | `password123` |
| **Admin Helpdesk** | Rizky Pratama | `L1-SPADA-01` | `helpdesk.l1@spada.ung.ac.id` | `password123` |
| **Tim Teknis & Server** | Hendra Wijaya | `L2-SPADA-01` | `admin.l2@spada.ung.ac.id` | `password123` |
| **Pimpinan Unit** | Dr. Pengelola SPADA UNG | `PMP-SPADA-01` | `pimpinan@spada.ung.ac.id` | `password123` |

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
Akses aplikasi melalui peramban di **`http://localhost:3000`**.

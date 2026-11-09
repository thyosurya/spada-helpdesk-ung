# Panduan Penggunaan & Hak Akses Sistem
## Pusat Bantuan & Layanan Terpadu SPADA — Universitas Negeri Gorontalo

Dokumen ini memuat panduan cara menjalankan sistem, daftar akun login untuk setiap peran pengguna (*role*), serta alur pemakaian aplikasi dari sisi pelapor hingga pengelola dan pimpinan unit.

---

## 1. Cara Menjalankan & Mengakses Aplikasi

### A. Menjalankan Server Backend (Laravel API)
Buka terminal pada direktori utama proyek (`d:\kuliah\IPPL\Spada`), lalu jalankan:
```bash
php artisan migrate:fresh --seed
php artisan serve --host=127.0.0.1 --port=8000
```
Server API akan berjalan di **`http://127.0.0.1:8000`**.

### B. Menjalankan Server Frontend (Next.js Web Portal)
Buka terminal kedua pada direktori `d:\kuliah\IPPL\Spada\frontend`, lalu jalankan:
```bash
npm run dev
```
Buka peramban (*browser*) dan akses alamat:
- **URL Aplikasi Web**: **`http://localhost:3000`**

---

## 2. Daftar Akun Login untuk Setiap Peran (*Role*)

Pada halaman **Masuk ke Portal Bantuan (`http://localhost:3000`)**, Anda dapat masuk menggunakan **NIM / NIP / ID Pengguna** atau **Email** berikut. Seluruh akun menggunakan kata sandi standar: **`password123`**.

| Peran Pengguna | Nama Pengguna | NIM / NIP / ID Login | Email Alternatif Login | Kata Sandi |
| :--- | :--- | :--- | :--- | :--- |
| **1. Mahasiswa** | Said Katili | `531424094` | `said.katili@mahasiswa.ung.ac.id` | `password123` |
| **Mahasiswa (2)** | Nazwa Meutiah Lahabu | `531424095` | `nazwa.lahabu@mahasiswa.ung.ac.id` | `password123` |
| **Mahasiswa (3)** | Nurul Fadhilah Gobel | `531424097` | `nurul.gobel@mahasiswa.ung.ac.id` | `password123` |
| **Mahasiswa (4)** | Moh. Radithyo Surya Martuah | `531424113` | `radithyo.martuah@mahasiswa.ung.ac.id` | `password123` |
| **Mahasiswa (5)** | Muhammad Yusuf DJ Hasiru | `531424114` | `yusuf.hasiru@mahasiswa.ung.ac.id` | `password123` |
| **2. Dosen Pengampu** | Rahmat Taufik R.L Bau, M.Kom. | `198805122015041001` | `rahmat.bau@ung.ac.id` | `password123` |
| **3. Admin Helpdesk** | Rizky Pratama | `L1-SPADA-01` | `helpdesk.l1@spada.ung.ac.id` | `password123` |
| **4. Tim Teknis & Server** | Hendra Wijaya | `L2-SPADA-01` | `admin.l2@spada.ung.ac.id` | `password123` |
| **5. Pimpinan Unit** | Dr. Pengelola SPADA UNG | `PMP-SPADA-01` | `pimpinan@spada.ung.ac.id` | `password123` |

---

## 3. Panduan Alur Penggunaan Berdasarkan Peran

### A. Peran Mahasiswa (`531424094`) & Dosen (`198805122015041001`)
Setelah berhasil login, Anda akan masuk ke **Portal Pusat Bantuan SPADA UNG**:
1. **Mencari Panduan Solusi Mandiri (Tab *Pusat Panduan Mandiri / FAQ*)**:
   - Gunakan kolom pencarian atau filter kategori untuk membaca langkah-langkah penyelesaian kendala umum (seperti gagal unggah tugas, nilai belum tampil, lupa kata sandi, atau kendala kuis).
   - Klik salah satu judul panduan untuk membuka rincian langkah penyelesaian.
2. **Menggunakan Asisten Virtual 24 Jam (*Floating Widget* di Pojok Kanan Bawah)**:
   - Klik tombol **"Asisten Bantuan SPADA"** di sudut kanan bawah layar atau tombol **"Tanya Asisten Virtual (24 Jam)"**.
   - Pilih topik cepat atau ketikkan pertanyaan Anda dengan bahasa sehari-hari.
   - Berikan penilaian **"Ya, Membantu"** atau **"Belum Sesuai"** pada jawaban asisten.
   - Apabila kendala belum teratasi, klik tombol **"Hubungi Petugas"** pada jendela chat untuk meneruskan riwayat percakapan Anda menjadi laporan tiket resmi secara otomatis.
3. **Mengajukan Laporan Kendala Baru (Tab *+ Buat Laporan Kendala*)**:
   - Isi **Subjek Kendala** dan **Rincian Kronologi**.
   - Saat Anda mengetik, panel **Ringkasan Penanganan Otomatis** di sebelah kanan akan mendeteksi kategori layanan, tingkat prioritas (*Mendesak / Tinggi / Sedang / Rendah*), serta estimasi waktu tanggap pertama secara *real-time*.
   - Klik **"Kirim Laporan Kendala"**.
4. **Melacak Progres & Berdiskusi dengan Petugas (Tab *Tiket Laporan Saya*)**:
   - Pilih tiket pada daftar di sebelah kiri untuk melihat tahapan penanganan (*Diajukan → Ditinjau → Diproses → Selesai → Ditutup*), catatan riwayat perubahan status, serta membalas pesan petugas.
   - Ikon lonceng di bilah navigasi atas akan menampilkan pemberitahuan setiap kali petugas memperbarui status atau membalas laporan Anda.

---

### B. Peran Admin Helpdesk (`L1-SPADA-01`)
Setelah login menggunakan ID `L1-SPADA-01`, Anda akan diarahkan ke **Konsol Operasional Helpdesk SPADA UNG**:
1. **Menangani Antrean Tiket (Tab *Antrean Tiket*)**:
   - Gunakan filter Status atau Prioritas untuk menyaring laporan yang masuk.
   - Klik salah satu tiket untuk membuka ruang kerja penanganan di sebelah kanan.
   - Anda dapat mengubah status laporan (*Ditinjau*, *Diproses*, *Selesai*, *Ditutup*), menambahkan catatan tindak lanjut, serta mengirim pesan balasan resmi kepada pelapor.
2. **Meneruskan Laporan ke Tim Teknis (*Eskalasi*)**:
   - Apabila kendala berkaitan dengan gangguan server, konfigurasi jaringan, atau basis data LMS yang membutuhkan penanganan tingkat lanjut, isi catatan teknis pada kotak **"Eskalasi ke Tim Teknis & Server"** lalu klik **"Teruskan ke Tim Teknis"**.
3. **Mengelola Artikel Panduan (Tab *Kelola Panduan / FAQ*)**:
   - Admin Helpdesk dapat menambahkan artikel panduan baru beserta langkah-langkah penyelesaiannya untuk memperkaya basis pengetahuan Asisten Virtual.

---

### C. Peran Tim Teknis & Server (`L2-SPADA-01`)
Setelah login menggunakan ID `L2-SPADA-01`, Anda memiliki seluruh akses Konsol Operasional ditambah kewenangan penuh administrator teknis:
1. **Penanganan Tiket Eskalasi**: Menangani dan menyelesaikan laporan teknis yang diteruskan dari Admin Helpdesk.
2. **Hak Penuh Basis Pengetahuan (Tab *Kelola Panduan / FAQ*)**: Menambah sekaligus menghapus artikel panduan (FAQ).
3. **Pengaturan SLA & Sistem (Tab *Pengaturan SLA & Sistem*)**:
   - Mengubah target waktu tanggap pertama kendala mendesak (`urgent_first_response_target_minutes`).
   - Mengatur jam mulai dan selesai operasional pelayanan petugas (`work_hours_start`, `work_hours_end`, `extended_hours_start`, `extended_hours_end`).
   - Mengatur ambang kecocokan Asisten Virtual (`chatbot_confidence_threshold`) dan fitur penyamaran privasi (`privacy_masking_enabled`).

---

### D. Peran Pimpinan Unit (`PMP-SPADA-01`)
Setelah login menggunakan ID `PMP-SPADA-01`, Anda akan langsung masuk ke **Dashboard Kinerja Layanan & Kepatuhan Waktu Tanggap SPADA UNG**:
1. **Ringkasan Kinerja Eksekutif**: Memantau total laporan masuk, persentase kepatuhan waktu tanggap kendala mendesak (`< 15 menit`), total sesi Asisten Virtual, dan jumlah panduan aktif.
2. **Sebaran Kendala Pembelajaran Daring**: Melihat rekapitulasi jumlah laporan berdasarkan kategori kendala untuk bahan evaluasi layanan akademik.
3. **Log Laporan Terbaru dengan Perlindungan Privasi**: Memantau daftar laporan terbaru di mana **Nama Pelapor**, **NIM/NIP**, dan **Rincian Isi Aduan** telah disamarkan secara otomatis guna menjaga kerahasiaan data pribadi civitas akademika.

---

## 4. Berpindah Akun (*Sign Out*)
Untuk menguji peran lainnya, klik tombol **"Keluar"** (*Sign Out*) di pojok kanan atas bilah navigasi, lalu masuk kembali menggunakan ID peran berikutnya dari tabel pada **Bagian 2**.


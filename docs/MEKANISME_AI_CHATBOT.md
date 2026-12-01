# Mekanisme Asisten Virtual Cerdas (AI Chatbot) SPADA UNG
## Arsitektur Hybrid RAG (*Retrieval-Augmented Generation*) & *Grounding* Basis Pengetahuan

Dokumen ini menjelaskan secara teknis dan konseptual bagaimana **Asisten Virtual Cerdas SPADA Universitas Negeri Gorontalo** memproses, memahami, dan menjawab setiap pesan atau pertanyaan yang diajukan oleh mahasiswa maupun dosen.

---

## 1. Filosofi Desain: Mengapa *Hybrid RAG*?

Dalam lingkungan akademik perguruan tinggi, jawaban sistem bantuan tidak boleh mengandung halusinasi (*AI hallucination*) atau memberikan instruksi keliru terkait prosedur perkuliahan, batas unggah tugas, dan ujian daring. 

Oleh karena itu, sistem ini menerapkan arsitektur **Hybrid RAG (*Retrieval-Augmented Generation*) + Guardrails Lokal**:
1. **Basis Data Pengetahuan (*Single Source of Truth*)**: Kebenaran informasi mutlak bersumber dari tabel database `faqs` dan `ticket_categories` yang dikelola resmi oleh UPA TIK UNG.
2. **Kecerdasan Bahasa Alami (*Natural Language Processing*)**: Model LLM (**Google Gemini AI / Groq**) hanya digunakan untuk menyusun kalimat percakapan yang luwes, ramah, dan kontekstual, **bukan** untuk mengarang fakta teknis di luar panduan resmi.
3. **Kerahasiaan Data (*Privacy by Design*)**: Seluruh pesan mahasiswa disimpan dalam bentuk terenkripsi **AES-256** pada basis data ([`KN-05`](file:///d:/kuliah/IPPL/Spada/database/migrations/2026_11_08_110003_create_chatbot_tables.php)).

---

## 2. Diagram Alur Keputusan (*Decision Flowchart*)

```mermaid
flowchart TD
    A["Mahasiswa Mengirim Pertanyaan<br/>(Widget Bantuan KF-01)"] --> B["Simpan Pesan Terenkripsi<br/>AES-256 (KN-05)"]
    B --> C{"Deteksi Intent Handover?<br/>('hubungi petugas', 'operator', dsb)"}
    
    C -- "Ya" --> D["Aktifkan Tombol Alih Petugas<br/>(KF-06) Tanpa Memaksa AI Menjawab"]
    C -- "Tidak" --> E["Pencocokan Kata Kunci & Token<br/>ke Database FAQ (matchBestFaq)"]
    
    E --> F{"Evaluasi Skor Keyakinan<br/>Confidence >= 0.55?"}
    
    F -- "Tinggi (>= 0.55)" --> G["Ambil Fakta FAQ & Langkah Solusi<br/>dari Database Lokal"]
    G --> H["RAG Grounding ke Gemini AI<br/>(Rangkai jawaban luwes & ramah)"]
    H --> I["Tampilkan Solusi Terverifikasi<br/>+ Tombol Umpan Balik Akurasi (KN-03)"]
    
    F -- "Rendah (< 0.55)" --> J["answerOpenQuestionWithAi<br/>(Suntikkan Ringkasan Seluruh FAQ)"]
    J --> K{"Klasifikasi Pertanyaan"}
    K -- "Sapaan (Hai / Halo)" --> L["Balas Ramah & Rekomendasikan<br/>Topik Kendala yang Bisa Dibantu"]
    K -- "Kendala Kompleks / Di Luar FAQ" --> M["Berikan Panduan Awal yang Aman<br/>+ Rekomendasikan Tombol 'Hubungi Petugas'"]
```

---

## 3. Tahapan Mekanisme Pemrosesan (5 Langkah Utama)

Pemrosesan pesan ditangani oleh [`ChatbotService.php`](file:///d:/kuliah/IPPL/Spada/app/Services/ChatbotService.php) melalui *endpoint* [`ChatbotController.php`](file:///d:/kuliah/IPPL/Spada/app/Http/Controllers/Api/ChatbotController.php).

### Langkah 1: Penerimaan & Enkripsi Pesan ([`KN-05`](file:///d:/kuliah/IPPL/Spada/app/Services/ChatbotService.php#L41-L50))
* Mahasiswa mengirim pertanyaan via *floating widget* di pojok bawah layar.
* Sistem mencatat pesan ke tabel `chatbot_messages`.
* Kolom `message_encrypted` dienkripsi seketika menggunakan kunci enkripsi aplikasi (**AES-256-CBC**) sehingga transkrip tidak terbaca dalam bentuk teks mentah pada database.

### Langkah 2: Deteksi Keinginan Alih ke Petugas (*Handover Intent*)
* Sebelum menjalankan mesin pencocokan, teks dipindai terhadap frasa keinginan berbicara langsung dengan manusia, seperti:
  `hubungi petugas`, `bicara dengan petugas`, `operator`, `customer service`, `admin manusia`, `live agent`.
* Jika terdeteksi, AI tidak memaksakan diri menjawab, melainkan langsung menyajikan opsi konfirmasi pengalihan tiket ke Petugas Helpdesk L1 (**KF-06**).

### Langkah 3: Pencocokan Basis Pengetahuan Lokal (*Scoring Algorithm*)
Fungsi [`matchBestFaq()`](file:///d:/kuliah/IPPL/Spada/app/Services/ChatbotService.php#L245-L303) menghitung skor relevansi terhadap seluruh artikel FAQ di database:
1. **Frasa Kunci Khusus (`keywords_id`)**:
   * Frasa multi-kata cocok (misal: *"gagal upload tugas"*) $\rightarrow$ bobot **`+0.38`**.
   * Kata tunggal cocok $\rightarrow$ bobot **`+0.24`**.
2. **Pencocokan Token Judul Pertanyaan**:
   * Setiap token kata dalam pertanyaan mahasiswa yang cocok dengan judul FAQ $\rightarrow$ bobot **`+0.10`**.
3. **Formula Skor Keyakinan (*Confidence Score*)**:
   $$\text{Confidence} = \min(0.97, \, 0.35 + \text{RawScore})$$
4. **Evaluasi Ambang Batas (*Threshold*)**:
   Nilai dibandingkan dengan parameter ambang batas: **`0.55`** (`chatbot_confidence_threshold` di tabel `system_settings`).

### Langkah 4: Percabangan Respon

#### A. Cabang Skor Tinggi ($\ge 0.55$): *Verified FAQ Grounding*
Digunakan jika pertanyaan memiliki padanan solusi pasti pada database (misal: gagal unggah tugas, nilai kuis belum tampil, lupa kata sandi):
1. Mengambil data resmi `answer_id` dan `steps_id` dari artikel FAQ terpilih.
2. Mengirimkan *prompt* ketat (*grounded prompt*) ke model AI (**Google Gemini AI**):
   ```text
   Anda adalah Asisten Virtual Resmi Helpdesk SPADA Universitas Negeri Gorontalo. 
   Jawab pertanyaan pengguna dengan ramah, ringkas (2-3 kalimat), dan jelas 
   HANYA berdasarkan fakta panduan terverifikasi di bawah ini. Jangan mengarang informasi di luar panduan.
   
   Pertanyaan Pengguna: {userQuestion}
   Fakta Panduan: {verifiedAnswer}
   Langkah Penyelesaian: {stepsText}
   ```
3. Mahasiswa mendapatkan jawaban yang luwes beserta tahapan penyelesaian mandiri berurutan.
4. Tersedia tombol evaluasi akurasi jawaban: **"Ya, Membantu"** atau **"Belum Sesuai"** (**KN-03**).

#### B. Cabang Skor Rendah ($< 0.55$): *Open-Ended Q&A*
Digunakan jika mahasiswa hanya menyapa (*"hai"*, *"tes"*) atau menanyakan hal umum di luar 7 topik FAQ utama (*"kenapa website lambat hari ini"*):
1. Sistem menjalankan fungsi [`answerOpenQuestionWithAi()`](file:///d:/kuliah/IPPL/Spada/app/Services/ChatbotService.php#L329-L356).
2. Sistem menyuntikkan ringkasan seluruh katalog FAQ aktif (`$faqDigest`) ke Gemini sebagai batas pengetahuan konteks SPADA UNG.
3. Respon Gemini:
   * **Jika Sapaan**: Menyapa balik dengan ramah dan memaparkan topik-topik layanan yang siap dibantu.
   * **Jika Kendala Teknis Umum**: Memberikan solusi awal yang aman (seperti periksa koneksi atau bersihkan *cache* peramban), lalu otomatis mengaktifkan status `suggest_handover = true` sehingga tombol **"Hubungi Petugas"** muncul.

#### C. Mekanisme *Offline Fallback* (Tanpa Koneksi Internet / API Limit)
Jika koneksi API eksternal gagal atau terjadi *timeout* ($> 8$ detik), sistem secara mulus (*graceful fallback*) langsung menyajikan teks asli dari database `faqs` tanpa ketergantungan pada server pihak ketiga.

### Langkah 5: Eskalasi Otomatis ke Petugas Manusia ([`KF-06`](file:///d:/kuliah/IPPL/Spada/app/Services/ChatbotService.php#L141-L210))
Jika solusi mandiri belum menyelesaikan kendala dan mahasiswa menekan tombol **"Hubungi Petugas"**:
1. Seluruh transkrip percakapan dirangkum secara otomatis.
2. Modul [`TicketClassificationService.php`](file:///d:/kuliah/IPPL/Spada/app/Services/TicketClassificationService.php) (**KF-07**) mengklasifikasikan kategori kendala dan prioritas tiket.
3. Apabila terdeteksi kata kunci kuis atau ujian daring yang sedang berlangsung $\rightarrow$ tiket langsung ditetapkan berstatus **`URGENT`** dengan target waktu tanggap pertama **$< 15$ menit** (**KN-01**).
4. Tiket resmi (format `SPD-YYYY-XXXX`) langsung muncul di antrean *Admin Helpdesk L1*, dan mahasiswa menerima pemberitahuan otomatis (**KF-04**).

---

## 4. Parameter Konfigurasi pada Basis Data

Pengaturan operasional asisten virtual dapat diubah sewaktu-waktu oleh **Admin L2** melalui tabel `system_settings`:

| Kunci Pengaturan | Nilai Bawaan | Deskripsi | Ketertelusuran |
| :--- | :--- | :--- | :--- |
| `chatbot_confidence_threshold` | `0.55` | Ambang batas skor keyakinan sebelum menyarankan alih ke petugas | KF-05, KF-06, KN-03 |
| `urgent_first_response_target_minutes` | `15` | Target waktu respon pertama kendala mendesak/ujian (menit) | KN-01 |
| `urgent_first_response_max_minutes` | `60` | Batas maksimal toleransi respon pertama kendala mendesak (menit) | KN-01 |
| `work_hours_start` / `work_hours_end` | `08:00` / `16:00` | Jam pelayanan aktif petugas Helpdesk WITA | KN-04 |
| `privacy_masking_enabled` | `true` | Penyamaran identitas pelapor pada log & dashboard pimpinan | KN-05 |

---

## 5. Ringkasan Ketertelusuran Kebutuhan (*Traceability Matrix*)

- **KF-01**: Asisten virtual terintegrasi langsung di dalam halaman SPADA via *Floating Widget Drawer*.
- **KF-05**: Penjawab otomatis berbasis FAQ untuk pertanyaan umum seputar SPADA UNG.
- **KF-06**: Pengalihan percakapan ke petugas manusia jika solusi mandiri belum mengatasi kendala.
- **KF-07**: Klasifikasi otomatis kategori kendala dan tingkat urgensi saat eskalasi ke tiket.
- **KN-01**: Penjaminan target tanggap pertama $< 15$ menit untuk kendala ujian/kuis aktif.
- **KN-03**: Kecepatan balasan asisten otomatis rata-rata $\le 3 - 5$ detik dengan akurasi terverifikasi.
- **KN-04**: Layanan mandiri asisten virtual beroperasi penuh 24 jam nonstop (termasuk di luar jam kerja kampus).
- **KN-05**: Seluruh pesan terenkripsi AES-256 demi kerahasiaan data pribadi civitas akademika.
- **KN-06**: Mendukung antarmuka dan konten dwibahasa (Bahasa Indonesia & Bahasa Inggris).


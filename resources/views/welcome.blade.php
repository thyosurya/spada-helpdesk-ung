<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPADA UNG — Sistem Layanan Bantuan Terpadu & AI Chatbot Helpdesk</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .custom-scroll::-webkit-scrollbar { width: 6px; height: 6px; }
        .custom-scroll::-webkit-scrollbar-track { background: #f1f5f9; }
        .custom-scroll::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }
        .custom-scroll::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen flex flex-col">

    <!-- TOP BAR: SIMULASI PERAN RBAC (TABEL 2.23), DWIBAHASA (KN-06) & STATUS OPERASIONAL 24 JAM (KN-04) -->
    <div class="bg-slate-900 text-white text-xs border-b border-slate-700 sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 py-2.5 flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                <span class="px-2 py-0.5 rounded bg-amber-500/20 text-amber-300 border border-amber-400/30 font-semibold">
                    Panel Uji IPPL (Tabel 2.23 RBAC)
                </span>
                <label for="demoAccountSelect" class="text-slate-300 font-medium" id="lblSwitchRole">Ganti Peran / Akun:</label>
                <select id="demoAccountSelect" onchange="switchDemoAccount(this.value)"
                    class="bg-slate-800 border border-slate-600 text-white rounded px-2.5 py-1 text-xs focus:outline-none focus:border-amber-400">
                </select>
                <span id="activeRoleBadge" class="px-2 py-0.5 rounded bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 font-semibold uppercase">
                    mahasiswa
                </span>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <!-- Status Jam Operasional KN-04 -->
                <div class="flex items-center gap-1.5 bg-slate-800 px-2.5 py-1 rounded border border-slate-700">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span id="operationalBadgeText" class="text-slate-200 font-medium">Layanan 24 Jam (KN-04)</span>
                </div>

                <!-- Dwibahasa KN-06 (Indonesia / English) -->
                <div class="flex items-center bg-slate-800 rounded p-0.5 border border-slate-700" title="KN-06: Antarmuka Dwibahasa (Indonesia & Inggris)">
                    <button id="btnLangId" onclick="setLanguage('id')" class="px-2.5 py-1 rounded text-xs font-semibold bg-amber-500 text-slate-950 transition">
                        ID
                    </button>
                    <button id="btnLangEn" onclick="setLanguage('en')" class="px-2.5 py-1 rounded text-xs font-semibold text-slate-300 hover:text-white transition">
                        EN
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- HEADER UTAMA SPADA UNG -->
    <header class="bg-white border-b border-slate-200 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 py-3.5 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-red-700 via-red-600 to-amber-500 flex items-center justify-center text-white font-extrabold text-lg shadow">
                    UNG
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <h1 class="text-lg font-extrabold tracking-tight text-slate-900">SPADA UNG</h1>
                        <span class="text-xs px-2 py-0.5 rounded-full bg-red-50 text-red-700 font-semibold border border-red-200">
                            Moodle LMS + Helpdesk Terpadu
                        </span>
                    </div>
                    <p id="headerSubtitle" class="text-xs text-slate-500">
                        Sistem Pembelajaran Daring Universitas Negeri Gorontalo — Asisten Cerdas AI & Ticketing Helpdesk
                    </p>
                </div>
            </div>

            <!-- Info Pengguna Aktif & Notifikasi KF-04 -->
            <div class="flex items-center gap-3">
                <button onclick="openWidgetAndTab('notifications')" class="relative p-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 transition" title="KF-04: Notifikasi Perubahan Status">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    <span id="headerNotifBadge" class="hidden absolute -top-1 -right-1 px-1.5 py-0.2 bg-red-600 text-white text-[10px] font-bold rounded-full">0</span>
                </button>

                <div class="text-right">
                    <div id="activeUserName" class="text-sm font-bold text-slate-800">Said Katili</div>
                    <div id="activeUserIdentity" class="text-xs text-slate-500">NIM: 531424094 • Sistem Informasi</div>
                </div>
            </div>
        </div>

        <!-- Navigasi Mode Tampilan -->
        <div class="bg-slate-50 border-t border-slate-200">
            <div class="max-w-7xl mx-auto px-4 flex flex-wrap gap-1 py-1.5">
                <button onclick="switchMainView('spada')" id="navViewSpada"
                    class="px-3.5 py-2 rounded-lg text-xs font-semibold bg-red-700 text-white shadow-sm transition">
                    1. Halaman Kuliah SPADA & Widget (KF-01)
                </button>
                <button onclick="switchMainView('tickets')" id="navViewTickets"
                    class="px-3.5 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-200 transition">
                    2. Pelacakan Status Tiket & Buat Laporan (KF-03, KF-04, KF-07)
                </button>
                <button onclick="switchMainView('officer')" id="navViewOfficer"
                    class="px-3.5 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-200 transition">
                    3. Meja Kerja Petugas L1 / Admin L2 (Respon & Eskalasi)
                </button>
                <button onclick="switchMainView('analytics')" id="navViewAnalytics"
                    class="px-3.5 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-200 transition">
                    4. Dashboard Analitik Anonim & Matriks RBAC (KN-05 & Tabel 2.23)
                </button>
                <button onclick="switchMainView('faqconfig')" id="navViewFaqConfig"
                    class="px-3.5 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-200 transition">
                    5. Basis Pengetahuan FAQ & Konfigurasi SLA (KF-05 & KN-01)
                </button>
            </div>
        </div>
    </header>

    <!-- BANNER STATUS OPERASIONAL & INFO KEandalan (KN-01 & KN-04) -->
    <div class="bg-gradient-to-r from-amber-50 via-white to-emerald-50 border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 py-2 flex flex-wrap items-center justify-between gap-2 text-xs">
            <div class="flex items-center gap-2 text-slate-700">
                <span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 font-semibold">KN-04 & KN-01</span>
                <span id="operationalBannerMessage">Memuat status jam operasional layanan bantuan SPADA UNG...</span>
            </div>
            <div class="text-slate-500 font-medium" id="witaClockDisplay">WITA: --:--</div>
        </div>
    </div>

    <!-- MAIN CONTENT CONTAINER -->
    <main class="max-w-7xl w-full mx-auto px-4 py-6 flex-1 space-y-6">

        <!-- VIEW 1: SIMULASI HALAMAN KULIAH SPADA UNG (KF-01) -->
        <section id="viewSpada" class="space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Kolom Kiri: Konten Mata Kuliah Moodle SPADA -->
                <div class="lg:col-span-2 space-y-4">
                    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                        <div class="flex flex-wrap items-center justify-between gap-2 pb-4 border-b border-slate-100">
                            <div>
                                <span class="text-xs font-semibold text-red-700 uppercase tracking-wider">Fakultas Teknik • Prodi Sistem Informasi</span>
                                <h2 class="text-xl font-bold text-slate-900 mt-0.5" id="courseTitleDisplay">
                                    Implementasi dan Pengujian Perangkat Lunak (IPPL)
                                </h2>
                                <p class="text-xs text-slate-500 mt-0.5">Dosen Pengampu: Rahmat Taufik R.L Bau, M.Kom.</p>
                            </div>
                            <select id="spadaCourseSelector" onchange="updateSpadaContext()"
                                class="text-xs border border-slate-300 rounded-lg px-3 py-2 bg-slate-50 font-medium text-slate-700">
                                <option value="/mod/assign/view.php?id=441|Implementasi dan Pengujian Perangkat Lunak (IPPL)">
                                    Halaman: Pengumpulan Tugas IPPL (/mod/assign/view.php?id=441)
                                </option>
                                <option value="/mod/quiz/view.php?id=882|Ujian Tengah Semester (UTS) - IPPL">
                                    Halaman: Kuis / UTS Daring IPPL (/mod/quiz/view.php?id=882)
                                </option>
                                <option value="/grade/report/user/index.php?id=102|Buku Nilai (Gradebook) - Rekayasa Perangkat Lunak">
                                    Halaman: Buku Nilai / Gradebook (/grade/report/user/index.php?id=102)
                                </option>
                            </select>
                        </div>

                        <!-- Aktivitas Perkuliahan yang Sering Mengalami Kendala (Tabel 2.6 Q6) -->
                        <div class="mt-4 space-y-3">
                            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider" id="lblCourseActivities">
                                Simulasi Aktivitas SPADA & Pintasan Uji Kendala Mahasiswa (Tabel 2.6 Q6):
                            </p>

                            <!-- Card 1: Unggah Tugas (42.9%) -->
                            <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/70 flex flex-wrap items-center justify-between gap-3">
                                <div class="space-y-1">
                                    <div class="flex items-center gap-2">
                                        <span class="px-2 py-0.5 rounded text-[11px] font-bold bg-amber-100 text-amber-800">Assignment</span>
                                        <h3 class="text-sm font-bold text-slate-800">Tugas Laporan Elisitasi & Pengujian Black-Box</h3>
                                    </div>
                                    <p class="text-xs text-slate-600">Batas ukuran unggah: 10 MB • Format: .pdf, .docx • Tenggat: Hari ini 23:59 WITA</p>
                                </div>
                                <div class="flex items-center gap-2">
                                    <button onclick="quickAskBot('Bagaimana cara mengatasi gagal upload tugas karena ukuran file terlalu besar?')"
                                        class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-white border border-slate-300 hover:bg-slate-100 text-slate-700 transition">
                                        Tanya Bot: Gagal Upload Tugas
                                    </button>
                                </div>
                            </div>

                            <!-- Card 2: Kuis / Ujian Daring (28.6% - Mendesak KN-01) -->
                            <div class="p-4 rounded-xl border border-red-200 bg-red-50/40 flex flex-wrap items-center justify-between gap-3">
                                <div class="space-y-1">
                                    <div class="flex items-center gap-2">
                                        <span class="px-2 py-0.5 rounded text-[11px] font-bold bg-red-100 text-red-800">Quiz / UTS Daring</span>
                                        <h3 class="text-sm font-bold text-slate-800">Kuis Evaluasi Black-Box & Equivalence Partitioning</h3>
                                    </div>
                                    <p class="text-xs text-slate-600">Durasi: 60 Menit • 1 Attempt • Status: Sedang Berlangsung</p>
                                </div>
                                <div class="flex items-center gap-2">
                                    <button onclick="quickSimulateUrgentTicket()"
                                        class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-red-600 hover:bg-red-700 text-white shadow-sm transition">
                                        Simulasi Kendala Ujian Mendesak (KF-07 & KN-01)
                                    </button>
                                </div>
                            </div>

                            <!-- Card 3: Nilai & Feedback Dosen Tidak Tampil (42.9%) -->
                            <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/70 flex flex-wrap items-center justify-between gap-3">
                                <div class="space-y-1">
                                    <div class="flex items-center gap-2">
                                        <span class="px-2 py-0.5 rounded text-[11px] font-bold bg-blue-100 text-blue-800">Gradebook</span>
                                        <h3 class="text-sm font-bold text-slate-800">Rekap Nilai Tugas & Umpan Balik Dosen</h3>
                                    </div>
                                    <p class="text-xs text-slate-600">Status Pengumpulan: Graded • Nilai Tampil: [Disembunyikan / Belum Sinkron]</p>
                                </div>
                                <div class="flex items-center gap-2">
                                    <button onclick="quickAskBot('Mengapa nilai tugas atau feedback dosen belum tampil di SPADA?')"
                                        class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-white border border-slate-300 hover:bg-slate-100 text-slate-700 transition">
                                        Tanya Bot: Nilai Tidak Tampil
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Ringkasan Keterlacakan Kebutuhan (Tabel 2.24 & Tabel 2.27) -->
                    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                        <h3 class="text-sm font-bold text-slate-900 mb-3">
                            Keterlacakan Kebutuhan yang Diterima pada Prototipe Ini (Tabel 2.24, 2.26, 2.27, 2.29, 2.30)
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-xs">
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 space-y-1.5">
                                <div class="font-bold text-slate-800">Kebutuhan Fungsional Diterima (6/10):</div>
                                <ul class="space-y-1 text-slate-600">
                                    <li>• <b>KF-01 (Tinggi):</b> Widget bantuan terintegrasi di halaman SPADA (85,7%)</li>
                                    <li>• <b>KF-03 (Tahap 1):</b> Pelacakan status laporan & riwayat transparan (71,4%)</li>
                                    <li>• <b>KF-04 (Tinggi):</b> Notifikasi otomatis saat status laporan berubah (85,7%)</li>
                                    <li>• <b>KF-07 (Tinggi):</b> Klasifikasi kategori & prioritas otomatis (71,4%)</li>
                                    <li>• <b>KF-05 (Tahap 2):</b> AI Chatbot penjawab pertanyaan umum / FAQ (85,0%)</li>
                                    <li>• <b>KF-06 (Tahap 2):</b> Tombol alih (handover) ke petugas manusia (80,0%)</li>
                                </ul>
                            </div>
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 space-y-1.5">
                                <div class="font-bold text-slate-800">Kebutuhan Non-Fungsional ISO 25010 Diterima (6/8):</div>
                                <ul class="space-y-1 text-slate-600">
                                    <li>• <b>KN-01 (Tinggi):</b> Respon pertama kendala mendesak &lt; 15 menit (maks 1 jam)</li>
                                    <li>• <b>KN-03 (Sedang):</b> Jawaban chatbot akurat dari basis FAQ terverifikasi</li>
                                    <li>• <b>KN-04 (Tinggi):</b> Layanan mandiri tersedia 24 jam di luar jam kerja (85%)</li>
                                    <li>• <b>KN-05 (Tinggi):</b> Enkripsi transkrip & penyamaran NIM/Nama di analitik (75%)</li>
                                    <li>• <b>KN-06 (Tinggi):</b> Antarmuka dwibahasa Indonesia & Inggris (70%)</li>
                                    <li>• <b>KN-07 (Tinggi):</b> Antarmuka sederhana & responsif di HP/Laptop</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan: Panel Cepat Widget Bantuan Tersemat (KF-01) -->
                <div class="space-y-4">
                    <div class="bg-white rounded-2xl border border-red-200 shadow-sm overflow-hidden">
                        <div class="bg-gradient-to-r from-red-700 to-red-600 text-white p-4">
                            <div class="flex items-center justify-between">
                                <span class="text-[11px] font-bold uppercase tracking-wider px-2 py-0.5 rounded bg-white/20">
                                    KF-01 Widget Tersemat
                                </span>
                                <span class="text-[11px] text-red-100" id="widgetContextTag">/mod/assign/view.php</span>
                            </div>
                            <h3 class="text-base font-bold mt-2" id="widgetCardTitle">Pusat Bantuan & Asisten AI SPADA</h3>
                            <p class="text-xs text-red-100 mt-0.5" id="widgetCardSubtitle">
                                Sesi otomatis mengenali identitas login Anda tanpa keluar dari halaman kuliah.
                            </p>
                        </div>

                        <div class="p-4 space-y-3">
                            <div class="grid grid-cols-2 gap-2 text-center">
                                <button onclick="openWidgetAndTab('chat')"
                                    class="p-3 rounded-xl bg-red-50 hover:bg-red-100 border border-red-200 text-red-800 font-semibold text-xs transition">
                                    💬 Tanya AI Chatbot (KF-05)
                                </button>
                                <button onclick="openWidgetAndTab('create')"
                                    class="p-3 rounded-xl bg-amber-50 hover:bg-amber-100 border border-amber-200 text-amber-900 font-semibold text-xs transition">
                                    🎫 Buat Tiket Baru (KF-07)
                                </button>
                            </div>

                            <div>
                                <div class="flex items-center justify-between text-xs font-bold text-slate-700 mb-2">
                                    <span id="lblMyRecentTickets">Tiket Laporan Saya (KF-03)</span>
                                    <button onclick="switchMainView('tickets')" class="text-red-700 hover:underline">Lihat Semua</button>
                                </div>
                                <div id="widgetRecentTicketsList" class="space-y-2 text-xs">
                                    <div class="text-slate-400 italic">Memuat tiket...</div>
                                </div>
                            </div>

                            <div class="pt-2 border-t border-slate-100">
                                <div class="text-xs font-bold text-slate-700 mb-2" id="lblQuickFaqTitle">Pertanyaan Populer (FAQ Q6):</div>
                                <div id="widgetPopularFaqsList" class="space-y-1.5 text-xs"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- VIEW 2: PELACAKAN STATUS TIKET & PEMBUATAN LAPORAN (KF-03, KF-04, KF-07, KN-01) -->
        <section id="viewTickets" class="hidden space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <!-- Form Buat Tiket + Preview Klasifikasi Otomatis KF-07 (5 Kolom) -->
                <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200 p-5 shadow-sm space-y-4">
                    <div class="border-b border-slate-100 pb-3">
                        <span class="text-[11px] font-bold px-2 py-0.5 rounded bg-amber-100 text-amber-800">IPO KF-07 & KN-01</span>
                        <h2 class="text-base font-bold text-slate-900 mt-1">Buat Laporan Kendala Baru</h2>
                        <p class="text-xs text-slate-500">
                            Sistem mengelompokkan kategori dan prioritas secara otomatis dari teks keluhan Anda.
                        </p>
                    </div>

                    <div class="space-y-3 text-xs">
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Judul / Subjek Kendala *</label>
                            <input type="text" id="mainTicketSubject" oninput="debouncedPreviewClassification()"
                                placeholder="Contoh: Halaman kuis UTS terkunci saat ujian sedang berlangsung"
                                class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:border-red-600">
                        </div>

                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Kategori (Opsional — Otomatis oleh KF-07 bila dikosongkan)</label>
                            <select id="mainTicketCategory" onchange="debouncedPreviewClassification()"
                                class="w-full border border-slate-300 rounded-lg px-3 py-2 bg-white">
                                <option value="">-- Deteksi Kategori Otomatis (KF-07) --</option>
                            </select>
                        </div>

                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Deskripsi Lengkap Kendala *</label>
                            <textarea id="mainTicketDescription" rows="4" oninput="debouncedPreviewClassification()"
                                placeholder="Jelaskan kronologi kendala yang dialami pada mata kuliah terkait..."
                                class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:border-red-600"></textarea>
                        </div>

                        <!-- Hasil Live Preview IPO KF-07 -->
                        <div id="classificationPreviewBox" class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 space-y-1.5">
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-slate-700">Hasil Deteksi Otomatis (KF-07):</span>
                                <button type="button" onclick="triggerClassificationPreview()" class="text-red-700 font-semibold hover:underline">
                                    Cek Sekarang
                                </button>
                            </div>
                            <div id="classificationPreviewContent" class="text-slate-500">
                                Ketik judul dan deskripsi keluhan untuk melihat hasil klasifikasi kategori, prioritas, dan target SLA respon pertama (KN-01).
                            </div>
                        </div>

                        <button type="button" onclick="submitNewTicket('main')"
                            class="w-full py-2.5 px-4 rounded-xl bg-red-700 hover:bg-red-800 text-white font-bold shadow-sm transition">
                            Kirim Laporan Tiket (KF-07)
                        </button>
                    </div>
                </div>

                <!-- Daftar Tiket & Detail Pelacakan Status KF-03 (7 Kolom) -->
                <div class="lg:col-span-7 space-y-4">
                    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                        <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-slate-100">
                            <div>
                                <span class="text-[11px] font-bold px-2 py-0.5 rounded bg-blue-100 text-blue-800">IPO KF-03 & KF-04</span>
                                <h2 class="text-base font-bold text-slate-900 mt-1">Daftar & Pelacakan Status Laporan</h2>
                            </div>
                            <button onclick="loadTickets()" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-xs font-semibold">
                                ↻ Muat Ulang
                            </button>
                        </div>

                        <div id="mainTicketsList" class="mt-3 space-y-2.5 max-h-72 overflow-y-auto custom-scroll"></div>
                    </div>

                    <!-- Panel Detail Tiket & Riwayat Penanganan (KF-03) -->
                    <div id="ticketDetailContainer" class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm hidden"></div>
                </div>
            </div>
        </section>

        <!-- VIEW 3: MEJA KERJA PETUGAS HELPDESK L1 & ADMIN L2 (TABEL 2.13 & TABEL 2.23) -->
        <section id="viewOfficer" class="hidden space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-3 pb-3 border-b border-slate-100">
                    <div>
                        <span class="text-[11px] font-bold px-2 py-0.5 rounded bg-purple-100 text-purple-800">
                            Meja Kerja Petugas L1 & Admin Server L2 (Tabel 2.13 & 2.23)
                        </span>
                        <h2 class="text-base font-bold text-slate-900 mt-1">
                            Manajemen Tiket Masuk, Pembaruan Status (KF-03), Notifikasi (KF-04) & Eskalasi L2
                        </h2>
                    </div>
                    <div class="flex flex-wrap items-center gap-2 text-xs">
                        <select id="officerFilterStatus" onchange="loadOfficerTickets()" class="border border-slate-300 rounded-lg px-2.5 py-1.5">
                            <option value="">Semua Status</option>
                            <option value="Submitted">Submitted</option>
                            <option value="In Review">In Review</option>
                            <option value="In Progress">In Progress</option>
                            <option value="Resolved">Resolved</option>
                            <option value="Closed">Closed</option>
                        </select>
                        <select id="officerFilterPriority" onchange="loadOfficerTickets()" class="border border-slate-300 rounded-lg px-2.5 py-1.5">
                            <option value="">Semua Prioritas</option>
                            <option value="urgent">URGENT (&lt; 15m KN-01)</option>
                            <option value="high">HIGH</option>
                            <option value="medium">MEDIUM</option>
                            <option value="low">LOW</option>
                        </select>
                    </div>
                </div>

                <div id="officerAccessWarning" class="hidden p-4 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-900">
                    Peran aktif Anda saat ini tidak memiliki hak <b>Melihat semua tiket / Mengubah status tiket</b> sesuai <b>Tabel 2.23</b>.
                    Silakan pilih akun <b>Petugas L1 (Rizky Pratama)</b> atau <b>Admin L2 (Hendra Wijaya)</b> pada bilah atas untuk mengelola seluruh tiket.
                </div>

                <div id="officerTicketsGrid" class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                    <div id="officerTicketListCol" class="lg:col-span-5 space-y-2.5 max-h-[540px] overflow-y-auto custom-scroll"></div>
                    <div id="officerTicketActionCol" class="lg:col-span-7 bg-slate-50 rounded-xl border border-slate-200 p-4">
                        <div class="text-xs text-slate-500 italic">Pilih salah satu tiket di sebelah kiri untuk membalas, mengubah status (KF-03/KF-04), atau melakukan eskalasi ke Admin L2.</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- VIEW 4: DASHBOARD ANALITIK ANONIM (KN-05) & MATRIKS HAK AKSES (TABEL 2.23) -->
        <section id="viewAnalytics" class="hidden space-y-6">
            <!-- Matriks Hak Akses Tabel 2.23 Live -->
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                    <div>
                        <span class="text-[11px] font-bold px-2 py-0.5 rounded bg-emerald-100 text-emerald-800">Tabel 2.23</span>
                        <h3 class="text-base font-bold text-slate-900 mt-1">Matriks Hak Akses Berdasarkan Peran (RBAC)</h3>
                    </div>
                    <div class="text-xs text-slate-500">Peran Aktif: <b id="matrixCurrentRoleText" class="text-slate-900 uppercase">mahasiswa</b></div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-xs text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-100 text-slate-700 border-b border-slate-200">
                                <th class="py-2.5 px-3">Fungsi / Informasi (Tabel 2.23)</th>
                                <th class="py-2.5 px-3 text-center">Mahasiswa</th>
                                <th class="py-2.5 px-3 text-center">Dosen</th>
                                <th class="py-2.5 px-3 text-center">Petugas L1</th>
                                <th class="py-2.5 px-3 text-center">Admin L2</th>
                                <th class="py-2.5 px-3 text-center">Pimpinan</th>
                                <th class="py-2.5 px-3 text-center bg-amber-50">Status Peran Aktif</th>
                            </tr>
                        </thead>
                        <tbody id="rbacMatrixTableBody" class="divide-y divide-slate-200"></tbody>
                    </table>
                </div>
            </div>

            <!-- Dashboard Analitik dengan Identitas Disamarkan (KN-05) -->
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-slate-100">
                    <div>
                        <span class="text-[11px] font-bold px-2 py-0.5 rounded bg-indigo-100 text-indigo-800">KN-05 & Tabel 2.22 (Q34)</span>
                        <h3 class="text-base font-bold text-slate-900 mt-1">Dashboard Analitik Helpdesk (Identitas & Transkrip Disamarkan)</h3>
                        <p class="text-xs text-slate-500">
                            Sesuai Q34 (75% responden keberatan data mentah terbuka di log), NIM/NIDN, Nama Lengkap, dan Transkrip disamarkan secara otomatis.
                        </p>
                    </div>
                    <button onclick="loadAnalyticsDashboard()" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-xs font-semibold">
                        ↻ Muat Analitik
                    </button>
                </div>

                <div id="analyticsForbiddenNotice" class="hidden p-4 rounded-xl bg-red-50 border border-red-200 text-xs text-red-800"></div>
                <div id="analyticsDashboardContent" class="space-y-5"></div>
            </div>
        </section>

        <!-- VIEW 5: MANAJEMEN FAQ (KF-05) & KONFIGURASI SLA SISTEM (KN-01, KN-03, KN-04) -->
        <section id="viewFaqConfig" class="hidden space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <!-- Daftar & Form Tambah FAQ (7 Kolom) -->
                <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 p-5 shadow-sm space-y-4">
                    <div class="border-b border-slate-100 pb-3">
                        <span class="text-[11px] font-bold px-2 py-0.5 rounded bg-emerald-100 text-emerald-800">KF-05, KN-03 & KN-06</span>
                        <h3 class="text-base font-bold text-slate-900 mt-1">Basis Pengetahuan FAQ Dwibahasa (Indonesia & Inggris)</h3>
                        <p class="text-xs text-slate-500">Petugas L1 memiliki hak kelola terbatas (Tambah/Ubah), sedangkan Admin L2 memiliki hak penuh (termasuk Hapus).</p>
                    </div>

                    <div id="faqListManageContainer" class="space-y-3 max-h-96 overflow-y-auto custom-scroll"></div>
                </div>

                <!-- Form Konfigurasi SLA & Sistem (Khusus Admin L2 - Tabel 2.23) (5 Kolom) -->
                <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200 p-5 shadow-sm space-y-4">
                    <div class="border-b border-slate-100 pb-3">
                        <span class="text-[11px] font-bold px-2 py-0.5 rounded bg-slate-200 text-slate-800">Tabel 2.23 — Khusus Admin L2</span>
                        <h3 class="text-base font-bold text-slate-900 mt-1">Konfigurasi SLA (KN-01), Ambang AI (KN-03) & Jam Kerja (KN-04)</h3>
                    </div>

                    <div id="systemSettingsContainer" class="space-y-3 text-xs"></div>
                </div>
            </div>
        </section>

    </main>

    <!-- FLOATING BUTTON & DRAWER WIDGET BANTUAN SPADA (KF-01) -->
    <div class="fixed bottom-5 right-5 z-50">
        <button onclick="toggleWidgetDrawer()"
            class="flex items-center gap-2.5 px-4 py-3 rounded-full bg-gradient-to-r from-red-700 to-red-600 hover:from-red-800 hover:to-red-700 text-white font-bold text-xs shadow-xl border border-red-500 transition transform hover:scale-105">
            <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-ping"></span>
            <span id="floatingBtnLabel">Bantuan SPADA & AI Chatbot 24/7</span>
            <span id="floatingNotifBadge" class="hidden px-1.5 py-0.5 rounded-full bg-amber-400 text-slate-950 text-[10px] font-extrabold">0</span>
        </button>
    </div>

    <!-- DRAWER PANEL WIDGET BANTUAN (KF-01, KF-05, KF-06, KF-07, KF-03, KF-04, KN-07) -->
    <div id="spadaWidgetDrawer" class="hidden fixed bottom-20 right-5 w-[94vw] sm:w-[430px] max-h-[82vh] bg-white rounded-2xl shadow-2xl border border-slate-200 z-50 flex flex-col overflow-hidden">
        <!-- Header Widget -->
        <div class="bg-gradient-to-r from-red-800 via-red-700 to-red-600 text-white px-4 py-3 flex items-center justify-between">
            <div>
                <div class="flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                    <h4 class="text-sm font-bold" id="drawerHeaderTitle">Asisten Cerdas & Helpdesk SPADA</h4>
                </div>
                <p class="text-[11px] text-red-100" id="drawerUserSubtitle">Terhubung sebagai Mahasiswa • Layanan 24 Jam</p>
            </div>
            <button onclick="toggleWidgetDrawer()" class="p-1 rounded-lg hover:bg-white/20 text-white">✕</button>
        </div>

        <!-- Tab Navigasi Widget -->
        <div class="grid grid-cols-4 bg-slate-100 border-b border-slate-200 text-[11px] font-semibold">
            <button onclick="switchWidgetTab('chat')" id="wTabChat" class="py-2.5 text-center border-b-2 border-red-700 text-red-700 bg-white">
                🤖 AI Chat
            </button>
            <button onclick="switchWidgetTab('create')" id="wTabCreate" class="py-2.5 text-center text-slate-600 hover:text-slate-900">
                ➕ Lapor
            </button>
            <button onclick="switchWidgetTab('track')" id="wTabTrack" class="py-2.5 text-center text-slate-600 hover:text-slate-900">
                📋 Status
            </button>
            <button onclick="switchWidgetTab('notifications')" id="wTabNotifications" class="py-2.5 text-center text-slate-600 hover:text-slate-900">
                🔔 Notif <span id="wTabNotifCount" class="text-[10px] text-red-600 font-bold"></span>
            </button>
        </div>

        <!-- Isi Tab 1: AI Chatbot & Handover ke Petugas (KF-05 & KF-06) -->
        <div id="wContentChat" class="flex-1 flex flex-col overflow-hidden">
            <!-- Pintasan Topik FAQ Q6 -->
            <div class="px-3 py-2 bg-slate-50 border-b border-slate-200 flex items-center gap-1.5 overflow-x-auto custom-scroll">
                <button onclick="sendQuickChat('Bagaimana cara mengatasi gagal upload tugas karena ukuran file?')"
                    class="shrink-0 px-2.5 py-1 rounded-full bg-white border border-slate-300 text-[11px] hover:bg-red-50 hover:border-red-300">
                    Gagal Upload Tugas
                </button>
                <button onclick="sendQuickChat('Mengapa nilai tugas atau feedback dosen belum tampil?')"
                    class="shrink-0 px-2.5 py-1 rounded-full bg-white border border-slate-300 text-[11px] hover:bg-red-50 hover:border-red-300">
                    Nilai Tidak Tampil
                </button>
                <button onclick="sendQuickChat('Bagaimana prosedur lupa dan reset password akun SPADA?')"
                    class="shrink-0 px-2.5 py-1 rounded-full bg-white border border-slate-300 text-[11px] hover:bg-red-50 hover:border-red-300">
                    Lupa Password
                </button>
                <button onclick="sendQuickChat('Saat membuka kursus dikembalikan ke halaman login Anda sudah login')"
                    class="shrink-0 px-2.5 py-1 rounded-full bg-white border border-slate-300 text-[11px] hover:bg-red-50 hover:border-red-300">
                    Mental Login
                </button>
            </div>

            <!-- Area Pesan Chat -->
            <div id="widgetChatMessages" class="flex-1 p-3 space-y-3 overflow-y-auto custom-scroll bg-slate-50/50 text-xs max-h-[340px]"></div>

            <!-- Bar Alih ke Petugas Manusia (KF-06 / Q29: 80% responden meminta tombol alih ke petugas) -->
            <div class="px-3 py-2 bg-amber-50 border-t border-amber-200 flex items-center justify-between gap-2">
                <span class="text-[11px] text-amber-900 font-medium" id="lblHandoverPrompt">Butuh bantuan manusia langsung? (KF-06)</span>
                <button onclick="handoverChatToTicket()" id="btnHandoverOfficer"
                    class="shrink-0 px-2.5 py-1 rounded-lg bg-amber-600 hover:bg-amber-700 text-white text-[11px] font-bold shadow-sm transition">
                    👨‍💻 Beralih ke Petugas
                </button>
            </div>

            <!-- Input Chat -->
            <form onsubmit="handleWidgetChatSubmit(event)" class="p-2.5 bg-white border-t border-slate-200 flex items-center gap-2">
                <input type="text" id="widgetChatInput" required
                    placeholder="Ketik pertanyaan kendala SPADA Anda..."
                    class="flex-1 text-xs border border-slate-300 rounded-xl px-3 py-2 focus:outline-none focus:border-red-600">
                <button type="submit" class="px-3.5 py-2 rounded-xl bg-red-700 hover:bg-red-800 text-white text-xs font-bold">
                    Kirim
                </button>
            </form>
        </div>

        <!-- Isi Tab 2: Buat Tiket Cepat di Widget (KF-07) -->
        <div id="wContentCreate" class="hidden p-4 space-y-3 overflow-y-auto custom-scroll text-xs max-h-[430px]">
            <div class="p-2.5 rounded-lg bg-blue-50 border border-blue-200 text-blue-900 text-[11px]">
                <b>KF-07 & KN-01:</b> Kategori dan prioritas laporan Anda ditentukan otomatis. Kendala mendesak mendapat target respon pertama <b>&lt; 15 menit</b>.
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Subjek Kendala *</label>
                <input type="text" id="widgetTicketSubject" placeholder="Misal: Kuis UTS terkunci saat ujian berlangsung"
                    class="w-full border border-slate-300 rounded-lg px-3 py-2">
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Deskripsi Kendala *</label>
                <textarea id="widgetTicketDescription" rows="3" placeholder="Uraikan kendala Anda..."
                    class="w-full border border-slate-300 rounded-lg px-3 py-2"></textarea>
            </div>
            <button type="button" onclick="submitNewTicket('widget')"
                class="w-full py-2.5 rounded-xl bg-red-700 hover:bg-red-800 text-white font-bold">
                Kirim Tiket Bantuan
            </button>
        </div>

        <!-- Isi Tab 3: Lacak Status Tiket di Widget (KF-03) -->
        <div id="wContentTrack" class="hidden p-3 space-y-2.5 overflow-y-auto custom-scroll text-xs max-h-[430px]"></div>

        <!-- Isi Tab 4: Notifikasi Perubahan Status (KF-04) -->
        <div id="wContentNotifications" class="hidden p-3 space-y-2.5 overflow-y-auto custom-scroll text-xs max-h-[430px]">
            <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                <span class="font-bold text-slate-700">Notifikasi Status Tiket (KF-04)</span>
                <button onclick="markAllNotificationsRead()" class="text-[11px] text-red-700 font-semibold hover:underline">
                    Tandai Semua Dibaca
                </button>
            </div>
            <div id="widgetNotificationsList" class="space-y-2"></div>
        </div>
    </div>

    <!-- TOAST FEEDBACK -->
    <div id="toastMessage" class="hidden fixed top-14 right-5 z-50 max-w-sm px-4 py-3 rounded-xl bg-slate-900 text-white text-xs font-medium shadow-xl border border-slate-700"></div>

    <script>
        let authToken = localStorage.getItem('spada_token') || null;
        let currentUser = null;
        let currentLocale = 'id';
        let demoAccounts = [];
        let activeChatSessionUuid = null;
        let categoriesCache = [];
        let classifyTimer = null;

        const RBAC_ROWS_DEFINITION = [
            { key: 'use_chatbot_and_create_ticket', label_id: 'Memakai chatbot dan membuat tiket', label_en: 'Use chatbot and create ticket', mhs: 'Ya', dsn: 'Ya', l1: 'Ya', l2: 'Ya', pmp: 'Tidak' },
            { key: 'view_own_tickets', label_id: 'Melihat tiket milik sendiri', label_en: 'View own tickets', mhs: 'Ya', dsn: 'Ya', l1: 'Ya', l2: 'Ya', pmp: 'Tidak' },
            { key: 'view_all_tickets', label_id: 'Melihat semua tiket', label_en: 'View all tickets', mhs: 'Tidak', dsn: 'Tidak', l1: 'Ya', l2: 'Ya', pmp: 'Tidak' },
            { key: 'update_status_and_reply_ticket', label_id: 'Mengubah status dan membalas tiket', label_en: 'Update status and reply to tickets', mhs: 'Tidak', dsn: 'Tidak', l1: 'Ya', l2: 'Ya', pmp: 'Tidak' },
            { key: 'manage_faq_and_categories', label_id: 'Mengelola FAQ dan kategori', label_en: 'Manage FAQs and categories', mhs: 'Tidak', dsn: 'Tidak', l1: 'Terbatas', l2: 'Ya', pmp: 'Tidak' },
            { key: 'view_anonymized_analytics_dashboard', label_id: 'Melihat dashboard analitik (identitas disamarkan)', label_en: 'View analytics dashboard (anonymized identity)', mhs: 'Tidak', dsn: 'Tidak', l1: 'Ya', l2: 'Ya', pmp: 'Ya' },
            { key: 'manage_sla_and_system_config', label_id: 'Mengatur konfigurasi SLA dan sistem', label_en: 'Configure SLA and system settings', mhs: 'Tidak', dsn: 'Tidak', l1: 'Tidak', l2: 'Ya', pmp: 'Tidak' },
        ];

        function showToast(msg) {
            const el = document.getElementById('toastMessage');
            el.textContent = msg;
            el.classList.remove('hidden');
            setTimeout(() => el.classList.add('hidden'), 3800);
        }

        async function apiFetch(path, options = {}) {
            const sep = path.includes('?') ? '&' : '?';
            const url = `${path}${sep}lang=${currentLocale}`;
            const headers = {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-Locale': currentLocale,
                ...(options.headers || {})
            };
            if (authToken) {
                headers['Authorization'] = `Bearer ${authToken}`;
            }
            const response = await fetch(url, { ...options, headers });
            const json = await response.json().catch(() => ({}));
            return { status: response.status, ok: response.ok, body: json };
        }

        async function initApp() {
            const demoRes = await apiFetch('/api/auth/demo-accounts');
            if (demoRes.ok) {
                demoAccounts = demoRes.body.data || [];
                renderDemoAccountOptions();
            }

            if (authToken) {
                const meRes = await apiFetch('/api/auth/me');
                if (meRes.ok) {
                    currentUser = meRes.body.data;
                } else {
                    authToken = null;
                }
            }

            if (!currentUser && demoAccounts.length > 0) {
                await loginWithAccount(demoAccounts[0].identity_number);
            } else if (currentUser) {
                await refreshAllWidgetAndPageData();
            }
        }

        function renderDemoAccountOptions() {
            const sel = document.getElementById('demoAccountSelect');
            sel.innerHTML = demoAccounts.map(acc =>
                `<option value="${acc.identity_number}">[${acc.role.toUpperCase()}] ${acc.name} (${acc.identity_number})</option>`
            ).join('');
        }

        async function switchDemoAccount(identityNumber) {
            await loginWithAccount(identityNumber);
        }

        async function loginWithAccount(identityNumber) {
            const res = await apiFetch('/api/auth/login', {
                method: 'POST',
                body: JSON.stringify({ login: identityNumber, password: 'password123' })
            });
            if (res.ok) {
                authToken = res.body.data.token;
                currentUser = res.body.data.user;
                localStorage.setItem('spada_token', authToken);
                document.getElementById('demoAccountSelect').value = currentUser.identity_number;
                showToast(`Login aktif sebagai ${currentUser.name} (${currentUser.role.toUpperCase()})`);
                activeChatSessionUuid = null;
                await refreshAllWidgetAndPageData();
            }
        }

        async function setLanguage(lang) {
            currentLocale = lang;
            document.getElementById('btnLangId').className = lang === 'id'
                ? 'px-2.5 py-1 rounded text-xs font-semibold bg-amber-500 text-slate-950 transition'
                : 'px-2.5 py-1 rounded text-xs font-semibold text-slate-300 hover:text-white transition';
            document.getElementById('btnLangEn').className = lang === 'en'
                ? 'px-2.5 py-1 rounded text-xs font-semibold bg-amber-500 text-slate-950 transition'
                : 'px-2.5 py-1 rounded text-xs font-semibold text-slate-300 hover:text-white transition';

            if (authToken) {
                await apiFetch('/api/auth/locale', {
                    method: 'PATCH',
                    body: JSON.stringify({ locale: lang })
                });
            }

            document.getElementById('headerSubtitle').textContent = lang === 'en'
                ? 'Universitas Negeri Gorontalo Online Learning System — AI Assistant & Ticketing Helpdesk (KN-06 Bilingual)'
                : 'Sistem Pembelajaran Daring Universitas Negeri Gorontalo — Asisten Cerdas AI & Ticketing Helpdesk';
            document.getElementById('floatingBtnLabel').textContent = lang === 'en'
                ? 'SPADA Helpdesk & 24/7 AI Chatbot'
                : 'Bantuan SPADA & AI Chatbot 24/7';

            await refreshAllWidgetAndPageData();
        }

        function getSpadaContextPair() {
            const raw = document.getElementById('spadaCourseSelector')?.value || '/mod/assign/view.php?id=441|Implementasi dan Pengujian Perangkat Lunak (IPPL)';
            const [pageUrl, courseName] = raw.split('|');
            return { pageUrl, courseName };
        }

        async function updateSpadaContext() {
            const { pageUrl, courseName } = getSpadaContextPair();
            document.getElementById('courseTitleDisplay').textContent = courseName;
            document.getElementById('widgetContextTag').textContent = pageUrl;
            await bootstrapWidget();
        }

        async function refreshAllWidgetAndPageData() {
            if (!currentUser) return;
            document.getElementById('activeUserName').textContent = currentUser.name;
            document.getElementById('activeUserIdentity').textContent = `${currentUser.identity_number} • ${currentUser.study_program || currentUser.faculty || currentUser.role}`;
            document.getElementById('activeRoleBadge').textContent = currentUser.role;
            document.getElementById('drawerUserSubtitle').textContent = `${currentUser.name} (${currentUser.role.toUpperCase()}) • 24/7`;

            await bootstrapWidget();
            await loadNotifications();
            renderRbacMatrixTable();
        }

        async function bootstrapWidget() {
            const { pageUrl, courseName } = getSpadaContextPair();
            const res = await apiFetch('/api/widget/open', {
                method: 'POST',
                body: JSON.stringify({
                    spada_page_context: pageUrl,
                    spada_course_name: courseName
                })
            });

            if (!res.ok) return;
            const d = res.body.data;

            // Operational status KN-04
            if (d.operational_status) {
                document.getElementById('operationalBannerMessage').textContent = d.operational_status.message;
                document.getElementById('witaClockDisplay').textContent = `WITA: ${d.operational_status.current_time_wita}`;
                document.getElementById('operationalBadgeText').textContent =
                    d.operational_status.is_formal_work_hours
                        ? (currentLocale === 'en' ? 'Work Hours + 24h Bot (KN-04)' : 'Jam Kerja + Bot 24 Jam (KN-04)')
                        : (currentLocale === 'en' ? '24h Self-Service Mode (KN-04)' : 'Mode Mandiri 24 Jam (KN-04)');
            }

            // Categories dropdown
            categoriesCache = d.categories || [];
            const catSelect = document.getElementById('mainTicketCategory');
            catSelect.innerHTML = `<option value="">-- ${currentLocale === 'en' ? 'Auto-Detect Category (KF-07)' : 'Deteksi Kategori Otomatis (KF-07)'} --</option>` +
                categoriesCache.map(c => `<option value="${c.id}">${c.name} (Default: ${c.default_priority.toUpperCase()})</option>`).join('');

            // Recent tickets in widget
            const recContainer = document.getElementById('widgetRecentTicketsList');
            const recent = d.recent_tickets || [];
            if (recent.length === 0) {
                recContainer.innerHTML = `<div class="p-2.5 rounded-lg bg-slate-50 text-slate-500">Belum ada tiket.</div>`;
            } else {
                recContainer.innerHTML = recent.map(t => `
                    <div onclick="openTicketDetail('${t.ticket_number}')" class="p-2.5 rounded-xl border border-slate-200 hover:border-red-400 bg-slate-50/60 cursor-pointer transition flex items-center justify-between gap-2">
                        <div>
                            <div class="font-bold text-slate-800">${t.ticket_number} • <span class="uppercase text-[10px] px-1.5 py-0.5 rounded ${priorityBadgeClass(t.priority)}">${t.priority}</span></div>
                            <div class="text-slate-600 truncate max-w-[210px]">${t.subject}</div>
                        </div>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold ${statusBadgeClass(t.status)}">${t.status}</span>
                    </div>
                `).join('');
            }

            document.getElementById('wContentTrack').innerHTML = recContainer.innerHTML;

            // Popular FAQs in widget
            const faqContainer = document.getElementById('widgetPopularFaqsList');
            faqContainer.innerHTML = (d.popular_faqs || []).map(f => `
                <button onclick="quickAskBot('${f.question.replace(/'/g, "\\'")}')"
                    class="w-full text-left p-2 rounded-lg hover:bg-slate-100 border border-slate-200/80 text-slate-700 flex items-center justify-between gap-2">
                    <span class="truncate">❓ ${f.question}</span>
                    <span class="text-red-700 font-bold">→</span>
                </button>
            `).join('');

            // Active chatbot session
            if (d.active_chatbot_session) {
                activeChatSessionUuid = d.active_chatbot_session.session_uuid;
                await loadChatSessionMessages();
            }
        }

        function priorityBadgeClass(p) {
            if (p === 'urgent') return 'bg-red-100 text-red-800';
            if (p === 'high') return 'bg-amber-100 text-amber-800';
            if (p === 'medium') return 'bg-blue-100 text-blue-800';
            return 'bg-slate-200 text-slate-700';
        }

        function statusBadgeClass(s) {
            if (s === 'Submitted') return 'bg-amber-100 text-amber-800';
            if (s === 'In Review') return 'bg-purple-100 text-purple-800';
            if (s === 'In Progress') return 'bg-blue-100 text-blue-800';
            if (s === 'Resolved') return 'bg-emerald-100 text-emerald-800';
            return 'bg-slate-200 text-slate-700';
        }

        async function ensureActiveChatSession() {
            if (activeChatSessionUuid) return activeChatSessionUuid;
            const { pageUrl, courseName } = getSpadaContextPair();
            const res = await apiFetch('/api/chatbot/sessions', {
                method: 'POST',
                body: JSON.stringify({
                    spada_page_context: pageUrl,
                    spada_course_name: courseName
                })
            });
            if (res.ok) {
                activeChatSessionUuid = res.body.data.session_uuid;
                renderChatMessages(res.body.data.messages || []);
            } else {
                showToast(res.body.message || 'Gagal memulai sesi chatbot');
            }
            return activeChatSessionUuid;
        }

        async function loadChatSessionMessages() {
            if (!activeChatSessionUuid) return;
            const res = await apiFetch(`/api/chatbot/sessions/${activeChatSessionUuid}`);
            if (res.ok && res.body.data.messages) {
                renderChatMessages(res.body.data.messages);
            }
        }

        function renderChatMessages(messages) {
            const box = document.getElementById('widgetChatMessages');
            if (!messages || messages.length === 0) {
                box.innerHTML = `<div class="text-slate-400 text-center py-6">Belum ada percakapan. Silakan ajukan pertanyaan kendala SPADA Anda.</div>`;
                return;
            }

            box.innerHTML = messages.map(m => {
                if (m.sender_type === 'user') {
                    return `
                        <div class="flex justify-end">
                            <div class="max-w-[82%] rounded-2xl rounded-tr-sm bg-red-700 text-white px-3.5 py-2.5 shadow-sm">
                                <div>${escapeHtml(m.message)}</div>
                            </div>
                        </div>
                    `;
                }

                const confPercent = m.confidence_score != null ? Math.round(m.confidence_score * 100) : null;
                const steps = (m.metadata && m.metadata.steps) ? m.metadata.steps : [];
                const stepsHtml = steps.length > 0
                    ? `<ol class="mt-2 space-y-1 pl-4 list-decimal text-slate-700 bg-slate-50 p-2.5 rounded-xl border border-slate-200">
                        ${steps.map(s => `<li>${escapeHtml(s)}</li>`).join('')}
                       </ol>`
                    : '';

                const handoverAlert = m.suggest_handover
                    ? `<div class="mt-2 p-2 rounded-lg bg-amber-50 border border-amber-300 text-amber-900 flex items-center justify-between gap-2">
                        <span>Tingkat keyakinan di bawah ambang (KN-03). Disarankan beralih ke petugas (KF-06).</span>
                        <button onclick="handoverChatToTicket()" class="px-2 py-1 rounded bg-amber-600 text-white font-bold">Alih ke Petugas</button>
                       </div>`
                    : '';

                const feedbackBtns = m.matched_faq_id
                    ? `<div class="mt-2 pt-1.5 border-t border-slate-100 flex items-center justify-between text-[10px] text-slate-500">
                        <span>Apakah solusi ini akurat? (KN-03)</span>
                        <div class="flex gap-1.5">
                            <button onclick="sendBotFeedback(${m.id}, true)" class="px-2 py-0.5 rounded border ${m.is_helpful === true ? 'bg-emerald-100 border-emerald-400 text-emerald-800 font-bold' : 'border-slate-200 hover:bg-slate-100'}">👍 Membantu</button>
                            <button onclick="sendBotFeedback(${m.id}, false)" class="px-2 py-0.5 rounded border ${m.is_helpful === false ? 'bg-red-100 border-red-400 text-red-800 font-bold' : 'border-slate-200 hover:bg-slate-100'}">👎 Belum</button>
                        </div>
                       </div>`
                    : '';

                return `
                    <div class="flex justify-start">
                        <div class="max-w-[90%] rounded-2xl rounded-tl-sm bg-white border border-slate-200 px-3.5 py-2.5 shadow-sm text-slate-800">
                            <div class="flex items-center justify-between gap-2 mb-1">
                                <span class="font-bold text-[10px] text-red-700 uppercase">AI Chatbot SPADA</span>
                                ${confPercent !== null ? `<span class="text-[10px] px-1.5 py-0.2 rounded bg-slate-100 text-slate-600 font-semibold">Confidence: ${confPercent}%</span>` : ''}
                            </div>
                            <div class="leading-relaxed">${escapeHtml(m.message)}</div>
                            ${stepsHtml}
                            ${handoverAlert}
                            ${feedbackBtns}
                        </div>
                    </div>
                `;
            }).join('');

            box.scrollTop = box.scrollHeight;
        }

        async function handleWidgetChatSubmit(e) {
            e.preventDefault();
            const input = document.getElementById('widgetChatInput');
            const text = input.value.trim();
            if (!text) return;
            input.value = '';
            await sendQuickChat(text);
        }

        async function quickAskBot(questionText) {
            openWidgetAndTab('chat');
            await sendQuickChat(questionText);
        }

        async function sendQuickChat(text) {
            const uuid = await ensureActiveChatSession();
            if (!uuid) return;

            const res = await apiFetch(`/api/chatbot/sessions/${uuid}/messages`, {
                method: 'POST',
                body: JSON.stringify({ message: text })
            });

            if (res.status === 422) {
                // Sesi lama sudah handed over, buat sesi baru
                const newRes = await apiFetch('/api/chatbot/sessions', {
                    method: 'POST',
                    body: JSON.stringify({ force_new: true })
                });
                if (newRes.ok) {
                    activeChatSessionUuid = newRes.body.data.session_uuid;
                    return sendQuickChat(text);
                }
            }

            if (res.ok) {
                await loadChatSessionMessages();
            } else {
                showToast(res.body.message || 'Tidak dapat mengirim pesan ke Chatbot');
            }
        }

        async function sendBotFeedback(messageId, isHelpful) {
            const res = await apiFetch(`/api/chatbot/messages/${messageId}/feedback`, {
                method: 'POST',
                body: JSON.stringify({ is_helpful: isHelpful })
            });
            if (res.ok) {
                showToast(res.body.message);
                await loadChatSessionMessages();
            }
        }

        async function handoverChatToTicket() {
            const uuid = await ensureActiveChatSession();
            if (!uuid) return;

            const res = await apiFetch(`/api/chatbot/sessions/${uuid}/handover`, {
                method: 'POST',
                body: JSON.stringify({})
            });

            if (res.ok) {
                const ticket = res.body.data.ticket;
                showToast(res.body.message);
                activeChatSessionUuid = null;
                await bootstrapWidget();
                await loadNotifications();
                openTicketDetail(ticket.ticket_number);
            } else {
                showToast(res.body.message || 'Gagal mengalihkan ke petugas');
            }
        }

        function debouncedPreviewClassification() {
            clearTimeout(classifyTimer);
            classifyTimer = setTimeout(() => triggerClassificationPreview(), 350);
        }

        async function triggerClassificationPreview() {
            const subject = document.getElementById('mainTicketSubject').value.trim();
            const description = document.getElementById('mainTicketDescription').value.trim();
            const categoryId = document.getElementById('mainTicketCategory').value;
            const out = document.getElementById('classificationPreviewContent');

            if (subject.length < 3 || description.length < 5) {
                out.innerHTML = `Ketik minimal judul (3 karakter) dan deskripsi (5 karakter) untuk simulasi otomatis <b>KF-07</b>.`;
                return;
            }

            const res = await apiFetch('/api/tickets/classify-preview', {
                method: 'POST',
                body: JSON.stringify({
                    subject,
                    description,
                    category_id: categoryId ? Number(categoryId) : null
                })
            });

            if (res.ok) {
                const d = res.body.data;
                out.innerHTML = `
                    <div class="grid grid-cols-2 gap-2 mt-1 text-xs">
                        <div class="p-2 rounded bg-white border border-slate-200">
                            <div class="text-[10px] text-slate-400">Kategori Terdeteksi:</div>
                            <div class="font-bold text-slate-800">${d.detected_category ? d.detected_category.name : '-'}</div>
                        </div>
                        <div class="p-2 rounded bg-white border border-slate-200">
                            <div class="text-[10px] text-slate-400">Prioritas & Target Respon (KN-01):</div>
                            <div class="font-bold">
                                <span class="px-1.5 py-0.5 rounded uppercase text-[10px] ${priorityBadgeClass(d.priority)}">${d.priority}</span>
                                <span class="text-slate-600 ml-1">&lt; ${d.sla_target_minutes} menit</span>
                            </div>
                        </div>
                    </div>
                    <div class="text-[11px] text-slate-600 mt-1.5">
                        <b>Alasan Aturan KF-07:</b> ${escapeHtml(d.priority_reason)}
                        ${d.matched_keywords && d.matched_keywords.length ? `<br><b>Kata Kunci Cocok:</b> <code class="text-red-700">${d.matched_keywords.join(', ')}</code>` : ''}
                    </div>
                `;
            }
        }

        async function submitNewTicket(source) {
            const subject = document.getElementById(source === 'widget' ? 'widgetTicketSubject' : 'mainTicketSubject').value.trim();
            const description = document.getElementById(source === 'widget' ? 'widgetTicketDescription' : 'mainTicketDescription').value.trim();
            const categoryId = source === 'main' ? document.getElementById('mainTicketCategory').value : null;
            const { courseName } = getSpadaContextPair();

            if (!subject || !description) {
                showToast('Harap isi subjek dan deskripsi kendala.');
                return;
            }

            const res = await apiFetch('/api/tickets', {
                method: 'POST',
                body: JSON.stringify({
                    subject,
                    description,
                    category_id: categoryId ? Number(categoryId) : null,
                    spada_course_context: courseName
                })
            });

            if (res.ok) {
                showToast(res.body.message);
                document.getElementById(source === 'widget' ? 'widgetTicketSubject' : 'mainTicketSubject').value = '';
                document.getElementById(source === 'widget' ? 'widgetTicketDescription' : 'mainTicketDescription').value = '';
                await bootstrapWidget();
                await loadNotifications();
                openTicketDetail(res.body.data.ticket_number);
            } else {
                showToast(res.body.message || 'Gagal membuat tiket');
            }
        }

        async function quickSimulateUrgentTicket() {
            switchMainView('tickets');
            document.getElementById('mainTicketSubject').value = 'Halaman kuis UTS tiba-tiba terkunci saat ujian sedang berlangsung';
            document.getElementById('mainTicketDescription').value = 'Saat mengerjakan kuis UTS mata kuliah IPPL, halaman mendadak terkunci padahal sisa waktu ujian masih 25 menit. Mohon bantuan segera.';
            await triggerClassificationPreview();
            showToast('Contoh keluhan mendesak telah diisi. Klik "Kirim Laporan Tiket" untuk menguji KF-07 & KN-01.');
        }

        async function loadTickets() {
            const res = await apiFetch('/api/tickets');
            const listEl = document.getElementById('mainTicketsList');
            if (!res.ok) {
                listEl.innerHTML = `<div class="p-3 rounded-xl bg-red-50 text-red-700 text-xs">${res.body.message || 'Akses ditolak'}</div>`;
                return;
            }

            const items = res.body.data || [];
            if (items.length === 0) {
                listEl.innerHTML = `<div class="text-xs text-slate-400 italic">Belum ada tiket yang tercatat.</div>`;
                return;
            }

            listEl.innerHTML = items.map(t => `
                <div onclick="openTicketDetail('${t.ticket_number}')"
                    class="p-3.5 rounded-xl border border-slate-200 hover:border-red-400 bg-slate-50/70 cursor-pointer transition flex flex-wrap items-center justify-between gap-2 text-xs">
                    <div class="space-y-0.5">
                        <div class="flex items-center gap-2">
                            <span class="font-extrabold text-slate-900">${t.ticket_number}</span>
                            <span class="px-2 py-0.5 rounded uppercase text-[10px] font-bold ${priorityBadgeClass(t.priority)}">${t.priority}</span>
                            <span class="px-2 py-0.5 rounded bg-slate-200 text-slate-700 text-[10px] font-bold">Tier ${t.support_tier}</span>
                            <span class="text-slate-500">${t.category ? t.category.name : ''}</span>
                        </div>
                        <div class="font-semibold text-slate-800">${escapeHtml(t.subject)}</div>
                        <div class="text-[11px] text-slate-500">Pelapor: ${t.reporter ? t.reporter.name : '-'} • Target Respon KN-01: ${t.sla_kn01?.first_response_minutes != null ? `Direspon dalam ${t.sla_kn01.first_response_minutes} mnt` : 'Menunggu respon petugas'}</div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-xs font-bold ${statusBadgeClass(t.status)}">${t.status}</span>
                </div>
            `).join('');
        }

        async function openTicketDetail(ticketNumber) {
            switchMainView('tickets');
            await loadTickets();
            const res = await apiFetch(`/api/tickets/${ticketNumber}`);
            const box = document.getElementById('ticketDetailContainer');
            if (!res.ok) {
                box.classList.remove('hidden');
                box.innerHTML = `<div class="text-xs text-red-700">${res.body.message}</div>`;
                return;
            }

            const t = res.body.data;
            const stepsOrder = ['Submitted', 'In Review', 'In Progress', 'Resolved', 'Closed'];
            const currentIdx = stepsOrder.indexOf(t.status);

            const stepperHtml = stepsOrder.map((st, idx) => {
                const active = idx <= currentIdx;
                return `
                    <div class="flex-1 text-center">
                        <div class="mx-auto w-6 h-6 rounded-full text-[11px] font-bold flex items-center justify-center ${active ? 'bg-red-700 text-white' : 'bg-slate-200 text-slate-500'}">${idx + 1}</div>
                        <div class="text-[10px] mt-1 font-semibold ${active ? 'text-red-700' : 'text-slate-400'}">${st}</div>
                    </div>
                `;
            }).join('');

            const historiesHtml = (t.status_histories || []).map(h => `
                <div class="p-2.5 rounded-lg bg-slate-50 border border-slate-200 text-xs">
                    <div class="flex items-center justify-between font-semibold text-slate-800">
                        <span>${h.old_status ? `${h.old_status} → ` : ''}<b class="text-red-700">${h.new_status}</b> (${h.support_tier})</span>
                        <span class="text-[10px] text-slate-400">${new Date(h.created_at).toLocaleString()}</span>
                    </div>
                    <div class="text-slate-600 mt-0.5">${escapeHtml(h.note || '-')}</div>
                    <div class="text-[10px] text-slate-400 mt-0.5">Oleh: ${h.changed_by ? `${h.changed_by.name} (${h.changed_by.role})` : 'Sistem'}</div>
                </div>
            `).join('');

            const repliesHtml = (t.replies || []).map(r => `
                <div class="p-3 rounded-xl border ${r.is_internal_note ? 'bg-amber-50 border-amber-300' : 'bg-white border-slate-200'} text-xs">
                    <div class="flex items-center justify-between font-bold text-slate-800">
                        <span>${r.user ? `${r.user.name} (${r.user.role.toUpperCase()})` : 'Pengguna'} ${r.is_internal_note ? '[Catatan Internal Petugas]' : ''}</span>
                        <span class="text-[10px] text-slate-400">${new Date(r.created_at).toLocaleString()}</span>
                    </div>
                    <div class="text-slate-700 mt-1">${escapeHtml(r.message)}</div>
                </div>
            `).join('');

            box.classList.remove('hidden');
            box.innerHTML = `
                <div class="space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-slate-100">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="text-sm font-extrabold text-red-700">${t.ticket_number}</span>
                                <span class="px-2 py-0.5 rounded uppercase text-[10px] font-bold ${priorityBadgeClass(t.priority)}">${t.priority}</span>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-200 text-slate-800">Tier ${t.support_tier}</span>
                            </div>
                            <h3 class="text-base font-bold text-slate-900 mt-1">${escapeHtml(t.subject)}</h3>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs font-bold ${statusBadgeClass(t.status)}">${t.status}</span>
                    </div>

                    <!-- Progress Bar Pelacakan Status KF-03 -->
                    <div class="flex items-center justify-between gap-1 bg-slate-50 p-3 rounded-xl border border-slate-200">
                        ${stepperHtml}
                    </div>

                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 text-xs space-y-1.5">
                        <div class="font-bold text-slate-700">Deskripsi Keluhan (Terenkripsi AES-256 di DB sesuai KN-05):</div>
                        <p class="text-slate-700 leading-relaxed whitespace-pre-line">${escapeHtml(t.description)}</p>
                        <div class="pt-2 border-t border-slate-200 text-[11px] text-slate-500 flex flex-wrap gap-4">
                            <span><b>Kategori KF-07:</b> ${t.category ? t.category.name : '-'}</span>
                            <span><b>Alasan Prioritas:</b> ${escapeHtml(t.priority_reason || '-')}</span>
                            <span><b>Respon Pertama (KN-01):</b> ${t.sla_kn01?.first_response_minutes != null ? `${t.sla_kn01.first_response_minutes} menit` : 'Belum direspon'}</span>
                        </div>
                    </div>

                    <div>
                        <h4 class="text-xs font-bold text-slate-800 mb-2">Riwayat Perubahan Status (KF-03):</h4>
                        <div class="space-y-2">${historiesHtml}</div>
                    </div>

                    <div>
                        <h4 class="text-xs font-bold text-slate-800 mb-2">Percakapan & Tindak Lanjut Tiket:</h4>
                        <div class="space-y-2 mb-3">${repliesHtml || '<div class="text-xs text-slate-400 italic">Belum ada balasan.</div>'}</div>
                        <div class="flex gap-2">
                            <input type="text" id="replyInputText_${t.ticket_number}" placeholder="Tulis balasan atau informasi tambahan..."
                                class="flex-1 text-xs border border-slate-300 rounded-xl px-3 py-2">
                            <button onclick="sendTicketReply('${t.ticket_number}')"
                                class="px-4 py-2 rounded-xl bg-red-700 hover:bg-red-800 text-white text-xs font-bold">
                                Kirim Balasan
                            </button>
                        </div>
                    </div>
                </div>
            `;
        }

        async function sendTicketReply(ticketNumber) {
            const input = document.getElementById(`replyInputText_${ticketNumber}`);
            const msg = input.value.trim();
            if (!msg) return;
            const res = await apiFetch(`/api/tickets/${ticketNumber}/replies`, {
                method: 'POST',
                body: JSON.stringify({ message: msg })
            });
            if (res.ok) {
                showToast('Balasan terkirim.');
                await openTicketDetail(ticketNumber);
                await loadNotifications();
            } else {
                showToast(res.body.message || 'Gagal mengirim balasan');
            }
        }

        async function loadOfficerTickets() {
            const canManage = currentUser?.permissions_matrix_tabel_2_23?.update_status_and_reply_ticket;
            const warnEl = document.getElementById('officerAccessWarning');
            const gridEl = document.getElementById('officerTicketsGrid');

            if (!canManage) {
                warnEl.classList.remove('hidden');
                gridEl.classList.add('hidden');
                return;
            }
            warnEl.classList.add('hidden');
            gridEl.classList.remove('hidden');

            const status = document.getElementById('officerFilterStatus').value;
            const priority = document.getElementById('officerFilterPriority').value;
            const q = new URLSearchParams();
            if (status) q.set('status', status);
            if (priority) q.set('priority', priority);

            const res = await apiFetch(`/api/tickets?${q.toString()}`);
            const col = document.getElementById('officerTicketListCol');
            if (!res.ok) return;

            const list = res.body.data || [];
            col.innerHTML = list.map(t => `
                <div onclick="selectOfficerTicket('${t.ticket_number}')"
                    class="p-3 rounded-xl border border-slate-200 hover:border-purple-500 bg-white cursor-pointer transition space-y-1 text-xs">
                    <div class="flex items-center justify-between">
                        <span class="font-extrabold text-slate-900">${t.ticket_number}</span>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold ${statusBadgeClass(t.status)}">${t.status}</span>
                    </div>
                    <div class="font-semibold text-slate-800">${escapeHtml(t.subject)}</div>
                    <div class="flex items-center gap-2 text-[11px] text-slate-500">
                        <span class="px-1.5 py-0.2 rounded uppercase font-bold ${priorityBadgeClass(t.priority)}">${t.priority}</span>
                        <span>Tier ${t.support_tier}</span>
                        <span>• ${t.reporter ? t.reporter.name : '-'}</span>
                    </div>
                </div>
            `).join('');
        }

        async function selectOfficerTicket(ticketNumber) {
            const res = await apiFetch(`/api/tickets/${ticketNumber}`);
            if (!res.ok) return;
            const t = res.body.data;
            const col = document.getElementById('officerTicketActionCol');

            col.innerHTML = `
                <div class="space-y-4 text-xs">
                    <div class="flex items-center justify-between border-b border-slate-200 pb-2.5">
                        <div>
                            <span class="font-extrabold text-red-700">${t.ticket_number}</span> •
                            <span class="font-bold text-slate-700">Pelapor: ${t.reporter?.name} (${t.reporter?.identity_number})</span>
                            <h3 class="text-sm font-bold text-slate-900 mt-0.5">${escapeHtml(t.subject)}</h3>
                        </div>
                        <span class="px-2.5 py-1 rounded-full font-bold ${statusBadgeClass(t.status)}">${t.status}</span>
                    </div>

                    <div class="p-3 rounded-xl bg-white border border-slate-200 whitespace-pre-line text-slate-700">${escapeHtml(t.description)}</div>

                    <!-- Form Ubah Status Tiket (IPO KF-03 & KF-04) -->
                    <div class="p-3.5 rounded-xl bg-white border border-slate-200 space-y-2.5">
                        <div class="font-bold text-slate-800">Ubah Status Tiket & Kirim Notifikasi Otomatis ke Pelapor (IPO KF-03 & KF-04):</div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                            <select id="officerNewStatus" class="border border-slate-300 rounded-lg px-2.5 py-1.5">
                                ${['Submitted', 'In Review', 'In Progress', 'Resolved', 'Closed'].map(s =>
                                    `<option value="${s}" ${t.status === s ? 'selected' : ''}>${s}</option>`
                                ).join('')}
                            </select>
                            <input type="text" id="officerStatusNote" placeholder="Catatan penanganan untuk pelapor..."
                                class="border border-slate-300 rounded-lg px-2.5 py-1.5">
                        </div>
                        <button onclick="officerUpdateStatus('${t.ticket_number}')"
                            class="px-4 py-2 rounded-lg bg-purple-700 hover:bg-purple-800 text-white font-bold">
                            Simpan Status & Kirim Notifikasi (KF-04)
                        </button>
                    </div>

                    <!-- Form Eskalasi L1 ke Admin Server L2 (Tabel 2.13) -->
                    <div class="p-3.5 rounded-xl bg-amber-50 border border-amber-200 space-y-2">
                        <div class="font-bold text-amber-900">Eskalasi Tiket dari L1 ke Administrator Server/Jaringan L2 (Tabel 2.13):</div>
                        <input type="text" id="officerEscalationNote" placeholder="Kronologi teknis dari L1 untuk Admin L2..."
                            class="w-full border border-amber-300 rounded-lg px-2.5 py-1.5 bg-white">
                        <button onclick="officerEscalateTicket('${t.ticket_number}')"
                            class="px-3.5 py-1.5 rounded-lg bg-amber-600 hover:bg-amber-700 text-white font-bold">
                            ⬆️ Eskalasi ke Admin L2
                        </button>
                    </div>
                </div>
            `;
        }

        async function officerUpdateStatus(ticketNumber) {
            const status = document.getElementById('officerNewStatus').value;
            const note = document.getElementById('officerStatusNote').value.trim();
            const res = await apiFetch(`/api/tickets/${ticketNumber}/status`, {
                method: 'PATCH',
                body: JSON.stringify({ status, note })
            });
            if (res.ok) {
                showToast(res.body.message);
                await loadOfficerTickets();
                await selectOfficerTicket(ticketNumber);
                await loadNotifications();
            } else {
                showToast(res.body.message || 'Gagal memperbarui status');
            }
        }

        async function officerEscalateTicket(ticketNumber) {
            const note = document.getElementById('officerEscalationNote').value.trim();
            if (!note) {
                showToast('Harap isi kronologi teknis untuk eskalasi ke Admin L2.');
                return;
            }
            const res = await apiFetch(`/api/tickets/${ticketNumber}/escalate`, {
                method: 'POST',
                body: JSON.stringify({ escalation_note: note })
            });
            if (res.ok) {
                showToast(res.body.message);
                await loadOfficerTickets();
                await selectOfficerTicket(ticketNumber);
            }
        }

        async function loadNotifications() {
            const res = await apiFetch('/api/notifications');
            if (!res.ok) return;
            const unread = res.body.data.unread_count || 0;
            const items = res.body.data.notifications || [];

            const hBadge = document.getElementById('headerNotifBadge');
            const fBadge = document.getElementById('floatingNotifBadge');
            const wCount = document.getElementById('wTabNotifCount');

            if (unread > 0) {
                hBadge.textContent = unread;
                fBadge.textContent = unread;
                wCount.textContent = `(${unread})`;
                hBadge.classList.remove('hidden');
                fBadge.classList.remove('hidden');
            } else {
                hBadge.classList.add('hidden');
                fBadge.classList.add('hidden');
                wCount.textContent = '';
            }

            const listEl = document.getElementById('widgetNotificationsList');
            if (items.length === 0) {
                listEl.innerHTML = `<div class="text-slate-400 italic py-4 text-center">Belum ada notifikasi.</div>`;
                return;
            }

            listEl.innerHTML = items.map(n => `
                <div onclick="markNotificationRead(${n.id}, '${n.ticket_number || ''}')"
                    class="p-2.5 rounded-xl border cursor-pointer transition ${n.is_read ? 'bg-white border-slate-200 text-slate-500' : 'bg-red-50/70 border-red-200 text-slate-900 font-semibold'}">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-bold text-red-700">${escapeHtml(n.title)}</span>
                        ${!n.is_read ? '<span class="w-2 h-2 rounded-full bg-red-600"></span>' : ''}
                    </div>
                    <div class="text-[11px] mt-0.5">${escapeHtml(n.message)}</div>
                </div>
            `).join('');
        }

        async function markNotificationRead(id, ticketNumber) {
            await apiFetch(`/api/notifications/${id}/read`, { method: 'PATCH' });
            await loadNotifications();
            if (ticketNumber) openTicketDetail(ticketNumber);
        }

        async function markAllNotificationsRead() {
            await apiFetch('/api/notifications/read-all', { method: 'POST' });
            await loadNotifications();
        }

        function renderRbacMatrixTable() {
            if (!currentUser) return;
            document.getElementById('matrixCurrentRoleText').textContent = currentUser.role;
            const perms = currentUser.permissions_matrix_tabel_2_23 || {};
            const tbody = document.getElementById('rbacMatrixTableBody');

            tbody.innerHTML = RBAC_ROWS_DEFINITION.map(r => {
                const val = perms[r.key];
                const badge = val === true || val === 'full'
                    ? '<span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 font-bold">Diizinkan (Ya)</span>'
                    : (val === 'limited'
                        ? '<span class="px-2 py-0.5 rounded bg-amber-100 text-amber-800 font-bold">Terbatas</span>'
                        : '<span class="px-2 py-0.5 rounded bg-red-100 text-red-700 font-bold">Ditolak (403)</span>');

                return `
                    <tr>
                        <td class="py-2 px-3 font-medium text-slate-800">${currentLocale === 'en' ? r.label_en : r.label_id}</td>
                        <td class="py-2 px-3 text-center">${r.mhs}</td>
                        <td class="py-2 px-3 text-center">${r.dsn}</td>
                        <td class="py-2 px-3 text-center">${r.l1}</td>
                        <td class="py-2 px-3 text-center">${r.l2}</td>
                        <td class="py-2 px-3 text-center">${r.pmp}</td>
                        <td class="py-2 px-3 text-center bg-amber-50/50">${badge}</td>
                    </tr>
                `;
            }).join('');
        }

        async function loadAnalyticsDashboard() {
            const res = await apiFetch('/api/analytics/dashboard');
            const notice = document.getElementById('analyticsForbiddenNotice');
            const content = document.getElementById('analyticsDashboardContent');

            if (!res.ok) {
                notice.classList.remove('hidden');
                notice.innerHTML = `<b>403 Forbidden (Tabel 2.23):</b> ${escapeHtml(res.body.message || 'Peran ini tidak diizinkan melihat dashboard analitik.')} <br>Ganti peran ke <b>Petugas L1</b>, <b>Admin L2</b>, atau <b>Pimpinan</b> pada menu atas untuk membuka analitik.`;
                content.innerHTML = '';
                return;
            }

            notice.classList.add('hidden');
            const d = res.body.data;

            const anonRows = (d.anonymized_recent_tickets || []).map(t => `
                <tr class="border-b border-slate-100">
                    <td class="py-2 px-3 font-bold text-red-700">${t.ticket_number}</td>
                    <td class="py-2 px-3 font-mono text-slate-700">${t.reporter_masked.identity_number}</td>
                    <td class="py-2 px-3">${t.reporter_masked.name}</td>
                    <td class="py-2 px-3">${escapeHtml(t.category || '-')}</td>
                    <td class="py-2 px-3 text-slate-400 italic">${t.description_masked}</td>
                    <td class="py-2 px-3"><span class="px-2 py-0.5 rounded uppercase text-[10px] font-bold ${priorityBadgeClass(t.priority)}">${t.priority}</span></td>
                    <td class="py-2 px-3"><span class="px-2 py-0.5 rounded text-[10px] font-bold ${statusBadgeClass(t.status)}">${t.status}</span></td>
                </tr>
            `).join('');

            content.innerHTML = `
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-xs">
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                        <div class="text-slate-500">Total Tiket</div>
                        <div class="text-2xl font-extrabold text-slate-900 mt-1">${d.summary.total_tickets}</div>
                    </div>
                    <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200">
                        <div class="text-emerald-800">Rata-rata Respon Pertama (KN-01)</div>
                        <div class="text-2xl font-extrabold text-emerald-900 mt-1">${d.sla_performance_kn01.average_first_response_minutes ?? 0} mnt</div>
                        <div class="text-[11px] text-emerald-700">Target Mendesak &lt; ${d.sla_performance_kn01.target_urgent_first_response_minutes} mnt (${d.sla_performance_kn01.urgent_within_15m_compliance_percent}% patuh)</div>
                    </div>
                    <div class="p-4 rounded-xl bg-blue-50 border border-blue-200">
                        <div class="text-blue-800">Total Sesi Chatbot (KF-05)</div>
                        <div class="text-2xl font-extrabold text-blue-900 mt-1">${d.chatbot_metrics_kf05_kf06.total_sessions}</div>
                        <div class="text-[11px] text-blue-700">Handover ke Petugas (KF-06): ${d.chatbot_metrics_kf05_kf06.handed_over_to_officer_count}</div>
                    </div>
                    <div class="p-4 rounded-xl bg-amber-50 border border-amber-200">
                        <div class="text-amber-900">Tiket Eskalasi Admin L2</div>
                        <div class="text-2xl font-extrabold text-amber-900 mt-1">${d.summary.escalated_l2_tickets}</div>
                    </div>
                </div>

                <div>
                    <h4 class="text-xs font-bold text-slate-800 mb-2">Log Tiket Terbaru dengan Penyamaran Privasi Otomatis (KN-05 & Tabel 2.22 Q34):</h4>
                    <div class="overflow-x-auto border border-slate-200 rounded-xl">
                        <table class="w-full text-xs text-left">
                            <thead class="bg-slate-100 text-slate-700">
                                <tr>
                                    <th class="py-2 px-3">No. Tiket</th>
                                    <th class="py-2 px-3">NIM/NIDN (Masked KN-05)</th>
                                    <th class="py-2 px-3">Nama Pelapor (Masked KN-05)</th>
                                    <th class="py-2 px-3">Kategori</th>
                                    <th class="py-2 px-3">Isi Transkrip Aduan (KN-05)</th>
                                    <th class="py-2 px-3">Prioritas</th>
                                    <th class="py-2 px-3">Status</th>
                                </tr>
                            </thead>
                            <tbody>${anonRows}</tbody>
                        </table>
                    </div>
                </div>
            `;
        }

        async function loadFaqAndSettingsView() {
            const faqRes = await apiFetch('/api/faqs');
            const faqContainer = document.getElementById('faqListManageContainer');
            if (faqRes.ok) {
                faqContainer.innerHTML = (faqRes.body.data || []).map(f => `
                    <div class="p-3.5 rounded-xl border border-slate-200 bg-slate-50/60 space-y-1.5 text-xs">
                        <div class="flex items-center justify-between">
                            <span class="px-2 py-0.5 rounded bg-red-100 text-red-800 font-bold text-[10px]">${f.category ? f.category.name : 'Umum'}</span>
                            <span class="text-[11px] text-slate-500">👁️ ${f.view_count} • 👍 ${f.helpful_count}</span>
                        </div>
                        <div class="font-bold text-slate-900">${escapeHtml(f.question)}</div>
                        <div class="text-slate-600">${escapeHtml(f.answer)}</div>
                    </div>
                `).join('');
            }

            const setContainer = document.getElementById('systemSettingsContainer');
            const setRes = await apiFetch('/api/system/settings');
            if (!setRes.ok) {
                setContainer.innerHTML = `
                    <div class="p-3.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-900">
                        <b>Akses Dibatasi (Tabel 2.23):</b> Hanya peran <b>Admin L2 (Hendra Wijaya)</b> yang berhak mengatur konfigurasi SLA dan sistem.
                    </div>
                `;
                return;
            }

            const settings = setRes.body.data || [];
            setContainer.innerHTML = settings.map(s => `
                <div class="p-2.5 rounded-xl border border-slate-200 bg-slate-50 flex items-center justify-between gap-2">
                    <div>
                        <div class="font-bold text-slate-800 font-mono text-[11px]">${s.key}</div>
                        <div class="text-[11px] text-slate-500">${escapeHtml(s.description || '')}</div>
                    </div>
                    <span class="px-2.5 py-1 rounded bg-white border border-slate-300 font-bold text-slate-900">${String(s.value)}</span>
                </div>
            `).join('');
        }

        function switchMainView(view) {
            const views = ['spada', 'tickets', 'officer', 'analytics', 'faqconfig'];
            const mapIds = {
                spada: ['viewSpada', 'navViewSpada'],
                tickets: ['viewTickets', 'navViewTickets'],
                officer: ['viewOfficer', 'navViewOfficer'],
                analytics: ['viewAnalytics', 'navViewAnalytics'],
                faqconfig: ['viewFaqConfig', 'navViewFaqConfig'],
            };

            views.forEach(v => {
                const [secId, btnId] = mapIds[v];
                document.getElementById(secId).classList.toggle('hidden', v !== view);
                document.getElementById(btnId).className = v === view
                    ? 'px-3.5 py-2 rounded-lg text-xs font-semibold bg-red-700 text-white shadow-sm transition'
                    : 'px-3.5 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-200 transition';
            });

            if (view === 'tickets') loadTickets();
            if (view === 'officer') loadOfficerTickets();
            if (view === 'analytics') {
                renderRbacMatrixTable();
                loadAnalyticsDashboard();
            }
            if (view === 'faqconfig') loadFaqAndSettingsView();
        }

        function toggleWidgetDrawer() {
            const el = document.getElementById('spadaWidgetDrawer');
            el.classList.toggle('hidden');
        }

        function openWidgetAndTab(tab) {
            document.getElementById('spadaWidgetDrawer').classList.remove('hidden');
            switchWidgetTab(tab);
        }

        function switchWidgetTab(tab) {
            const tabs = {
                chat: ['wContentChat', 'wTabChat'],
                create: ['wContentCreate', 'wTabCreate'],
                track: ['wContentTrack', 'wTabTrack'],
                notifications: ['wContentNotifications', 'wTabNotifications']
            };
            Object.keys(tabs).forEach(k => {
                const [cId, bId] = tabs[k];
                document.getElementById(cId).classList.toggle('hidden', k !== tab);
                document.getElementById(bId).className = k === tab
                    ? 'py-2.5 text-center border-b-2 border-red-700 text-red-700 bg-white'
                    : 'py-2.5 text-center text-slate-600 hover:text-slate-900';
            });
        }

        function escapeHtml(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }

        window.addEventListener('DOMContentLoaded', initApp);
    </script>
</body>
</html>

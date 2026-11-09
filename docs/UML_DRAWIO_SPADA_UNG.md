# Dokumentasi Lengkap UML & Kode XML Draw.io — Sistem Helpdesk & Asisten Cerdas SPADA UNG

Dokumen ini berisi seluruh spesifikasi diagram **Unified Modeling Language (UML)** untuk **Sistem Layanan Bantuan Terpadu dan Asisten Cerdas (AI Chatbot & Ticketing Helpdesk) SPADA UNG** dalam format **XML Draw.io (`<mxfile>`)**.

## Cara Menggunakan di Draw.io (`app.diagrams.net`)

- **Cara 1 (Langsung Buka File `.drawio`)**: Buka [https://app.diagrams.net](https://app.diagrams.net) -> pilih **File > Open from > Device...** -> pilih file **`docs/uml/SPADA_Helpdesk_UNG_All_UML.drawio`** (berisi ke-6 diagram dalam 6 tab sekaligus) atau pilih masing-masing file `.drawio` di folder `docs/uml/`.

- **Cara 2 (Copy-Paste Kode XML)**: Di aplikasi Draw.io, klik menu **Extras > Edit Diagram...**, hapus isi kotaknya, tempelkan (*paste*) salah satu blok kode `xml` di bawah ini, lalu klik **OK**.

---

## 1. Use Case Diagram (5 Peran RBAC & Kebutuhan Fungsional KF-01 s.d. KF-07)

**File**: `docs/uml/01_Use_Case_Diagram.drawio`

```xml
<?xml version="1.0" encoding="UTF-8"?>
<mxfile host="app.diagrams.net" modified="2026-11-09T15:10:00.000Z" agent="SPADA-UNG-UML-Generator" version="24.7.17" type="device">
<diagram id="uml-use-case" name="1. Use Case Diagram">
  <mxGraphModel dx="1450" dy="950" grid="1" gridSize="10" guides="1" tooltips="1" connect="1" arrows="1" fold="1" page="1" pageScale="1" pageWidth="1600" pageHeight="1100" math="0" shadow="0">
    <root>
      <mxCell id="0" />
      <mxCell id="1" parent="0" />
      
      <!-- System Boundary -->
      <mxCell id="sys_boundary" value="Sistem Layanan Bantuan Terpadu &amp; Asisten Cerdas (AI Chatbot &amp; Ticketing Helpdesk) SPADA UNG" style="rounded=0;whiteSpace=wrap;html=1;verticalAlign=top;fontStyle=1;fontSize=14;fillColor=#FAF7F2;strokeColor=#1A1008;strokeWidth=2;spacingTop=10;" vertex="1" parent="1">
        <mxGeometry x="340" y="40" width="900" height="980" as="geometry" />
      </mxCell>

      <!-- Actors (Left Side) -->
      <mxCell id="actor_mhs" value="Mahasiswa&#xa;(NIM)" style="shape=umlActor;verticalLabelPosition=bottom;verticalAlign=top;html=1;outlineConnect=0;fillColor=#1A1008;strokeColor=#1A1008;fontStyle=1;" vertex="1" parent="1">
        <mxGeometry x="110" y="160" width="40" height="80" as="geometry" />
      </mxCell>
      <mxCell id="actor_dosen" value="Dosen Pengampu&#xa;(NIP/NIDN)" style="shape=umlActor;verticalLabelPosition=bottom;verticalAlign=top;html=1;outlineConnect=0;fillColor=#1A1008;strokeColor=#1A1008;fontStyle=1;" vertex="1" parent="1">
        <mxGeometry x="110" y="380" width="40" height="80" as="geometry" />
      </mxCell>
      <mxCell id="actor_pimpinan" value="Pimpinan Unit&#xa;(LP3M / UPA TIK)" style="shape=umlActor;verticalLabelPosition=bottom;verticalAlign=top;html=1;outlineConnect=0;fillColor=#8C6C16;strokeColor=#8C6C16;fontStyle=1;" vertex="1" parent="1">
        <mxGeometry x="110" y="820" width="40" height="80" as="geometry" />
      </mxCell>

      <!-- Actors (Right Side) -->
      <mxCell id="actor_l1" value="Admin Helpdesk&#xa;(Petugas L1)" style="shape=umlActor;verticalLabelPosition=bottom;verticalAlign=top;html=1;outlineConnect=0;fillColor=#1A1008;strokeColor=#1A1008;fontStyle=1;" vertex="1" parent="1">
        <mxGeometry x="1410" y="300" width="40" height="80" as="geometry" />
      </mxCell>
      <mxCell id="actor_l2" value="Tim Teknis &amp; Server&#xa;(Admin L2)" style="shape=umlActor;verticalLabelPosition=bottom;verticalAlign=top;html=1;outlineConnect=0;fillColor=#1A1008;strokeColor=#1A1008;fontStyle=1;" vertex="1" parent="1">
        <mxGeometry x="1410" y="640" width="40" height="80" as="geometry" />
      </mxCell>
      <mxCell id="actor_gemini" value="&lt;&lt;External System&gt;&gt;&#xa;Google Gemini AI API" style="shape=umlActor;verticalLabelPosition=bottom;verticalAlign=top;html=1;outlineConnect=0;fillColor=#5E7D5E;strokeColor=#5E7D5E;fontStyle=1;" vertex="1" parent="1">
        <mxGeometry x="1410" y="110" width="40" height="80" as="geometry" />
      </mxCell>

      <!-- Use Cases inside System Boundary -->
      <mxCell id="uc_login" value="Autentikasi &amp; Verifikasi Sesi&#xa;Akun SPADA (SSO / Sanctum)" style="ellipse;whiteSpace=wrap;html=1;fillColor=#EDE3D6;strokeColor=#1A1008;fontStyle=1;" vertex="1" parent="1">
        <mxGeometry x="660" y="90" width="240" height="65" as="geometry" />
      </mxCell>

      <mxCell id="uc_widget" value="Membuka Widget Bantuan Terpadu&#xa;di Halaman SPADA (KF-01)" style="ellipse;whiteSpace=wrap;html=1;fillColor=#FFFFFF;strokeColor=#1A1008;" vertex="1" parent="1">
        <mxGeometry x="410" y="180" width="240" height="65" as="geometry" />
      </mxCell>

      <mxCell id="uc_chatbot" value="Konsultasi Interaktif 24 Jam&#xa;dengan Asisten Virtual AI (KF-05)" style="ellipse;whiteSpace=wrap;html=1;fillColor=#FFFFFF;strokeColor=#1A1008;fontStyle=1;" vertex="1" parent="1">
        <mxGeometry x="410" y="290" width="250" height="70" as="geometry" />
      </mxCell>

      <mxCell id="uc_rag" value="Pencocokan Basis Pengetahuan FAQ&#xa;&amp; Evaluasi Skor Keyakinan (KN-03)" style="ellipse;whiteSpace=wrap;html=1;fillColor=#FFFBF0;strokeColor=#8C6C16;" vertex="1" parent="1">
        <mxGeometry x="860" y="200" width="260" height="70" as="geometry" />
      </mxCell>

      <mxCell id="uc_handover" value="Mengalihkan Percakapan Chatbot&#xa;ke Tiket Petugas Manusia (KF-06)" style="ellipse;whiteSpace=wrap;html=1;fillColor=#FFFBF0;strokeColor=#8C6C16;fontStyle=1;" vertex="1" parent="1">
        <mxGeometry x="860" y="310" width="260" height="70" as="geometry" />
      </mxCell>

      <mxCell id="uc_create_ticket" value="Mengajukan Laporan Kendala&#xa;(Tiket Baru)" style="ellipse;whiteSpace=wrap;html=1;fillColor=#FFFFFF;strokeColor=#1A1008;fontStyle=1;" vertex="1" parent="1">
        <mxGeometry x="410" y="420" width="240" height="65" as="geometry" />
      </mxCell>

      <mxCell id="uc_auto_classify" value="Klasifikasi Otomatis Kategori,&#xa;Prioritas &amp; Target SLA &lt; 15m (KF-07, KN-01)" style="ellipse;whiteSpace=wrap;html=1;fillColor=#FFFBF0;strokeColor=#8C6C16;" vertex="1" parent="1">
        <mxGeometry x="860" y="420" width="280" height="70" as="geometry" />
      </mxCell>

      <mxCell id="uc_track_ticket" value="Melacak Status Laporan, Riwayat,&#xa;&amp; Mengirim Balasan (KF-03)" style="ellipse;whiteSpace=wrap;html=1;fillColor=#FFFFFF;strokeColor=#1A1008;" vertex="1" parent="1">
        <mxGeometry x="410" y="530" width="240" height="65" as="geometry" />
      </mxCell>

      <mxCell id="uc_notif" value="Menerima Notifikasi Perubahan&#xa;Status Laporan (KF-04)" style="ellipse;whiteSpace=wrap;html=1;fillColor=#FFFBF0;strokeColor=#8C6C16;" vertex="1" parent="1">
        <mxGeometry x="410" y="640" width="240" height="65" as="geometry" />
      </mxCell>

      <mxCell id="uc_manage_ticket" value="Menangani Antrean Tiket, Mengubah&#xa;Status &amp; Membalas Pelapor" style="ellipse;whiteSpace=wrap;html=1;fillColor=#FFFFFF;strokeColor=#1A1008;fontStyle=1;" vertex="1" parent="1">
        <mxGeometry x="860" y="530" width="260" height="70" as="geometry" />
      </mxCell>

      <mxCell id="uc_escalate_l2" value="Eskalasi Tiket Kendala Berat&#xa;ke Tim Teknis &amp; Server (L2)" style="ellipse;whiteSpace=wrap;html=1;fillColor=#FFFBF0;strokeColor=#8C6C16;" vertex="1" parent="1">
        <mxGeometry x="860" y="640" width="260" height="65" as="geometry" />
      </mxCell>

      <mxCell id="uc_manage_faq" value="Mengelola Artikel Panduan Mandiri&#xa;(Basis Pengetahuan FAQ)" style="ellipse;whiteSpace=wrap;html=1;fillColor=#FFFFFF;strokeColor=#1A1008;" vertex="1" parent="1">
        <mxGeometry x="860" y="740" width="260" height="65" as="geometry" />
      </mxCell>

      <mxCell id="uc_manage_sla" value="Mengatur Konfigurasi SLA, Jam Kerja,&#xa;&amp; Parameter Sistem (KN-04, KN-07)" style="ellipse;whiteSpace=wrap;html=1;fillColor=#EDE3D6;strokeColor=#1A1008;fontStyle=1;" vertex="1" parent="1">
        <mxGeometry x="860" y="840" width="270" height="65" as="geometry" />
      </mxCell>

      <mxCell id="uc_analytics" value="Melihat Dashboard Analitik Kinerja &amp;&#xa;Laporan Teranonimisasi (KN-05)" style="ellipse;whiteSpace=wrap;html=1;fillColor=#EDE3D6;strokeColor=#8C6C16;fontStyle=1;" vertex="1" parent="1">
        <mxGeometry x="460" y="840" width="280" height="70" as="geometry" />
      </mxCell>

      <!-- Actor Associations -->
      <mxCell id="e1" style="endArrow=none;html=1;strokeColor=#1A1008;strokeWidth=1.5;" edge="1" parent="1" source="actor_mhs" target="uc_widget"><mxGeometry relative="1" as="geometry" /></mxCell>
      <mxCell id="e2" style="endArrow=none;html=1;strokeColor=#1A1008;strokeWidth=1.5;" edge="1" parent="1" source="actor_mhs" target="uc_chatbot"><mxGeometry relative="1" as="geometry" /></mxCell>
      <mxCell id="e3" style="endArrow=none;html=1;strokeColor=#1A1008;strokeWidth=1.5;" edge="1" parent="1" source="actor_mhs" target="uc_create_ticket"><mxGeometry relative="1" as="geometry" /></mxCell>
      <mxCell id="e4" style="endArrow=none;html=1;strokeColor=#1A1008;strokeWidth=1.5;" edge="1" parent="1" source="actor_mhs" target="uc_track_ticket"><mxGeometry relative="1" as="geometry" /></mxCell>
      <mxCell id="e5" style="endArrow=none;html=1;strokeColor=#1A1008;strokeWidth=1.5;" edge="1" parent="1" source="actor_mhs" target="uc_notif"><mxGeometry relative="1" as="geometry" /></mxCell>

      <mxCell id="e6" style="endArrow=none;html=1;strokeColor=#1A1008;strokeWidth=1.5;" edge="1" parent="1" source="actor_dosen" target="uc_widget"><mxGeometry relative="1" as="geometry" /></mxCell>
      <mxCell id="e7" style="endArrow=none;html=1;strokeColor=#1A1008;strokeWidth=1.5;" edge="1" parent="1" source="actor_dosen" target="uc_chatbot"><mxGeometry relative="1" as="geometry" /></mxCell>
      <mxCell id="e8" style="endArrow=none;html=1;strokeColor=#1A1008;strokeWidth=1.5;" edge="1" parent="1" source="actor_dosen" target="uc_create_ticket"><mxGeometry relative="1" as="geometry" /></mxCell>
      <mxCell id="e9" style="endArrow=none;html=1;strokeColor=#1A1008;strokeWidth=1.5;" edge="1" parent="1" source="actor_dosen" target="uc_track_ticket"><mxGeometry relative="1" as="geometry" /></mxCell>
      <mxCell id="e10" style="endArrow=none;html=1;strokeColor=#1A1008;strokeWidth=1.5;" edge="1" parent="1" source="actor_dosen" target="uc_notif"><mxGeometry relative="1" as="geometry" /></mxCell>

      <mxCell id="e11" style="endArrow=none;html=1;strokeColor=#8C6C16;strokeWidth=1.5;" edge="1" parent="1" source="actor_pimpinan" target="uc_analytics"><mxGeometry relative="1" as="geometry" /></mxCell>

      <mxCell id="e12" style="endArrow=none;html=1;strokeColor=#1A1008;strokeWidth=1.5;" edge="1" parent="1" source="actor_l1" target="uc_manage_ticket"><mxGeometry relative="1" as="geometry" /></mxCell>
      <mxCell id="e13" style="endArrow=none;html=1;strokeColor=#1A1008;strokeWidth=1.5;" edge="1" parent="1" source="actor_l1" target="uc_escalate_l2"><mxGeometry relative="1" as="geometry" /></mxCell>
      <mxCell id="e14" style="endArrow=none;html=1;strokeColor=#1A1008;strokeWidth=1.5;" edge="1" parent="1" source="actor_l1" target="uc_manage_faq"><mxGeometry relative="1" as="geometry" /></mxCell>
      <mxCell id="e15" style="endArrow=none;html=1;strokeColor=#1A1008;strokeWidth=1.5;" edge="1" parent="1" source="actor_l1" target="uc_analytics"><mxGeometry relative="1" as="geometry" /></mxCell>

      <mxCell id="e16" style="endArrow=none;html=1;strokeColor=#1A1008;strokeWidth=1.5;" edge="1" parent="1" source="actor_l2" target="uc_manage_ticket"><mxGeometry relative="1" as="geometry" /></mxCell>
      <mxCell id="e17" style="endArrow=none;html=1;strokeColor=#1A1008;strokeWidth=1.5;" edge="1" parent="1" source="actor_l2" target="uc_manage_faq"><mxGeometry relative="1" as="geometry" /></mxCell>
      <mxCell id="e18" style="endArrow=none;html=1;strokeColor=#1A1008;strokeWidth=1.5;" edge="1" parent="1" source="actor_l2" target="uc_manage_sla"><mxGeometry relative="1" as="geometry" /></mxCell>
      <mxCell id="e19" style="endArrow=none;html=1;strokeColor=#1A1008;strokeWidth=1.5;" edge="1" parent="1" source="actor_l2" target="uc_analytics"><mxGeometry relative="1" as="geometry" /></mxCell>

      <mxCell id="e20" style="endArrow=none;html=1;strokeColor=#5E7D5E;strokeWidth=1.5;" edge="1" parent="1" source="uc_rag" target="actor_gemini"><mxGeometry relative="1" as="geometry" /></mxCell>

      <!-- Include & Extend Relationships -->
      <mxCell id="inc1" value="&lt;&lt;include&gt;&gt;" style="endArrow=open;endSize=12;dashed=1;html=1;strokeColor=#8C6C16;" edge="1" parent="1" source="uc_chatbot" target="uc_rag"><mxGeometry relative="1" as="geometry" /></mxCell>
      <mxCell id="ext1" value="&lt;&lt;extend&gt;&gt;&#xa;[Confidence &lt; 0.55 / Klik Alih]" style="endArrow=open;endSize=12;dashed=1;html=1;strokeColor=#8C6C16;" edge="1" parent="1" source="uc_handover" target="uc_chatbot"><mxGeometry relative="1" as="geometry" /></mxCell>
      <mxCell id="inc2" value="&lt;&lt;include&gt;&gt;" style="endArrow=open;endSize=12;dashed=1;html=1;strokeColor=#8C6C16;" edge="1" parent="1" source="uc_handover" target="uc_auto_classify"><mxGeometry relative="1" as="geometry" /></mxCell>
      <mxCell id="inc3" value="&lt;&lt;include&gt;&gt;" style="endArrow=open;endSize=12;dashed=1;html=1;strokeColor=#8C6C16;" edge="1" parent="1" source="uc_create_ticket" target="uc_auto_classify"><mxGeometry relative="1" as="geometry" /></mxCell>
      <mxCell id="inc4" value="&lt;&lt;include&gt;&gt;" style="endArrow=open;endSize=12;dashed=1;html=1;strokeColor=#8C6C16;" edge="1" parent="1" source="uc_manage_ticket" target="uc_notif"><mxGeometry relative="1" as="geometry" /></mxCell>
      <mxCell id="ext2" value="&lt;&lt;extend&gt;&gt;&#xa;[Kendala Infrastruktur/Server]" style="endArrow=open;endSize=12;dashed=1;html=1;strokeColor=#8C6C16;" edge="1" parent="1" source="uc_escalate_l2" target="uc_manage_ticket"><mxGeometry relative="1" as="geometry" /></mxCell>
      <mxCell id="inc5" value="&lt;&lt;include&gt;&gt;" style="endArrow=open;endSize=12;dashed=1;html=1;strokeColor=#1A1008;" edge="1" parent="1" source="uc_widget" target="uc_login"><mxGeometry relative="1" as="geometry" /></mxCell>
      <mxCell id="inc6" value="&lt;&lt;include&gt;&gt;" style="endArrow=open;endSize=12;dashed=1;html=1;strokeColor=#1A1008;" edge="1" parent="1" source="uc_manage_ticket" target="uc_login"><mxGeometry relative="1" as="geometry" /></mxCell>
    </root>
  </mxGraphModel>
</diagram>
</mxfile>
```

---

## 2. Activity Diagram Swimlane (Alur End-to-End Chatbot RAG, Handover, Klasifikasi Otomatis, & Penanganan Tiket)

**File**: `docs/uml/02_Activity_Diagram.drawio`

```xml
<?xml version="1.0" encoding="UTF-8"?>
<mxfile host="app.diagrams.net" modified="2026-11-09T15:10:00.000Z" agent="SPADA-UNG-UML-Generator" version="24.7.17" type="device">
<diagram id="uml-activity" name="2. Activity Diagram">
  <mxGraphModel dx="1450" dy="950" grid="1" gridSize="10" guides="1" tooltips="1" connect="1" arrows="1" fold="1" page="1" pageScale="1" pageWidth="1600" pageHeight="1150" math="0" shadow="0">
    <root>
      <mxCell id="0" />
      <mxCell id="1" parent="0" />

      <!-- Swimlanes -->
      <mxCell id="lane_user" value="Mahasiswa / Dosen" style="swimlane;startSize=40;fillColor=#FAF7F2;strokeColor=#1A1008;fontStyle=1;fontSize=13;" vertex="1" parent="1">
        <mxGeometry x="60" y="40" width="340" height="1040" as="geometry" />
      </mxCell>
      <mxCell id="lane_bot" value="Asisten Virtual AI &amp; Basis FAQ (RAG)" style="swimlane;startSize=40;fillColor=#FAF7F2;strokeColor=#1A1008;fontStyle=1;fontSize=13;" vertex="1" parent="1">
        <mxGeometry x="400" y="40" width="380" height="1040" as="geometry" />
      </mxCell>
      <mxCell id="lane_system" value="Mesin Klasifikasi &amp; Tiket (Laravel API)" style="swimlane;startSize=40;fillColor=#FAF7F2;strokeColor=#1A1008;fontStyle=1;fontSize=13;" vertex="1" parent="1">
        <mxGeometry x="780" y="40" width="380" height="1040" as="geometry" />
      </mxCell>
      <mxCell id="lane_officer" value="Admin Helpdesk (L1) &amp; Tim Teknis (L2)" style="swimlane;startSize=40;fillColor=#FAF7F2;strokeColor=#1A1008;fontStyle=1;fontSize=13;" vertex="1" parent="1">
        <mxGeometry x="1160" y="40" width="360" height="1040" as="geometry" />
      </mxCell>

      <!-- Nodes in Lane 1: User -->
      <mxCell id="act_start" value="" style="ellipse;html=1;shape=startState;fillColor=#1A1008;strokeColor=#1A1008;" vertex="1" parent="lane_user">
        <mxGeometry x="150" y="65" width="36" height="36" as="geometry" />
      </mxCell>
      <mxCell id="act_login" value="Login ke Portal / Buka Widget&#xa;Bantuan SPADA (KF-01)" style="rounded=1;whiteSpace=wrap;html=1;fillColor=#FFFFFF;strokeColor=#1A1008;fontStyle=1;" vertex="1" parent="lane_user">
        <mxGeometry x="50" y="135" width="240" height="55" as="geometry" />
      </mxCell>
      <mxCell id="act_ask" value="Mengirim Pertanyaan Kendala&#xa;ke Asisten Virtual (KF-05)" style="rounded=1;whiteSpace=wrap;html=1;fillColor=#FFFFFF;strokeColor=#1A1008;" vertex="1" parent="lane_user">
        <mxGeometry x="50" y="230" width="240" height="55" as="geometry" />
      </mxCell>
      <mxCell id="act_eval_user" value="Kendala&#xa;Teratasi?" style="rhombus;whiteSpace=wrap;html=1;fillColor=#FFFBF0;strokeColor=#8C6C16;fontStyle=1;" vertex="1" parent="lane_user">
        <mxGeometry x="105" y="430" width="130" height="80" as="geometry" />
      </mxCell>
      <mxCell id="act_click_handover" value="Klik 'Hubungi Petugas' /&#xa;Ajukan Formulir Laporan (KF-06)" style="rounded=1;whiteSpace=wrap;html=1;fillColor=#EDE3D6;strokeColor=#1A1008;fontStyle=1;" vertex="1" parent="lane_user">
        <mxGeometry x="50" y="560" width="240" height="55" as="geometry" />
      </mxCell>
      <mxCell id="act_read_notif" value="Menerima Notifikasi &amp; Melihat&#xa;Riwayat Penanganan Tiket (KF-03, KF-04)" style="rounded=1;whiteSpace=wrap;html=1;fillColor=#FFFFFF;strokeColor=#1A1008;" vertex="1" parent="lane_user">
        <mxGeometry x="50" y="850" width="240" height="60" as="geometry" />
      </mxCell>
      <mxCell id="act_end" value="" style="ellipse;html=1;shape=endState;fillColor=#1A1008;strokeColor=#1A1008;" vertex="1" parent="lane_user">
        <mxGeometry x="152" y="960" width="36" height="36" as="geometry" />
      </mxCell>

      <!-- Nodes in Lane 2: Bot & RAG -->
      <mxCell id="act_match_faq" value="Enkripsi Pesan (KN-05) &amp; Pencocokan&#xa;Kata Kunci Basis Data FAQ" style="rounded=1;whiteSpace=wrap;html=1;fillColor=#FFFFFF;strokeColor=#1A1008;" vertex="1" parent="lane_bot">
        <mxGeometry x="60" y="230" width="260" height="55" as="geometry" />
      </mxCell>
      <mxCell id="act_conf_check" value="Skor Keyakinan&#xa;&gt;= 0.55?" style="rhombus;whiteSpace=wrap;html=1;fillColor=#FFFBF0;strokeColor=#8C6C16;fontStyle=1;" vertex="1" parent="lane_bot">
        <mxGeometry x="115" y="320" width="150" height="85" as="geometry" />
      </mxCell>
      <mxCell id="act_gemini_faq" value="Susun Jawaban Terverifikasi +&#xa;Tahapan Solusi via Gemini AI (KN-03)" style="rounded=1;whiteSpace=wrap;html=1;fillColor=#FFFFFF;strokeColor=#5E7D5E;fontStyle=1;" vertex="1" parent="lane_bot">
        <mxGeometry x="60" y="435" width="260" height="55" as="geometry" />
      </mxCell>
      <mxCell id="act_low_conf" value="Berikan Saran Awal &amp; Aktifkan&#xa;Rekomendasi Alih ke Petugas (KF-06)" style="rounded=1;whiteSpace=wrap;html=1;fillColor=#FFFBF0;strokeColor=#8C6C16;" vertex="1" parent="lane_bot">
        <mxGeometry x="60" y="560" width="260" height="55" as="geometry" />
      </mxCell>

      <!-- Nodes in Lane 3: System Classification & Ticket -->
      <mxCell id="act_classify" value="Klasifikasi Otomatis Kategori &amp; Tingkat&#xa;Prioritas (Urgent/High/Medium/Low) (KF-07)" style="rounded=1;whiteSpace=wrap;html=1;fillColor=#FFFBF0;strokeColor=#8C6C16;fontStyle=1;" vertex="1" parent="lane_system">
        <mxGeometry x="55" y="560" width="270" height="60" as="geometry" />
      </mxCell>
      <mxCell id="act_sla" value="Tetapkan Target Waktu Tanggap&#xa;(&lt; 15 Menit untuk Urgent - KN-01) &amp;&#xa;Enkripsi Isi Laporan (AES-256)" style="rounded=1;whiteSpace=wrap;html=1;fillColor=#FFFFFF;strokeColor=#1A1008;" vertex="1" parent="lane_system">
        <mxGeometry x="55" y="660" width="270" height="65" as="geometry" />
      </mxCell>
      <mxCell id="act_save_notif" value="Rekam TicketStatusHistory, Waktu Tanggap&#xa;Pertama, &amp; Buat Notifikasi Pelapor (KF-04)" style="rounded=1;whiteSpace=wrap;html=1;fillColor=#EDE3D6;strokeColor=#1A1008;fontStyle=1;" vertex="1" parent="lane_system">
        <mxGeometry x="55" y="850" width="270" height="60" as="geometry" />
      </mxCell>

      <!-- Nodes in Lane 4: Officer L1 & L2 -->
      <mxCell id="act_l1_review" value="Petugas L1 Meninjau Antrean Tiket&#xa;&amp; Konteks Mata Kuliah SPADA" style="rounded=1;whiteSpace=wrap;html=1;fillColor=#FFFFFF;strokeColor=#1A1008;" vertex="1" parent="lane_officer">
        <mxGeometry x="50" y="660" width="260" height="60" as="geometry" />
      </mxCell>
      <mxCell id="act_need_l2" value="Perlu Eskalasi&#xa;Server L2?" style="rhombus;whiteSpace=wrap;html=1;fillColor=#FFFBF0;strokeColor=#8C6C16;fontStyle=1;" vertex="1" parent="lane_officer">
        <mxGeometry x="105" y="745" width="150" height="75" as="geometry" />
      </mxCell>
      <mxCell id="act_l2_handle" value="Tim Teknis (L2) Menangani Kendala&#xa;Server/Database &amp; Memperbarui Status" style="rounded=1;whiteSpace=wrap;html=1;fillColor=#FFFFFF;strokeColor=#1A1008;" vertex="1" parent="lane_officer">
        <mxGeometry x="50" y="850" width="260" height="60" as="geometry" />
      </mxCell>

      <!-- Edges -->
      <mxCell id="ae1" style="edgeStyle=orthogonalEdgeStyle;html=1;strokeColor=#1A1008;" edge="1" parent="1" source="act_start" target="act_login"><mxGeometry relative="1" as="geometry" /></mxCell>
      <mxCell id="ae2" style="edgeStyle=orthogonalEdgeStyle;html=1;strokeColor=#1A1008;" edge="1" parent="1" source="act_login" target="act_ask"><mxGeometry relative="1" as="geometry" /></mxCell>
      <mxCell id="ae3" style="edgeStyle=orthogonalEdgeStyle;html=1;strokeColor=#1A1008;" edge="1" parent="1" source="act_ask" target="act_match_faq"><mxGeometry relative="1" as="geometry" /></mxCell>
      <mxCell id="ae4" style="edgeStyle=orthogonalEdgeStyle;html=1;strokeColor=#1A1008;" edge="1" parent="1" source="act_match_faq" target="act_conf_check"><mxGeometry relative="1" as="geometry" /></mxCell>
      <mxCell id="ae5" value="Ya (&gt;= 0.55)" style="edgeStyle=orthogonalEdgeStyle;html=1;strokeColor=#5E7D5E;fontStyle=1;" edge="1" parent="1" source="act_conf_check" target="act_gemini_faq"><mxGeometry relative="1" as="geometry" /></mxCell>
      <mxCell id="ae6" value="Tidak (&lt; 0.55)" style="edgeStyle=orthogonalEdgeStyle;html=1;strokeColor=#8C6C16;fontStyle=1;" edge="1" parent="1" source="act_conf_check" target="act_low_conf"><mxGeometry relative="1" as="geometry" /></mxCell>
      <mxCell id="ae7" style="edgeStyle=orthogonalEdgeStyle;html=1;strokeColor=#1A1008;" edge="1" parent="1" source="act_gemini_faq" target="act_eval_user"><mxGeometry relative="1" as="geometry" /></mxCell>
      <mxCell id="ae8" value="Ya (Selesai Mandiri)" style="edgeStyle=orthogonalEdgeStyle;html=1;strokeColor=#5E7D5E;fontStyle=1;" edge="1" parent="1" source="act_eval_user" target="act_end"><mxGeometry relative="1" as="geometry" /></mxCell>
      <mxCell id="ae9" value="Belum" style="edgeStyle=orthogonalEdgeStyle;html=1;strokeColor=#8C6C16;" edge="1" parent="1" source="act_eval_user" target="act_click_handover"><mxGeometry relative="1" as="geometry" /></mxCell>
      <mxCell id="ae10" style="edgeStyle=orthogonalEdgeStyle;html=1;strokeColor=#8C6C16;" edge="1" parent="1" source="act_low_conf" target="act_click_handover"><mxGeometry relative="1" as="geometry" /></mxCell>
      <mxCell id="ae11" style="edgeStyle=orthogonalEdgeStyle;html=1;strokeColor=#1A1008;" edge="1" parent="1" source="act_click_handover" target="act_classify"><mxGeometry relative="1" as="geometry" /></mxCell>
      <mxCell id="ae12" style="edgeStyle=orthogonalEdgeStyle;html=1;strokeColor=#1A1008;" edge="1" parent="1" source="act_classify" target="act_sla"><mxGeometry relative="1" as="geometry" /></mxCell>
      <mxCell id="ae13" style="edgeStyle=orthogonalEdgeStyle;html=1;strokeColor=#1A1008;" edge="1" parent="1" source="act_sla" target="act_l1_review"><mxGeometry relative="1" as="geometry" /></mxCell>
      <mxCell id="ae14" style="edgeStyle=orthogonalEdgeStyle;html=1;strokeColor=#1A1008;" edge="1" parent="1" source="act_l1_review" target="act_need_l2"><mxGeometry relative="1" as="geometry" /></mxCell>
      <mxCell id="ae15" value="Ya (Eskalasi)" style="edgeStyle=orthogonalEdgeStyle;html=1;strokeColor=#8C6C16;" edge="1" parent="1" source="act_need_l2" target="act_l2_handle"><mxGeometry relative="1" as="geometry" /></mxCell>
      <mxCell id="ae16" value="Tidak (Selesai di L1)" style="edgeStyle=orthogonalEdgeStyle;html=1;strokeColor=#5E7D5E;" edge="1" parent="1" source="act_need_l2" target="act_save_notif"><mxGeometry relative="1" as="geometry" /></mxCell>
      <mxCell id="ae17" style="edgeStyle=orthogonalEdgeStyle;html=1;strokeColor=#1A1008;" edge="1" parent="1" source="act_l2_handle" target="act_save_notif"><mxGeometry relative="1" as="geometry" /></mxCell>
      <mxCell id="ae18" style="edgeStyle=orthogonalEdgeStyle;html=1;strokeColor=#1A1008;" edge="1" parent="1" source="act_save_notif" target="act_read_notif"><mxGeometry relative="1" as="geometry" /></mxCell>
      <mxCell id="ae19" style="edgeStyle=orthogonalEdgeStyle;html=1;strokeColor=#1A1008;" edge="1" parent="1" source="act_read_notif" target="act_end"><mxGeometry relative="1" as="geometry" /></mxCell>
    </root>
  </mxGraphModel>
</diagram>
</mxfile>
```

---

## 3. Sequence Diagram (Interaksi Objek Kronologis Frontend Next.js, Controller, Service, Gemini AI, & SQLite)

**File**: `docs/uml/03_Sequence_Diagram.drawio`

```xml
<?xml version="1.0" encoding="UTF-8"?>
<mxfile host="app.diagrams.net" modified="2026-11-09T15:10:00.000Z" agent="SPADA-UNG-UML-Generator" version="24.7.17" type="device">
<diagram id="uml-sequence" name="3. Sequence Diagram">
  <mxGraphModel dx="1450" dy="950" grid="1" gridSize="10" guides="1" tooltips="1" connect="1" arrows="1" fold="1" page="1" pageScale="1" pageWidth="1650" pageHeight="1100" math="0" shadow="0">
    <root>
      <mxCell id="0" />
      <mxCell id="1" parent="0" />

      <!-- Lifelines -->
      <mxCell id="lf_user" value=":Mahasiswa / Dosen" style="shape=umlLifeline;perimeter=lifelinePerimeter;whiteSpace=wrap;html=1;container=1;collapsible=0;recursiveResize=0;outlineConnect=0;fillColor=#1A1008;fontColor=#F5EFE7;strokeColor=#1A1008;fontStyle=1;size=45;" vertex="1" parent="1">
        <mxGeometry x="60" y="50" width="140" height="960" as="geometry" />
      </mxCell>
      <mxCell id="lf_ui" value=":Next.js Portal &amp;&#xa;SpadaWidgetDrawer" style="shape=umlLifeline;perimeter=lifelinePerimeter;whiteSpace=wrap;html=1;container=1;collapsible=0;recursiveResize=0;outlineConnect=0;fillColor=#EDE3D6;strokeColor=#1A1008;fontStyle=1;size=45;" vertex="1" parent="1">
        <mxGeometry x="250" y="50" width="150" height="960" as="geometry" />
      </mxCell>
      <mxCell id="lf_ctrl" value=":ChatbotController &amp;&#xa;TicketController" style="shape=umlLifeline;perimeter=lifelinePerimeter;whiteSpace=wrap;html=1;container=1;collapsible=0;recursiveResize=0;outlineConnect=0;fillColor=#EDE3D6;strokeColor=#1A1008;fontStyle=1;size=45;" vertex="1" parent="1">
        <mxGeometry x="450" y="50" width="150" height="960" as="geometry" />
      </mxCell>
      <mxCell id="lf_chat_svc" value=":ChatbotService&#xa;(RAG + Gemini AI)" style="shape=umlLifeline;perimeter=lifelinePerimeter;whiteSpace=wrap;html=1;container=1;collapsible=0;recursiveResize=0;outlineConnect=0;fillColor=#FFFBF0;strokeColor=#8C6C16;fontStyle=1;size=45;" vertex="1" parent="1">
        <mxGeometry x="660" y="50" width="150" height="960" as="geometry" />
      </mxCell>
      <mxCell id="lf_class_svc" value=":TicketClassification&#xa;Service (KF-07)" style="shape=umlLifeline;perimeter=lifelinePerimeter;whiteSpace=wrap;html=1;container=1;collapsible=0;recursiveResize=0;outlineConnect=0;fillColor=#FFFBF0;strokeColor=#8C6C16;fontStyle=1;size=45;" vertex="1" parent="1">
        <mxGeometry x="870" y="50" width="150" height="960" as="geometry" />
      </mxCell>
      <mxCell id="lf_db" value=":SQLite Database&#xa;(AES-256 Encrypted)" style="shape=umlLifeline;perimeter=lifelinePerimeter;whiteSpace=wrap;html=1;container=1;collapsible=0;recursiveResize=0;outlineConnect=0;fillColor=#FAF7F2;strokeColor=#1A1008;fontStyle=1;size=45;" vertex="1" parent="1">
        <mxGeometry x="1080" y="50" width="150" height="960" as="geometry" />
      </mxCell>
      <mxCell id="lf_officer" value=":Petugas Helpdesk&#xa;(L1 / Admin L2)" style="shape=umlLifeline;perimeter=lifelinePerimeter;whiteSpace=wrap;html=1;container=1;collapsible=0;recursiveResize=0;outlineConnect=0;fillColor=#1A1008;fontColor=#F5EFE7;strokeColor=#1A1008;fontStyle=1;size=45;" vertex="1" parent="1">
        <mxGeometry x="1290" y="50" width="150" height="960" as="geometry" />
      </mxCell>

      <!-- Sequence Messages -->
      <mxCell id="sm1" value="1: Klik Widget Bantuan SPADA (KF-01)" style="html=1;verticalAlign=bottom;endArrow=block;strokeColor=#1A1008;" edge="1" parent="1">
        <mxGeometry relative="1" as="geometry"><mxPoint x="130" y="130" as="sourcePoint" /><mxPoint x="325" y="130" as="targetPoint" /></mxGeometry>
      </mxCell>
      <mxCell id="sm2" value="2: POST /api/widget/open (Bearer Token, Context)" style="html=1;verticalAlign=bottom;endArrow=block;strokeColor=#1A1008;" edge="1" parent="1">
        <mxGeometry relative="1" as="geometry"><mxPoint x="325" y="165" as="sourcePoint" /><mxPoint x="525" y="165" as="targetPoint" /></mxGeometry>
      </mxCell>
      <mxCell id="sm3" value="3: Return OperationalStatus (24h) + ActiveSession + FAQs" style="html=1;verticalAlign=bottom;endArrow=open;dashed=1;strokeColor=#5E7D5E;" edge="1" parent="1">
        <mxGeometry relative="1" as="geometry"><mxPoint x="525" y="200" as="sourcePoint" /><mxPoint x="325" y="200" as="targetPoint" /></mxGeometry>
      </mxCell>

      <mxCell id="sm4" value="4: Kirim Pertanyaan Kendala (KF-05)" style="html=1;verticalAlign=bottom;endArrow=block;strokeColor=#1A1008;" edge="1" parent="1">
        <mxGeometry relative="1" as="geometry"><mxPoint x="130" y="250" as="sourcePoint" /><mxPoint x="325" y="250" as="targetPoint" /></mxGeometry>
      </mxCell>
      <mxCell id="sm5" value="5: POST /api/chatbot/sessions/{uuid}/messages" style="html=1;verticalAlign=bottom;endArrow=block;strokeColor=#1A1008;" edge="1" parent="1">
        <mxGeometry relative="1" as="geometry"><mxPoint x="325" y="285" as="sourcePoint" /><mxPoint x="525" y="285" as="targetPoint" /></mxGeometry>
      </mxCell>
      <mxCell id="sm6" value="6: processUserMessage(session, text, locale)" style="html=1;verticalAlign=bottom;endArrow=block;strokeColor=#8C6C16;" edge="1" parent="1">
        <mxGeometry relative="1" as="geometry"><mxPoint x="525" y="320" as="sourcePoint" /><mxPoint x="735" y="320" as="targetPoint" /></mxGeometry>
      </mxCell>
      <mxCell id="sm7" value="7: Query Published FAQs &amp; Save Encrypted Message (KN-05)" style="html=1;verticalAlign=bottom;endArrow=block;strokeColor=#1A1008;" edge="1" parent="1">
        <mxGeometry relative="1" as="geometry"><mxPoint x="735" y="355" as="sourcePoint" /><mxPoint x="1155" y="355" as="targetPoint" /></mxGeometry>
      </mxCell>
      <mxCell id="sm8" value="8: Return Bot Reply + Steps + Confidence Score (&lt;= 5 dtk KN-03)" style="html=1;verticalAlign=bottom;endArrow=open;dashed=1;strokeColor=#5E7D5E;" edge="1" parent="1">
        <mxGeometry relative="1" as="geometry"><mxPoint x="735" y="400" as="sourcePoint" /><mxPoint x="325" y="400" as="targetPoint" /></mxGeometry>
      </mxCell>

      <!-- Handover & Auto Classification -->
      <mxCell id="sm9" value="9: Klik 'Hubungi Petugas' / Handover (KF-06)" style="html=1;verticalAlign=bottom;endArrow=block;strokeColor=#8C6C16;fontStyle=1;" edge="1" parent="1">
        <mxGeometry relative="1" as="geometry"><mxPoint x="130" y="460" as="sourcePoint" /><mxPoint x="325" y="460" as="targetPoint" /></mxGeometry>
      </mxCell>
      <mxCell id="sm10" value="10: POST /api/chatbot/sessions/{uuid}/handover" style="html=1;verticalAlign=bottom;endArrow=block;strokeColor=#8C6C16;" edge="1" parent="1">
        <mxGeometry relative="1" as="geometry"><mxPoint x="325" y="495" as="sourcePoint" /><mxPoint x="525" y="495" as="targetPoint" /></mxGeometry>
      </mxCell>
      <mxCell id="sm11" value="11: handoverToTicket(session, user)" style="html=1;verticalAlign=bottom;endArrow=block;strokeColor=#8C6C16;" edge="1" parent="1">
        <mxGeometry relative="1" as="geometry"><mxPoint x="525" y="530" as="sourcePoint" /><mxPoint x="735" y="530" as="targetPoint" /></mxGeometry>
      </mxCell>
      <mxCell id="sm12" value="12: classify(subject, compiledTranscript) [KF-07 &amp; KN-01]" style="html=1;verticalAlign=bottom;endArrow=block;strokeColor=#8C6C16;" edge="1" parent="1">
        <mxGeometry relative="1" as="geometry"><mxPoint x="735" y="565" as="sourcePoint" /><mxPoint x="945" y="565" as="targetPoint" /></mxGeometry>
      </mxCell>
      <mxCell id="sm13" value="13: Return Category, Priority (URGENT), SLA Target (&lt;15m)" style="html=1;verticalAlign=bottom;endArrow=open;dashed=1;strokeColor=#8C6C16;" edge="1" parent="1">
        <mxGeometry relative="1" as="geometry"><mxPoint x="945" y="600" as="sourcePoint" /><mxPoint x="735" y="600" as="targetPoint" /></mxGeometry>
      </mxCell>
      <mxCell id="sm14" value="14: INSERT Ticket (SPD-YYYY-XXXX) + History + Notification" style="html=1;verticalAlign=bottom;endArrow=block;strokeColor=#1A1008;" edge="1" parent="1">
        <mxGeometry relative="1" as="geometry"><mxPoint x="735" y="640" as="sourcePoint" /><mxPoint x="1155" y="640" as="targetPoint" /></mxGeometry>
      </mxCell>
      <mxCell id="sm15" value="15: Tampilkan Tiket Baru &amp; Status 'Submitted' (KF-03)" style="html=1;verticalAlign=bottom;endArrow=open;dashed=1;strokeColor=#5E7D5E;" edge="1" parent="1">
        <mxGeometry relative="1" as="geometry"><mxPoint x="525" y="680" as="sourcePoint" /><mxPoint x="130" y="680" as="targetPoint" /></mxGeometry>
      </mxCell>

      <!-- Officer Handling & Status Change Notification -->
      <mxCell id="sm16" value="16: PATCH /api/tickets/{id}/status (status='In Progress', note)" style="html=1;verticalAlign=bottom;endArrow=block;strokeColor=#1A1008;fontStyle=1;" edge="1" parent="1">
        <mxGeometry relative="1" as="geometry"><mxPoint x="1365" y="745" as="sourcePoint" /><mxPoint x="525" y="745" as="targetPoint" /></mxGeometry>
      </mxCell>
      <mxCell id="sm17" value="17: Record first_responded_at (KN-01) + TicketStatusHistory + Notification (KF-04)" style="html=1;verticalAlign=bottom;endArrow=block;strokeColor=#1A1008;" edge="1" parent="1">
        <mxGeometry relative="1" as="geometry"><mxPoint x="525" y="790" as="sourcePoint" /><mxPoint x="1155" y="790" as="targetPoint" /></mxGeometry>
      </mxCell>
      <mxCell id="sm18" value="18: Notifikasi Perubahan Status &amp; Balasan Tampil ke Pelapor (KF-04)" style="html=1;verticalAlign=bottom;endArrow=open;dashed=1;strokeColor=#8C6C16;fontStyle=1;" edge="1" parent="1">
        <mxGeometry relative="1" as="geometry"><mxPoint x="525" y="845" as="sourcePoint" /><mxPoint x="130" y="845" as="targetPoint" /></mxGeometry>
      </mxCell>
    </root>
  </mxGraphModel>
</diagram>
</mxfile>
```

---

## 4. Class Diagram (Struktur Model Eloquent, Relasi Database, & Domain Service Layer)

**File**: `docs/uml/04_Class_Diagram.drawio`

```xml
<?xml version="1.0" encoding="UTF-8"?>
<mxfile host="app.diagrams.net" modified="2026-11-09T15:10:00.000Z" agent="SPADA-UNG-UML-Generator" version="24.7.17" type="device">
<diagram id="uml-class" name="4. Class Diagram">
  <mxGraphModel dx="1500" dy="1000" grid="1" gridSize="10" guides="1" tooltips="1" connect="1" arrows="1" fold="1" page="1" pageScale="1" pageWidth="1750" pageHeight="1200" math="0" shadow="0">
    <root>
      <mxCell id="0" />
      <mxCell id="1" parent="0" />

      <!-- Class: User -->
      <mxCell id="cls_user" value="&lt;b&gt;User&lt;/b&gt;&#xa;&lt;hr&gt;+ id: bigint&#xa;+ identity_number: string (unique)&#xa;+ name: string&#xa;+ email: string (unique)&#xa;+ role: enum(mahasiswa, dosen, petugas_l1, admin_l2, pimpinan)&#xa;+ faculty: string?&#xa;+ study_program: string?&#xa;+ preferred_locale: string&#xa;+ password: string (hashed)&#xa;&lt;hr&gt;+ permissionsMatrix(): array&#xa;+ canUseChatbotAndCreateTicket(): bool&#xa;+ canViewAllTickets(): bool&#xa;+ canUpdateAndReplyTickets(): bool&#xa;+ canViewAnalytics(): bool&#xa;+ canManageSystemConfig(): bool&#xa;+ maskedIdentityNumber(): string" style="verticalAlign=top;align=left;overflow=fill;html=1;whiteSpace=wrap;fillColor=#FFFFFF;strokeColor=#1A1008;spacingLeft=8;spacingRight=8;spacingTop=6;" vertex="1" parent="1">
        <mxGeometry x="60" y="60" width="350" height="280" as="geometry" />
      </mxCell>

      <!-- Class: TicketCategory -->
      <mxCell id="cls_category" value="&lt;b&gt;TicketCategory&lt;/b&gt;&#xa;&lt;hr&gt;+ id: bigint&#xa;+ slug: string (unique)&#xa;+ name_id: string&#xa;+ name_en: string&#xa;+ description_id: text?&#xa;+ default_priority: string&#xa;+ keywords_id: json&#xa;+ keywords_en: json&#xa;+ sla_first_response_minutes: int&#xa;+ is_active: boolean&#xa;&lt;hr&gt;+ localizedName(locale): string&#xa;+ toLocalizedArray(locale): array" style="verticalAlign=top;align=left;overflow=fill;html=1;whiteSpace=wrap;fillColor=#FFFFFF;strokeColor=#1A1008;spacingLeft=8;spacingRight=8;spacingTop=6;" vertex="1" parent="1">
        <mxGeometry x="520" y="60" width="300" height="230" as="geometry" />
      </mxCell>

      <!-- Class: Faq -->
      <mxCell id="cls_faq" value="&lt;b&gt;Faq&lt;/b&gt;&#xa;&lt;hr&gt;+ id: bigint&#xa;+ ticket_category_id: bigint? (FK)&#xa;+ slug: string (unique)&#xa;+ question_id: string&#xa;+ question_en: string&#xa;+ answer_id: text&#xa;+ answer_en: text&#xa;+ steps_id: json&#xa;+ steps_en: json&#xa;+ keywords_id: json&#xa;+ view_count: int&#xa;+ helpful_count: int&#xa;+ is_published: boolean&#xa;&lt;hr&gt;+ localizedQuestion(locale): string&#xa;+ localizedAnswer(locale): string&#xa;+ localizedSteps(locale): array" style="verticalAlign=top;align=left;overflow=fill;html=1;whiteSpace=wrap;fillColor=#FFFBF0;strokeColor=#8C6C16;spacingLeft=8;spacingRight=8;spacingTop=6;" vertex="1" parent="1">
        <mxGeometry x="930" y="60" width="310" height="270" as="geometry" />
      </mxCell>

      <!-- Class: SystemSetting -->
      <mxCell id="cls_setting" value="&lt;b&gt;SystemSetting&lt;/b&gt;&#xa;&lt;hr&gt;+ id: bigint&#xa;+ key: string (unique)&#xa;+ value: text&#xa;+ type: string&#xa;+ description_id: string&#xa;+ updated_by: bigint? (FK)&#xa;&lt;hr&gt;+ {static} getValue(key, default): mixed&#xa;+ {static} setValue(key, val, userId): self" style="verticalAlign=top;align=left;overflow=fill;html=1;whiteSpace=wrap;fillColor=#EDE3D6;strokeColor=#1A1008;spacingLeft=8;spacingRight=8;spacingTop=6;" vertex="1" parent="1">
        <mxGeometry x="1330" y="60" width="310" height="190" as="geometry" />
      </mxCell>

      <!-- Class: ChatbotSession -->
      <mxCell id="cls_chat_sess" value="&lt;b&gt;ChatbotSession&lt;/b&gt;&#xa;&lt;hr&gt;+ id: bigint&#xa;+ session_uuid: uuid (unique)&#xa;+ user_id: bigint (FK)&#xa;+ spada_page_context: string?&#xa;+ spada_course_name: string?&#xa;+ locale: string&#xa;+ status: enum(active, resolved_by_bot, handed_over_to_ticket, closed)&#xa;+ last_confidence_score: float?&#xa;+ escalated_ticket_id: bigint? (FK)&#xa;+ handed_over_at: timestamp?&#xa;&lt;hr&gt;+ messages(): HasMany&lt;ChatbotMessage&gt;&#xa;+ escalatedTicket(): BelongsTo&lt;Ticket&gt;" style="verticalAlign=top;align=left;overflow=fill;html=1;whiteSpace=wrap;fillColor=#FFFFFF;strokeColor=#1A1008;spacingLeft=8;spacingRight=8;spacingTop=6;" vertex="1" parent="1">
        <mxGeometry x="60" y="420" width="350" height="240" as="geometry" />
      </mxCell>

      <!-- Class: ChatbotMessage -->
      <mxCell id="cls_chat_msg" value="&lt;b&gt;ChatbotMessage&lt;/b&gt;&#xa;&lt;hr&gt;+ id: bigint&#xa;+ chatbot_session_id: bigint (FK)&#xa;+ sender_type: enum(user, bot, system)&#xa;+ message_encrypted: text (AES-256)&#xa;+ matched_faq_id: bigint? (FK)&#xa;+ confidence_score: float?&#xa;+ suggest_handover: boolean&#xa;+ is_helpful: boolean?&#xa;+ metadata: json&#xa;&lt;hr&gt;+ getMessageAttribute(): string&#xa;+ getMaskedMessageAttribute(): string" style="verticalAlign=top;align=left;overflow=fill;html=1;whiteSpace=wrap;fillColor=#FFFFFF;strokeColor=#1A1008;spacingLeft=8;spacingRight=8;spacingTop=6;" vertex="1" parent="1">
        <mxGeometry x="60" y="730" width="350" height="230" as="geometry" />
      </mxCell>

      <!-- Class: Ticket -->
      <mxCell id="cls_ticket" value="&lt;b&gt;Ticket&lt;/b&gt;&#xa;&lt;hr&gt;+ id: bigint&#xa;+ ticket_number: string (SPD-YYYY-XXXX)&#xa;+ reporter_id: bigint (FK)&#xa;+ ticket_category_id: bigint? (FK)&#xa;+ assigned_to_id: bigint? (FK)&#xa;+ chatbot_session_id: bigint? (FK)&#xa;+ subject: string&#xa;+ description_encrypted: text (AES-256)&#xa;+ spada_course_context: string?&#xa;+ priority: enum(urgent, high, medium, low)&#xa;+ priority_reason: string?&#xa;+ auto_classified: boolean&#xa;+ classification_confidence: float?&#xa;+ status: enum(Submitted, In Review, In Progress, Resolved, Closed)&#xa;+ support_tier: enum(L1, L2)&#xa;+ first_response_due_at: timestamp?&#xa;+ first_responded_at: timestamp?&#xa;+ resolved_at: timestamp?&#xa;&lt;hr&gt;+ getFirstResponseMinutesAttribute(): int?&#xa;+ isFirstResponseWithinTarget(): bool?" style="verticalAlign=top;align=left;overflow=fill;html=1;whiteSpace=wrap;fillColor=#FFFBF0;strokeColor=#8C6C16;spacingLeft=8;spacingRight=8;spacingTop=6;" vertex="1" parent="1">
        <mxGeometry x="500" y="380" width="380" height="360" as="geometry" />
      </mxCell>

      <!-- Class: TicketReply -->
      <mxCell id="cls_reply" value="&lt;b&gt;TicketReply&lt;/b&gt;&#xa;&lt;hr&gt;+ id: bigint&#xa;+ ticket_id: bigint (FK)&#xa;+ user_id: bigint (FK)&#xa;+ message_encrypted: text (AES-256)&#xa;+ is_internal_note: boolean&#xa;+ created_at: timestamp&#xa;&lt;hr&gt;+ getMessageAttribute(): string" style="verticalAlign=top;align=left;overflow=fill;html=1;whiteSpace=wrap;fillColor=#FFFFFF;strokeColor=#1A1008;spacingLeft=8;spacingRight=8;spacingTop=6;" vertex="1" parent="1">
        <mxGeometry x="500" y="810" width="320" height="170" as="geometry" />
      </mxCell>

      <!-- Class: TicketStatusHistory -->
      <mxCell id="cls_history" value="&lt;b&gt;TicketStatusHistory&lt;/b&gt;&#xa;&lt;hr&gt;+ id: bigint&#xa;+ ticket_id: bigint (FK)&#xa;+ changed_by_id: bigint? (FK)&#xa;+ old_status: string?&#xa;+ new_status: string&#xa;+ support_tier: string&#xa;+ note: text?&#xa;+ created_at: timestamp" style="verticalAlign=top;align=left;overflow=fill;html=1;whiteSpace=wrap;fillColor=#FFFFFF;strokeColor=#1A1008;spacingLeft=8;spacingRight=8;spacingTop=6;" vertex="1" parent="1">
        <mxGeometry x="960" y="400" width="300" height="180" as="geometry" />
      </mxCell>

      <!-- Class: TicketNotification -->
      <mxCell id="cls_notif" value="&lt;b&gt;TicketNotification&lt;/b&gt;&#xa;&lt;hr&gt;+ id: bigint&#xa;+ user_id: bigint (FK)&#xa;+ ticket_id: bigint (FK)&#xa;+ type: string&#xa;+ old_status: string?&#xa;+ new_status: string?&#xa;+ title_id: string&#xa;+ message_id: text&#xa;+ is_read: boolean&#xa;+ read_at: timestamp?&#xa;&lt;hr&gt;+ toLocalizedArray(locale): array" style="verticalAlign=top;align=left;overflow=fill;html=1;whiteSpace=wrap;fillColor=#FFFFFF;strokeColor=#1A1008;spacingLeft=8;spacingRight=8;spacingTop=6;" vertex="1" parent="1">
        <mxGeometry x="960" y="640" width="300" height="230" as="geometry" />
      </mxCell>

      <!-- Domain Services Box -->
      <mxCell id="cls_services" value="&lt;b&gt;&amp;lt;&amp;lt;Service Layer&amp;gt;&amp;gt; Domain Services&lt;/b&gt;&#xa;&lt;hr&gt;&lt;b&gt;ChatbotService&lt;/b&gt;&#xa;+ processUserMessage(session, text, locale): array&#xa;+ handoverToTicket(session, user, ...): Ticket&#xa;+ matchBestFaq(lowerText, locale): array&#xa;+ maybeEnhanceWithGemini(...): string?&#xa;+ answerOpenQuestionWithAi(...): string?&#xa;&lt;hr&gt;&lt;b&gt;TicketClassificationService&lt;/b&gt;&#xa;+ classify(subject, description, categoryId): array&#xa;&lt;hr&gt;&lt;b&gt;TicketNotificationService&lt;/b&gt;&#xa;+ recordStatusChangeAndNotify(ticket, actor, ...): TicketNotification&#xa;&lt;hr&gt;&lt;b&gt;OperationalHoursService&lt;/b&gt;&#xa;+ getOperationalStatus(now, locale): array&#xa;+ isFormalWorkHours(now): bool" style="verticalAlign=top;align=left;overflow=fill;html=1;whiteSpace=wrap;fillColor=#EDE3D6;strokeColor=#1A1008;spacingLeft=8;spacingRight=8;spacingTop=6;" vertex="1" parent="1">
        <mxGeometry x="1320" y="380" width="360" height="330" as="geometry" />
      </mxCell>

      <!-- Associations -->
      <mxCell id="rel1" value="1..*" style="endArrow=open;html=1;strokeColor=#1A1008;" edge="1" parent="1" source="cls_user" target="cls_chat_sess"><mxGeometry relative="1" as="geometry" /></mxCell>
      <mxCell id="rel2" value="1..*" style="endArrow=open;html=1;strokeColor=#1A1008;" edge="1" parent="1" source="cls_chat_sess" target="cls_chat_msg"><mxGeometry relative="1" as="geometry" /></mxCell>
      <mxCell id="rel3" value="1..*" style="endArrow=open;html=1;strokeColor=#1A1008;" edge="1" parent="1" source="cls_user" target="cls_ticket"><mxGeometry relative="1" as="geometry" /></mxCell>
      <mxCell id="rel4" value="1..*" style="endArrow=open;html=1;strokeColor=#1A1008;" edge="1" parent="1" source="cls_category" target="cls_ticket"><mxGeometry relative="1" as="geometry" /></mxCell>
      <mxCell id="rel5" value="1..*" style="endArrow=open;html=1;strokeColor=#8C6C16;" edge="1" parent="1" source="cls_category" target="cls_faq"><mxGeometry relative="1" as="geometry" /></mxCell>
      <mxCell id="rel6" value="0..1" style="endArrow=open;html=1;strokeColor=#8C6C16;" edge="1" parent="1" source="cls_chat_sess" target="cls_ticket"><mxGeometry relative="1" as="geometry" /></mxCell>
      <mxCell id="rel7" value="1..*" style="endArrow=open;html=1;strokeColor=#1A1008;" edge="1" parent="1" source="cls_ticket" target="cls_reply"><mxGeometry relative="1" as="geometry" /></mxCell>
      <mxCell id="rel8" value="1..*" style="endArrow=open;html=1;strokeColor=#1A1008;" edge="1" parent="1" source="cls_ticket" target="cls_history"><mxGeometry relative="1" as="geometry" /></mxCell>
      <mxCell id="rel9" value="1..*" style="endArrow=open;html=1;strokeColor=#1A1008;" edge="1" parent="1" source="cls_ticket" target="cls_notif"><mxGeometry relative="1" as="geometry" /></mxCell>
      <mxCell id="rel10" value="uses" style="endArrow=open;dashed=1;html=1;strokeColor=#8C6C16;" edge="1" parent="1" source="cls_services" target="cls_ticket"><mxGeometry relative="1" as="geometry" /></mxCell>
      <mxCell id="rel11" value="uses" style="endArrow=open;dashed=1;html=1;strokeColor=#8C6C16;" edge="1" parent="1" source="cls_services" target="cls_faq"><mxGeometry relative="1" as="geometry" /></mxCell>
    </root>
  </mxGraphModel>
</diagram>
</mxfile>
```

---

## 5. State Machine Diagram (Siklus Hidup Status Sesi Chatbot & Siklus Hidup Status Tiket)

**File**: `docs/uml/05_State_Machine_Diagram.drawio`

```xml
<?xml version="1.0" encoding="UTF-8"?>
<mxfile host="app.diagrams.net" modified="2026-11-09T15:10:00.000Z" agent="SPADA-UNG-UML-Generator" version="24.7.17" type="device">
<diagram id="uml-state" name="5. State Machine Diagram">
  <mxGraphModel dx="1400" dy="900" grid="1" gridSize="10" guides="1" tooltips="1" connect="1" arrows="1" fold="1" page="1" pageScale="1" pageWidth="1500" pageHeight="950" math="0" shadow="0">
    <root>
      <mxCell id="0" />
      <mxCell id="1" parent="0" />

      <!-- Frame 1: Chatbot Session State Machine -->
      <mxCell id="grp_chat" value="A. State Machine Sesi Asisten Virtual (ChatbotSession)" style="rounded=0;whiteSpace=wrap;html=1;verticalAlign=top;fontStyle=1;fontSize=13;fillColor=#FAF7F2;strokeColor=#1A1008;spacingTop=8;" vertex="1" parent="1">
        <mxGeometry x="60" y="50" width="1360" height="320" as="geometry" />
      </mxCell>

      <mxCell id="st_c_start" value="" style="ellipse;html=1;shape=startState;fillColor=#1A1008;strokeColor=#1A1008;" vertex="1" parent="1">
        <mxGeometry x="110" y="192" width="36" height="36" as="geometry" />
      </mxCell>
      <mxCell id="st_c_active" value="&lt;b&gt;active&lt;/b&gt;&#xa;---&#xa;entry / Kirim pesan sambutan 24 jam&#xa;do / Pencocokan FAQ &amp; respons Gemini AI" style="rounded=1;whiteSpace=wrap;html=1;fillColor=#FFFFFF;strokeColor=#1A1008;strokeWidth=1.5;" vertex="1" parent="1">
        <mxGeometry x="240" y="165" width="270" height="90" as="geometry" />
      </mxCell>
      <mxCell id="st_c_resolved" value="&lt;b&gt;resolved_by_bot&lt;/b&gt;&#xa;---&#xa;entry / Increment helpful_count FAQ&#xa;do / Kendala selesai mandiri tanpa tiket" style="rounded=1;whiteSpace=wrap;html=1;fillColor=#EDE3D6;strokeColor=#5E7D5E;strokeWidth=1.5;" vertex="1" parent="1">
        <mxGeometry x="680" y="95" width="290" height="85" as="geometry" />
      </mxCell>
      <mxCell id="st_c_handover" value="&lt;b&gt;handed_over_to_ticket&lt;/b&gt;&#xa;---&#xa;entry / Jalankan klasifikasi otomatis (KF-07)&#xa;exit / Buat objek Ticket (SPD-YYYY-XXXX)" style="rounded=1;whiteSpace=wrap;html=1;fillColor=#FFFBF0;strokeColor=#8C6C16;strokeWidth=1.5;" vertex="1" parent="1">
        <mxGeometry x="680" y="230" width="290" height="90" as="geometry" />
      </mxCell>
      <mxCell id="st_c_end" value="" style="ellipse;html=1;shape=endState;fillColor=#1A1008;strokeColor=#1A1008;" vertex="1" parent="1">
        <mxGeometry x="1160" y="192" width="36" height="36" as="geometry" />
      </mxCell>

      <mxCell id="se1" value="POST /widget/open" style="edgeStyle=orthogonalEdgeStyle;html=1;strokeColor=#1A1008;" edge="1" parent="1" source="st_c_start" target="st_c_active"><mxGeometry relative="1" as="geometry" /></mxCell>
      <mxCell id="se2" value="Feedback: Ya, Membantu&#xa;[is_helpful == true]" style="edgeStyle=orthogonalEdgeStyle;html=1;strokeColor=#5E7D5E;fontStyle=1;" edge="1" parent="1" source="st_c_active" target="st_c_resolved"><mxGeometry relative="1" as="geometry" /></mxCell>
      <mxCell id="se3" value="Klik 'Hubungi Petugas'&#xa;[confidence &lt; 0.55 / handover]" style="edgeStyle=orthogonalEdgeStyle;html=1;strokeColor=#8C6C16;fontStyle=1;" edge="1" parent="1" source="st_c_active" target="st_c_handover"><mxGeometry relative="1" as="geometry" /></mxCell>
      <mxCell id="se4" style="edgeStyle=orthogonalEdgeStyle;html=1;strokeColor=#1A1008;" edge="1" parent="1" source="st_c_resolved" target="st_c_end"><mxGeometry relative="1" as="geometry" /></mxCell>
      <mxCell id="se5" style="edgeStyle=orthogonalEdgeStyle;html=1;strokeColor=#1A1008;" edge="1" parent="1" source="st_c_handover" target="st_c_end"><mxGeometry relative="1" as="geometry" /></mxCell>

      <!-- Frame 2: Ticket Lifecycle State Machine -->
      <mxCell id="grp_ticket" value="B. State Machine Siklus Hidup Tiket Laporan (Ticket Status &amp; Tier)" style="rounded=0;whiteSpace=wrap;html=1;verticalAlign=top;fontStyle=1;fontSize=13;fillColor=#FAF7F2;strokeColor=#1A1008;spacingTop=8;" vertex="1" parent="1">
        <mxGeometry x="60" y="420" width="1360" height="460" as="geometry" />
      </mxCell>

      <mxCell id="st_t_start" value="" style="ellipse;html=1;shape=startState;fillColor=#1A1008;strokeColor=#1A1008;" vertex="1" parent="1">
        <mxGeometry x="100" y="592" width="36" height="36" as="geometry" />
      </mxCell>
      <mxCell id="st_t_sub" value="&lt;b&gt;Submitted (Diajukan)&lt;/b&gt;&#xa;---&#xa;entry / Auto-classify Kategori &amp; Prioritas&#xa;entry / Set SLA first_response_due_at&#xa;entry / Kirim Notifikasi Pembuatan (KF-04)" style="rounded=1;whiteSpace=wrap;html=1;fillColor=#FFFFFF;strokeColor=#1A1008;strokeWidth=1.5;" vertex="1" parent="1">
        <mxGeometry x="210" y="560" width="250" height="100" as="geometry" />
      </mxCell>
      <mxCell id="st_t_rev" value="&lt;b&gt;In Review (Ditinjau)&lt;/b&gt;&#xa;---&#xa;entry / Catat first_responded_at (KN-01)&#xa;do / Verifikasi kelengkapan laporan oleh L1" style="rounded=1;whiteSpace=wrap;html=1;fillColor=#FFFFFF;strokeColor=#1A1008;strokeWidth=1.5;" vertex="1" parent="1">
        <mxGeometry x="550" y="470" width="250" height="90" as="geometry" />
      </mxCell>
      <mxCell id="st_t_prog" value="&lt;b&gt;In Progress (Diproses L1 / L2)&lt;/b&gt;&#xa;---&#xa;entry / Catat first_responded_at bila belum&#xa;do / Penanganan teknis &amp; korespondensi&#xa;do / Eskalasi support_tier = L2 bila berat" style="rounded=1;whiteSpace=wrap;html=1;fillColor=#FFFBF0;strokeColor=#8C6C16;strokeWidth=1.5;" vertex="1" parent="1">
        <mxGeometry x="550" y="650" width="260" height="105" as="geometry" />
      </mxCell>
      <mxCell id="st_t_res" value="&lt;b&gt;Resolved (Selesai)&lt;/b&gt;&#xa;---&#xa;entry / Set timestamp resolved_at&#xa;entry / Kirim Notifikasi Selesai ke Pelapor" style="rounded=1;whiteSpace=wrap;html=1;fillColor=#EDE3D6;strokeColor=#5E7D5E;strokeWidth=1.5;" vertex="1" parent="1">
        <mxGeometry x="920" y="560" width="240" height="95" as="geometry" />
      </mxCell>
      <mxCell id="st_t_closed" value="&lt;b&gt;Closed (Ditutup)&lt;/b&gt;&#xa;---&#xa;entry / Set timestamp closed_at&#xa;do / Arsipkan &amp; Anonimisasi Analitik (KN-05)" style="rounded=1;whiteSpace=wrap;html=1;fillColor=#1A1008;fontColor=#F5EFE7;strokeColor=#1A1008;strokeWidth=1.5;" vertex="1" parent="1">
        <mxGeometry x="1190" y="560" width="200" height="95" as="geometry" />
      </mxCell>

      <mxCell id="te1" value="Buat Tiket / Handover" style="edgeStyle=orthogonalEdgeStyle;html=1;strokeColor=#1A1008;" edge="1" parent="1" source="st_t_start" target="st_t_sub"><mxGeometry relative="1" as="geometry" /></mxCell>
      <mxCell id="te2" value="Ditinjau Petugas" style="edgeStyle=orthogonalEdgeStyle;html=1;strokeColor=#1A1008;" edge="1" parent="1" source="st_t_sub" target="st_t_rev"><mxGeometry relative="1" as="geometry" /></mxCell>
      <mxCell id="te3" value="Langsung Diproses" style="edgeStyle=orthogonalEdgeStyle;html=1;strokeColor=#8C6C16;" edge="1" parent="1" source="st_t_sub" target="st_t_prog"><mxGeometry relative="1" as="geometry" /></mxCell>
      <mxCell id="te4" value="Tindak Lanjut Teknis" style="edgeStyle=orthogonalEdgeStyle;html=1;strokeColor=#8C6C16;" edge="1" parent="1" source="st_t_rev" target="st_t_prog"><mxGeometry relative="1" as="geometry" /></mxCell>
      <mxCell id="te5" value="Solusi Diterapkan" style="edgeStyle=orthogonalEdgeStyle;html=1;strokeColor=#5E7D5E;fontStyle=1;" edge="1" parent="1" source="st_t_prog" target="st_t_res"><mxGeometry relative="1" as="geometry" /></mxCell>
      <mxCell id="te6" value="Verifikasi Akhir" style="edgeStyle=orthogonalEdgeStyle;html=1;strokeColor=#1A1008;fontStyle=1;" edge="1" parent="1" source="st_t_res" target="st_t_closed"><mxGeometry relative="1" as="geometry" /></mxCell>
    </root>
  </mxGraphModel>
</diagram>
</mxfile>
```

---

## 6. Component & Deployment Diagram (Arsitektur Fisik Next.js Port 3000, Laravel 12 API Port 8000, SQLite AES-256, & Gemini Cloud)

**File**: `docs/uml/06_Component_Deployment_Diagram.drawio`

```xml
<?xml version="1.0" encoding="UTF-8"?>
<mxfile host="app.diagrams.net" modified="2026-11-09T15:10:00.000Z" agent="SPADA-UNG-UML-Generator" version="24.7.17" type="device">
<diagram id="uml-component-deployment" name="6. Component &amp; Deployment Diagram">
  <mxGraphModel dx="1450" dy="900" grid="1" gridSize="10" guides="1" tooltips="1" connect="1" arrows="1" fold="1" page="1" pageScale="1" pageWidth="1600" pageHeight="950" math="0" shadow="0">
    <root>
      <mxCell id="0" />
      <mxCell id="1" parent="0" />

      <!-- Node 1: Client Browser -->
      <mxCell id="node_client" value="&lt;&lt;device&gt;&gt;&#xa;Peramban Pengguna (Desktop / Mobile Browser)" style="verticalAlign=top;align=left;spacingLeft=10;spacingTop=8;fontStyle=1;fontSize=13;fillColor=#FAF7F2;strokeColor=#1A1008;strokeWidth=2;" vertex="1" parent="1">
        <mxGeometry x="60" y="60" width="380" height="360" as="geometry" />
      </mxCell>
      <mxCell id="cmp_login" value="&lt;&lt;component&gt;&gt;&#xa;Modul Autentikasi &amp; SSO Portal" style="rounded=1;whiteSpace=wrap;html=1;fillColor=#FFFFFF;strokeColor=#1A1008;" vertex="1" parent="1">
        <mxGeometry x="100" y="120" width="300" height="60" as="geometry" />
      </mxCell>
      <mxCell id="cmp_widget" value="&lt;&lt;component&gt;&gt;&#xa;SpadaWidgetDrawer (Floating Widget KF-01)" style="rounded=1;whiteSpace=wrap;html=1;fillColor=#FFFBF0;strokeColor=#8C6C16;fontStyle=1;" vertex="1" parent="1">
        <mxGeometry x="100" y="205" width="300" height="60" as="geometry" />
      </mxCell>
      <mxCell id="cmp_console" value="&lt;&lt;component&gt;&gt;&#xa;Workspace Role (Civitas / Konsol L1-L2 / Eksekutif)" style="rounded=1;whiteSpace=wrap;html=1;fillColor=#FFFFFF;strokeColor=#1A1008;" vertex="1" parent="1">
        <mxGeometry x="100" y="290" width="300" height="60" as="geometry" />
      </mxCell>

      <!-- Node 2: Next.js Frontend Server -->
      <mxCell id="node_next" value="&lt;&lt;executionEnvironment&gt;&gt;&#xa;Node.js / Next.js 16 App Router Server (Port 3000)" style="verticalAlign=top;align=left;spacingLeft=10;spacingTop=8;fontStyle=1;fontSize=13;fillColor=#EDE3D6;strokeColor=#1A1008;strokeWidth=2;" vertex="1" parent="1">
        <mxGeometry x="60" y="510" width="380" height="260" as="geometry" />
      </mxCell>
      <mxCell id="cmp_proxy" value="&lt;&lt;component&gt;&gt;&#xa;Next.js API Rewrite Proxy (/api/:path*)" style="rounded=1;whiteSpace=wrap;html=1;fillColor=#FFFFFF;strokeColor=#1A1008;fontStyle=1;" vertex="1" parent="1">
        <mxGeometry x="100" y="580" width="300" height="65" as="geometry" />
      </mxCell>
      <mxCell id="cmp_i18n" value="&lt;&lt;component&gt;&gt;&#xa;Bilingual Dictionary Engine (ID / EN - KN-06)" style="rounded=1;whiteSpace=wrap;html=1;fillColor=#FFFFFF;strokeColor=#1A1008;" vertex="1" parent="1">
        <mxGeometry x="100" y="670" width="300" height="65" as="geometry" />
      </mxCell>

      <!-- Node 3: Laravel 12 Backend API Server -->
      <mxCell id="node_laravel" value="&lt;&lt;executionEnvironment&gt;&gt;&#xa;PHP 8.4 / Laravel 12 REST API Server (Port 8000)" style="verticalAlign=top;align=left;spacingLeft=10;spacingTop=8;fontStyle=1;fontSize=13;fillColor=#FAF7F2;strokeColor=#1A1008;strokeWidth=2;" vertex="1" parent="1">
        <mxGeometry x="550" y="60" width="540" height="710" as="geometry" />
      </mxCell>
      <mxCell id="cmp_mw" value="&lt;&lt;component&gt;&gt;&#xa;Sanctum Auth + EnsureRolePermissionMiddleware (RBAC 5 Peran)&#xa;+ SetLocaleMiddleware (ID/EN)" style="rounded=1;whiteSpace=wrap;html=1;fillColor=#EDE3D6;strokeColor=#1A1008;fontStyle=1;" vertex="1" parent="1">
        <mxGeometry x="590" y="125" width="460" height="70" as="geometry" />
      </mxCell>
      <mxCell id="cmp_controllers" value="&lt;&lt;component&gt;&gt;&#xa;REST API Controllers&#xa;(Auth, Widget, Chatbot, Ticket, Faq, Notification, AnalyticsAndConfig)" style="rounded=1;whiteSpace=wrap;html=1;fillColor=#FFFFFF;strokeColor=#1A1008;" vertex="1" parent="1">
        <mxGeometry x="590" y="230" width="460" height="75" as="geometry" />
      </mxCell>
      <mxCell id="cmp_svc_chat" value="&lt;&lt;component&gt;&gt;&#xa;ChatbotService (Hybrid FAQ Scoring + RAG Grounding + Handover)" style="rounded=1;whiteSpace=wrap;html=1;fillColor=#FFFBF0;strokeColor=#8C6C16;fontStyle=1;" vertex="1" parent="1">
        <mxGeometry x="590" y="340" width="460" height="70" as="geometry" />
      </mxCell>
      <mxCell id="cmp_svc_class" value="&lt;&lt;component&gt;&gt;&#xa;TicketClassificationService (Auto Category, Priority &amp; SLA &lt; 15m)" style="rounded=1;whiteSpace=wrap;html=1;fillColor=#FFFBF0;strokeColor=#8C6C16;fontStyle=1;" vertex="1" parent="1">
        <mxGeometry x="590" y="440" width="460" height="70" as="geometry" />
      </mxCell>
      <mxCell id="cmp_svc_notif" value="&lt;&lt;component&gt;&gt;&#xa;TicketNotificationService &amp; OperationalHoursService (24/7 WITA)" style="rounded=1;whiteSpace=wrap;html=1;fillColor=#FFFFFF;strokeColor=#1A1008;" vertex="1" parent="1">
        <mxGeometry x="590" y="540" width="460" height="70" as="geometry" />
      </mxCell>
      <mxCell id="cmp_privacy" value="&lt;&lt;component&gt;&gt;&#xa;Eloquent AES-256 Field Encryption &amp; Anonymizer Engine (KN-05)" style="rounded=1;whiteSpace=wrap;html=1;fillColor=#EDE3D6;strokeColor=#1A1008;fontStyle=1;" vertex="1" parent="1">
        <mxGeometry x="590" y="640" width="460" height="70" as="geometry" />
      </mxCell>

      <!-- Node 4: Database & External AI Cloud -->
      <mxCell id="node_db" value="&lt;&lt;database&gt;&gt;&#xa;SQLite Relational Database&#xa;(database/database.sqlite)" style="shape=cylinder3;whiteSpace=wrap;html=1;boundedLbl=1;backgroundOutline=1;size=15;fillColor=#EDE3D6;strokeColor=#1A1008;fontStyle=1;fontSize=13;" vertex="1" parent="1">
        <mxGeometry x="1220" y="480" width="280" height="240" as="geometry" />
      </mxCell>
      <mxCell id="node_ai" value="&lt;&lt;cloud&gt;&gt;&#xa;Google Generative Language API&#xa;(Gemini 3 Flash / RAG LLM)" style="rounded=1;whiteSpace=wrap;html=1;fillColor=#FFFBF0;strokeColor=#5E7D5E;strokeWidth=2;fontStyle=1;fontSize=13;" vertex="1" parent="1">
        <mxGeometry x="1220" y="150" width="280" height="180" as="geometry" />
      </mxCell>

      <!-- Connections -->
      <mxCell id="ce1" value="HTTP / React CSR" style="edgeStyle=orthogonalEdgeStyle;html=1;strokeColor=#1A1008;strokeWidth=1.5;" edge="1" parent="1" source="node_client" target="node_next"><mxGeometry relative="1" as="geometry" /></mxCell>
      <mxCell id="ce2" value="REST JSON (/api/* + Bearer Token)" style="edgeStyle=orthogonalEdgeStyle;html=1;strokeColor=#1A1008;strokeWidth=1.5;fontStyle=1;" edge="1" parent="1" source="cmp_proxy" target="cmp_mw"><mxGeometry relative="1" as="geometry" /></mxCell>
      <mxCell id="ce3" style="edgeStyle=orthogonalEdgeStyle;html=1;strokeColor=#1A1008;" edge="1" parent="1" source="cmp_mw" target="cmp_controllers"><mxGeometry relative="1" as="geometry" /></mxCell>
      <mxCell id="ce4" style="edgeStyle=orthogonalEdgeStyle;html=1;strokeColor=#8C6C16;" edge="1" parent="1" source="cmp_controllers" target="cmp_svc_chat"><mxGeometry relative="1" as="geometry" /></mxCell>
      <mxCell id="ce5" value="HTTPS POST (Prompt + Verified FAQ)" style="edgeStyle=orthogonalEdgeStyle;html=1;strokeColor=#5E7D5E;strokeWidth=1.5;fontStyle=1;" edge="1" parent="1" source="cmp_svc_chat" target="node_ai"><mxGeometry relative="1" as="geometry" /></mxCell>
      <mxCell id="ce6" value="PDO / Encrypted Queries" style="edgeStyle=orthogonalEdgeStyle;html=1;strokeColor=#1A1008;strokeWidth=1.5;fontStyle=1;" edge="1" parent="1" source="cmp_privacy" target="node_db"><mxGeometry relative="1" as="geometry" /></mxCell>
    </root>
  </mxGraphModel>
</diagram>
</mxfile>
```

---

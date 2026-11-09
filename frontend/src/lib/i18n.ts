import { LocaleType } from "./types";

export const DICTIONARY: Record<
  LocaleType,
  {
    university: string;
    systemTitle: string;
    systemSubtitle: string;
    roleSimulationLabel: string;
    operational24h: string;
    workHoursActive: string;
    navCourseLms: string;
    navTickets: string;
    navOfficerDesk: string;
    navAnalyticsRbac: string;
    navKnowledgeConfig: string;
    openWidgetBtn: string;
    widgetHeaderTitle: string;
    widgetTabChat: string;
    widgetTabReport: string;
    widgetTabStatus: string;
    widgetTabNotif: string;
    handoverBannerText: string;
    handoverBtnLabel: string;
    accuracyQuestion: string;
    helpfulYes: string;
    helpfulNo: string;
    createTicketTitle: string;
    createTicketSubtitle: string;
    subjectLabel: string;
    categoryLabel: string;
    categoryAutoOption: string;
    descriptionLabel: string;
    submitTicketBtn: string;
    previewClassificationTitle: string;
    ticketListTitle: string;
    statusHistoryTitle: string;
    correspondenceTitle: string;
    sendReplyBtn: string;
    markAllReadBtn: string;
  }
> = {
  id: {
    university: "UNIVERSITAS NEGERI GORONTALO",
    systemTitle: "SPADA UNG — Layanan Bantuan Terpadu & Asisten Cerdas",
    systemSubtitle:
      "Sistem Pembelajaran Daring (Moodle LMS) • Modul Ticketing Helpdesk & AI Chatbot",
    roleSimulationLabel: "Simulasi Peran (Tabel 2.23):",
    operational24h: "Layanan Mandiri 24 Jam (KN-04)",
    workHoursActive: "Jam Kerja Formal + Bot 24 Jam (KN-04)",
    navCourseLms: "I. Lingkungan Kuliah SPADA & Widget (KF-01)",
    navTickets: "II. Pelaporan & Pelacakan Tiket (KF-03, KF-04, KF-07)",
    navOfficerDesk: "III. Meja Kerja Petugas L1 & L2",
    navAnalyticsRbac: "IV. Analitik Teranonimisasi & RBAC (KN-05 & Tabel 2.23)",
    navKnowledgeConfig: "V. Basis Pengetahuan FAQ & Parameter SLA (KF-05 & KN-01)",
    openWidgetBtn: "Widget Bantuan SPADA [KF-01]",
    widgetHeaderTitle: "Layanan Bantuan Tersemat SPADA UNG",
    widgetTabChat: "Asisten AI [KF-05]",
    widgetTabReport: "Buat Tiket [KF-07]",
    widgetTabStatus: "Lacak Status [KF-03]",
    widgetTabNotif: "Notifikasi [KF-04]",
    handoverBannerText: "Solusi belum menyelesaikan kendala? Teruskan ke petugas.",
    handoverBtnLabel: "Alihkan ke Petugas Manusia [KF-06]",
    accuracyQuestion: "Verifikasi keakuratan solusi (KN-03):",
    helpfulYes: "Akurat / Membantu",
    helpfulNo: "Tidak Sesuai",
    createTicketTitle: "Formulir Laporan Kendala & Klasifikasi Otomatis",
    createTicketSubtitle:
      "Kategori dan tingkat prioritas ditentukan secara otomatis melalui pencocokan kata kunci (IPO KF-07).",
    subjectLabel: "Subjek Laporan Kendala",
    categoryLabel: "Kategori Kendala (Opsional — Otomatis bila dikosongkan)",
    categoryAutoOption: "Deteksi Kategori Otomatis (Mesin IPO KF-07)",
    descriptionLabel: "Uraian Kronologi & Konteks Kendala",
    submitTicketBtn: "Ajukan Laporan Tiket Resmi",
    previewClassificationTitle: "Inspeksi Klasifikasi & Prioritas Otomatis [IPO KF-07]",
    ticketListTitle: "Daftar Tiket & Status Penanganan [KF-03]",
    statusHistoryTitle: "Kronologi Perubahan Status [KF-03]",
    correspondenceTitle: "Korespondensi Tiket (Terenkripsi AES-256 [KN-05])",
    sendReplyBtn: "Kirim Tanggapan",
    markAllReadBtn: "Tandai Semua Dibaca",
  },
  en: {
    university: "UNIVERSITAS NEGERI GORONTALO",
    systemTitle: "SPADA UNG — Integrated Helpdesk & Intelligent Assistant",
    systemSubtitle:
      "Online Learning System (Moodle LMS) • Ticketing Helpdesk & AI Chatbot Module",
    roleSimulationLabel: "Role Simulation (Table 2.23):",
    operational24h: "24-Hour Self-Service Mode (KN-04)",
    workHoursActive: "Formal Work Hours + 24h Bot (KN-04)",
    navCourseLms: "I. SPADA Course Environment & Widget (KF-01)",
    navTickets: "II. Ticket Submission & Tracking (KF-03, KF-04, KF-07)",
    navOfficerDesk: "III. Officer Workbench L1 & L2",
    navAnalyticsRbac: "IV. Anonymized Analytics & RBAC (KN-05 & Table 2.23)",
    navKnowledgeConfig: "V. FAQ Knowledge Base & SLA Parameters (KF-05 & KN-01)",
    openWidgetBtn: "SPADA Helpdesk Widget [KF-01]",
    widgetHeaderTitle: "SPADA UNG Embedded Support Service",
    widgetTabChat: "AI Assistant [KF-05]",
    widgetTabReport: "New Ticket [KF-07]",
    widgetTabStatus: "Track Status [KF-03]",
    widgetTabNotif: "Notifications [KF-04]",
    handoverBannerText: "Issue unresolved by automated FAQ? Escalate to an officer.",
    handoverBtnLabel: "Handover to Human Officer [KF-06]",
    accuracyQuestion: "Solution accuracy verification (KN-03):",
    helpfulYes: "Accurate / Helpful",
    helpfulNo: "Inaccurate",
    createTicketTitle: "Issue Report Form & Automatic Classification",
    createTicketSubtitle:
      "Category and priority level are automatically determined via keyword rules (IPO KF-07).",
    subjectLabel: "Issue Subject",
    categoryLabel: "Issue Category (Optional — Auto-detected if blank)",
    categoryAutoOption: "Automatic Category Detection (IPO KF-07 Engine)",
    descriptionLabel: "Detailed Chronology & Course Context",
    submitTicketBtn: "Submit Official Support Ticket",
    previewClassificationTitle: "Automatic Classification & Priority Inspector [IPO KF-07]",
    ticketListTitle: "Ticket Registry & Status Tracking [KF-03]",
    statusHistoryTitle: "Status Transition Chronology [KF-03]",
    correspondenceTitle: "Ticket Correspondence (AES-256 Encrypted [KN-05])",
    sendReplyBtn: "Send Reply",
    markAllReadBtn: "Mark All as Read",
  },
};


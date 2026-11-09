import { LocaleType } from "./types";

export const DICTIONARY: Record<
  LocaleType,
  {
    university: string;
    systemTitle: string;
    systemSubtitle: string;
    operational24h: string;
    workHoursActive: string;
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
    systemTitle: "Pusat Bantuan & Layanan Terpadu SPADA UNG",
    systemSubtitle:
      "Sistem Pembelajaran Daring • UPA Teknologi Informasi dan Komunikasi",
    operational24h: "Layanan Mandiri Asisten Virtual 24 Jam",
    workHoursActive: "Jam Pelayanan Petugas Aktif (08.00–16.00 WITA)",
    openWidgetBtn: "Asisten Bantuan SPADA",
    widgetHeaderTitle: "Asisten Bantuan SPADA UNG",
    widgetTabChat: "Asisten Virtual",
    widgetTabReport: "Buat Laporan",
    widgetTabStatus: "Status Tiket",
    widgetTabNotif: "Notifikasi",
    handoverBannerText: "Kendala belum teratasi melalui panduan mandiri?",
    handoverBtnLabel: "Hubungi Petugas",
    accuracyQuestion: "Apakah solusi ini membantu Anda?",
    helpfulYes: "Ya, Membantu",
    helpfulNo: "Belum Sesuai",
    createTicketTitle: "Formulir Pengajuan Laporan Kendala",
    createTicketSubtitle:
      "Sampaikan kendala pembelajaran daring Anda. Sistem akan mengarahkan laporan ke unit terkait secara otomatis.",
    subjectLabel: "Subjek Kendala",
    categoryLabel: "Kategori Kendala (Opsional — Terdeteksi Otomatis)",
    categoryAutoOption: "Deteksi Kategori Secara Otomatis",
    descriptionLabel: "Rincian Kronologi & Mata Kuliah",
    submitTicketBtn: "Kirim Laporan Kendala",
    previewClassificationTitle: "Ringkasan Penanganan Otomatis",
    ticketListTitle: "Daftar Laporan & Status Penanganan",
    statusHistoryTitle: "Riwayat Perkembangan Laporan",
    correspondenceTitle: "Ruang Diskusi & Tindak Lanjut Petugas",
    sendReplyBtn: "Kirim Pesan",
    markAllReadBtn: "Tandai Semua Dibaca",
  },
  en: {
    university: "UNIVERSITAS NEGERI GORONTALO",
    systemTitle: "SPADA UNG Integrated Helpdesk & Support Center",
    systemSubtitle:
      "Online Learning System • ICT Academic Support Unit (UPA TIK)",
    operational24h: "24-Hour Virtual Assistant Self-Service",
    workHoursActive: "Active Officer Service Hours (08:00–16:00 WITA)",
    openWidgetBtn: "SPADA Support Assistant",
    widgetHeaderTitle: "SPADA UNG Support Assistant",
    widgetTabChat: "Virtual Assistant",
    widgetTabReport: "New Report",
    widgetTabStatus: "Track Status",
    widgetTabNotif: "Notifications",
    handoverBannerText: "Issue not resolved by self-service guide?",
    handoverBtnLabel: "Contact Officer",
    accuracyQuestion: "Was this solution helpful?",
    helpfulYes: "Yes, Helpful",
    helpfulNo: "Not Helpful",
    createTicketTitle: "Submit a Technical Support Report",
    createTicketSubtitle:
      "Describe your learning issue clearly. Our system automatically routes your report to the appropriate team.",
    subjectLabel: "Issue Subject",
    categoryLabel: "Issue Category (Optional — Automatically Detected)",
    categoryAutoOption: "Detect Category Automatically",
    descriptionLabel: "Detailed Chronology & Course Name",
    submitTicketBtn: "Submit Support Report",
    previewClassificationTitle: "Automatic Routing Summary",
    ticketListTitle: "Support Reports & Resolution Status",
    statusHistoryTitle: "Resolution Progress History",
    correspondenceTitle: "Support Discussion & Follow-Up",
    sendReplyBtn: "Send Message",
    markAllReadBtn: "Mark All as Read",
  },
};

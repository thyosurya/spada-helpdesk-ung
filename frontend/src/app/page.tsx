"use client";

import React, { useCallback, useEffect, useState } from "react";
import { apiRequest } from "@/lib/api";
import { DICTIONARY } from "@/lib/i18n";
import {
  AnalyticsDashboardData,
  ChatbotMessageItem,
  ClassificationPreviewResult,
  DemoAccount,
  FaqItem,
  LocaleType,
  OperationalStatus,
  PermissionsMatrix,
  SystemSettingItem,
  TicketCategory,
  TicketItem,
  TicketNotificationItem,
  UserProfile,
} from "@/lib/types";
import SpadaWidgetDrawer from "@/components/SpadaWidgetDrawer";

type MainSectionType =
  | "course"
  | "tickets"
  | "officer"
  | "analytics"
  | "knowledge";

const RBAC_TABLE_SPEC: Array<{
  key: keyof PermissionsMatrix;
  label_id: string;
  label_en: string;
  mahasiswa: string;
  dosen: string;
  petugas_l1: string;
  admin_l2: string;
  pimpinan: string;
}> = [
  {
    key: "use_chatbot_and_create_ticket",
    label_id: "Memakai chatbot dan membuat tiket",
    label_en: "Use chatbot and create ticket",
    mahasiswa: "Ya",
    dosen: "Ya",
    petugas_l1: "Ya",
    admin_l2: "Ya",
    pimpinan: "Tidak",
  },
  {
    key: "view_own_tickets",
    label_id: "Melihat tiket milik sendiri",
    label_en: "View own tickets",
    mahasiswa: "Ya",
    dosen: "Ya",
    petugas_l1: "Ya",
    admin_l2: "Ya",
    pimpinan: "Tidak",
  },
  {
    key: "view_all_tickets",
    label_id: "Melihat semua tiket",
    label_en: "View all tickets",
    mahasiswa: "Tidak",
    dosen: "Tidak",
    petugas_l1: "Ya",
    admin_l2: "Ya",
    pimpinan: "Tidak",
  },
  {
    key: "update_status_and_reply_ticket",
    label_id: "Mengubah status dan membalas tiket",
    label_en: "Update status and reply to tickets",
    mahasiswa: "Tidak",
    dosen: "Tidak",
    petugas_l1: "Ya",
    admin_l2: "Ya",
    pimpinan: "Tidak",
  },
  {
    key: "manage_faq_and_categories",
    label_id: "Mengelola FAQ dan kategori",
    label_en: "Manage FAQs and categories",
    mahasiswa: "Tidak",
    dosen: "Tidak",
    petugas_l1: "Terbatas",
    admin_l2: "Ya",
    pimpinan: "Tidak",
  },
  {
    key: "view_anonymized_analytics_dashboard",
    label_id: "Melihat dashboard analitik (identitas disamarkan)",
    label_en: "View analytics dashboard (anonymized identity)",
    mahasiswa: "Tidak",
    dosen: "Tidak",
    petugas_l1: "Ya",
    admin_l2: "Ya",
    pimpinan: "Ya",
  },
  {
    key: "manage_sla_and_system_config",
    label_id: "Mengatur konfigurasi SLA dan sistem",
    label_en: "Configure SLA and system settings",
    mahasiswa: "Tidak",
    dosen: "Tidak",
    petugas_l1: "Tidak",
    admin_l2: "Ya",
    pimpinan: "Tidak",
  },
];

const SPADA_CONTEXT_OPTIONS = [
  {
    pageUrl: "/mod/assign/view.php?id=441",
    courseName: "IF-4021 Implementasi dan Pengujian Perangkat Lunak (Kelas A)",
  },
  {
    pageUrl: "/mod/quiz/view.php?id=882",
    courseName: "IF-4021 Ujian Tengah Semester (UTS) Daring — IPPL",
  },
  {
    pageUrl: "/grade/report/user/index.php?id=102",
    courseName: "SI-3204 Rekayasa Perangkat Lunak — Buku Nilai (Gradebook)",
  },
];

export default function SpadaAcademicPortalPage() {
  const [locale, setLocale] = useState<LocaleType>("id");
  const [token, setToken] = useState<string | null>(null);
  const [demoAccounts, setDemoAccounts] = useState<DemoAccount[]>([]);
  const [currentUser, setCurrentUser] = useState<UserProfile | null>(null);
  const [operationalStatus, setOperationalStatus] =
    useState<OperationalStatus | null>(null);

  const [activeSection, setActiveSection] = useState<MainSectionType>("course");
  const [selectedContextIdx, setSelectedContextIdx] = useState<number>(0);

  // Widget & Chatbot state
  const [widgetOpen, setWidgetOpen] = useState<boolean>(false);
  const [widgetTab, setWidgetTab] = useState<
    "chat" | "create" | "track" | "notifications"
  >("chat");
  const [chatSessionUuid, setChatSessionUuid] = useState<string | null>(null);
  const [chatMessages, setChatMessages] = useState<ChatbotMessageItem[]>([]);
  const [isSendingChat, setIsSendingChat] = useState<boolean>(false);

  // Tickets, Categories, FAQs, Notifications
  const [categories, setCategories] = useState<TicketCategory[]>([]);
  const [popularFaqs, setPopularFaqs] = useState<FaqItem[]>([]);
  const [allFaqs, setAllFaqs] = useState<FaqItem[]>([]);
  const [recentTickets, setRecentTickets] = useState<TicketItem[]>([]);
  const [ticketList, setTicketList] = useState<TicketItem[]>([]);
  const [selectedTicket, setSelectedTicket] = useState<TicketItem | null>(null);
  const [notifications, setNotifications] = useState<TicketNotificationItem[]>(
    []
  );
  const [unreadCount, setUnreadCount] = useState<number>(0);

  // Form states for Section II (Create Ticket & KF-07 Live Preview)
  const [formSubject, setFormSubject] = useState<string>("");
  const [formCategoryId, setFormCategoryId] = useState<string>("");
  const [formDescription, setFormDescription] = useState<string>("");
  const [previewResult, setPreviewResult] =
    useState<ClassificationPreviewResult | null>(null);
  const [replyText, setReplyText] = useState<string>("");

  // Officer Desk states (Section III)
  const [officerFilterStatus, setOfficerFilterStatus] = useState<string>("");
  const [officerFilterPriority, setOfficerFilterPriority] =
    useState<string>("");
  const [officerSelectedTicket, setOfficerSelectedTicket] =
    useState<TicketItem | null>(null);
  const [officerNewStatus, setOfficerNewStatus] =
    useState<TicketItem["status"]>("In Progress");
  const [officerStatusNote, setOfficerStatusNote] = useState<string>("");
  const [officerEscalationNote, setOfficerEscalationNote] =
    useState<string>("");

  // Analytics & System Config states (Sections IV & V)
  const [analyticsData, setAnalyticsData] =
    useState<AnalyticsDashboardData | null>(null);
  const [analyticsError, setAnalyticsError] = useState<string | null>(null);
  const [systemSettings, setSystemSettings] = useState<SystemSettingItem[]>([]);
  const [settingsError, setSettingsError] = useState<string | null>(null);

  // New FAQ Form
  const [newFaqQuestionId, setNewFaqQuestionId] = useState("");
  const [newFaqQuestionEn, setNewFaqQuestionEn] = useState("");
  const [newFaqAnswerId, setNewFaqAnswerId] = useState("");
  const [newFaqAnswerEn, setNewFaqAnswerEn] = useState("");
  const [newFaqKeywords, setNewFaqKeywords] = useState("");

  // Status banner notification
  const [statusNotice, setStatusNotice] = useState<string | null>(null);

  const t = DICTIONARY[locale];
  const currentSpadaContext =
    SPADA_CONTEXT_OPTIONS[selectedContextIdx] || SPADA_CONTEXT_OPTIONS[0];

  const notifyBanner = (msg: string) => {
    setStatusNotice(msg);
    setTimeout(() => {
      setStatusNotice((prev) => (prev === msg ? null : prev));
    }, 4500);
  };

  const loadChatMessages = useCallback(
    async (uuid: string, activeToken: string, activeLocale: LocaleType) => {
      const res = await apiRequest<{ messages: ChatbotMessageItem[] }>(
        `/api/chatbot/sessions/${uuid}`,
        { token: activeToken, locale: activeLocale }
      );
      if (res.ok && res.body.data?.messages) {
        setChatMessages(res.body.data.messages);
      }
    },
    []
  );

  const loadNotifications = useCallback(
    async (activeToken: string, activeLocale: LocaleType) => {
      const res = await apiRequest<{
        unread_count: number;
        notifications: TicketNotificationItem[];
      }>("/api/notifications", { token: activeToken, locale: activeLocale });
      if (res.ok && res.body.data) {
        setUnreadCount(res.body.data.unread_count);
        setNotifications(res.body.data.notifications);
      }
    },
    []
  );

  const bootstrapWidgetSession = useCallback(
    async (
      activeToken: string,
      activeLocale: LocaleType,
      pageUrl: string,
      courseName: string
    ) => {
      const res = await apiRequest<{
        operational_status: OperationalStatus;
        active_chatbot_session: {
          session_uuid: string;
          status: string;
          messages_count: number;
        } | null;
        recent_tickets: TicketItem[];
        unread_notifications_count: number;
        categories: TicketCategory[];
        popular_faqs: FaqItem[];
      }>("/api/widget/open", {
        method: "POST",
        token: activeToken,
        locale: activeLocale,
        body: {
          spada_page_context: pageUrl,
          spada_course_name: courseName,
        },
      });

      if (res.ok && res.body.data) {
        const d = res.body.data;
        setOperationalStatus(d.operational_status);
        setCategories(d.categories || []);
        setPopularFaqs(d.popular_faqs || []);
        setRecentTickets(d.recent_tickets || []);
        setUnreadCount(d.unread_notifications_count || 0);

        if (d.active_chatbot_session?.session_uuid) {
          setChatSessionUuid(d.active_chatbot_session.session_uuid);
          await loadChatMessages(
            d.active_chatbot_session.session_uuid,
            activeToken,
            activeLocale
          );
        } else {
          setChatSessionUuid(null);
          setChatMessages([]);
        }
      }
    },
    [loadChatMessages]
  );

  const loadTicketsList = useCallback(
    async (
      activeToken: string,
      activeLocale: LocaleType,
      statusFilter = "",
      priorityFilter = ""
    ) => {
      const params = new URLSearchParams();
      if (statusFilter) params.set("status", statusFilter);
      if (priorityFilter) params.set("priority", priorityFilter);
      const query = params.toString() ? `?${params.toString()}` : "";

      const res = await apiRequest<TicketItem[]>(`/api/tickets${query}`, {
        token: activeToken,
        locale: activeLocale,
      });

      if (res.ok && Array.isArray(res.body.data)) {
        setTicketList(res.body.data);
      } else {
        setTicketList([]);
      }
    },
    []
  );

  const fetchTicketDetail = useCallback(
    async (
      ticketNumber: string,
      activeToken: string,
      activeLocale: LocaleType,
      forOfficer = false
    ) => {
      const res = await apiRequest<TicketItem>(
        `/api/tickets/${ticketNumber}`,
        { token: activeToken, locale: activeLocale }
      );
      if (res.ok && res.body.data) {
        if (forOfficer) {
          setOfficerSelectedTicket(res.body.data);
          setOfficerNewStatus(res.body.data.status);
        } else {
          setSelectedTicket(res.body.data);
        }
      }
    },
    []
  );

  const loadAnalytics = useCallback(
    async (activeToken: string, activeLocale: LocaleType) => {
      const res = await apiRequest<AnalyticsDashboardData>(
        "/api/analytics/dashboard",
        { token: activeToken, locale: activeLocale }
      );
      if (res.ok && res.body.data) {
        setAnalyticsData(res.body.data);
        setAnalyticsError(null);
      } else {
        setAnalyticsData(null);
        setAnalyticsError(
          res.body.message ||
            "Akses ditolak berdasarkan Matriks Hak Akses Tabel 2.23."
        );
      }
    },
    []
  );

  const loadKnowledgeAndSettings = useCallback(
    async (activeToken: string, activeLocale: LocaleType) => {
      const faqRes = await apiRequest<FaqItem[]>("/api/faqs", {
        token: activeToken,
        locale: activeLocale,
      });
      if (faqRes.ok && Array.isArray(faqRes.body.data)) {
        setAllFaqs(faqRes.body.data);
      }

      const setRes = await apiRequest<SystemSettingItem[]>(
        "/api/system/settings",
        { token: activeToken, locale: activeLocale }
      );
      if (setRes.ok && Array.isArray(setRes.body.data)) {
        setSystemSettings(setRes.body.data);
        setSettingsError(null);
      } else {
        setSystemSettings([]);
        setSettingsError(
          setRes.body.message ||
            "Khusus Administrator L2 sesuai Matriks Hak Akses Tabel 2.23."
        );
      }
    },
    []
  );

  const loginAsDemoAccount = useCallback(
    async (identityNumber: string, activeLocale: LocaleType) => {
      const res = await apiRequest<{
        token: string;
        user: UserProfile;
      }>("/api/auth/login", {
        method: "POST",
        locale: activeLocale,
        body: {
          login: identityNumber,
          password: "password123",
          device_name: "spada-nextjs-academic-client",
        },
      });

      if (res.ok && res.body.data) {
        const newToken = res.body.data.token;
        const user = res.body.data.user;
        setToken(newToken);
        setCurrentUser(user);
        setSelectedTicket(null);
        setOfficerSelectedTicket(null);

        await bootstrapWidgetSession(
          newToken,
          activeLocale,
          currentSpadaContext.pageUrl,
          currentSpadaContext.courseName
        );
        await loadNotifications(newToken, activeLocale);
        await loadTicketsList(newToken, activeLocale);
        await loadAnalytics(newToken, activeLocale);
        await loadKnowledgeAndSettings(newToken, activeLocale);
      }
    },
    [
      bootstrapWidgetSession,
      currentSpadaContext.courseName,
      currentSpadaContext.pageUrl,
      loadAnalytics,
      loadKnowledgeAndSettings,
      loadNotifications,
      loadTicketsList,
    ]
  );

  useEffect(() => {
    let mounted = true;
    (async () => {
      const accRes = await apiRequest<DemoAccount[]>("/api/auth/demo-accounts", {
        locale: "id",
      });
      if (mounted && accRes.ok && Array.isArray(accRes.body.data)) {
        setDemoAccounts(accRes.body.data);
        if (accRes.body.data.length > 0) {
          await loginAsDemoAccount(accRes.body.data[0].identity_number, "id");
        }
      }
    })();
    return () => {
      mounted = false;
    };
  }, [loginAsDemoAccount]);

  useEffect(() => {
    if (!token) return;
    if (formSubject.trim().length < 3 || formDescription.trim().length < 5) {
      setPreviewResult(null);
      return;
    }

    const timer = setTimeout(async () => {
      const res = await apiRequest<ClassificationPreviewResult>(
        "/api/tickets/classify-preview",
        {
          method: "POST",
          token,
          locale,
          body: {
            subject: formSubject.trim(),
            description: formDescription.trim(),
            category_id: formCategoryId ? Number(formCategoryId) : null,
          },
        }
      );
      if (res.ok && res.body.data) {
        setPreviewResult(res.body.data);
      }
    }, 300);

    return () => clearTimeout(timer);
  }, [formSubject, formDescription, formCategoryId, token, locale]);

  const handleSwitchLanguage = async (nextLocale: LocaleType) => {
    setLocale(nextLocale);
    if (!token) return;

    await apiRequest("/api/auth/locale", {
      method: "PATCH",
      token,
      locale: nextLocale,
      body: { locale: nextLocale },
    });

    await bootstrapWidgetSession(
      token,
      nextLocale,
      currentSpadaContext.pageUrl,
      currentSpadaContext.courseName
    );
    await loadNotifications(token, nextLocale);
    await loadTicketsList(
      token,
      nextLocale,
      officerFilterStatus,
      officerFilterPriority
    );
    await loadAnalytics(token, nextLocale);
    await loadKnowledgeAndSettings(token, nextLocale);
  };

  const handleSendChatMessage = async (text: string) => {
    if (!token) return;
    setIsSendingChat(true);
    try {
      let activeUuid = chatSessionUuid;
      if (!activeUuid) {
        const startRes = await apiRequest<{ session_uuid: string }>(
          "/api/chatbot/sessions",
          {
            method: "POST",
            token,
            locale,
            body: {
              spada_page_context: currentSpadaContext.pageUrl,
              spada_course_name: currentSpadaContext.courseName,
            },
          }
        );
        if (startRes.ok && startRes.body.data?.session_uuid) {
          activeUuid = startRes.body.data.session_uuid;
          setChatSessionUuid(activeUuid);
        }
      }

      if (!activeUuid) return;

      let msgRes = await apiRequest(
        `/api/chatbot/sessions/${activeUuid}/messages`,
        {
          method: "POST",
          token,
          locale,
          body: { message: text },
        }
      );

      if (msgRes.status === 422) {
        const freshRes = await apiRequest<{ session_uuid: string }>(
          "/api/chatbot/sessions",
          {
            method: "POST",
            token,
            locale,
            body: {
              spada_page_context: currentSpadaContext.pageUrl,
              spada_course_name: currentSpadaContext.courseName,
              force_new: true,
            },
          }
        );
        if (freshRes.ok && freshRes.body.data?.session_uuid) {
          activeUuid = freshRes.body.data.session_uuid;
          setChatSessionUuid(activeUuid);
          msgRes = await apiRequest(
            `/api/chatbot/sessions/${activeUuid}/messages`,
            {
              method: "POST",
              token,
              locale,
              body: { message: text },
            }
          );
        }
      }

      if (msgRes.ok && activeUuid) {
        await loadChatMessages(activeUuid, token, locale);
      } else if (msgRes.body.message) {
        notifyBanner(msgRes.body.message);
      }
    } finally {
      setIsSendingChat(false);
    }
  };

  const handleHandoverToOfficer = async () => {
    if (!token || !chatSessionUuid) return;
    const res = await apiRequest<{
      ticket: TicketItem;
    }>(`/api/chatbot/sessions/${chatSessionUuid}/handover`, {
      method: "POST",
      token,
      locale,
      body: {},
    });

    if (res.ok && res.body.data?.ticket) {
      const tk = res.body.data.ticket;
      notifyBanner(
        res.body.message || `Tiket ${tk.ticket_number} berhasil dibuat.`
      );
      setChatSessionUuid(null);
      await bootstrapWidgetSession(
        token,
        locale,
        currentSpadaContext.pageUrl,
        currentSpadaContext.courseName
      );
      await loadNotifications(token, locale);
      await loadTicketsList(token, locale);
      await fetchTicketDetail(tk.ticket_number, token, locale, false);
      setActiveSection("tickets");
    } else if (res.body.message) {
      notifyBanner(res.body.message);
    }
  };

  const handleSendBotFeedback = async (
    messageId: number,
    isHelpful: boolean
  ) => {
    if (!token || !chatSessionUuid) return;
    const res = await apiRequest(`/api/chatbot/messages/${messageId}/feedback`, {
      method: "POST",
      token,
      locale,
      body: { is_helpful: isHelpful },
    });
    if (res.ok) {
      if (res.body.message) notifyBanner(res.body.message);
      await loadChatMessages(chatSessionUuid, token, locale);
    }
  };

  const handleCreateTicket = async (
    subject: string,
    description: string,
    categoryId?: string
  ) => {
    if (!token) return;
    const res = await apiRequest<TicketItem>("/api/tickets", {
      method: "POST",
      token,
      locale,
      body: {
        subject,
        description,
        category_id: categoryId ? Number(categoryId) : null,
        spada_course_context: currentSpadaContext.courseName,
      },
    });

    if (res.ok && res.body.data) {
      notifyBanner(
        res.body.message ||
          `Tiket ${res.body.data.ticket_number} berhasil diajukan.`
      );
      setFormSubject("");
      setFormDescription("");
      setFormCategoryId("");
      setPreviewResult(null);

      await bootstrapWidgetSession(
        token,
        locale,
        currentSpadaContext.pageUrl,
        currentSpadaContext.courseName
      );
      await loadNotifications(token, locale);
      await loadTicketsList(token, locale);
      setSelectedTicket(res.body.data);
      setActiveSection("tickets");
    } else if (res.body.message) {
      notifyBanner(res.body.message);
    }
  };

  const handleSendTicketReply = async (ticketNumber: string) => {
    if (!token || !replyText.trim()) return;
    const res = await apiRequest(`/api/tickets/${ticketNumber}/replies`, {
      method: "POST",
      token,
      locale,
      body: { message: replyText.trim() },
    });
    if (res.ok) {
      setReplyText("");
      notifyBanner(res.body.message || "Tanggapan berhasil dikirim.");
      await fetchTicketDetail(ticketNumber, token, locale, false);
      await loadNotifications(token, locale);
    } else if (res.body.message) {
      notifyBanner(res.body.message);
    }
  };

  const handleOfficerStatusUpdate = async () => {
    if (!token || !officerSelectedTicket) return;
    const res = await apiRequest(
      `/api/tickets/${officerSelectedTicket.ticket_number}/status`,
      {
        method: "PATCH",
        token,
        locale,
        body: {
          status: officerNewStatus,
          note: officerStatusNote.trim() || null,
        },
      }
    );
    if (res.ok) {
      setOfficerStatusNote("");
      notifyBanner(
        res.body.message ||
          "Status tiket diperbarui dan notifikasi dikirim ke pelapor."
      );
      await loadTicketsList(
        token,
        locale,
        officerFilterStatus,
        officerFilterPriority
      );
      await fetchTicketDetail(
        officerSelectedTicket.ticket_number,
        token,
        locale,
        true
      );
      await loadNotifications(token, locale);
    } else if (res.body.message) {
      notifyBanner(res.body.message);
    }
  };

  const handleOfficerEscalateL2 = async () => {
    if (!token || !officerSelectedTicket || !officerEscalationNote.trim()) {
      notifyBanner("Harap isi catatan kronologi teknis untuk eskalasi L2.");
      return;
    }
    const res = await apiRequest(
      `/api/tickets/${officerSelectedTicket.ticket_number}/escalate`,
      {
        method: "POST",
        token,
        locale,
        body: { escalation_note: officerEscalationNote.trim() },
      }
    );
    if (res.ok) {
      setOfficerEscalationNote("");
      notifyBanner(res.body.message || "Tiket berhasil dieskalasi ke Admin L2.");
      await loadTicketsList(
        token,
        locale,
        officerFilterStatus,
        officerFilterPriority
      );
      await fetchTicketDetail(
        officerSelectedTicket.ticket_number,
        token,
        locale,
        true
      );
    } else if (res.body.message) {
      notifyBanner(res.body.message);
    }
  };

  const handleCreateFaq = async (e: React.FormEvent) => {
    e.preventDefault();
    if (!token) return;
    const keywordsArr = newFaqKeywords
      .split(",")
      .map((s) => s.trim())
      .filter(Boolean);

    const res = await apiRequest("/api/faqs", {
      method: "POST",
      token,
      locale,
      body: {
        question_id: newFaqQuestionId,
        question_en: newFaqQuestionEn || newFaqQuestionId,
        answer_id: newFaqAnswerId,
        answer_en: newFaqAnswerEn || newFaqAnswerId,
        keywords_id: keywordsArr.length ? keywordsArr : ["panduan"],
        keywords_en: keywordsArr.length ? keywordsArr : ["guide"],
      },
    });

    if (res.ok) {
      setNewFaqQuestionId("");
      setNewFaqQuestionEn("");
      setNewFaqAnswerId("");
      setNewFaqAnswerEn("");
      setNewFaqKeywords("");
      notifyBanner(res.body.message || "Artikel FAQ berhasil ditambahkan.");
      await loadKnowledgeAndSettings(token, locale);
    } else if (res.body.message) {
      notifyBanner(res.body.message);
    }
  };

  const handleDeleteFaq = async (faqId: number) => {
    if (!token) return;
    const res = await apiRequest(`/api/faqs/${faqId}`, {
      method: "DELETE",
      token,
      locale,
    });
    if (res.ok) {
      notifyBanner(res.body.message || "FAQ dihapus.");
      await loadKnowledgeAndSettings(token, locale);
    } else if (res.body.message) {
      notifyBanner(res.body.message);
    }
  };

  const ticketStages: TicketItem["status"][] = [
    "Submitted",
    "In Review",
    "In Progress",
    "Resolved",
    "Closed",
  ];

  const priorityTagStyle = (p: string) => {
    if (p === "urgent") return "bg-[#FDF2F2] text-[#C0392B] border-[#F5C6CB]";
    if (p === "high") return "bg-[#FFF0E0] text-[#B07E00] border-[#F5E0B5]";
    if (p === "medium") return "bg-[#EDE3D6] text-[#5B5346] border-[#DED3C2]";
    return "bg-[#F5F5F5] text-[#6B6B6B] border-[#EAEAEA]";
  };

  return (
    <div className="min-h-screen flex flex-col bg-[#F5EFE7] text-[#1A1008]">
      {/* ===================================================================
          TOP BAR: ROLE SIMULATION (TABEL 2.23) & BILINGUAL SWITCH (KN-06)
         =================================================================== */}
      <div className="bg-[#1A1008] text-[#F5EFE7] text-xs border-b border-[#2E2216]">
        <div className="max-w-[1200px] mx-auto px-5 py-2.5 flex flex-wrap items-center justify-between gap-3">
          <div className="flex flex-wrap items-center gap-2.5">
            <span className="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-[#2E2216] text-[#F1C40B] text-[10px] font-semibold tracking-wider uppercase">
              <span className="w-1.5 h-1.5 rounded-full bg-[#F1C40B]" />
              Simulasi RBAC Tabel 2.23
            </span>
            <select
              aria-label="Pilih Akun Simulasi"
              value={currentUser?.identity_number || ""}
              onChange={(e) => loginAsDemoAccount(e.target.value, locale)}
              className="bg-[#281C11] border border-[#3E2F21] text-[#F5EFE7] rounded-[8px] px-3 py-1 text-xs font-instrument focus:outline-none focus:border-[#B7960C]"
            >
              {demoAccounts.map((acc) => (
                <option key={acc.identity_number} value={acc.identity_number}>
                  [{acc.role.toUpperCase()}] {acc.name} ({acc.identity_number})
                </option>
              ))}
            </select>
          </div>

          <div className="flex items-center gap-3">
            {statusNotice && (
              <span className="px-3 py-0.5 rounded-full bg-[#8C6C16] text-white text-[11px] font-medium">
                {statusNotice}
              </span>
            )}
            <span className="text-[11px] text-[#C7BBA8] hidden sm:inline">
              WITA: {operationalStatus?.current_time_wita || "--:--"}
            </span>
            <div className="inline-flex rounded-[8px] bg-[#281C11] p-0.5 border border-[#3E2F21]">
              <button
                type="button"
                onClick={() => handleSwitchLanguage("id")}
                className={`px-2.5 py-0.5 rounded-[6px] text-[11px] font-semibold transition ${
                  locale === "id"
                    ? "bg-[#F5EFE7] text-[#1A1008]"
                    : "text-[#C7BBA8] hover:text-white"
                }`}
              >
                ID
              </button>
              <button
                type="button"
                onClick={() => handleSwitchLanguage("en")}
                className={`px-2.5 py-0.5 rounded-[6px] text-[11px] font-semibold transition ${
                  locale === "en"
                    ? "bg-[#F5EFE7] text-[#1A1008]"
                    : "text-[#C7BBA8] hover:text-white"
                }`}
              >
                EN
              </button>
            </div>
          </div>
        </div>
      </div>

      {/* ===================================================================
          STICKY NAVBAR (CAMP-US + CHARMQRKARAWO NAVIGATION HARMONY)
         =================================================================== */}
      <header className="sticky top-0 z-40 bg-[#F5EFE7]/95 backdrop-blur-md border-b border-[#E6DFD5]">
        <div className="max-w-[1200px] mx-auto px-5 h-16 flex items-center justify-between gap-4">
          {/* Brand Logo */}
          <div className="flex items-center gap-3 shrink-0">
            <div className="w-9 h-9 rounded-[10px] bg-[#1A1008] text-[#F5EFE7] flex items-center justify-center font-cormorant font-bold text-lg tracking-tight">
              S
            </div>
            <div>
              <div className="text-sm font-bold tracking-[0.08em] uppercase text-[#1A1008]">
                SPADA UNG
              </div>
              <div className="text-[11px] text-[#8C6C16] tracking-[0.03em]">
                Helpdesk & Intelligent Assistant
              </div>
            </div>
          </div>

          {/* Center Navigation Links (CharmQRKarawo Warm Gold / Camp-Us Pill Active) */}
          <nav className="hidden lg:flex items-center gap-1">
            {(
              [
                {
                  id: "course",
                  label: locale === "en" ? "SPADA Course" : "Kuliah SPADA",
                },
                {
                  id: "tickets",
                  label:
                    locale === "en" ? "Tickets & SLA" : "Tiket & Pelacakan",
                },
                {
                  id: "officer",
                  label: locale === "en" ? "Officer Desk" : "Meja Petugas",
                },
                {
                  id: "analytics",
                  label:
                    locale === "en" ? "Analytics & RBAC" : "Analitik & RBAC",
                },
                {
                  id: "knowledge",
                  label: locale === "en" ? "FAQ & Config" : "FAQ & Parameter",
                },
              ] as Array<{ id: MainSectionType; label: string }>
            ).map((nav) => {
              const active = activeSection === nav.id;
              return (
                <button
                  key={nav.id}
                  type="button"
                  onClick={() => setActiveSection(nav.id)}
                  className={`px-3.5 py-2 rounded-[10px] text-[13px] tracking-[0.02em] transition ${
                    active
                      ? "bg-[#1A1008] text-[#F5EFE7] font-semibold"
                      : "text-[#8C6C16] hover:text-[#1A1008] hover:bg-[#EDE3D6]/60 font-medium"
                  }`}
                >
                  {nav.label}
                </button>
              );
            })}
          </nav>

          {/* Right User Badge & Notification Bell (Camp-Us 38x38 rounded-10px button) */}
          <div className="flex items-center gap-3">
            <button
              type="button"
              onClick={() => {
                setWidgetOpen(true);
                setWidgetTab("notifications");
              }}
              aria-label="Open notifications"
              className="relative w-[38px] h-[38px] rounded-[10px] bg-[#EDE3D6] hover:bg-[#E2D5C3] text-[#1A1008] flex items-center justify-center transition"
            >
              <svg
                width="17"
                height="17"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                strokeWidth="1.8"
                strokeLinecap="round"
                strokeLinejoin="round"
              >
                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9" />
                <path d="M13.73 21a2 2 0 0 1-3.46 0" />
              </svg>
              {unreadCount > 0 && (
                <span className="absolute -top-1 -right-1 px-1.5 py-0.2 rounded-full bg-[#C0392B] text-white text-[10px] font-bold">
                  {unreadCount}
                </span>
              )}
            </button>

            <div className="hidden sm:block text-right">
              <div className="text-[13px] font-semibold text-[#1A1008] leading-tight">
                {currentUser?.name || "Memuat..."}
              </div>
              <div className="text-[11px] text-[#8C6C16] font-mono-code">
                {currentUser?.identity_number} •{" "}
                <span className="uppercase">{currentUser?.role}</span>
              </div>
            </div>
          </div>
        </div>

        {/* Mobile Section Switcher */}
        <div className="lg:hidden px-5 py-2 border-t border-[#E6DFD5] flex items-center gap-1.5 overflow-x-auto">
          {(
            [
              { id: "course", label: "SPADA" },
              { id: "tickets", label: "Tiket" },
              { id: "officer", label: "Petugas" },
              { id: "analytics", label: "Analitik" },
              { id: "knowledge", label: "FAQ" },
            ] as Array<{ id: MainSectionType; label: string }>
          ).map((nav) => (
            <button
              key={nav.id}
              type="button"
              onClick={() => setActiveSection(nav.id)}
              className={`shrink-0 px-3 py-1.5 rounded-[8px] text-xs font-medium ${
                activeSection === nav.id
                  ? "bg-[#1A1008] text-[#F5EFE7]"
                  : "bg-[#EDE3D6] text-[#1A1008]"
              }`}
            >
              {nav.label}
            </button>
          ))}
        </div>
      </header>

      {/* ===================================================================
          MAIN CONTENT CONTAINER
         =================================================================== */}
      <main className="flex-1">
        {/* ===================================================================
            SECTION I: EDITORIAL HERO + SPADA LMS COURSE WORKSPACE (KF-01)
           =================================================================== */}
        {activeSection === "course" && (
          <div>
            {/* Editorial Split Hero (CharmQRKarawo Typography + Camp-Us Showcase Card) */}
            <section className="border-b border-[#E6DFD5] bg-[#F5EFE7] py-12 lg:py-16">
              <div className="max-w-[1200px] mx-auto px-5 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                {/* Left 6 Cols: Editorial Introduction */}
                <div className="lg:col-span-6 space-y-5">
                  {/* Camp-Us Pill Status Badge */}
                  <div className="inline-flex items-center gap-2 bg-[#EDE3D6] rounded-full px-3.5 py-1.5">
                    <span className="w-2 h-2 rounded-full bg-[#5E7D5E]" />
                    <span className="text-[11px] font-semibold tracking-[0.06em] uppercase text-[#1A1008]">
                      {operationalStatus?.is_formal_work_hours
                        ? t.workHoursActive
                        : t.operational24h}
                    </span>
                  </div>

                  {/* CharmQRKarawo Cormorant Garamond Display Title */}
                  <h1 className="font-cormorant text-[40px] sm:text-[52px] font-light leading-[1.06] tracking-[-0.01em] text-[#1A1008]">
                    Layanan Bantuan Terpadu &{" "}
                    <em className="italic font-normal text-[#8C6C16]">
                      Asisten Cerdas
                    </em>{" "}
                    SPADA UNG
                  </h1>

                  {/* Gold Accent Rule */}
                  <div className="w-12 h-[2px] bg-[#B7960C]" />

                  <p className="text-[15px] leading-[1.75] text-[#6B6358] max-w-lg">
                    Dirancang berdasarkan hasil elisitasi kebutuhan pengguna
                    SPADA Universitas Negeri Gorontalo: pelacakan tiket
                    transparan, klasifikasi prioritas otomatis, dan asisten
                    virtual 24 jam dengan alih langsung ke petugas manusia.
                  </p>

                  {/* Action Buttons (Camp-Us 12px radius buttons) */}
                  <div className="flex flex-wrap gap-3 pt-1">
                    <button
                      type="button"
                      onClick={() => {
                        setWidgetOpen(true);
                        setWidgetTab("chat");
                      }}
                      className="px-6 py-3 rounded-[12px] bg-[#1A1008] hover:bg-[#8C6C16] text-[#F5EFE7] text-sm font-semibold transition flex items-center gap-2"
                    >
                      <span>Buka Asisten AI [KF-05]</span>
                      <svg
                        width="15"
                        height="15"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        strokeWidth="2"
                        strokeLinecap="round"
                        strokeLinejoin="round"
                      >
                        <line x1="5" y1="12" x2="19" y2="12" />
                        <polyline points="12 5 19 12 12 19" />
                      </svg>
                    </button>
                    <button
                      type="button"
                      onClick={() => setActiveSection("tickets")}
                      className="px-6 py-3 rounded-[12px] bg-white hover:bg-[#EDE3D6] text-[#1A1008] border border-[#DED3C2] text-sm font-semibold transition"
                    >
                      Ajukan & Lacak Tiket [KF-03]
                    </button>
                  </div>

                  {/* CharmQRKarawo 3-Column Metadata Strip */}
                  <div className="pt-6 border-t border-[#E6DFD5] grid grid-cols-3 gap-6">
                    <div>
                      <div className="text-[11px] uppercase tracking-[0.12em] text-[#8C6C16] mb-1">
                        Populasi Sistem
                      </div>
                      <div className="font-cormorant text-xl font-semibold text-[#1A1008]">
                        21.000+ Pengguna
                      </div>
                    </div>
                    <div>
                      <div className="text-[11px] uppercase tracking-[0.12em] text-[#8C6C16] mb-1">
                        Target SLA [KN-01]
                      </div>
                      <div className="font-cormorant text-xl font-semibold text-[#1A1008]">
                        &lt; 15 Menit (Urgent)
                      </div>
                    </div>
                    <div>
                      <div className="text-[11px] uppercase tracking-[0.12em] text-[#8C6C16] mb-1">
                        Ketersediaan [KN-04]
                      </div>
                      <div className="font-cormorant text-xl font-semibold text-[#1A1008]">
                        24 Jam Hybrid
                      </div>
                    </div>
                  </div>
                </div>

                {/* Right 6 Cols: Interactive SPADA Course Context Showcase Card */}
                <div className="lg:col-span-6">
                  <div className="bg-[#EDE3D6] rounded-[24px] p-5 sm:p-7 border border-[#DFD3C3] shadow-[0_24px_60px_rgba(26,16,8,0.08)] space-y-5">
                    <div className="bg-white rounded-[16px] p-5 border border-[#E6DFD5] space-y-4">
                      <div className="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-[#F0EAE1]">
                        <div>
                          <span className="kicker-label">
                            Simulasi Konteks Halaman SPADA [KF-01]
                          </span>
                          <h2 className="font-cormorant text-2xl font-semibold text-[#1A1008] mt-0.5">
                            {currentSpadaContext.courseName}
                          </h2>
                        </div>
                        <span className="px-2.5 py-1 rounded-[8px] bg-[#FAF7F2] border border-[#E6DFD5] font-mono-code text-[11px] text-[#6B6358]">
                          {currentSpadaContext.pageUrl}
                        </span>
                      </div>

                      <div>
                        <label className="block text-[11px] font-semibold uppercase tracking-wider text-[#6B6358] mb-1.5">
                          Pilih Halaman Aktif di Moodle SPADA:
                        </label>
                        <select
                          value={selectedContextIdx}
                          onChange={async (e) => {
                            const idx = Number(e.target.value);
                            setSelectedContextIdx(idx);
                            const ctx = SPADA_CONTEXT_OPTIONS[idx];
                            if (token && ctx) {
                              await bootstrapWidgetSession(
                                token,
                                locale,
                                ctx.pageUrl,
                                ctx.courseName
                              );
                            }
                          }}
                          className="w-full text-xs rounded-[10px] border border-[#E6DFD5] bg-[#FAF7F2] px-3.5 py-2.5 font-instrument text-[#1A1008] focus:outline-none focus:border-[#8C6C16]"
                        >
                          {SPADA_CONTEXT_OPTIONS.map((opt, idx) => (
                            <option key={opt.pageUrl} value={idx}>
                              {opt.courseName} ({opt.pageUrl})
                            </option>
                          ))}
                        </select>
                      </div>

                      {/* Empirical Issue Cards (Tabel 2.6 Q6) */}
                      <div className="space-y-2.5 pt-1">
                        <div className="text-[11px] font-semibold uppercase tracking-wider text-[#8C6C16]">
                          Pintasan Uji Kendala Mahasiswa (Tabel 2.6 Q6):
                        </div>

                        {/* Item 1 */}
                        <div className="p-3.5 rounded-[14px] bg-[#FAF7F2] border border-[#E6DFD5] flex items-center justify-between gap-3">
                          <div className="flex items-start gap-3">
                            <div className="w-10 h-10 rounded-[10px] bg-[#EDE3D6] text-[#1A1008] flex items-center justify-center shrink-0 font-cormorant font-bold text-base">
                              01
                            </div>
                            <div>
                              <div className="text-xs font-bold text-[#1A1008]">
                                Gagal Mengunggah / Submit Tugas (Q6: 42,9%)
                              </div>
                              <div className="text-[11px] text-[#6B6358]">
                                Keterbatasan ukuran berkas &amp; ekstensi
                                dokumen tugas
                              </div>
                            </div>
                          </div>
                          <button
                            type="button"
                            onClick={async () => {
                              setWidgetOpen(true);
                              setWidgetTab("chat");
                              await handleSendChatMessage(
                                "Bagaimana cara mengatasi gagal upload tugas karena ukuran file terlalu besar?"
                              );
                            }}
                            className="shrink-0 px-3 py-1.5 rounded-[9px] bg-white border border-[#DED3C2] hover:border-[#1A1008] text-[11px] font-semibold text-[#1A1008] transition"
                          >
                            Tanya AI
                          </button>
                        </div>

                        {/* Item 2 */}
                        <div className="p-3.5 rounded-[14px] bg-[#FFFBF0] border border-[#F5E8C0] flex items-center justify-between gap-3">
                          <div className="flex items-start gap-3">
                            <div className="w-10 h-10 rounded-[10px] bg-[#1A1008] text-[#F1C40B] flex items-center justify-center shrink-0 font-cormorant font-bold text-base">
                              02
                            </div>
                            <div>
                              <div className="text-xs font-bold text-[#1A1008]">
                                Kuis / Ujian Daring Terkunci (Urgent KN-01)
                              </div>
                              <div className="text-[11px] text-[#7A6020]">
                                Klasifikasi otomatis URGENT • Target respon &lt;
                                15 menit
                              </div>
                            </div>
                          </div>
                          <button
                            type="button"
                            onClick={() => {
                              setFormSubject(
                                "Halaman kuis UTS tiba-tiba terkunci saat ujian sedang berlangsung"
                              );
                              setFormDescription(
                                "Saat mengerjakan kuis UTS mata kuliah IPPL, koneksi terputus sesaat dan attempt kuis langsung terkunci padahal waktu ujian masih tersisa 25 menit."
                              );
                              setActiveSection("tickets");
                            }}
                            className="shrink-0 px-3 py-1.5 rounded-[9px] bg-[#1A1008] hover:bg-[#8C6C16] text-[11px] font-semibold text-[#F5EFE7] transition"
                          >
                            Uji KF-07
                          </button>
                        </div>

                        {/* Item 3 */}
                        <div className="p-3.5 rounded-[14px] bg-[#FAF7F2] border border-[#E6DFD5] flex items-center justify-between gap-3">
                          <div className="flex items-start gap-3">
                            <div className="w-10 h-10 rounded-[10px] bg-[#EDE3D6] text-[#1A1008] flex items-center justify-center shrink-0 font-cormorant font-bold text-base">
                              03
                            </div>
                            <div>
                              <div className="text-xs font-bold text-[#1A1008]">
                                Nilai / Feedback Dosen Tidak Tampil (Q6: 42,9%)
                              </div>
                              <div className="text-[11px] text-[#6B6358]">
                                Sinkronisasi visibilitas buku nilai (Gradebook)
                              </div>
                            </div>
                          </div>
                          <button
                            type="button"
                            onClick={async () => {
                              setWidgetOpen(true);
                              setWidgetTab("chat");
                              await handleSendChatMessage(
                                "Mengapa nilai tugas atau feedback dosen belum tampil di SPADA?"
                              );
                            }}
                            className="shrink-0 px-3 py-1.5 rounded-[9px] bg-white border border-[#DED3C2] hover:border-[#1A1008] text-[11px] font-semibold text-[#1A1008] transition"
                          >
                            Tanya AI
                          </button>
                        </div>
                      </div>
                    </div>

                    {/* Glassmorphism Bottom Status Strip (Camp-Us Pattern) */}
                    <div className="bg-white/90 backdrop-blur-md rounded-[14px] px-4 py-3 border border-[#E6DFD5] flex flex-wrap items-center justify-between gap-2 text-xs">
                      <div className="flex items-center gap-2">
                        <span className="w-2 h-2 rounded-full bg-[#5E7D5E]" />
                        <span className="font-semibold text-[#1A1008]">
                          Sesi SSO Terhubung: {currentUser?.name}
                        </span>
                      </div>
                      <span className="text-[11px] text-[#5E7D5E] font-semibold">
                        Enkripsi Transkrip AES-256 Aktif [KN-05]
                      </span>
                    </div>
                  </div>
                </div>
              </div>
            </section>

            {/* 4-Step IPO Architecture Grid (CharmQRKarawo "Empat tahap satu karya" + Camp-Us Feature Cards) */}
            <section className="py-14 max-w-[1200px] mx-auto px-5 space-y-8">
              <div className="flex flex-wrap items-end justify-between gap-4">
                <div>
                  <div className="kicker-label mb-1">
                    Arsitektur Input–Proses–Output (Tabel 2.26)
                  </div>
                  <h2 className="font-cormorant text-3xl sm:text-4xl font-normal text-[#1A1008]">
                    Empat Alur Utama{" "}
                    <em className="italic text-[#8C6C16]">Kebutuhan Terbukti</em>
                  </h2>
                </div>
                <p className="text-xs text-[#6B6358] max-w-md leading-relaxed">
                  Seluruh fitur yang diimplementasikan telah melewati ambang
                  penerimaan K1–K5 pada laporan elisitasi kebutuhan perangkat
                  lunak.
                </p>
              </div>

              <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                {[
                  {
                    step: "01",
                    code: "KF-01 • TINGGI",
                    title: "Widget Tersemat SPADA",
                    desc: "Membuka layanan bantuan langsung dengan identitas sesi pengguna yang sedang login tanpa keluar dari halaman kuliah.",
                    actionLabel: "Buka Widget",
                    onClick: () => setWidgetOpen(true),
                  },
                  {
                    step: "02",
                    code: "KF-07 & KN-01 • TINGGI",
                    title: "Klasifikasi & Prioritas Otomatis",
                    titleEn: "Auto Classification",
                    desc: "Pencocokan kata kunci keluhan untuk menentukan kategori, tingkat prioritas, dan target respon pertama < 15 menit.",
                    actionLabel: "Uji Klasifikasi",
                    onClick: () => setActiveSection("tickets"),
                  },
                  {
                    step: "03",
                    code: "KF-05 & KF-06 • SEDANG",
                    title: "Chatbot FAQ & Handover",
                    desc: "Menjawab kendala umum secara akurat (KN-03) dan menyediakan tombol beralih ke petugas manusia bila belum selesai.",
                    actionLabel: "Tanya Chatbot",
                    onClick: () => {
                      setWidgetOpen(true);
                      setWidgetTab("chat");
                    },
                  },
                  {
                    step: "04",
                    code: "KF-03 & KF-04 • TINGGI",
                    title: "Pelacakan & Notifikasi Status",
                    desc: "Menyimpan riwayat tahapan penanganan secara transparan dan mengirimkan notifikasi setiap kali status berubah.",
                    actionLabel: "Lacak Tiket",
                    onClick: () => setActiveSection("tickets"),
                  },
                ].map((card) => (
                  <div
                    key={card.step}
                    className="campus-card p-6 flex flex-col justify-between space-y-5"
                  >
                    <div className="space-y-3">
                      <div className="flex items-center justify-between">
                        <div className="w-11 h-11 rounded-[12px] bg-[#F5EFE7] border border-[#E6DFD5] flex items-center justify-center font-cormorant text-xl font-bold text-[#8C6C16]">
                          {card.step}
                        </div>
                        <span className="font-mono-code text-[10px] px-2.5 py-1 rounded-full bg-[#EDE3D6] text-[#1A1008] font-semibold">
                          {card.code}
                        </span>
                      </div>
                      <h3 className="font-cormorant text-xl font-semibold text-[#1A1008]">
                        {card.title}
                      </h3>
                      <p className="text-xs text-[#6B6358] leading-relaxed">
                        {card.desc}
                      </p>
                    </div>

                    <button
                      type="button"
                      onClick={card.onClick}
                      className="inline-flex items-center gap-1.5 text-xs font-semibold text-[#8C6C16] hover:text-[#1A1008] transition"
                    >
                      <span>{card.actionLabel}</span>
                      <span>→</span>
                    </button>
                  </div>
                ))}
              </div>
            </section>
          </div>
        )}

        {/* ===================================================================
            SECTION II: TICKET SUBMISSION (KF-07) & STATUS TRACKING (KF-03)
           =================================================================== */}
        {activeSection === "tickets" && (
          <section className="py-10 max-w-[1200px] mx-auto px-5">
            <div className="grid grid-cols-1 lg:grid-cols-12 gap-8">
              {/* Left 5 Cols: Ticket Submission + Live KF-07 Inspector */}
              <div className="lg:col-span-5 campus-card p-6 space-y-5 self-start">
                <div className="border-b border-[#F0EAE1] pb-4">
                  <span className="kicker-label">IPO KF-07 &amp; KN-01</span>
                  <h2 className="font-cormorant text-2xl font-semibold text-[#1A1008] mt-1">
                    {t.createTicketTitle}
                  </h2>
                  <p className="text-xs text-[#6B6358] mt-1 leading-relaxed">
                    {t.createTicketSubtitle}
                  </p>
                </div>

                <form
                  onSubmit={(e) => {
                    e.preventDefault();
                    handleCreateTicket(
                      formSubject.trim(),
                      formDescription.trim(),
                      formCategoryId
                    );
                  }}
                  className="space-y-4 text-xs"
                >
                  <div>
                    <label className="block text-[11px] font-semibold uppercase tracking-wider text-[#6B6358] mb-1.5">
                      {t.subjectLabel} *
                    </label>
                    <input
                      type="text"
                      required
                      value={formSubject}
                      onChange={(e) => setFormSubject(e.target.value)}
                      placeholder="Contoh: Halaman kuis UTS terkunci saat ujian sedang berlangsung"
                      className="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E6DFD5] bg-[#FAF7F2] focus:bg-white focus:outline-none focus:border-[#8C6C16]"
                    />
                  </div>

                  <div>
                    <label className="block text-[11px] font-semibold uppercase tracking-wider text-[#6B6358] mb-1.5">
                      {t.categoryLabel}
                    </label>
                    <select
                      value={formCategoryId}
                      onChange={(e) => setFormCategoryId(e.target.value)}
                      className="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E6DFD5] bg-[#FAF7F2] focus:bg-white focus:outline-none focus:border-[#8C6C16]"
                    >
                      <option value="">-- {t.categoryAutoOption} --</option>
                      {categories.map((cat) => (
                        <option key={cat.id} value={cat.id}>
                          {cat.name} (Default:{" "}
                          {cat.default_priority.toUpperCase()})
                        </option>
                      ))}
                    </select>
                  </div>

                  <div>
                    <label className="block text-[11px] font-semibold uppercase tracking-wider text-[#6B6358] mb-1.5">
                      {t.descriptionLabel} *
                    </label>
                    <textarea
                      rows={4}
                      required
                      value={formDescription}
                      onChange={(e) => setFormDescription(e.target.value)}
                      placeholder="Tuliskan kronologi kendala dan mata kuliah terkait..."
                      className="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E6DFD5] bg-[#FAF7F2] focus:bg-white focus:outline-none focus:border-[#8C6C16]"
                    />
                  </div>

                  {/* Camp-Us Summary Box for Live KF-07 Classification */}
                  <div className="rounded-[14px] border border-[#E6DFD5] bg-[#FAF7F2] overflow-hidden">
                    <div className="px-4 py-2.5 bg-[#EDE3D6] text-[11px] font-bold uppercase tracking-wider text-[#1A1008]">
                      {t.previewClassificationTitle}
                    </div>
                    <div className="p-4 space-y-2.5 text-xs">
                      {!previewResult ? (
                        <p className="text-[#6B6358] text-[11px]">
                          Ketik subjek (min. 3 karakter) dan deskripsi (min. 5
                          karakter) untuk melihat hasil deteksi otomatis
                          kategori, prioritas, dan target SLA respon pertama.
                        </p>
                      ) : (
                        <>
                          <div className="flex items-center justify-between">
                            <span className="text-[#6B6358]">
                              Kategori Terdeteksi
                            </span>
                            <span className="font-semibold text-[#1A1008]">
                              {previewResult.detected_category?.name || "-"}
                            </span>
                          </div>
                          <div className="flex items-center justify-between">
                            <span className="text-[#6B6358]">
                              Prioritas Otomatis [KF-07]
                            </span>
                            <span
                              className={`px-2 py-0.5 rounded-[6px] border text-[10px] font-bold uppercase ${priorityTagStyle(
                                previewResult.priority
                              )}`}
                            >
                              {previewResult.priority}
                            </span>
                          </div>
                          <div className="flex items-center justify-between">
                            <span className="text-[#6B6358]">
                              Target Respon Pertama [KN-01]
                            </span>
                            <span className="font-semibold text-[#5E7D5E]">
                              &lt; {previewResult.sla_target_minutes} Menit
                              (Maks. {previewResult.sla_max_minutes} mnt)
                            </span>
                          </div>
                          <div className="pt-2 border-t border-[#E6DFD5] text-[11px] text-[#6B6358]">
                            <strong className="text-[#1A1008]">Aturan:</strong>{" "}
                            {previewResult.priority_reason}
                          </div>
                        </>
                      )}
                    </div>
                  </div>

                  <button
                    type="submit"
                    className="w-full py-3.5 rounded-[12px] bg-[#1A1008] hover:bg-[#8C6C16] text-[#F5EFE7] text-xs font-semibold tracking-wide transition"
                  >
                    {t.submitTicketBtn}
                  </button>
                </form>
              </div>

              {/* Right 7 Cols: Ticket Registry & Status Timeline (KF-03) */}
              <div className="lg:col-span-7 space-y-6">
                <div className="campus-card p-6 space-y-4">
                  <div className="flex items-center justify-between border-b border-[#F0EAE1] pb-4">
                    <div>
                      <span className="kicker-label">IPO KF-03 &amp; KF-04</span>
                      <h2 className="font-cormorant text-2xl font-semibold text-[#1A1008] mt-0.5">
                        {t.ticketListTitle}
                      </h2>
                    </div>
                    <button
                      type="button"
                      onClick={() => token && loadTicketsList(token, locale)}
                      className="px-3.5 py-1.5 rounded-[9px] border border-[#E6DFD5] bg-[#FAF7F2] hover:border-[#1A1008] text-xs font-semibold transition"
                    >
                      Muat Ulang
                    </button>
                  </div>

                  {ticketList.length === 0 ? (
                    <div className="py-10 text-center text-xs text-[#6B6358]">
                      Belum ada tiket yang ditampilkan untuk peran ini.
                    </div>
                  ) : (
                    <div className="space-y-2.5">
                      {ticketList.map((tk) => {
                        const isSelected =
                          selectedTicket?.ticket_number === tk.ticket_number;
                        return (
                          <div
                            key={tk.id}
                            onClick={() =>
                              token &&
                              fetchTicketDetail(
                                tk.ticket_number,
                                token,
                                locale,
                                false
                              )
                            }
                            className={`p-4 rounded-[14px] border-[1.5px] cursor-pointer transition flex flex-wrap items-center justify-between gap-3 text-xs ${
                              isSelected
                                ? "border-[#1A1008] bg-[#FAF7F2]"
                                : "border-[#E6DFD5] bg-white hover:border-[#8C6C16]"
                            }`}
                          >
                            <div className="space-y-1">
                              <div className="flex items-center gap-2">
                                <span className="font-mono-code font-bold text-[#1A1008]">
                                  {tk.ticket_number}
                                </span>
                                <span
                                  className={`px-2 py-0.5 rounded-[5px] border text-[10px] font-bold uppercase ${priorityTagStyle(
                                    tk.priority
                                  )}`}
                                >
                                  {tk.priority}
                                </span>
                                <span className="px-2 py-0.5 rounded-[5px] bg-[#EDE3D6] text-[#5B5346] text-[10px] font-semibold">
                                  Tier {tk.support_tier}
                                </span>
                                <span className="text-[#8C6C16] font-medium">
                                  {tk.category?.name}
                                </span>
                              </div>
                              <div className="font-semibold text-sm text-[#1A1008]">
                                {tk.subject}
                              </div>
                              <div className="text-[11px] text-[#6B6358]">
                                Pelapor: {tk.reporter?.name} • Respon Pertama
                                [KN-01]:{" "}
                                {tk.sla_kn01?.first_response_minutes !== null &&
                                tk.sla_kn01?.first_response_minutes !==
                                  undefined
                                  ? `${tk.sla_kn01.first_response_minutes} menit`
                                  : "Menunggu respon petugas"}
                              </div>
                            </div>

                            <span className="px-3 py-1 rounded-full bg-[#EDE3D6] text-[#1A1008] text-[11px] font-semibold">
                              {tk.status}
                            </span>
                          </div>
                        );
                      })}
                    </div>
                  )}
                </div>

                {/* Selected Ticket Details & Camp-Us Animated Stepper */}
                {selectedTicket && (
                  <div className="campus-card p-6 space-y-6 border-[#1A1008]">
                    <div className="flex flex-wrap items-start justify-between gap-3 border-b border-[#F0EAE1] pb-4">
                      <div>
                        <div className="flex items-center gap-2">
                          <span className="font-mono-code text-xs font-bold text-[#8C6C16]">
                            {selectedTicket.ticket_number}
                          </span>
                          <span
                            className={`px-2 py-0.5 rounded-[5px] border text-[10px] font-bold uppercase ${priorityTagStyle(
                              selectedTicket.priority
                            )}`}
                          >
                            {selectedTicket.priority}
                          </span>
                          <span className="text-xs text-[#6B6358]">
                            • Tier {selectedTicket.support_tier}
                          </span>
                        </div>
                        <h3 className="font-cormorant text-2xl font-semibold text-[#1A1008] mt-1">
                          {selectedTicket.subject}
                        </h3>
                      </div>
                      <span className="px-3.5 py-1.5 rounded-full bg-[#1A1008] text-[#F5EFE7] text-xs font-semibold">
                        {selectedTicket.status}
                      </span>
                    </div>

                    {/* Camp-Us Pill Progress Stepper */}
                    <div className="p-4 rounded-[14px] bg-[#FAF7F2] border border-[#E6DFD5] space-y-3">
                      <div className="flex items-center justify-between text-[11px] font-semibold text-[#6B6358]">
                        <span>Tahapan Penanganan Laporan [KF-03]</span>
                        <div className="flex items-center gap-1.5">
                          {ticketStages.map((stage, i) => {
                            const activeIdx = ticketStages.indexOf(
                              selectedTicket.status
                            );
                            const isCurrent = i === activeIdx;
                            const isPassed = i < activeIdx;
                            return (
                              <span
                                key={stage}
                                style={{ width: isCurrent ? 24 : 8 }}
                                className={`h-2 rounded-full transition-all duration-300 ${
                                  isPassed
                                    ? "bg-[#5E7D5E]"
                                    : isCurrent
                                    ? "bg-[#1A1008]"
                                    : "bg-[#DED6C8]"
                                }`}
                              />
                            );
                          })}
                        </div>
                      </div>
                      <div className="grid grid-cols-5 gap-1.5 text-center">
                        {ticketStages.map((stage, i) => {
                          const activeIdx = ticketStages.indexOf(
                            selectedTicket.status
                          );
                          const isDone = i <= activeIdx;
                          return (
                            <div
                              key={stage}
                              className={`py-1.5 px-1 rounded-[8px] text-[10px] font-semibold ${
                                isDone
                                  ? "bg-[#1A1008] text-[#F5EFE7]"
                                  : "bg-white text-[#9B9286] border border-[#E6DFD5]"
                              }`}
                            >
                              {stage}
                            </div>
                          );
                        })}
                      </div>
                    </div>

                    {/* Encrypted Description Card */}
                    <div className="p-4 rounded-[14px] bg-[#FAF7F2] border border-[#E6DFD5] space-y-2 text-xs">
                      <div className="flex items-center justify-between text-[11px] text-[#8C6C16] font-semibold">
                        <span>
                          Isi Keluhan (Terenkripsi AES-256 di Database [KN-05])
                        </span>
                        <span>
                          {selectedTicket.spada_course_context || "SPADA UNG"}
                        </span>
                      </div>
                      <p className="whitespace-pre-line leading-relaxed text-[#1A1008]">
                        {selectedTicket.description}
                      </p>
                    </div>

                    {/* Status History Timeline */}
                    <div className="space-y-2.5">
                      <h4 className="text-xs font-bold uppercase tracking-wider text-[#6B6358]">
                        {t.statusHistoryTitle}
                      </h4>
                      <div className="space-y-2">
                        {(selectedTicket.status_histories || []).map((h) => (
                          <div
                            key={h.id}
                            className="p-3.5 rounded-[12px] bg-[#FAF7F2] border border-[#E6DFD5] text-xs space-y-1"
                          >
                            <div className="flex items-center justify-between font-semibold text-[#1A1008]">
                              <span>
                                {h.old_status ? `${h.old_status} → ` : ""}
                                <span className="text-[#8C6C16]">
                                  {h.new_status}
                                </span>{" "}
                                (Tier {h.support_tier})
                              </span>
                              <span className="text-[11px] text-[#9B9286] font-normal">
                                {new Date(h.created_at).toLocaleString()}
                              </span>
                            </div>
                            <div className="text-[#6B6358]">
                              {h.note || "-"}
                            </div>
                          </div>
                        ))}
                      </div>
                    </div>

                    {/* Correspondence Thread */}
                    <div className="space-y-3 pt-2 border-t border-[#F0EAE1]">
                      <h4 className="text-xs font-bold uppercase tracking-wider text-[#6B6358]">
                        {t.correspondenceTitle}
                      </h4>
                      <div className="space-y-2">
                        {(selectedTicket.replies || []).length === 0 ? (
                          <div className="text-xs text-[#9B9286] italic">
                            Belum ada tanggapan pada tiket ini.
                          </div>
                        ) : (
                          (selectedTicket.replies || []).map((rep) => (
                            <div
                              key={rep.id}
                              className="p-3.5 rounded-[12px] bg-white border border-[#E6DFD5] text-xs space-y-1"
                            >
                              <div className="flex items-center justify-between font-semibold text-[#1A1008]">
                                <span>
                                  {rep.user?.name} (
                                  {rep.user?.role.toUpperCase()})
                                </span>
                                <span className="text-[11px] text-[#9B9286] font-normal">
                                  {new Date(rep.created_at).toLocaleString()}
                                </span>
                              </div>
                              <p className="text-[#6B6358] leading-relaxed">
                                {rep.message}
                              </p>
                            </div>
                          ))
                        )}
                      </div>

                      <div className="flex gap-2 pt-1">
                        <input
                          type="text"
                          value={replyText}
                          onChange={(e) => setReplyText(e.target.value)}
                          placeholder="Tulis balasan atau keterangan tambahan..."
                          className="flex-1 text-xs px-3.5 py-2.5 rounded-[10px] border border-[#E6DFD5] bg-[#FAF7F2] focus:bg-white focus:outline-none focus:border-[#8C6C16]"
                        />
                        <button
                          type="button"
                          onClick={() =>
                            handleSendTicketReply(selectedTicket.ticket_number)
                          }
                          className="px-5 py-2.5 rounded-[10px] bg-[#1A1008] hover:bg-[#8C6C16] text-[#F5EFE7] text-xs font-semibold transition"
                        >
                          {t.sendReplyBtn}
                        </button>
                      </div>
                    </div>
                  </div>
                )}
              </div>
            </div>
          </section>
        )}

        {/* ===================================================================
            SECTION III: OFFICER WORKBENCH L1 & L2 (TABEL 2.13 & TABEL 2.23)
           =================================================================== */}
        {activeSection === "officer" && (
          <section className="py-10 max-w-[1200px] mx-auto px-5">
            <div className="campus-card p-6 sm:p-8 space-y-6">
              <div className="flex flex-wrap items-center justify-between gap-4 border-b border-[#F0EAE1] pb-4">
                <div>
                  <span className="kicker-label">
                    Tabel 2.13 &amp; Tabel 2.23 • L1 &amp; L2 Workbench
                  </span>
                  <h2 className="font-cormorant text-3xl font-semibold text-[#1A1008] mt-1">
                    Meja Kerja Petugas Helpdesk &amp; Eskalasi Teknis
                  </h2>
                </div>

                <div className="flex items-center gap-2 text-xs">
                  <select
                    value={officerFilterStatus}
                    onChange={async (e) => {
                      const val = e.target.value;
                      setOfficerFilterStatus(val);
                      if (token)
                        await loadTicketsList(
                          token,
                          locale,
                          val,
                          officerFilterPriority
                        );
                    }}
                    className="rounded-[10px] border border-[#E6DFD5] bg-[#FAF7F2] px-3 py-2 font-medium"
                  >
                    <option value="">Semua Status</option>
                    {ticketStages.map((s) => (
                      <option key={s} value={s}>
                        {s}
                      </option>
                    ))}
                  </select>
                  <select
                    value={officerFilterPriority}
                    onChange={async (e) => {
                      const val = e.target.value;
                      setOfficerFilterPriority(val);
                      if (token)
                        await loadTicketsList(
                          token,
                          locale,
                          officerFilterStatus,
                          val
                        );
                    }}
                    className="rounded-[10px] border border-[#E6DFD5] bg-[#FAF7F2] px-3 py-2 font-medium"
                  >
                    <option value="">Semua Prioritas</option>
                    <option value="urgent">Urgent (&lt; 15m)</option>
                    <option value="high">High</option>
                    <option value="medium">Medium</option>
                    <option value="low">Low</option>
                  </select>
                </div>
              </div>

              {!currentUser?.permissions_matrix_tabel_2_23
                ?.update_status_and_reply_ticket ? (
                <div className="p-5 rounded-[14px] bg-[#FFFBF0] border border-[#F5E8C0] text-xs text-[#7A6020] space-y-1.5">
                  <div className="font-bold uppercase tracking-wider">
                    Akses Dibatasi Matriks RBAC Tabel 2.23 (Peran Aktif:{" "}
                    {currentUser?.role})
                  </div>
                  <p>
                    Silakan pilih akun{" "}
                    <strong>Petugas L1 (Rizky Pratama)</strong> atau{" "}
                    <strong>Admin L2 (Hendra Wijaya)</strong> pada bilah atas
                    untuk mengelola seluruh tiket, mengubah status, dan
                    melakukan eskalasi teknis.
                  </p>
                </div>
              ) : (
                <div className="grid grid-cols-1 lg:grid-cols-12 gap-6">
                  <div className="lg:col-span-5 space-y-2.5">
                    {ticketList.map((tk) => {
                      const active =
                        officerSelectedTicket?.ticket_number ===
                        tk.ticket_number;
                      return (
                        <div
                          key={tk.id}
                          onClick={() =>
                            token &&
                            fetchTicketDetail(
                              tk.ticket_number,
                              token,
                              locale,
                              true
                            )
                          }
                          className={`p-4 rounded-[14px] border-[1.5px] cursor-pointer transition space-y-1 text-xs ${
                            active
                              ? "border-[#1A1008] bg-[#FAF7F2]"
                              : "border-[#E6DFD5] bg-white hover:border-[#8C6C16]"
                          }`}
                        >
                          <div className="flex items-center justify-between">
                            <span className="font-mono-code font-bold text-[#1A1008]">
                              {tk.ticket_number}
                            </span>
                            <span className="px-2.5 py-0.5 rounded-full bg-[#EDE3D6] text-[10px] font-semibold">
                              {tk.status}
                            </span>
                          </div>
                          <div className="font-semibold text-[#1A1008]">
                            {tk.subject}
                          </div>
                          <div className="text-[11px] text-[#6B6358]">
                            {tk.priority.toUpperCase()} • Tier {tk.support_tier}{" "}
                            • {tk.reporter?.name}
                          </div>
                        </div>
                      );
                    })}
                  </div>

                  <div className="lg:col-span-7 rounded-[16px] border border-[#E6DFD5] bg-[#FAF7F2] p-6">
                    {!officerSelectedTicket ? (
                      <div className="py-12 text-center text-xs text-[#6B6358]">
                        Pilih salah satu tiket di daftar kiri untuk memperbarui
                        status penanganan (KF-03/KF-04) atau melakukan eskalasi
                        ke Admin L2.
                      </div>
                    ) : (
                      <div className="space-y-5 text-xs">
                        <div className="border-b border-[#E6DFD5] pb-3 flex items-start justify-between">
                          <div>
                            <span className="font-mono-code font-bold text-[#8C6C16]">
                              {officerSelectedTicket.ticket_number} • Tier{" "}
                              {officerSelectedTicket.support_tier}
                            </span>
                            <h3 className="font-cormorant text-2xl font-semibold text-[#1A1008] mt-0.5">
                              {officerSelectedTicket.subject}
                            </h3>
                            <p className="text-[11px] text-[#6B6358]">
                              Pelapor: {officerSelectedTicket.reporter?.name} (
                              {officerSelectedTicket.reporter?.identity_number})
                            </p>
                          </div>
                          <span className="px-3 py-1 rounded-full bg-[#1A1008] text-[#F5EFE7] font-semibold">
                            {officerSelectedTicket.status}
                          </span>
                        </div>

                        <div className="p-4 rounded-[12px] bg-white border border-[#E6DFD5] whitespace-pre-line leading-relaxed">
                          {officerSelectedTicket.description}
                        </div>

                        {/* Update Status Card */}
                        <div className="p-4 rounded-[14px] bg-white border border-[#E6DFD5] space-y-3">
                          <div className="font-bold uppercase tracking-wider text-[11px] text-[#1A1008]">
                            1. Perbarui Status &amp; Kirim Notifikasi Otomatis
                            [IPO KF-03 &amp; KF-04]
                          </div>
                          <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <select
                              value={officerNewStatus}
                              onChange={(e) =>
                                setOfficerNewStatus(
                                  e.target.value as TicketItem["status"]
                                )
                              }
                              className="rounded-[10px] border border-[#E6DFD5] px-3 py-2.5 bg-[#FAF7F2]"
                            >
                              {ticketStages.map((s) => (
                                <option key={s} value={s}>
                                  {s}
                                </option>
                              ))}
                            </select>
                            <input
                              type="text"
                              value={officerStatusNote}
                              onChange={(e) =>
                                setOfficerStatusNote(e.target.value)
                              }
                              placeholder="Catatan tindak lanjut petugas..."
                              className="rounded-[10px] border border-[#E6DFD5] px-3 py-2.5 bg-[#FAF7F2]"
                            />
                          </div>
                          <button
                            type="button"
                            onClick={handleOfficerStatusUpdate}
                            className="px-5 py-2.5 rounded-[10px] bg-[#1A1008] hover:bg-[#8C6C16] text-[#F5EFE7] font-semibold transition"
                          >
                            Simpan Status &amp; Kirim Notifikasi [KF-04]
                          </button>
                        </div>

                        {/* Escalate to L2 Card */}
                        <div className="p-4 rounded-[14px] bg-[#FFFBF0] border border-[#F5E8C0] space-y-3">
                          <div className="font-bold uppercase tracking-wider text-[11px] text-[#7A6020]">
                            2. Eskalasi Tiket ke Administrator Server L2 [Tabel
                            2.13]
                          </div>
                          <input
                            type="text"
                            value={officerEscalationNote}
                            onChange={(e) =>
                              setOfficerEscalationNote(e.target.value)
                            }
                            placeholder="Tuliskan kronologi teknis dari L1 untuk Admin L2..."
                            className="w-full rounded-[10px] border border-[#E6DFD5] px-3 py-2.5 bg-white"
                          />
                          <button
                            type="button"
                            onClick={handleOfficerEscalateL2}
                            className="px-5 py-2.5 rounded-[10px] bg-[#8C6C16] hover:bg-[#1A1008] text-white font-semibold transition"
                          >
                            Eskalasi ke Admin L2
                          </button>
                        </div>
                      </div>
                    )}
                  </div>
                </div>
              )}
            </div>
          </section>
        )}

        {/* ===================================================================
            SECTION IV: ANONYMIZED ANALYTICS (KN-05) & RBAC MATRIX (TABEL 2.23)
           =================================================================== */}
        {activeSection === "analytics" && (
          <section className="py-10 max-w-[1200px] mx-auto px-5 space-y-8">
            {/* RBAC Matrix Card */}
            <div className="campus-card p-6 sm:p-8 space-y-4">
              <div className="flex flex-wrap items-center justify-between gap-2 border-b border-[#F0EAE1] pb-4">
                <div>
                  <span className="kicker-label">Tabel 2.23 • RBAC Matrix</span>
                  <h2 className="font-cormorant text-3xl font-semibold text-[#1A1008] mt-0.5">
                    Matriks Usulan Hak Akses Berdasarkan Peran
                  </h2>
                </div>
                <span className="px-3.5 py-1.5 rounded-full bg-[#EDE3D6] text-xs font-semibold text-[#1A1008]">
                  Peran Aktif: {currentUser?.role.toUpperCase()}
                </span>
              </div>

              <div className="overflow-x-auto">
                <table className="w-full text-xs border-collapse">
                  <thead>
                    <tr className="border-b border-[#E6DFD5] text-left text-[11px] uppercase tracking-wider text-[#6B6358]">
                      <th className="py-3 pr-3">Fungsi / Informasi</th>
                      <th className="py-3 px-3 text-center">Mahasiswa</th>
                      <th className="py-3 px-3 text-center">Dosen</th>
                      <th className="py-3 px-3 text-center">Petugas L1</th>
                      <th className="py-3 px-3 text-center">Admin L2</th>
                      <th className="py-3 px-3 text-center">Pimpinan</th>
                      <th className="py-3 pl-3 text-right">Status Sesi</th>
                    </tr>
                  </thead>
                  <tbody className="divide-y divide-[#F0EAE1]">
                    {RBAC_TABLE_SPEC.map((row) => {
                      const val =
                        currentUser?.permissions_matrix_tabel_2_23?.[row.key];
                      return (
                        <tr key={row.key}>
                          <td className="py-3 pr-3 font-semibold text-[#1A1008]">
                            {locale === "en" ? row.label_en : row.label_id}
                          </td>
                          <td className="py-3 px-3 text-center text-[#6B6358]">
                            {row.mahasiswa}
                          </td>
                          <td className="py-3 px-3 text-center text-[#6B6358]">
                            {row.dosen}
                          </td>
                          <td className="py-3 px-3 text-center text-[#6B6358]">
                            {row.petugas_l1}
                          </td>
                          <td className="py-3 px-3 text-center text-[#6B6358]">
                            {row.admin_l2}
                          </td>
                          <td className="py-3 px-3 text-center text-[#6B6358]">
                            {row.pimpinan}
                          </td>
                          <td className="py-3 pl-3 text-right">
                            <span
                              className={`px-2.5 py-1 rounded-full text-[10px] font-bold ${
                                val
                                  ? "bg-[#EEF4EE] text-[#4A8A4A]"
                                  : "bg-[#F5F5F5] text-[#9B9B9B]"
                              }`}
                            >
                              {val === true || val === "full"
                                ? "Diizinkan"
                                : val === "limited"
                                ? "Terbatas"
                                : "Ditolak (403)"}
                            </span>
                          </td>
                        </tr>
                      );
                    })}
                  </tbody>
                </table>
              </div>
            </div>

            {/* Anonymized Analytics Card (KN-05) */}
            <div className="campus-card p-6 sm:p-8 space-y-6">
              <div className="border-b border-[#F0EAE1] pb-4">
                <span className="kicker-label">
                  KN-05 &amp; Tabel 2.22 (Q34 Privacy Protection)
                </span>
                <h2 className="font-cormorant text-3xl font-semibold text-[#1A1008] mt-0.5">
                  Dashboard Analitik dengan Identitas Disamarkan
                </h2>
                <p className="text-xs text-[#6B6358] mt-1">
                  Sesuai Q34 (75% responden memiliki keberatan privasi log),
                  NIM/NIDN, Nama Lengkap, dan isi transkrip pesan aduan
                  disamarkan secara otomatis.
                </p>
              </div>

              {analyticsError || !analyticsData ? (
                <div className="p-5 rounded-[14px] bg-[#FFFBF0] border border-[#F5E8C0] text-xs text-[#7A6020]">
                  <strong>[403 Forbidden — Tabel 2.23]</strong> {analyticsError}{" "}
                  (Beralihlah ke akun Petugas L1, Admin L2, atau Pimpinan di
                  bilah atas untuk melihat analitik).
                </div>
              ) : (
                <div className="space-y-6">
                  <div className="grid grid-cols-2 lg:grid-cols-4 gap-4">
                    <div className="p-5 rounded-[14px] bg-[#FAF7F2] border border-[#E6DFD5]">
                      <div className="text-[11px] uppercase tracking-wider text-[#8C6C16] font-semibold">
                        Total Tiket
                      </div>
                      <div className="font-cormorant text-4xl font-bold text-[#1A1008] mt-1">
                        {analyticsData.summary.total_tickets}
                      </div>
                    </div>
                    <div className="p-5 rounded-[14px] bg-[#FAF7F2] border border-[#E6DFD5]">
                      <div className="text-[11px] uppercase tracking-wider text-[#5E7D5E] font-semibold">
                        Rata-rata Respon [KN-01]
                      </div>
                      <div className="font-cormorant text-4xl font-bold text-[#1A1008] mt-1">
                        {analyticsData.sla_performance_kn01
                          .average_first_response_minutes ?? 0}{" "}
                        mnt
                      </div>
                      <div className="text-[11px] text-[#6B6358] mt-1">
                        Kepatuhan &lt; 15m:{" "}
                        {
                          analyticsData.sla_performance_kn01
                            .urgent_within_15m_compliance_percent
                        }
                        %
                      </div>
                    </div>
                    <div className="p-5 rounded-[14px] bg-[#FAF7F2] border border-[#E6DFD5]">
                      <div className="text-[11px] uppercase tracking-wider text-[#8C6C16] font-semibold">
                        Sesi AI Chatbot [KF-05]
                      </div>
                      <div className="font-cormorant text-4xl font-bold text-[#1A1008] mt-1">
                        {analyticsData.chatbot_metrics_kf05_kf06.total_sessions}
                      </div>
                      <div className="text-[11px] text-[#6B6358] mt-1">
                        Handover [KF-06]:{" "}
                        {
                          analyticsData.chatbot_metrics_kf05_kf06
                            .handed_over_to_officer_count
                        }
                      </div>
                    </div>
                    <div className="p-5 rounded-[14px] bg-[#FAF7F2] border border-[#E6DFD5]">
                      <div className="text-[11px] uppercase tracking-wider text-[#8C6C16] font-semibold">
                        Eskalasi Admin L2
                      </div>
                      <div className="font-cormorant text-4xl font-bold text-[#1A1008] mt-1">
                        {analyticsData.summary.escalated_l2_tickets}
                      </div>
                    </div>
                  </div>

                  <div className="overflow-x-auto">
                    <table className="w-full text-xs border-collapse">
                      <thead>
                        <tr className="border-b border-[#E6DFD5] text-left text-[11px] uppercase tracking-wider text-[#6B6358]">
                          <th className="py-3 pr-3">No. Tiket</th>
                          <th className="py-3 px-3">NIM/NIDN (Masked KN-05)</th>
                          <th className="py-3 px-3">Nama (Masked KN-05)</th>
                          <th className="py-3 px-3">Kategori</th>
                          <th className="py-3 px-3">Transkrip Aduan (KN-05)</th>
                          <th className="py-3 pl-3 text-right">Status</th>
                        </tr>
                      </thead>
                      <tbody className="divide-y divide-[#F0EAE1]">
                        {analyticsData.anonymized_recent_tickets.map((row) => (
                          <tr key={row.id}>
                            <td className="py-3 pr-3 font-mono-code font-bold text-[#1A1008]">
                              {row.ticket_number}
                            </td>
                            <td className="py-3 px-3 font-mono-code text-[#6B6358]">
                              {row.reporter_masked.identity_number}
                            </td>
                            <td className="py-3 px-3 font-mono-code text-[#6B6358]">
                              {row.reporter_masked.name}
                            </td>
                            <td className="py-3 px-3">{row.category}</td>
                            <td className="py-3 px-3 text-[#9B9286] italic">
                              {row.description_masked}
                            </td>
                            <td className="py-3 pl-3 text-right font-semibold">
                              {row.status}
                            </td>
                          </tr>
                        ))}
                      </tbody>
                    </table>
                  </div>
                </div>
              )}
            </div>
          </section>
        )}

        {/* ===================================================================
            SECTION V: FAQ KNOWLEDGE BASE (KF-05) & SLA PARAMETERS (KN-01)
           =================================================================== */}
        {activeSection === "knowledge" && (
          <section className="py-10 max-w-[1200px] mx-auto px-5">
            <div className="grid grid-cols-1 lg:grid-cols-12 gap-8">
              {/* Left 7 Cols: FAQ Repository */}
              <div className="lg:col-span-7 campus-card p-6 space-y-5">
                <div className="border-b border-[#F0EAE1] pb-4">
                  <span className="kicker-label">
                    KF-05, KN-03 &amp; KN-06 • Knowledge Base
                  </span>
                  <h2 className="font-cormorant text-2xl font-semibold text-[#1A1008] mt-0.5">
                    Basis Pengetahuan FAQ Terverifikasi (Dwibahasa)
                  </h2>
                </div>

                {currentUser?.permissions_matrix_tabel_2_23
                  ?.manage_faq_and_categories && (
                  <form
                    onSubmit={handleCreateFaq}
                    className="p-4 rounded-[14px] bg-[#FAF7F2] border border-[#E6DFD5] space-y-3 text-xs"
                  >
                    <div className="font-bold uppercase tracking-wider text-[11px] text-[#8C6C16]">
                      Tambah Artikel FAQ Baru (Hak Akses:{" "}
                      {String(
                        currentUser.permissions_matrix_tabel_2_23
                          .manage_faq_and_categories
                      ).toUpperCase()}
                      )
                    </div>
                    <input
                      type="text"
                      required
                      value={newFaqQuestionId}
                      onChange={(e) => setNewFaqQuestionId(e.target.value)}
                      placeholder="Pertanyaan (Bahasa Indonesia) *"
                      className="w-full px-3 py-2 rounded-[9px] border border-[#E6DFD5] bg-white"
                    />
                    <input
                      type="text"
                      value={newFaqQuestionEn}
                      onChange={(e) => setNewFaqQuestionEn(e.target.value)}
                      placeholder="Question (English - KN-06)"
                      className="w-full px-3 py-2 rounded-[9px] border border-[#E6DFD5] bg-white"
                    />
                    <textarea
                      rows={2}
                      required
                      value={newFaqAnswerId}
                      onChange={(e) => setNewFaqAnswerId(e.target.value)}
                      placeholder="Solusi Terverifikasi (Bahasa Indonesia) *"
                      className="w-full px-3 py-2 rounded-[9px] border border-[#E6DFD5] bg-white"
                    />
                    <input
                      type="text"
                      required
                      value={newFaqKeywords}
                      onChange={(e) => setNewFaqKeywords(e.target.value)}
                      placeholder="Kata kunci dipisahkan koma (mis: jadwal kuis, timeline)"
                      className="w-full px-3 py-2 rounded-[9px] border border-[#E6DFD5] bg-white"
                    />
                    <button
                      type="submit"
                      className="px-4 py-2 rounded-[9px] bg-[#1A1008] hover:bg-[#8C6C16] text-[#F5EFE7] font-semibold transition"
                    >
                      Simpan Artikel FAQ
                    </button>
                  </form>
                )}

                <div className="space-y-3">
                  {allFaqs.map((faq) => (
                    <div
                      key={faq.id}
                      className="p-4 rounded-[14px] bg-[#FAF7F2] border border-[#E6DFD5] space-y-2 text-xs"
                    >
                      <div className="flex items-start justify-between gap-2">
                        <div>
                          <span className="kicker-label">
                            {faq.category?.name || "Umum"}
                          </span>
                          <h3 className="font-semibold text-sm text-[#1A1008] mt-0.5">
                            {faq.question}
                          </h3>
                        </div>
                        <div className="flex items-center gap-2 text-[11px] text-[#6B6358]">
                          <span>Helpful: {faq.helpful_count}</span>
                          {currentUser?.role === "admin_l2" && (
                            <button
                              type="button"
                              onClick={() => handleDeleteFaq(faq.id)}
                              className="px-2 py-0.5 rounded-[6px] border border-[#C0392B] text-[#C0392B] hover:bg-[#C0392B] hover:text-white transition"
                            >
                              Hapus
                            </button>
                          )}
                        </div>
                      </div>
                      <p className="text-[#6B6358] leading-relaxed">
                        {faq.answer}
                      </p>
                    </div>
                  ))}
                </div>
              </div>

              {/* Right 5 Cols: SLA & System Settings (Admin L2) */}
              <div className="lg:col-span-5 campus-card p-6 space-y-4 self-start">
                <div className="border-b border-[#F0EAE1] pb-4">
                  <span className="kicker-label">
                    Tabel 2.23 • Khusus Admin L2
                  </span>
                  <h2 className="font-cormorant text-2xl font-semibold text-[#1A1008] mt-0.5">
                    Konfigurasi SLA &amp; Sistem
                  </h2>
                </div>

                {settingsError ? (
                  <div className="p-4 rounded-[12px] bg-[#FFFBF0] border border-[#F5E8C0] text-xs text-[#7A6020]">
                    <strong>[403 Forbidden — Tabel 2.23]</strong>{" "}
                    {settingsError}
                  </div>
                ) : (
                  <div className="space-y-2.5">
                    {systemSettings.map((st) => (
                      <div
                        key={st.key}
                        className="p-3.5 rounded-[12px] bg-[#FAF7F2] border border-[#E6DFD5] flex items-center justify-between gap-3 text-xs"
                      >
                        <div>
                          <div className="font-mono-code font-bold text-[#1A1008]">
                            {st.key}
                          </div>
                          <div className="text-[11px] text-[#6B6358] mt-0.5">
                            {st.description}
                          </div>
                        </div>
                        <span className="px-3 py-1 rounded-[8px] bg-white border border-[#E6DFD5] font-mono-code font-bold text-[#8C6C16]">
                          {String(st.value)}
                        </span>
                      </div>
                    ))}
                  </div>
                )}
              </div>
            </div>
          </section>
        )}
      </main>

      {/* ===================================================================
          DARK FOOTER (CAMP-US #2F2F2F / CHARMQRKARAWO #1A1008 FOOTER STYLE)
         =================================================================== */}
      <footer className="bg-[#1A1008] text-[#F5EFE7] pt-12 pb-8 mt-16">
        <div className="max-w-[1200px] mx-auto px-5">
          <div className="grid grid-cols-1 md:grid-cols-3 gap-10 pb-8 border-b border-[#322417]">
            <div className="space-y-3">
              <div className="flex items-center gap-2.5">
                <div className="w-8 h-8 rounded-[8px] bg-[#F5EFE7] text-[#1A1008] flex items-center justify-center font-cormorant font-bold text-base">
                  S
                </div>
                <span className="font-bold tracking-[0.08em] uppercase text-sm">
                  SPADA UNG Helpdesk
                </span>
              </div>
              <p className="text-xs text-[#A89E91] leading-relaxed max-w-xs">
                Rekayasa Sistem Layanan Bantuan Terpadu dan Asisten Cerdas (AI
                Chatbot &amp; Ticketing Helpdesk) SPADA Universitas Negeri
                Gorontalo.
              </p>
            </div>

            <div className="space-y-2 text-xs">
              <div className="font-semibold uppercase tracking-[0.08em] text-[#F1C40B]">
                Tim Penyusun (Sistem Informasi UNG)
              </div>
              <ul className="space-y-1 text-[#C7BBA8]">
                <li>Said Katili (531424094)</li>
                <li>Nazwa Meutiah Lahabu (531424095)</li>
                <li>Nurul Fadhilah Gobel (531424097)</li>
                <li>Moh. Radithyo Surya Martuah (531424113)</li>
                <li>Muhammad Yusuf DJ Hasiru (531424114)</li>
              </ul>
            </div>

            <div className="space-y-2 text-xs">
              <div className="font-semibold uppercase tracking-[0.08em] text-[#F1C40B]">
                Keterlacakan Kebutuhan (ISO/IEC 25010)
              </div>
              <p className="text-[#C7BBA8] leading-relaxed">
                Fungsional Diterima: KF-01, KF-03, KF-04, KF-05, KF-06, KF-07.
                <br />
                Non-Fungsional Diterima: KN-01 (&lt; 15m SLA), KN-03 (Akurasi),
                KN-04 (24 Jam), KN-05 (Privasi &amp; Enkripsi), KN-06
                (Dwibahasa), KN-07 (Responsif).
              </p>
            </div>
          </div>

          <div className="pt-6 flex flex-wrap items-center justify-between gap-3 text-[11px] text-[#8E8274]">
            <div>
              Mata Kuliah Implementasi dan Pengujian Perangkat Lunak (IPPL) •
              Dosen Pengampu: Rahmat Taufik R.L Bau, M.Kom.
            </div>
            <div>Universitas Negeri Gorontalo © 2026</div>
          </div>
        </div>
      </footer>

      {/* FLOATING WIDGET BUTTON (KF-01) */}
      <div className="fixed bottom-5 right-5 z-40">
        <button
          type="button"
          onClick={() => setWidgetOpen((prev) => !prev)}
          className="px-5 py-3 rounded-full bg-[#1A1008] hover:bg-[#8C6C16] text-[#F5EFE7] shadow-[0_12px_30px_rgba(26,16,8,0.25)] border border-[#3E2F21] text-xs font-semibold flex items-center gap-2.5 transition"
        >
          <span className="w-2 h-2 rounded-full bg-[#5E7D5E]" />
          <span>{t.openWidgetBtn}</span>
          {unreadCount > 0 && (
            <span className="px-2 py-0.2 rounded-full bg-[#F1C40B] text-[#1A1008] text-[10px] font-bold">
              {unreadCount}
            </span>
          )}
        </button>
      </div>

      {/* EMBEDDED WIDGET DRAWER (KF-01) */}
      <SpadaWidgetDrawer
        isOpen={widgetOpen}
        onClose={() => setWidgetOpen(false)}
        activeTab={widgetTab}
        setActiveTab={setWidgetTab}
        locale={locale}
        user={currentUser}
        spadaPageUrl={currentSpadaContext.pageUrl}
        spadaCourseName={currentSpadaContext.courseName}
        messages={chatMessages}
        onSendChatMessage={handleSendChatMessage}
        onHandoverToOfficer={handleHandoverToOfficer}
        onSendFeedback={handleSendBotFeedback}
        recentTickets={recentTickets}
        onSelectTicket={async (ticketNumber) => {
          if (token) {
            await fetchTicketDetail(ticketNumber, token, locale, false);
            setActiveSection("tickets");
          }
        }}
        onSubmitWidgetTicket={async (subj, desc) => {
          await handleCreateTicket(subj, desc);
        }}
        notifications={notifications}
        unreadCount={unreadCount}
        onMarkNotificationRead={async (id, ticketNumber) => {
          if (!token) return;
          await apiRequest(`/api/notifications/${id}/read`, {
            method: "PATCH",
            token,
            locale,
          });
          await loadNotifications(token, locale);
          if (ticketNumber) {
            await fetchTicketDetail(ticketNumber, token, locale, false);
            setActiveSection("tickets");
          }
        }}
        onMarkAllNotificationsRead={async () => {
          if (!token) return;
          await apiRequest("/api/notifications/read-all", {
            method: "POST",
            token,
            locale,
          });
          await loadNotifications(token, locale);
        }}
        isSendingChat={isSendingChat}
      />
    </div>
  );
}

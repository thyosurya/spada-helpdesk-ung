"use client";

import React, { useCallback, useEffect, useState } from "react";
import { apiRequest } from "@/lib/api";
import { DICTIONARY } from "@/lib/i18n";
import {
  AnalyticsDashboardData,
  ChatbotMessageItem,
  ClassificationPreviewResult,
  FaqItem,
  LocaleType,
  OperationalStatus,
  StudentChatbotSessionHistoryItem,
  SystemSettingItem,
  TicketCategory,
  TicketItem,
  TicketNotificationItem,
  UserProfile,
} from "@/lib/types";
import SpadaWidgetDrawer from "@/components/SpadaWidgetDrawer";
import ChatbotTrendsAnalytics from "@/components/ChatbotTrendsAnalytics";
import StudentChatbotHistoryPanel from "@/components/StudentChatbotHistoryPanel";

type CivitasTabType = "faq" | "tickets" | "create";
type OfficerTabType = "queue" | "chatbot" | "faq" | "analytics" | "settings";

const SPADA_COURSE_OPTIONS = [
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
  {
    pageUrl: "/course/view.php?id=205",
    courseName: "TI-2108 Basis Data Lanjut (Kelas B)",
  },
];

const STORAGE_TOKEN_KEY = "spada_helpdesk_auth_token";

export default function SpadaHelpdeskProductionApp() {
  const [locale, setLocale] = useState<LocaleType>("id");
  const [token, setToken] = useState<string | null>(null);
  const [currentUser, setCurrentUser] = useState<UserProfile | null>(null);
  const [isInitializing, setIsInitializing] = useState<boolean>(true);
  const [operationalStatus, setOperationalStatus] =
    useState<OperationalStatus | null>(null);

  // Login Form States
  const [loginIdentifier, setLoginIdentifier] = useState<string>("");
  const [loginPassword, setLoginPassword] = useState<string>("");
  const [showPassword, setShowPassword] = useState<boolean>(false);
  const [loginError, setLoginError] = useState<string | null>(null);
  const [isLoggingIn, setIsLoggingIn] = useState<boolean>(false);

  // Navigation Tabs per Role Workspace
  const [civitasTab, setCivitasTab] = useState<CivitasTabType>("faq");
  const [officerTab, setOfficerTab] = useState<OfficerTabType>("queue");
  const [selectedCourseIdx, setSelectedCourseIdx] = useState<number>(0);

  // FAQ Search & Filter
  const [faqSearch, setFaqSearch] = useState<string>("");
  const [faqCategoryFilter, setFaqCategoryFilter] = useState<string>("all");
  const [expandedFaqId, setExpandedFaqId] = useState<number | null>(null);

  // Floating Widget & Virtual Assistant State
  const [widgetOpen, setWidgetOpen] = useState<boolean>(false);
  const [widgetTab, setWidgetTab] = useState<
    "chat" | "create" | "track" | "notifications"
  >("chat");
  const [chatSessionUuid, setChatSessionUuid] = useState<string | null>(null);
  const [chatMessages, setChatMessages] = useState<ChatbotMessageItem[]>([]);
  const [isSendingChat, setIsSendingChat] = useState<boolean>(false);

  // Data Collections
  const [categories, setCategories] = useState<TicketCategory[]>([]);
  const [allFaqs, setAllFaqs] = useState<FaqItem[]>([]);
  const [recentTickets, setRecentTickets] = useState<TicketItem[]>([]);
  const [ticketList, setTicketList] = useState<TicketItem[]>([]);
  const [selectedTicket, setSelectedTicket] = useState<TicketItem | null>(null);
  const [notifications, setNotifications] = useState<TicketNotificationItem[]>(
    []
  );
  const [unreadCount, setUnreadCount] = useState<number>(0);
  const [notifDropdownOpen, setNotifDropdownOpen] = useState<boolean>(false);

  // Create Ticket Form State (Mahasiswa / Dosen)
  const [formSubject, setFormSubject] = useState<string>("");
  const [formCategoryId, setFormCategoryId] = useState<string>("");
  const [formDescription, setFormDescription] = useState<string>("");
  const [previewResult, setPreviewResult] =
    useState<ClassificationPreviewResult | null>(null);
  const [isSubmittingTicket, setIsSubmittingTicket] = useState<boolean>(false);
  const [replyText, setReplyText] = useState<string>("");

  // Officer Console States (Petugas L1 & Admin L2)
  const [officerFilterStatus, setOfficerFilterStatus] = useState<string>("");
  const [officerFilterPriority, setOfficerFilterPriority] =
    useState<string>("");
  const [officerSelectedTicket, setOfficerSelectedTicket] =
    useState<TicketItem | null>(null);
  const [officerNewStatus, setOfficerNewStatus] =
    useState<TicketItem["status"]>("In Progress");
  const [officerStatusNote, setOfficerStatusNote] = useState<string>("");
  const [officerReplyText, setOfficerReplyText] = useState<string>("");
  const [officerEscalationNote, setOfficerEscalationNote] =
    useState<string>("");

  // Analytics & System Config States (L1, L2, Pimpinan)
  const [analyticsData, setAnalyticsData] =
    useState<AnalyticsDashboardData | null>(null);
  const [trendDays, setTrendDays] = useState<number>(7);
  const [chatbotInteractions, setChatbotInteractions] = useState<
    StudentChatbotSessionHistoryItem[]
  >([]);
  const [isLoadingChatbotHistory, setIsLoadingChatbotHistory] =
    useState<boolean>(false);
  const [chatHistorySearch, setChatHistorySearch] = useState<string>("");
  const [chatHistoryStatus, setChatHistoryStatus] = useState<string>("");
  const [chatHistoryFeedback, setChatHistoryFeedback] = useState<string>("");
  const [chatHistoryKeyword, setChatHistoryKeyword] = useState<string>("");
  const [systemSettings, setSystemSettings] = useState<SystemSettingItem[]>([]);
  const [settingEdits, setSettingEdits] = useState<Record<string, string>>({});

  // FAQ Management States (L1 & L2)
  const [newFaqCategoryId, setNewFaqCategoryId] = useState<string>("");
  const [newFaqQuestionId, setNewFaqQuestionId] = useState<string>("");
  const [newFaqQuestionEn, setNewFaqQuestionEn] = useState<string>("");
  const [newFaqAnswerId, setNewFaqAnswerId] = useState<string>("");
  const [newFaqAnswerEn, setNewFaqAnswerEn] = useState<string>("");
  const [newFaqStepsId, setNewFaqStepsId] = useState<string>("");
  const [newFaqKeywords, setNewFaqKeywords] = useState<string>("");

  // Toast Notice
  const [statusNotice, setStatusNotice] = useState<string | null>(null);

  const t = DICTIONARY[locale];
  const currentCourse =
    SPADA_COURSE_OPTIONS[selectedCourseIdx] || SPADA_COURSE_OPTIONS[0];

  const notifyBanner = (msg: string) => {
    setStatusNotice(msg);
    setTimeout(() => {
      setStatusNotice((prev) => (prev === msg ? null : prev));
    }, 4500);
  };

  const translateRoleLabel = (role: string) => {
    if (locale === "en") {
      switch (role) {
        case "mahasiswa":
          return "Student";
        case "dosen":
          return "Lecturer";
        case "petugas_l1":
          return "Helpdesk Officer";
        case "admin_l2":
          return "Technical Administrator";
        case "pimpinan":
          return "Executive Management";
        default:
          return role;
      }
    }
    switch (role) {
      case "mahasiswa":
        return "Mahasiswa";
      case "dosen":
        return "Dosen Pengampu";
      case "petugas_l1":
        return "Admin Helpdesk";
      case "admin_l2":
        return "Tim Teknis & Server";
      case "pimpinan":
        return "Pimpinan Unit";
      default:
        return role;
    }
  };

  const translateStatus = (status: string) => {
    if (locale === "en") return status;
    switch (status) {
      case "Submitted":
        return "Diajukan";
      case "In Review":
        return "Ditinjau";
      case "In Progress":
        return "Diproses";
      case "Resolved":
        return "Selesai";
      case "Closed":
        return "Ditutup";
      default:
        return status;
    }
  };

  const translatePriority = (priority: string) => {
    if (locale === "en") return priority;
    switch (priority) {
      case "urgent":
        return "Mendesak";
      case "high":
        return "Tinggi";
      case "medium":
        return "Sedang";
      case "low":
        return "Rendah";
      default:
        return priority;
    }
  };

  const priorityTagStyle = (p: string) => {
    if (p === "urgent") return "bg-[#FDF2F2] text-[#C0392B] border-[#F5C6CB]";
    if (p === "high") return "bg-[#FFF0E0] text-[#B07E00] border-[#F5E0B5]";
    if (p === "medium") return "bg-[#EDE3D6] text-[#5B5346] border-[#DED3C2]";
    return "bg-[#F5F5F5] text-[#6B6B6B] border-[#EAEAEA]";
  };

  const ticketStages: TicketItem["status"][] = [
    "Submitted",
    "In Review",
    "In Progress",
    "Resolved",
    "Closed",
  ];

  // =====================================================================
  // DATA LOADERS
  // =====================================================================
  const loadPublicStatus = useCallback(async (activeLocale: LocaleType) => {
    const res = await apiRequest<OperationalStatus>(
      "/api/system/operational-status",
      { locale: activeLocale }
    );
    if (res.ok && res.body.data) {
      setOperationalStatus(res.body.data);
    }
  }, []);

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

  const loadFaqsAndCategories = useCallback(
    async (activeToken: string, activeLocale: LocaleType) => {
      const [faqRes, catRes] = await Promise.all([
        apiRequest<FaqItem[]>("/api/faqs", {
          token: activeToken,
          locale: activeLocale,
        }),
        apiRequest<TicketCategory[]>("/api/faqs/categories", {
          token: activeToken,
          locale: activeLocale,
        }),
      ]);
      if (faqRes.ok && Array.isArray(faqRes.body.data)) {
        setAllFaqs(faqRes.body.data);
      }
      if (catRes.ok && Array.isArray(catRes.body.data)) {
        setCategories(catRes.body.data);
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
        if (d.categories?.length) setCategories(d.categories);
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
    async (
      activeToken: string,
      activeLocale: LocaleType,
      daysOverride?: number
    ) => {
      const days = daysOverride ?? trendDays;
      const res = await apiRequest<AnalyticsDashboardData>(
        `/api/analytics/dashboard?days=${days}`,
        { token: activeToken, locale: activeLocale }
      );
      if (res.ok && res.body.data) {
        setAnalyticsData(res.body.data);
      }
    },
    [trendDays]
  );

  const loadChatbotInteractions = useCallback(
    async (
      activeToken: string,
      activeLocale: LocaleType,
      filters?: {
        search?: string;
        keyword?: string;
        status?: string;
        feedback?: string;
      }
    ) => {
      setIsLoadingChatbotHistory(true);
      try {
        const params = new URLSearchParams();
        if (filters?.search) params.set("search", filters.search);
        if (filters?.keyword) params.set("keyword", filters.keyword);
        if (filters?.status) params.set("status", filters.status);
        if (filters?.feedback) params.set("feedback", filters.feedback);
        const q = params.toString() ? `?${params.toString()}` : "";

        const res = await apiRequest<{
          sessions: StudentChatbotSessionHistoryItem[];
          total: number;
        }>(`/api/analytics/chatbot-interactions${q}`, {
          token: activeToken,
          locale: activeLocale,
        });
        if (res.ok && Array.isArray(res.body.data?.sessions)) {
          setChatbotInteractions(res.body.data.sessions);
        }
      } finally {
        setIsLoadingChatbotHistory(false);
      }
    },
    []
  );

  const loadSystemSettings = useCallback(
    async (activeToken: string, activeLocale: LocaleType) => {
      const setRes = await apiRequest<SystemSettingItem[]>(
        "/api/system/settings",
        { token: activeToken, locale: activeLocale }
      );
      if (setRes.ok && Array.isArray(setRes.body.data)) {
        setSystemSettings(setRes.body.data);
        const initialMap: Record<string, string> = {};
        setRes.body.data.forEach((s) => {
          initialMap[s.key] = String(s.value);
        });
        setSettingEdits(initialMap);
      }
    },
    []
  );

  const hydrateAuthenticatedWorkspace = useCallback(
    async (
      activeToken: string,
      user: UserProfile,
      activeLocale: LocaleType
    ) => {
      await loadFaqsAndCategories(activeToken, activeLocale);
      await loadNotifications(activeToken, activeLocale);

      if (user.role === "pimpinan") {
        await loadAnalytics(activeToken, activeLocale);
      } else if (user.role === "petugas_l1" || user.role === "admin_l2") {
        await Promise.all([
          bootstrapWidgetSession(
            activeToken,
            activeLocale,
            currentCourse.pageUrl,
            currentCourse.courseName
          ),
          loadTicketsList(activeToken, activeLocale),
          loadAnalytics(activeToken, activeLocale),
          loadChatbotInteractions(activeToken, activeLocale),
        ]);
        if (user.role === "admin_l2") {
          await loadSystemSettings(activeToken, activeLocale);
        }
      } else {
        // Mahasiswa & Dosen
        await Promise.all([
          bootstrapWidgetSession(
            activeToken,
            activeLocale,
            currentCourse.pageUrl,
            currentCourse.courseName
          ),
          loadTicketsList(activeToken, activeLocale),
        ]);
      }
    },
    [
      bootstrapWidgetSession,
      currentCourse.courseName,
      currentCourse.pageUrl,
      loadAnalytics,
      loadChatbotInteractions,
      loadFaqsAndCategories,
      loadNotifications,
      loadSystemSettings,
      loadTicketsList,
    ]
  );

  // Restore session from localStorage on initial load
  useEffect(() => {
    let mounted = true;
    (async () => {
      await loadPublicStatus("id");
      const savedToken =
        typeof window !== "undefined"
          ? window.localStorage.getItem(STORAGE_TOKEN_KEY)
          : null;

      if (savedToken) {
        const meRes = await apiRequest<{ user: UserProfile }>("/api/auth/me", {
          token: savedToken,
          locale: "id",
        });
        if (mounted && meRes.ok && meRes.body.data?.user) {
          const user = meRes.body.data.user;
          const userLocale = user.preferred_locale || "id";
          setToken(savedToken);
          setCurrentUser(user);
          setLocale(userLocale);
          await hydrateAuthenticatedWorkspace(savedToken, user, userLocale);
        } else if (typeof window !== "undefined") {
          window.localStorage.removeItem(STORAGE_TOKEN_KEY);
        }
      }
      if (mounted) {
        setIsInitializing(false);
      }
    })();
    return () => {
      mounted = false;
    };
  }, [hydrateAuthenticatedWorkspace, loadPublicStatus]);

  // Live classification preview when typing a new ticket
  const isClassificationReady =
    formSubject.trim().length >= 3 && formDescription.trim().length >= 5;
  const effectivePreviewResult = isClassificationReady ? previewResult : null;

  useEffect(() => {
    if (!token || !currentUser || currentUser.role === "pimpinan") return;
    if (!isClassificationReady) {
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
  }, [
    isClassificationReady,
    formSubject,
    formDescription,
    formCategoryId,
    token,
    locale,
    currentUser,
  ]);

  // Refresh riwayat interaksi chatbot ketika filter Admin diubah
  useEffect(() => {
    if (
      !token ||
      !currentUser ||
      (currentUser.role !== "petugas_l1" && currentUser.role !== "admin_l2")
    ) {
      return;
    }

    const timer = setTimeout(() => {
      loadChatbotInteractions(token, locale, {
        search: chatHistorySearch,
        keyword: chatHistoryKeyword,
        status: chatHistoryStatus,
        feedback: chatHistoryFeedback,
      });
    }, 250);

    return () => clearTimeout(timer);
  }, [
    token,
    currentUser,
    locale,
    chatHistorySearch,
    chatHistoryKeyword,
    chatHistoryStatus,
    chatHistoryFeedback,
    loadChatbotInteractions,
  ]);

  // =====================================================================
  // AUTHENTICATION HANDLERS
  // =====================================================================
  const handleLoginSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    if (!loginIdentifier.trim() || !loginPassword) return;
    setIsLoggingIn(true);
    setLoginError(null);

    try {
      const res = await apiRequest<{
        token: string;
        user: UserProfile;
      }>("/api/auth/login", {
        method: "POST",
        locale,
        body: {
          login: loginIdentifier.trim(),
          password: loginPassword,
          device_name: "spada-web-portal",
        },
      });

      if (res.ok && res.body.data) {
        const newToken = res.body.data.token;
        const user = res.body.data.user;
        if (typeof window !== "undefined") {
          window.localStorage.setItem(STORAGE_TOKEN_KEY, newToken);
        }
        setToken(newToken);
        setCurrentUser(user);
        setLoginPassword("");
        setSelectedTicket(null);
        setOfficerSelectedTicket(null);
        setCivitasTab("faq");
        setOfficerTab("queue");

        await hydrateAuthenticatedWorkspace(newToken, user, locale);
      } else {
        setLoginError(
          res.body.message ||
            (locale === "en"
              ? "Invalid user ID or password. Please verify your credentials."
              : "NIM / NIP / ID Pengguna atau kata sandi tidak sesuai.")
        );
      }
    } finally {
      setIsLoggingIn(false);
    }
  };

  const handleLogout = async () => {
    if (token) {
      await apiRequest("/api/auth/logout", {
        method: "POST",
        token,
        locale,
      });
    }
    if (typeof window !== "undefined") {
      window.localStorage.removeItem(STORAGE_TOKEN_KEY);
    }
    setToken(null);
    setCurrentUser(null);
    setWidgetOpen(false);
    setNotifDropdownOpen(false);
    setSelectedTicket(null);
    setOfficerSelectedTicket(null);
    setTicketList([]);
    setAnalyticsData(null);
    setChatbotInteractions([]);
    setChatHistorySearch("");
    setChatHistoryKeyword("");
    setChatHistoryStatus("");
    setChatHistoryFeedback("");
  };

  const handleChangeTrendDays = async (days: number) => {
    setTrendDays(days);
    if (!token) return;
    await loadAnalytics(token, locale, days);
  };

  const handleSwitchLanguage = async (nextLocale: LocaleType) => {
    setLocale(nextLocale);
    await loadPublicStatus(nextLocale);
    if (!token || !currentUser) return;

    await apiRequest("/api/auth/locale", {
      method: "PATCH",
      token,
      locale: nextLocale,
      body: { locale: nextLocale },
    });

    await hydrateAuthenticatedWorkspace(token, currentUser, nextLocale);
  };

  // =====================================================================
  // CHATBOT & TICKET HANDLERS
  // =====================================================================
  const handleSendChatMessage = async (text: string) => {
    if (!token || isSendingChat) return;
    setIsSendingChat(true);

    // Tampilkan gelembung pesan pengguna secara instan (Optimistic UI)
    const tempId = -Date.now();
    setChatMessages((prev) => [
      ...prev,
      {
        id: tempId,
        sender_type: "user",
        message: text,
      },
    ]);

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
              spada_page_context: currentCourse.pageUrl,
              spada_course_name: currentCourse.courseName,
            },
          }
        );
        if (startRes.ok && startRes.body.data?.session_uuid) {
          activeUuid = startRes.body.data.session_uuid;
          setChatSessionUuid(activeUuid);
        }
      }

      if (!activeUuid) return;

      let msgRes = await apiRequest<{
        session_uuid: string;
        user_message: ChatbotMessageItem;
        bot_reply: ChatbotMessageItem & { steps?: string[] };
      }>(`/api/chatbot/sessions/${activeUuid}/messages`, {
        method: "POST",
        token,
        locale,
        body: { message: text },
      });

      if (msgRes.status === 422 || msgRes.status === 404) {
        const freshRes = await apiRequest<{ session_uuid: string }>(
          "/api/chatbot/sessions",
          {
            method: "POST",
            token,
            locale,
            body: {
              spada_page_context: currentCourse.pageUrl,
              spada_course_name: currentCourse.courseName,
              force_new: true,
            },
          }
        );
        if (freshRes.ok && freshRes.body.data?.session_uuid) {
          activeUuid = freshRes.body.data.session_uuid;
          setChatSessionUuid(activeUuid);
          msgRes = await apiRequest<{
            session_uuid: string;
            user_message: ChatbotMessageItem;
            bot_reply: ChatbotMessageItem & { steps?: string[] };
          }>(`/api/chatbot/sessions/${activeUuid}/messages`, {
            method: "POST",
            token,
            locale,
            body: { message: text },
          });
        }
      }

      if (msgRes.ok && msgRes.body.data?.bot_reply) {
        const reply = msgRes.body.data.bot_reply;
        const userMsg = msgRes.body.data.user_message;
        setChatMessages((prev) => [
          ...prev.filter((m) => m.id !== tempId),
          userMsg,
          {
            ...reply,
            metadata: {
              ...(reply.metadata || {}),
              steps: reply.steps || reply.metadata?.steps || [],
            },
          },
        ]);
      } else if (msgRes.ok && activeUuid) {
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
        res.body.message ||
          `Laporan ${tk.ticket_number} berhasil diteruskan ke petugas.`
      );
      setChatSessionUuid(null);
      await bootstrapWidgetSession(
        token,
        locale,
        currentCourse.pageUrl,
        currentCourse.courseName
      );
      await loadNotifications(token, locale);
      await loadTicketsList(token, locale);
      await fetchTicketDetail(tk.ticket_number, token, locale, false);
      setCivitasTab("tickets");
      setWidgetOpen(false);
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
    setIsSubmittingTicket(true);
    try {
      const res = await apiRequest<TicketItem>("/api/tickets", {
        method: "POST",
        token,
        locale,
        body: {
          subject,
          description,
          category_id: categoryId ? Number(categoryId) : null,
          spada_course_context: currentCourse.courseName,
        },
      });

      if (res.ok && res.body.data) {
        notifyBanner(
          res.body.message ||
            `Laporan ${res.body.data.ticket_number} berhasil dikirim.`
        );
        setFormSubject("");
        setFormDescription("");
        setFormCategoryId("");
        setPreviewResult(null);

        await bootstrapWidgetSession(
          token,
          locale,
          currentCourse.pageUrl,
          currentCourse.courseName
        );
        await loadNotifications(token, locale);
        await loadTicketsList(token, locale);
        await fetchTicketDetail(
          res.body.data.ticket_number,
          token,
          locale,
          false
        );
        setCivitasTab("tickets");
      } else if (res.body.message) {
        notifyBanner(res.body.message);
      }
    } finally {
      setIsSubmittingTicket(false);
    }
  };

  const handleSendTicketReply = async (
    ticketNumber: string,
    messageText: string,
    isOfficerView = false
  ) => {
    if (!token || !messageText.trim()) return;
    const res = await apiRequest(`/api/tickets/${ticketNumber}/replies`, {
      method: "POST",
      token,
      locale,
      body: { message: messageText.trim() },
    });
    if (res.ok) {
      if (isOfficerView) {
        setOfficerReplyText("");
      } else {
        setReplyText("");
      }
      notifyBanner(res.body.message || "Pesan balasan berhasil dikirim.");
      await fetchTicketDetail(ticketNumber, token, locale, isOfficerView);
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
          "Status laporan berhasil diperbarui dan diberitahukan ke pelapor."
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
      await loadAnalytics(token, locale);
    } else if (res.body.message) {
      notifyBanner(res.body.message);
    }
  };

  const handleOfficerEscalateL2 = async () => {
    if (!token || !officerSelectedTicket || !officerEscalationNote.trim()) {
      notifyBanner(
        locale === "en"
          ? "Please enter technical chronology notes before escalating."
          : "Harap isi catatan teknis sebelum meneruskan ke Tim Teknis."
      );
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
      notifyBanner(
        res.body.message || "Laporan berhasil diteruskan ke Tim Teknis."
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
      await loadAnalytics(token, locale);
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
    const stepsArr = newFaqStepsId
      .split("\n")
      .map((s) => s.trim())
      .filter(Boolean);

    const res = await apiRequest("/api/faqs", {
      method: "POST",
      token,
      locale,
      body: {
        ticket_category_id: newFaqCategoryId ? Number(newFaqCategoryId) : null,
        question_id: newFaqQuestionId,
        question_en: newFaqQuestionEn || newFaqQuestionId,
        answer_id: newFaqAnswerId,
        answer_en: newFaqAnswerEn || newFaqAnswerId,
        steps_id: stepsArr,
        steps_en: stepsArr,
        keywords_id: keywordsArr.length ? keywordsArr : ["panduan"],
        keywords_en: keywordsArr.length ? keywordsArr : ["guide"],
      },
    });

    if (res.ok) {
      setNewFaqCategoryId("");
      setNewFaqQuestionId("");
      setNewFaqQuestionEn("");
      setNewFaqAnswerId("");
      setNewFaqAnswerEn("");
      setNewFaqStepsId("");
      setNewFaqKeywords("");
      notifyBanner(res.body.message || "Artikel panduan berhasil diterbitkan.");
      await loadFaqsAndCategories(token, locale);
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
      notifyBanner(res.body.message || "Artikel panduan berhasil dihapus.");
      await loadFaqsAndCategories(token, locale);
    } else if (res.body.message) {
      notifyBanner(res.body.message);
    }
  };

  const handleSaveSettings = async (e: React.FormEvent) => {
    e.preventDefault();
    if (!token) return;
    const payload: Record<string, string | number | boolean> = {};
    Object.entries(settingEdits).forEach(([k, val]) => {
      if (val === "true") payload[k] = true;
      else if (val === "false") payload[k] = false;
      else if (!Number.isNaN(Number(val)) && val.trim() !== "" && !val.includes(":"))
        payload[k] = Number(val);
      else payload[k] = val;
    });

    const res = await apiRequest("/api/system/settings", {
      method: "PATCH",
      token,
      locale,
      body: payload,
    });
    if (res.ok) {
      notifyBanner(
        res.body.message || "Pengaturan layanan berhasil disimpan."
      );
      await loadSystemSettings(token, locale);
      await loadPublicStatus(locale);
    } else if (res.body.message) {
      notifyBanner(res.body.message);
    }
  };

  const handleMarkNotificationRead = async (
    id: number,
    ticketNumber: string | null
  ) => {
    if (!token) return;
    await apiRequest(`/api/notifications/${id}/read`, {
      method: "PATCH",
      token,
      locale,
    });
    await loadNotifications(token, locale);
    if (ticketNumber && currentUser) {
      const isOfficer =
        currentUser.role === "petugas_l1" || currentUser.role === "admin_l2";
      await fetchTicketDetail(ticketNumber, token, locale, isOfficer);
      if (isOfficer) {
        setOfficerTab("queue");
      } else {
        setCivitasTab("tickets");
      }
      setNotifDropdownOpen(false);
      setWidgetOpen(false);
    }
  };

  const handleMarkAllNotificationsRead = async () => {
    if (!token) return;
    await apiRequest("/api/notifications/read-all", {
      method: "POST",
      token,
      locale,
    });
    await loadNotifications(token, locale);
  };

  // Filtered FAQs for Portal
  const filteredFaqs = allFaqs.filter((f) => {
    const matchesCategory =
      faqCategoryFilter === "all" ||
      f.category?.slug === faqCategoryFilter ||
      String(f.category?.id) === faqCategoryFilter;
    const q = faqSearch.trim().toLowerCase();
    if (!q) return matchesCategory;
    return (
      matchesCategory &&
      (f.question.toLowerCase().includes(q) ||
        f.answer.toLowerCase().includes(q))
    );
  });

  // =====================================================================
  // LOADING SCREEN
  // =====================================================================
  if (isInitializing) {
    return (
      <div className="min-h-screen flex items-center justify-center bg-[#F5EFE7] text-[#1A1008]">
        <div className="text-center space-y-3">
          <div className="w-11 h-11 rounded-[12px] bg-[#1A1008] text-[#F5EFE7] flex items-center justify-center font-cormorant font-bold text-2xl mx-auto">
            S
          </div>
          <p className="font-instrument text-xs uppercase tracking-[0.14em] text-[#8C6C16] font-semibold">
            SPADA UNIVERSITAS NEGERI GORONTALO
          </p>
        </div>
      </div>
    );
  }

  // =====================================================================
  // UNAUTHENTICATED VIEW: PRODUCTION LOGIN PORTAL
  // =====================================================================
  if (!token || !currentUser) {
    return (
      <div className="min-h-screen flex flex-col bg-[#F5EFE7] text-[#1A1008]">
        {/* Top Institutional Bar */}
        <header className="border-b border-[#E6DFD5] bg-[#F5EFE7]/95 backdrop-blur-md">
          <div className="max-w-[1160px] mx-auto px-5 h-16 flex items-center justify-between">
            <div className="flex items-center gap-3">
              <div className="w-9 h-9 rounded-[10px] bg-[#1A1008] text-[#F5EFE7] flex items-center justify-center font-cormorant font-bold text-lg">
                S
              </div>
              <div>
                <div className="font-instrument text-sm font-bold tracking-[0.08em] uppercase text-[#1A1008]">
                  SPADA UNG
                </div>
                <div className="text-[11px] text-[#6B6358]">
                  {locale === "en"
                    ? "Integrated Helpdesk & Support Center"
                    : "Pusat Bantuan & Layanan Terpadu"}
                </div>
              </div>
            </div>

            <div className="flex items-center gap-3">
              <span className="hidden sm:inline-flex items-center gap-1.5 bg-[#EDE3D6] rounded-full px-3 py-1 text-[11px] font-instrument font-semibold text-[#1A1008]">
                <span className="w-1.5 h-1.5 rounded-full bg-[#5E7D5E]" />
                {operationalStatus?.is_formal_work_hours
                  ? t.workHoursActive
                  : t.operational24h}
              </span>

              <div className="inline-flex rounded-[9px] bg-[#EDE3D6] p-0.5 border border-[#DED3C2] font-instrument">
                <button
                  type="button"
                  onClick={() => handleSwitchLanguage("id")}
                  className={`px-2.5 py-1 rounded-[7px] text-[11px] font-semibold transition ${
                    locale === "id"
                      ? "bg-[#1A1008] text-[#F5EFE7]"
                      : "text-[#6B6358] hover:text-[#1A1008]"
                  }`}
                >
                  ID
                </button>
                <button
                  type="button"
                  onClick={() => handleSwitchLanguage("en")}
                  className={`px-2.5 py-1 rounded-[7px] text-[11px] font-semibold transition ${
                    locale === "en"
                      ? "bg-[#1A1008] text-[#F5EFE7]"
                      : "text-[#6B6358] hover:text-[#1A1008]"
                  }`}
                >
                  EN
                </button>
              </div>
            </div>
          </div>
        </header>

        {/* Main Login Split Layout */}
        <main className="flex-1 flex items-center py-12 px-5">
          <div className="max-w-[1100px] w-full mx-auto grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            {/* Left Column: Editorial Identity */}
            <div className="lg:col-span-7 space-y-6">
              <div className="inline-flex items-center gap-2 bg-[#EDE3D6] border border-[#DED3C2] rounded-full px-3.5 py-1">
                <span className="w-1.5 h-1.5 rounded-full bg-[#5E7D5E]" />
                <span className="font-instrument text-[11px] font-semibold uppercase tracking-[0.12em] text-[#1A1008]">
                  UPA TIK • UNIVERSITAS NEGERI GORONTALO
                </span>
              </div>

              <div className="space-y-3">
                <h1 className="font-cormorant text-4xl sm:text-5xl font-light leading-[1.12] text-[#1A1008]">
                  {locale === "en" ? (
                    <>
                      Integrated Support &{" "}
                      <span className="italic font-normal text-[#8C6C16]">
                        Virtual Assistant
                      </span>{" "}
                      for Online Learning
                    </>
                  ) : (
                    <>
                      Layanan Bantuan Terpadu &{" "}
                      <span className="italic font-normal text-[#8C6C16]">
                        Asisten Virtual
                      </span>{" "}
                      Pembelajaran Daring
                    </>
                  )}
                </h1>
                <div className="gold-rule" />
              </div>

              <p className="text-sm sm:text-base text-[#5B5346] leading-relaxed max-w-[580px]">
                {locale === "en"
                  ? "Official support portal for students, lecturers, and academic support staff of SPADA Universitas Negeri Gorontalo. Sign in with your institutional account to access self-service guides, virtual assistant, and real-time issue tracking."
                  : "Portal resmi pendampingan teknis pembelajaran daring bagi Mahasiswa, Dosen, dan Pengelola SPADA Universitas Negeri Gorontalo. Masuk menggunakan akun institusi Anda untuk mengakses panduan mandiri, asisten virtual 24 jam, serta pelacakan tiket laporan."}
              </p>

              {/* 3-Column Service Highlights Strip */}
              <div className="grid grid-cols-3 gap-4 pt-4 border-t border-[#DED3C2]">
                <div>
                  <div className="font-cormorant text-2xl sm:text-3xl font-semibold text-[#1A1008]">
                    24 Jam
                  </div>
                  <div className="font-instrument text-[11px] text-[#6B6358] mt-0.5">
                    {locale === "en"
                      ? "Virtual Assistant & Self-Service Guides"
                      : "Asisten Virtual & Panduan Mandiri"}
                  </div>
                </div>
                <div className="border-l border-[#DED3C2] pl-4">
                  <div className="font-cormorant text-2xl sm:text-3xl font-semibold text-[#8C6C16]">
                    &lt; 15 Menit
                  </div>
                  <div className="font-instrument text-[11px] text-[#6B6358] mt-0.5">
                    {locale === "en"
                      ? "Target Response for Exam Issues"
                      : "Target Tanggap Kendala Ujian"}
                  </div>
                </div>
                <div className="border-l border-[#DED3C2] pl-4">
                  <div className="font-cormorant text-2xl sm:text-3xl font-semibold text-[#1A1008]">
                    Real-Time
                  </div>
                  <div className="font-instrument text-[11px] text-[#6B6358] mt-0.5">
                    {locale === "en"
                      ? "Transparent Status & Notifications"
                      : "Pelacakan Status & Pemberitahuan"}
                  </div>
                </div>
              </div>
            </div>

            {/* Right Column: Login Card */}
            <div className="lg:col-span-5">
              <div className="campus-card p-7 sm:p-8 space-y-6 bg-white">
                <div className="space-y-1.5">
                  <span className="kicker-label">
                    {locale === "en"
                      ? "SINGLE SIGN-ON ACCESS"
                      : "AUTENTIKASI AKUN SPADA"}
                  </span>
                  <h2 className="font-cormorant text-2xl sm:text-3xl font-semibold text-[#1A1008]">
                    {locale === "en"
                      ? "Sign In to Helpdesk Portal"
                      : "Masuk ke Portal Bantuan"}
                  </h2>
                  <p className="text-xs text-[#6B6358]">
                    {locale === "en"
                      ? "Enter your NIM, NIP, Staff ID, or official UNG email address."
                      : "Gunakan NIM, NIP, ID Petugas, atau alamat email resmi UNG Anda."}
                  </p>
                </div>

                {loginError && (
                  <div className="p-3.5 rounded-[12px] bg-[#FDF2F2] border border-[#F5C6CB] text-xs text-[#C0392B] font-medium">
                    {loginError}
                  </div>
                )}

                <form onSubmit={handleLoginSubmit} className="space-y-4">
                  <div>
                    <label
                      htmlFor="login-identifier"
                      className="block font-instrument text-[11px] font-semibold uppercase tracking-wider text-[#5B5346] mb-1.5"
                    >
                      {locale === "en"
                        ? "NIM / NIP / User ID / Email"
                        : "NIM / NIP / ID Pengguna / Email"}
                    </label>
                    <input
                      id="login-identifier"
                      type="text"
                      required
                      autoComplete="username"
                      value={loginIdentifier}
                      onChange={(e) => setLoginIdentifier(e.target.value)}
                      placeholder={
                        locale === "en"
                          ? "Enter your NIM, NIP, or User ID"
                          : "Masukkan NIM, NIP, atau ID Pengguna"
                      }
                      className="w-full px-4 py-3 rounded-[12px] border border-[#E6DFD5] bg-[#FAF7F2] focus:bg-white text-sm text-[#1A1008] focus:outline-none focus:border-[#8C6C16] transition"
                    />
                  </div>

                  <div>
                    <label
                      htmlFor="login-password"
                      className="block font-instrument text-[11px] font-semibold uppercase tracking-wider text-[#5B5346] mb-1.5"
                    >
                      {locale === "en" ? "Password" : "Kata Sandi"}
                    </label>
                    <div className="relative">
                      <input
                        id="login-password"
                        type={showPassword ? "text" : "password"}
                        required
                        autoComplete="current-password"
                        value={loginPassword}
                        onChange={(e) => setLoginPassword(e.target.value)}
                        placeholder={
                          locale === "en"
                            ? "Enter your password"
                            : "Masukkan kata sandi"
                        }
                        className="w-full px-4 py-3 pr-16 rounded-[12px] border border-[#E6DFD5] bg-[#FAF7F2] focus:bg-white text-sm text-[#1A1008] focus:outline-none focus:border-[#8C6C16] transition"
                      />
                      <button
                        type="button"
                        onClick={() => setShowPassword((prev) => !prev)}
                        className="absolute right-3 top-1/2 -translate-y-1/2 text-[11px] font-instrument font-semibold text-[#8C6C16] hover:text-[#1A1008] px-2 py-1"
                      >
                        {showPassword
                          ? locale === "en"
                            ? "Hide"
                            : "Sembunyikan"
                          : locale === "en"
                          ? "Show"
                          : "Tampilkan"}
                      </button>
                    </div>
                  </div>

                  <button
                    type="submit"
                    disabled={isLoggingIn}
                    className="w-full py-3.5 rounded-[12px] bg-[#1A1008] hover:bg-[#8C6C16] text-[#F5EFE7] font-instrument text-xs font-semibold uppercase tracking-wider transition disabled:opacity-50"
                  >
                    {isLoggingIn
                      ? locale === "en"
                        ? "Signing In..."
                        : "Memverifikasi Akun..."
                      : locale === "en"
                      ? "Sign In to SPADA Helpdesk"
                      : "Masuk ke Layanan Bantuan"}
                  </button>
                </form>

                <div className="pt-4 border-t border-[#F0EAE1] flex items-center justify-between text-[11px] text-[#6B6358]">
                  <span>
                    {locale === "en"
                      ? "Service Hours: 08:00–16:00 WITA"
                      : "Jam Kerja Petugas: 08.00–16.00 WITA"}
                  </span>
                  <span className="font-mono-code text-[#8C6C16]">
                    spada.ung.ac.id
                  </span>
                </div>
              </div>
            </div>
          </div>
        </main>

        {/* Footer */}
        <footer className="border-t border-[#E6DFD5] py-5 px-5 text-center text-xs text-[#6B6358]">
          © {new Date().getFullYear()} UPA Teknologi Informasi dan Komunikasi —
          Universitas Negeri Gorontalo.
        </footer>
      </div>
    );
  }

  const isCivitas =
    currentUser.role === "mahasiswa" || currentUser.role === "dosen";
  const isOfficer =
    currentUser.role === "petugas_l1" || currentUser.role === "admin_l2";
  const isPimpinan = currentUser.role === "pimpinan";

  // =====================================================================
  // AUTHENTICATED LAYOUT SHELL
  // =====================================================================
  return (
    <div className="min-h-screen flex flex-col bg-[#F5EFE7] text-[#1A1008]">
      {/* Top Status Banner Notice */}
      {statusNotice && (
        <div className="bg-[#1A1008] text-[#F5EFE7] px-5 py-2 text-center text-xs font-instrument">
          <span className="inline-flex items-center gap-2">
            <span className="w-2 h-2 rounded-full bg-[#F1C40B]" />
            {statusNotice}
          </span>
        </div>
      )}

      {/* Sticky Top Navbar */}
      <header className="sticky top-0 z-40 bg-[#F5EFE7]/95 backdrop-blur-md border-b border-[#E6DFD5]">
        <div className="max-w-[1200px] mx-auto px-5 h-16 flex items-center justify-between gap-4">
          {/* Brand */}
          <div className="flex items-center gap-3 shrink-0">
            <div className="w-9 h-9 rounded-[10px] bg-[#1A1008] text-[#F5EFE7] flex items-center justify-center font-cormorant font-bold text-lg">
              S
            </div>
            <div>
              <div className="font-instrument text-sm font-bold tracking-[0.08em] uppercase text-[#1A1008]">
                SPADA UNG
              </div>
              <div className="text-[11px] text-[#6B6358] hidden sm:block">
                {isOfficer
                  ? locale === "en"
                    ? "Helpdesk Operations Console"
                    : "Konsol Operasional Helpdesk"
                  : isPimpinan
                  ? locale === "en"
                    ? "Executive Service Analytics"
                    : "Dashboard Eksekutif Layanan"
                  : locale === "en"
                  ? "Support & Helpdesk Center"
                  : "Pusat Bantuan Pembelajaran Daring"}
              </div>
            </div>
          </div>

          {/* Right Controls: Operational Pill, Language, Notifications, User Profile, Logout */}
          <div className="flex items-center gap-2.5">
            <span className="hidden lg:inline-flex items-center gap-1.5 bg-[#EDE3D6] rounded-full px-3 py-1 text-[11px] font-instrument font-semibold text-[#1A1008]">
              <span className="w-1.5 h-1.5 rounded-full bg-[#5E7D5E]" />
              {operationalStatus?.is_formal_work_hours
                ? t.workHoursActive
                : t.operational24h}
            </span>

            {/* Language Switcher */}
            <div className="inline-flex rounded-[9px] bg-[#EDE3D6] p-0.5 border border-[#DED3C2] font-instrument">
              <button
                type="button"
                onClick={() => handleSwitchLanguage("id")}
                className={`px-2 py-1 rounded-[7px] text-[11px] font-semibold transition ${
                  locale === "id"
                    ? "bg-[#1A1008] text-[#F5EFE7]"
                    : "text-[#6B6358] hover:text-[#1A1008]"
                }`}
              >
                ID
              </button>
              <button
                type="button"
                onClick={() => handleSwitchLanguage("en")}
                className={`px-2 py-1 rounded-[7px] text-[11px] font-semibold transition ${
                  locale === "en"
                    ? "bg-[#1A1008] text-[#F5EFE7]"
                    : "text-[#6B6358] hover:text-[#1A1008]"
                }`}
              >
                EN
              </button>
            </div>

            {/* Notification Bell */}
            {!isPimpinan && (
              <div className="relative">
                <button
                  type="button"
                  onClick={() => setNotifDropdownOpen((prev) => !prev)}
                  aria-label="Notifikasi"
                  className="relative w-9 h-9 rounded-[10px] border border-[#E6DFD5] bg-white hover:border-[#1A1008] flex items-center justify-center text-[#1A1008] transition"
                >
                  <svg
                    width="16"
                    height="16"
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
                    <span className="absolute -top-1 -right-1 px-1.5 py-0.2 rounded-full bg-[#8C6C16] text-white text-[9px] font-bold">
                      {unreadCount}
                    </span>
                  )}
                </button>

                {notifDropdownOpen && (
                  <div className="absolute right-0 mt-2 w-80 sm:w-96 bg-white rounded-[16px] border border-[#E6DFD5] shadow-xl p-4 z-50 space-y-2.5 text-xs">
                    <div className="flex items-center justify-between pb-2 border-b border-[#F0EAE1]">
                      <span className="kicker-label">
                        {locale === "en" ? "Notifications" : "Pemberitahuan"}
                      </span>
                      <button
                        type="button"
                        onClick={handleMarkAllNotificationsRead}
                        className="text-[11px] font-instrument font-semibold text-[#8C6C16] hover:underline"
                      >
                        {t.markAllReadBtn}
                      </button>
                    </div>
                    <div className="max-h-72 overflow-y-auto space-y-2">
                      {notifications.length === 0 ? (
                        <p className="py-6 text-center text-[#6B6358]">
                          {locale === "en"
                            ? "No notifications yet."
                            : "Belum ada pemberitahuan."}
                        </p>
                      ) : (
                        notifications.map((n) => (
                          <div
                            key={n.id}
                            onClick={() =>
                              handleMarkNotificationRead(n.id, n.ticket_number)
                            }
                            className={`p-3 rounded-[12px] border cursor-pointer transition ${
                              n.is_read
                                ? "border-[#E6DFD5] bg-white text-[#6B6358]"
                                : "border-[#8C6C16] bg-[#FFFBF0] text-[#1A1008]"
                            }`}
                          >
                            <div className="font-semibold text-xs">
                              {n.title}
                            </div>
                            <div className="text-[11px] mt-0.5 leading-relaxed">
                              {n.message}
                            </div>
                          </div>
                        ))
                      )}
                    </div>
                  </div>
                )}
              </div>
            )}

            {/* Active User Badge & Logout */}
            <div className="flex items-center gap-2 pl-2 border-l border-[#DED3C2]">
              <div className="text-right hidden md:block">
                <div className="text-xs font-semibold text-[#1A1008] leading-tight">
                  {currentUser.name}
                </div>
                <div className="text-[10px] font-instrument text-[#8C6C16] font-semibold uppercase tracking-wider">
                  {translateRoleLabel(currentUser.role)} •{" "}
                  {currentUser.identity_number}
                </div>
              </div>
              <button
                type="button"
                onClick={handleLogout}
                className="px-3 py-2 rounded-[10px] border border-[#E6DFD5] bg-white hover:bg-[#1A1008] hover:text-[#F5EFE7] hover:border-[#1A1008] font-instrument text-xs font-semibold transition"
              >
                {locale === "en" ? "Sign Out" : "Keluar"}
              </button>
            </div>
          </div>
        </div>
      </header>

      {/* ===================================================================
          WORKSPACE 1: MAHASISWA & DOSEN (PORTAL PUSAT BANTUAN SPADA)
         =================================================================== */}
      {isCivitas && (
        <main className="flex-1 max-w-[1200px] w-full mx-auto px-5 py-8 space-y-8">
          {/* Editorial Hero & Quick Search */}
          <section className="campus-card p-7 sm:p-9 bg-white space-y-6">
            <div className="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
              <div className="space-y-2.5 max-w-2xl">
                <span className="kicker-label">
                  {translateRoleLabel(currentUser.role)} •{" "}
                  {currentUser.faculty || "Universitas Negeri Gorontalo"}
                </span>
                <h1 className="font-cormorant text-3xl sm:text-4xl font-semibold text-[#1A1008] leading-tight">
                  {locale === "en"
                    ? `Welcome, ${currentUser.name}. How can we assist your learning today?`
                    : `Halo, ${currentUser.name}. Ada kendala pembelajaran yang bisa kami bantu?`}
                </h1>
                <div className="gold-rule" />
              </div>

              {/* Active Course Context Selector */}
              <div className="w-full lg:w-80 bg-[#FAF7F2] p-3.5 rounded-[14px] border border-[#E6DFD5]">
                <label className="block font-instrument text-[10px] font-semibold uppercase tracking-wider text-[#8C6C16] mb-1">
                  {locale === "en"
                    ? "Active SPADA Course Context"
                    : "Mata Kuliah SPADA Aktif"}
                </label>
                <select
                  value={selectedCourseIdx}
                  onChange={(e) => setSelectedCourseIdx(Number(e.target.value))}
                  className="w-full bg-white border border-[#E6DFD5] rounded-[9px] px-2.5 py-1.5 text-xs font-instrument text-[#1A1008] focus:outline-none focus:border-[#8C6C16]"
                >
                  {SPADA_COURSE_OPTIONS.map((c, idx) => (
                    <option key={c.pageUrl} value={idx}>
                      {c.courseName}
                    </option>
                  ))}
                </select>
              </div>
            </div>

            {/* Navigation Tabs + Quick Assistant Button */}
            <div className="flex flex-wrap items-center justify-between gap-3 pt-4 border-t border-[#F0EAE1]">
              <div className="inline-flex flex-wrap gap-2 font-instrument">
                <button
                  type="button"
                  onClick={() => setCivitasTab("faq")}
                  className={`px-4 py-2.5 rounded-[11px] text-xs font-semibold transition border ${
                    civitasTab === "faq"
                      ? "bg-[#1A1008] text-[#F5EFE7] border-[#1A1008]"
                      : "bg-[#FAF7F2] text-[#5B5346] border-[#E6DFD5] hover:border-[#8C6C16]"
                  }`}
                >
                  {locale === "en"
                    ? "Self-Service Guides (FAQ)"
                    : "Pusat Panduan Mandiri (FAQ)"}
                </button>
                <button
                  type="button"
                  onClick={() => setCivitasTab("tickets")}
                  className={`px-4 py-2.5 rounded-[11px] text-xs font-semibold transition border flex items-center gap-2 ${
                    civitasTab === "tickets"
                      ? "bg-[#1A1008] text-[#F5EFE7] border-[#1A1008]"
                      : "bg-[#FAF7F2] text-[#5B5346] border-[#E6DFD5] hover:border-[#8C6C16]"
                  }`}
                >
                  <span>
                    {locale === "en"
                      ? "My Support Reports"
                      : "Tiket Laporan Saya"}
                  </span>
                  <span className="px-2 py-0.2 rounded-full bg-[#EDE3D6] text-[#1A1008] text-[10px]">
                    {ticketList.length}
                  </span>
                </button>
                <button
                  type="button"
                  onClick={() => setCivitasTab("create")}
                  className={`px-4 py-2.5 rounded-[11px] text-xs font-semibold transition border ${
                    civitasTab === "create"
                      ? "bg-[#1A1008] text-[#F5EFE7] border-[#1A1008]"
                      : "bg-[#FAF7F2] text-[#5B5346] border-[#E6DFD5] hover:border-[#8C6C16]"
                  }`}
                >
                  {locale === "en"
                    ? "+ Submit New Report"
                    : "+ Buat Laporan Kendala"}
                </button>
              </div>

              <button
                type="button"
                onClick={() => {
                  setWidgetTab("chat");
                  setWidgetOpen(true);
                }}
                className="px-4 py-2.5 rounded-[11px] bg-[#8C6C16] hover:bg-[#1A1008] text-white font-instrument text-xs font-semibold transition flex items-center gap-2"
              >
                <span className="w-2 h-2 rounded-full bg-[#F1C40B]" />
                {locale === "en"
                  ? "Ask Virtual Assistant (24/7)"
                  : "Tanya Asisten Virtual (24 Jam)"}
              </button>
            </div>
          </section>

          {/* CIVITAS TAB 1: SELF-SERVICE GUIDES (FAQ) */}
          {civitasTab === "faq" && (
            <section className="space-y-6">
              {/* Search & Category Filter Bar */}
              <div className="campus-card p-5 bg-white flex flex-col md:flex-row items-stretch md:items-center gap-3">
                <input
                  type="text"
                  value={faqSearch}
                  onChange={(e) => setFaqSearch(e.target.value)}
                  placeholder={
                    locale === "en"
                      ? "Search issue guides (e.g., assignment upload, password reset, grades, quiz)..."
                      : "Cari topik kendala (misal: gagal unggah tugas, lupa password, nilai belum tampil, kuis)..."
                  }
                  className="flex-1 px-4 py-2.5 rounded-[11px] border border-[#E6DFD5] bg-[#FAF7F2] focus:bg-white text-xs text-[#1A1008] focus:outline-none focus:border-[#8C6C16]"
                />
                <select
                  value={faqCategoryFilter}
                  onChange={(e) => setFaqCategoryFilter(e.target.value)}
                  className="px-3.5 py-2.5 rounded-[11px] border border-[#E6DFD5] bg-[#FAF7F2] text-xs font-instrument text-[#1A1008] focus:outline-none focus:border-[#8C6C16]"
                >
                  <option value="all">
                    {locale === "en" ? "All Categories" : "Semua Kategori"}
                  </option>
                  {categories.map((cat) => (
                    <option key={cat.id} value={cat.slug}>
                      {locale === "en" ? cat.name_en : cat.name_id}
                    </option>
                  ))}
                </select>
              </div>

              {/* FAQ Accordion Cards */}
              <div className="grid grid-cols-1 gap-3.5">
                {filteredFaqs.map((faq) => {
                  const isOpen = expandedFaqId === faq.id;
                  return (
                    <div
                      key={faq.id}
                      className="campus-card bg-white overflow-hidden transition"
                    >
                      <button
                        type="button"
                        onClick={() =>
                          setExpandedFaqId(isOpen ? null : faq.id)
                        }
                        className="w-full p-5 text-left flex items-start justify-between gap-4 hover:bg-[#FAF7F2]/60 transition"
                      >
                        <div className="space-y-1">
                          {faq.category && (
                            <span className="kicker-label">
                              {locale === "en"
                                ? faq.category.name_en
                                : faq.category.name_id}
                            </span>
                          )}
                          <h3 className="font-cormorant text-xl font-semibold text-[#1A1008]">
                            {faq.question}
                          </h3>
                        </div>
                        <span className="w-7 h-7 rounded-[8px] border border-[#E6DFD5] flex items-center justify-center text-xs font-bold text-[#8C6C16] shrink-0">
                          {isOpen ? "−" : "+"}
                        </span>
                      </button>

                      {isOpen && (
                        <div className="px-5 pb-5 pt-2 border-t border-[#F0EAE1] space-y-4 text-xs">
                          <p className="text-[#2F2A24] leading-relaxed">
                            {faq.answer}
                          </p>
                          {faq.steps && faq.steps.length > 0 && (
                            <div className="p-4 rounded-[12px] bg-[#FAF7F2] border border-[#E6DFD5] space-y-2">
                              <div className="font-instrument text-[11px] font-bold uppercase tracking-wider text-[#8C6C16]">
                                {locale === "en"
                                  ? "Step-by-Step Resolution:"
                                  : "Langkah-Langkah Penyelesaian:"}
                              </div>
                              <ol className="list-decimal pl-5 space-y-1.5 text-[#1A1008] leading-relaxed">
                                {faq.steps.map((st, idx) => (
                                  <li key={idx}>{st}</li>
                                ))}
                              </ol>
                            </div>
                          )}
                          <div className="flex flex-wrap items-center justify-between gap-3 pt-2">
                            <span className="text-[11px] text-[#6B6358]">
                              {locale === "en"
                                ? "Still experiencing issues after following these steps?"
                                : "Kendala masih berlanjut setelah mengikuti panduan di atas?"}
                            </span>
                            <button
                              type="button"
                              onClick={() => {
                                setFormCategoryId(
                                  faq.category ? String(faq.category.id) : ""
                                );
                                setCivitasTab("create");
                              }}
                              className="px-3.5 py-2 rounded-[9px] bg-[#1A1008] hover:bg-[#8C6C16] text-[#F5EFE7] font-instrument text-[11px] font-semibold transition"
                            >
                              {locale === "en"
                                ? "Submit Support Report"
                                : "Ajukan Laporan ke Petugas"}
                            </button>
                          </div>
                        </div>
                      )}
                    </div>
                  );
                })}
              </div>
            </section>
          )}

          {/* CIVITAS TAB 2: MY SUPPORT REPORTS */}
          {civitasTab === "tickets" && (
            <section className="grid grid-cols-1 lg:grid-cols-12 gap-6">
              {/* Left List */}
              <div className="lg:col-span-5 space-y-3">
                <div className="flex items-center justify-between">
                  <h2 className="font-cormorant text-2xl font-semibold text-[#1A1008]">
                    {t.ticketListTitle}
                  </h2>
                  <button
                    type="button"
                    onClick={() => setCivitasTab("create")}
                    className="text-xs font-instrument font-semibold text-[#8C6C16] hover:underline"
                  >
                    {locale === "en" ? "+ New Report" : "+ Buat Laporan"}
                  </button>
                </div>

                {ticketList.length === 0 ? (
                  <div className="campus-card p-8 bg-white text-center text-xs text-[#6B6358]">
                    {locale === "en"
                      ? "You have not submitted any support reports yet."
                      : "Anda belum memiliki riwayat laporan kendala."}
                  </div>
                ) : (
                  ticketList.map((tk) => {
                    const active =
                      selectedTicket?.ticket_number === tk.ticket_number;
                    const stageIndex = ticketStages.indexOf(tk.status);
                    return (
                      <div
                        key={tk.id}
                        onClick={() =>
                          fetchTicketDetail(
                            tk.ticket_number,
                            token,
                            locale,
                            false
                          )
                        }
                        className={`campus-card p-4 cursor-pointer transition space-y-2.5 ${
                          active
                            ? "border-[#1A1008] bg-[#FAF7F2]"
                            : "bg-white hover:border-[#8C6C16]"
                        }`}
                      >
                        <div className="flex items-center justify-between gap-2">
                          <span className="font-mono-code text-xs font-bold text-[#1A1008]">
                            {tk.ticket_number}
                          </span>
                          <div className="flex items-center gap-1.5">
                            <span
                              className={`text-[10px] font-instrument font-semibold uppercase px-2 py-0.5 rounded-full border ${priorityTagStyle(
                                tk.priority
                              )}`}
                            >
                              {translatePriority(tk.priority)}
                            </span>
                            <span className="text-[10px] font-instrument font-semibold px-2.5 py-0.5 rounded-full bg-[#EDE3D6] text-[#1A1008]">
                              {translateStatus(tk.status)}
                            </span>
                          </div>
                        </div>

                        <div className="text-sm font-semibold text-[#1A1008] leading-snug">
                          {tk.subject}
                        </div>

                        <div className="flex items-center justify-between pt-1">
                          <span className="text-[11px] text-[#6B6358]">
                            {tk.category
                              ? locale === "en"
                                ? tk.category.name_en
                                : tk.category.name_id
                              : "-"}
                          </span>
                          {/* Animated Step Progress Pills */}
                          <div className="flex items-center gap-1">
                            {ticketStages.map((st, idx) => (
                              <span
                                key={st}
                                style={{
                                  width: idx === stageIndex ? 18 : 6,
                                }}
                                className={`h-1.5 rounded-full transition-all ${
                                  idx <= stageIndex
                                    ? "bg-[#8C6C16]"
                                    : "bg-[#DED6C8]"
                                }`}
                              />
                            ))}
                          </div>
                        </div>
                      </div>
                    );
                  })
                )}
              </div>

              {/* Right Ticket Detail & Discussion */}
              <div className="lg:col-span-7">
                {!selectedTicket ? (
                  <div className="campus-card p-10 bg-white text-center text-xs text-[#6B6358]">
                    {locale === "en"
                      ? "Select a report on the left to inspect its progress and reply to our support officer."
                      : "Pilih salah satu tiket laporan di sebelah kiri untuk melihat detail progres penanganan dan ruang diskusi."}
                  </div>
                ) : (
                  <div className="campus-card p-6 bg-white space-y-6">
                    <div className="flex flex-wrap items-start justify-between gap-3 pb-4 border-b border-[#F0EAE1]">
                      <div>
                        <div className="flex items-center gap-2">
                          <span className="font-mono-code text-xs font-bold text-[#8C6C16]">
                            {selectedTicket.ticket_number}
                          </span>
                          <span
                            className={`text-[10px] font-instrument font-semibold uppercase px-2.5 py-0.5 rounded-full border ${priorityTagStyle(
                              selectedTicket.priority
                            )}`}
                          >
                            {translatePriority(selectedTicket.priority)}
                          </span>
                        </div>
                        <h3 className="font-cormorant text-2xl font-semibold text-[#1A1008] mt-1">
                          {selectedTicket.subject}
                        </h3>
                        {selectedTicket.spada_course_context && (
                          <p className="text-xs text-[#6B6358] mt-0.5">
                            {selectedTicket.spada_course_context}
                          </p>
                        )}
                      </div>
                      <span className="px-3 py-1 rounded-full bg-[#1A1008] text-[#F5EFE7] font-instrument text-xs font-semibold">
                        {translateStatus(selectedTicket.status)}
                      </span>
                    </div>

                    {/* Visual Progress Steps */}
                    <div className="grid grid-cols-5 gap-2 pt-1">
                      {ticketStages.map((stage, idx) => {
                        const currentIdx = ticketStages.indexOf(
                          selectedTicket.status
                        );
                        const reached = idx <= currentIdx;
                        return (
                          <div key={stage} className="text-center space-y-1.5">
                            <div
                              className={`h-1.5 rounded-full ${
                                reached ? "bg-[#8C6C16]" : "bg-[#E6DFD5]"
                              }`}
                            />
                            <div
                              className={`font-instrument text-[10px] font-semibold ${
                                reached ? "text-[#1A1008]" : "text-[#9C9284]"
                              }`}
                            >
                              {translateStatus(stage)}
                            </div>
                          </div>
                        );
                      })}
                    </div>

                    {/* Description */}
                    <div className="p-4 rounded-[12px] bg-[#FAF7F2] border border-[#E6DFD5] text-xs space-y-1.5">
                      <div className="kicker-label">
                        {locale === "en"
                          ? "Reported Chronology"
                          : "Uraian Kendala yang Dilaporkan"}
                      </div>
                      <p className=" whitespace-pre-line text-[#1A1008] leading-relaxed">
                        {selectedTicket.description}
                      </p>
                    </div>

                    {/* Status History */}
                    <div className="space-y-2.5">
                      <h4 className="kicker-label">{t.statusHistoryTitle}</h4>
                      <div className="space-y-2">
                        {(selectedTicket.status_histories || []).map((h) => (
                          <div
                            key={h.id}
                            className="p-3 rounded-[10px] border border-[#F0EAE1] bg-[#FAF7F2]/60 text-xs flex items-start justify-between gap-3"
                          >
                            <div>
                              <span className="font-semibold text-[#1A1008]">
                                {translateStatus(h.new_status)}
                              </span>
                              {h.note && (
                                <p className="text-[#5B5346] mt-0.5">
                                  {h.note}
                                </p>
                              )}
                            </div>
                            <span className="text-[10px] font-mono-code text-[#6B6358] shrink-0">
                              {new Date(h.created_at).toLocaleTimeString(
                                locale === "en" ? "en-US" : "id-ID",
                                { hour: "2-digit", minute: "2-digit" }
                              )}
                            </span>
                          </div>
                        ))}
                      </div>
                    </div>

                    {/* Correspondence / Replies */}
                    <div className="space-y-3 pt-2 border-t border-[#F0EAE1]">
                      <h4 className="kicker-label">{t.correspondenceTitle}</h4>
                      <div className="space-y-2.5 max-h-60 overflow-y-auto">
                        {(selectedTicket.replies || []).length === 0 ? (
                          <p className="text-xs text-[#6B6358]">
                            {locale === "en"
                              ? "No follow-up messages yet."
                              : "Belum ada pesan balasan pada laporan ini."}
                          </p>
                        ) : (
                          (selectedTicket.replies || []).map((r) => (
                            <div
                              key={r.id}
                              className="p-3.5 rounded-[12px] bg-[#FAF7F2] border border-[#E6DFD5] text-xs space-y-1"
                            >
                              <div className="flex items-center justify-between">
                                <span className="font-semibold text-[#1A1008]">
                                  {r.user?.name || "Petugas Helpdesk"}
                                </span>
                                <span className="text-[10px] text-[#8C6C16] font-instrument uppercase font-semibold">
                                  {r.user
                                    ? translateRoleLabel(r.user.role)
                                    : ""}
                                </span>
                              </div>
                              <p className="text-[#2F2A24] leading-relaxed">
                                {r.message}
                              </p>
                            </div>
                          ))
                        )}
                      </div>

                      <div className="flex items-center gap-2 pt-2">
                        <input
                          type="text"
                          value={replyText}
                          onChange={(e) => setReplyText(e.target.value)}
                          placeholder={
                            locale === "en"
                              ? "Write a reply or additional information..."
                              : "Tulis balasan atau informasi tambahan untuk petugas..."
                          }
                          className="flex-1 px-3.5 py-2.5 rounded-[10px] border border-[#E6DFD5] bg-[#FAF7F2] focus:bg-white text-xs focus:outline-none focus:border-[#8C6C16]"
                        />
                        <button
                          type="button"
                          onClick={() =>
                            handleSendTicketReply(
                              selectedTicket.ticket_number,
                              replyText,
                              false
                            )
                          }
                          className="px-4 py-2.5 rounded-[10px] bg-[#1A1008] hover:bg-[#8C6C16] text-[#F5EFE7] font-instrument text-xs font-semibold transition"
                        >
                          {t.sendReplyBtn}
                        </button>
                      </div>
                    </div>
                  </div>
                )}
              </div>
            </section>
          )}

          {/* CIVITAS TAB 3: CREATE NEW SUPPORT REPORT */}
          {civitasTab === "create" && (
            <section className="grid grid-cols-1 lg:grid-cols-12 gap-6">
              <div className="lg:col-span-7">
                <form
                  onSubmit={(e) => {
                    e.preventDefault();
                    handleCreateTicket(
                      formSubject,
                      formDescription,
                      formCategoryId
                    );
                  }}
                  className="campus-card p-6 sm:p-8 bg-white space-y-5"
                >
                  <div>
                    <span className="kicker-label">
                      {locale === "en"
                        ? "OFFICIAL SUPPORT TICKET"
                        : "PENGAJUAN TIKET BANTUAN"}
                    </span>
                    <h2 className="font-cormorant text-2xl sm:text-3xl font-semibold text-[#1A1008] mt-1">
                      {t.createTicketTitle}
                    </h2>
                    <p className="text-xs text-[#6B6358] mt-1">
                      {t.createTicketSubtitle}
                    </p>
                  </div>

                  <div>
                    <label className="block font-instrument text-[11px] font-semibold uppercase tracking-wider text-[#5B5346] mb-1.5">
                      {t.subjectLabel} *
                    </label>
                    <input
                      type="text"
                      required
                      value={formSubject}
                      onChange={(e) => setFormSubject(e.target.value)}
                      placeholder={
                        locale === "en"
                          ? "e.g., Cannot submit Midterm Quiz because page is locked"
                          : "Contoh: Tidak bisa submit kuis UTS karena halaman terkunci saat ujian berlangsung"
                      }
                      className="w-full px-4 py-3 rounded-[11px] border border-[#E6DFD5] bg-[#FAF7F2] focus:bg-white text-xs text-[#1A1008] focus:outline-none focus:border-[#8C6C16]"
                    />
                  </div>

                  <div>
                    <label className="block font-instrument text-[11px] font-semibold uppercase tracking-wider text-[#5B5346] mb-1.5">
                      {t.categoryLabel}
                    </label>
                    <select
                      value={formCategoryId}
                      onChange={(e) => setFormCategoryId(e.target.value)}
                      className="w-full px-4 py-3 rounded-[11px] border border-[#E6DFD5] bg-[#FAF7F2] focus:bg-white text-xs text-[#1A1008] focus:outline-none focus:border-[#8C6C16]"
                    >
                      <option value="">{t.categoryAutoOption}</option>
                      {categories.map((c) => (
                        <option key={c.id} value={c.id}>
                          {locale === "en" ? c.name_en : c.name_id}
                        </option>
                      ))}
                    </select>
                  </div>

                  <div>
                    <label className="block font-instrument text-[11px] font-semibold uppercase tracking-wider text-[#5B5346] mb-1.5">
                      {t.descriptionLabel} *
                    </label>
                    <textarea
                      rows={5}
                      required
                      value={formDescription}
                      onChange={(e) => setFormDescription(e.target.value)}
                      placeholder={
                        locale === "en"
                          ? "Provide chronology, error message, and course details..."
                          : "Jelaskan kronologi kendala, pesan error yang muncul, serta nama mata kuliah dan kelas Anda..."
                      }
                      className="w-full px-4 py-3 rounded-[11px] border border-[#E6DFD5] bg-[#FAF7F2] focus:bg-white text-xs text-[#1A1008] focus:outline-none focus:border-[#8C6C16]"
                    />
                  </div>

                  <button
                    type="submit"
                    disabled={isSubmittingTicket}
                    className="w-full py-3.5 rounded-[12px] bg-[#1A1008] hover:bg-[#8C6C16] text-[#F5EFE7] font-instrument text-xs font-semibold uppercase tracking-wider transition disabled:opacity-50"
                  >
                    {isSubmittingTicket ? "..." : t.submitTicketBtn}
                  </button>
                </form>
              </div>

              {/* Right Column: Live Routing Summary */}
              <div className="lg:col-span-5 space-y-4">
                <div className="campus-card p-6 bg-white space-y-4">
                  <span className="kicker-label">
                    {t.previewClassificationTitle}
                  </span>
                  {!effectivePreviewResult ? (
                    <p className="text-xs text-[#6B6358] leading-relaxed">
                      {locale === "en"
                        ? "Start typing your issue subject and description on the left. The system will automatically determine the appropriate category, priority level, and target response time."
                        : "Mulai ketikkan subjek dan rincian kendala Anda di sebelah kiri. Sistem akan menampilkan kategori layanan, tingkat prioritas, dan estimasi waktu tanggap secara otomatis."}
                    </p>
                  ) : (
                    <div className="space-y-3 text-xs">
                      <div className="p-3.5 rounded-[12px] bg-[#FAF7F2] border border-[#E6DFD5] space-y-1">
                        <div className="text-[10px] font-instrument uppercase text-[#6B6358]">
                          {locale === "en"
                            ? "Assigned Category"
                            : "Kategori Layanan"}
                        </div>
                        <div className="font-semibold text-sm text-[#1A1008]">
                          {effectivePreviewResult.detected_category
                            ? locale === "en"
                              ? effectivePreviewResult.detected_category.name_en
                              : effectivePreviewResult.detected_category.name_id
                            : "-"}
                        </div>
                      </div>

                      <div className="grid grid-cols-2 gap-3">
                        <div className="p-3.5 rounded-[12px] bg-[#FAF7F2] border border-[#E6DFD5] space-y-1">
                          <div className="text-[10px] font-instrument uppercase text-[#6B6358]">
                            {locale === "en"
                              ? "Priority Level"
                              : "Tingkat Prioritas"}
                          </div>
                          <div>
                            <span
                              className={`inline-block text-xs font-instrument font-bold uppercase px-2.5 py-0.5 rounded-full border ${priorityTagStyle(
                                effectivePreviewResult.priority
                              )}`}
                            >
                              {translatePriority(effectivePreviewResult.priority)}
                            </span>
                          </div>
                        </div>

                        <div className="p-3.5 rounded-[12px] bg-[#FAF7F2] border border-[#E6DFD5] space-y-1">
                          <div className="text-[10px] font-instrument uppercase text-[#6B6358]">
                            {locale === "en"
                              ? "Target First Response"
                              : "Target Waktu Tanggap"}
                          </div>
                          <div className="font-cormorant text-xl font-bold text-[#8C6C16]">
                            &lt; {effectivePreviewResult.sla_target_minutes}{" "}
                            {locale === "en" ? "mins" : "menit"}
                          </div>
                        </div>
                      </div>

                      <div className="p-3 rounded-[10px] bg-[#FFFBF0] border border-[#F5E8C0] text-[11px] text-[#7A6020]">
                        {effectivePreviewResult.priority_reason}
                      </div>
                    </div>
                  )}
                </div>
              </div>
            </section>
          )}
        </main>
      )}

      {/* ===================================================================
          WORKSPACE 2: PETUGAS L1 & ADMIN L2 (KONSOL OPERASIONAL HELPDESK)
         =================================================================== */}
      {isOfficer && (
        <main className="flex-1 max-w-[1200px] w-full mx-auto px-5 py-8 space-y-7">
          {/* Header & Operational KPI Strip */}
          <section className="campus-card p-6 sm:p-8 bg-white space-y-6">
            <div className="flex flex-wrap items-end justify-between gap-4">
              <div>
                <span className="kicker-label">
                  {translateRoleLabel(currentUser.role)} • UPA TIK UNG
                </span>
                <h1 className="font-cormorant text-3xl sm:text-4xl font-semibold text-[#1A1008] mt-1">
                  {locale === "en"
                    ? "SPADA Helpdesk Operations Console"
                    : "Konsol Operasional Helpdesk SPADA UNG"}
                </h1>
              </div>

              {/* Officer Workspace Navigation */}
              <div className="inline-flex flex-wrap gap-2 font-instrument">
                <button
                  type="button"
                  onClick={() => setOfficerTab("queue")}
                  className={`px-4 py-2 rounded-[10px] text-xs font-semibold border transition ${
                    officerTab === "queue"
                      ? "bg-[#1A1008] text-[#F5EFE7] border-[#1A1008]"
                      : "bg-[#FAF7F2] text-[#5B5346] border-[#E6DFD5]"
                  }`}
                >
                  {locale === "en" ? "Ticket Queue" : "Antrean Tiket"} (
                  {ticketList.length})
                </button>
                <button
                  type="button"
                  onClick={() => {
                    setOfficerTab("chatbot");
                    loadAnalytics(token, locale);
                    loadChatbotInteractions(token, locale, {
                      search: chatHistorySearch,
                      keyword: chatHistoryKeyword,
                      status: chatHistoryStatus,
                      feedback: chatHistoryFeedback,
                    });
                  }}
                  className={`px-4 py-2 rounded-[10px] text-xs font-semibold border transition ${
                    officerTab === "chatbot"
                      ? "bg-[#1A1008] text-[#F5EFE7] border-[#1A1008]"
                      : "bg-[#FAF7F2] text-[#5B5346] border-[#E6DFD5]"
                  }`}
                >
                  {locale === "en"
                    ? "Chatbot Trends & History"
                    : "Tren & Riwayat Chatbot"}
                </button>
                <button
                  type="button"
                  onClick={() => setOfficerTab("faq")}
                  className={`px-4 py-2 rounded-[10px] text-xs font-semibold border transition ${
                    officerTab === "faq"
                      ? "bg-[#1A1008] text-[#F5EFE7] border-[#1A1008]"
                      : "bg-[#FAF7F2] text-[#5B5346] border-[#E6DFD5]"
                  }`}
                >
                  {locale === "en"
                    ? "Manage Guides (FAQ)"
                    : "Kelola Panduan (FAQ)"}
                </button>
                <button
                  type="button"
                  onClick={() => setOfficerTab("analytics")}
                  className={`px-4 py-2 rounded-[10px] text-xs font-semibold border transition ${
                    officerTab === "analytics"
                      ? "bg-[#1A1008] text-[#F5EFE7] border-[#1A1008]"
                      : "bg-[#FAF7F2] text-[#5B5346] border-[#E6DFD5]"
                  }`}
                >
                  {locale === "en" ? "Service Analytics" : "Analitik Layanan"}
                </button>
                {currentUser.role === "admin_l2" && (
                  <button
                    type="button"
                    onClick={() => setOfficerTab("settings")}
                    className={`px-4 py-2 rounded-[10px] text-xs font-semibold border transition ${
                      officerTab === "settings"
                        ? "bg-[#1A1008] text-[#F5EFE7] border-[#1A1008]"
                        : "bg-[#FAF7F2] text-[#5B5346] border-[#E6DFD5]"
                    }`}
                  >
                    {locale === "en"
                      ? "SLA & Service Settings"
                      : "Pengaturan SLA & Sistem"}
                  </button>
                )}
              </div>
            </div>

            {analyticsData && (
              <div className="grid grid-cols-2 sm:grid-cols-4 gap-4 pt-4 border-t border-[#F0EAE1]">
                <div className="p-4 rounded-[12px] bg-[#FAF7F2] border border-[#E6DFD5]">
                  <div className="font-instrument text-[11px] text-[#6B6358]">
                    {locale === "en" ? "Active Queue" : "Tiket Aktif Ditangani"}
                  </div>
                  <div className="font-cormorant text-3xl font-bold text-[#1A1008] mt-1">
                    {analyticsData.summary.open_tickets}
                  </div>
                </div>
                <div className="p-4 rounded-[12px] bg-[#FAF7F2] border border-[#E6DFD5]">
                  <div className="font-instrument text-[11px] text-[#6B6358]">
                    {locale === "en"
                      ? "Resolved Reports"
                      : "Laporan Diselesaikan"}
                  </div>
                  <div className="font-cormorant text-3xl font-bold text-[#5E7D5E] mt-1">
                    {analyticsData.summary.resolved_or_closed_tickets}
                  </div>
                </div>
                <div className="p-4 rounded-[12px] bg-[#FAF7F2] border border-[#E6DFD5]">
                  <div className="font-instrument text-[11px] text-[#6B6358]">
                    {locale === "en"
                      ? "Escalated to Tech Team"
                      : "Eskalasi Tim Teknis"}
                  </div>
                  <div className="font-cormorant text-3xl font-bold text-[#8C6C16] mt-1">
                    {analyticsData.summary.escalated_l2_tickets}
                  </div>
                </div>
                <div className="p-4 rounded-[12px] bg-[#FAF7F2] border border-[#E6DFD5]">
                  <div className="font-instrument text-[11px] text-[#6B6358]">
                    {locale === "en"
                      ? "Avg. First Response"
                      : "Rata-Rata Waktu Tanggap"}
                  </div>
                  <div className="font-cormorant text-3xl font-bold text-[#1A1008] mt-1">
                    {analyticsData.sla_performance_kn01
                      .average_first_response_minutes ?? 9}{" "}
                    <span className="text-sm font-instrument font-normal">
                      menit
                    </span>
                  </div>
                </div>
              </div>
            )}

            {/* Instant Chatbot Query Trend & Word Cloud Spotlight Strip */}
            {analyticsData?.chatbot_query_trends && (
              <div className="p-4 rounded-[14px] bg-[#FAF7F2] border border-[#E6DFD5] flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div className="space-y-1.5">
                  <div className="flex flex-wrap items-center gap-2">
                    <span className="inline-flex items-center gap-1.5 bg-[#EDE3D6] rounded-full px-2.5 py-0.5 text-[10px] font-instrument font-semibold uppercase tracking-wider text-[#1A1008]">
                      <span className="w-1.5 h-1.5 rounded-full bg-[#5E7D5E]" />
                      {locale === "en"
                        ? "Live Chatbot Query Trend"
                        : "Sorotan Tren Query Chatbot"}
                    </span>
                    <span className="font-mono-code text-[11px] text-[#6B6358]">
                      {
                        analyticsData.chatbot_query_trends.summary
                          .total_user_queries
                      }{" "}
                      query •{" "}
                      {
                        analyticsData.chatbot_query_trends.summary
                          .interactive_sessions
                      }{" "}
                      sesi
                    </span>
                  </div>
                  <div className="flex flex-wrap items-center gap-1.5 pt-0.5">
                    <span className="text-[11px] text-[#6B6358] mr-1">
                      {locale === "en" ? "Top Keywords:" : "Kata Kunci Populer:"}
                    </span>
                    {analyticsData.chatbot_query_trends.word_cloud
                      .slice(0, 6)
                      .map((tag) => (
                        <button
                          key={tag.text}
                          type="button"
                          onClick={() => {
                            setChatHistoryKeyword(tag.text);
                            setOfficerTab("chatbot");
                          }}
                          className="px-2.5 py-0.5 rounded-full bg-white border border-[#E6DFD5] hover:border-[#8C6C16] text-[11px] font-instrument font-medium text-[#1A1008] transition"
                        >
                          {tag.text}{" "}
                          <span className="font-mono-code text-[10px] text-[#8C6C16]">
                            {tag.count}
                          </span>
                        </button>
                      ))}
                  </div>
                </div>

                <button
                  type="button"
                  onClick={() => setOfficerTab("chatbot")}
                  className="shrink-0 px-4 py-2 rounded-[10px] bg-[#1A1008] hover:bg-[#8C6C16] text-[#F5EFE7] font-instrument text-xs font-semibold transition"
                >
                  {locale === "en"
                    ? "Open Word Cloud & History →"
                    : "Lihat Word Cloud & Riwayat Mahasiswa →"}
                </button>
              </div>
            )}
          </section>

          {/* OFFICER TAB 1: TICKET QUEUE & WORKBENCH */}
          {officerTab === "queue" && (
            <section className="grid grid-cols-1 lg:grid-cols-12 gap-6">
              {/* Left Queue */}
              <div className="lg:col-span-5 space-y-3">
                <div className="campus-card p-3.5 bg-white flex items-center gap-2">
                  <select
                    value={officerFilterStatus}
                    onChange={async (e) => {
                      const val = e.target.value;
                      setOfficerFilterStatus(val);
                      await loadTicketsList(
                        token,
                        locale,
                        val,
                        officerFilterPriority
                      );
                    }}
                    className="flex-1 px-3 py-2 rounded-[9px] border border-[#E6DFD5] bg-[#FAF7F2] text-xs font-instrument"
                  >
                    <option value="">
                      {locale === "en" ? "All Statuses" : "Semua Status"}
                    </option>
                    {ticketStages.map((s) => (
                      <option key={s} value={s}>
                        {translateStatus(s)}
                      </option>
                    ))}
                  </select>

                  <select
                    value={officerFilterPriority}
                    onChange={async (e) => {
                      const val = e.target.value;
                      setOfficerFilterPriority(val);
                      await loadTicketsList(
                        token,
                        locale,
                        officerFilterStatus,
                        val
                      );
                    }}
                    className="flex-1 px-3 py-2 rounded-[9px] border border-[#E6DFD5] bg-[#FAF7F2] text-xs font-instrument"
                  >
                    <option value="">
                      {locale === "en" ? "All Priorities" : "Semua Prioritas"}
                    </option>
                    <option value="urgent">
                      {translatePriority("urgent")}
                    </option>
                    <option value="high">{translatePriority("high")}</option>
                    <option value="medium">
                      {translatePriority("medium")}
                    </option>
                    <option value="low">{translatePriority("low")}</option>
                  </select>
                </div>

                {ticketList.map((tk) => {
                  const selected =
                    officerSelectedTicket?.ticket_number === tk.ticket_number;
                  return (
                    <div
                      key={tk.id}
                      onClick={() =>
                        fetchTicketDetail(tk.ticket_number, token, locale, true)
                      }
                      className={`campus-card p-4 cursor-pointer transition space-y-2 ${
                        selected
                          ? "border-[#1A1008] bg-[#FAF7F2]"
                          : "bg-white hover:border-[#8C6C16]"
                      }`}
                    >
                      <div className="flex items-center justify-between">
                        <span className="font-mono-code text-xs font-bold text-[#1A1008]">
                          {tk.ticket_number}
                        </span>
                        <div className="flex items-center gap-1.5">
                          <span
                            className={`text-[10px] font-instrument font-semibold uppercase px-2 py-0.5 rounded-full border ${priorityTagStyle(
                              tk.priority
                            )}`}
                          >
                            {translatePriority(tk.priority)}
                          </span>
                          <span className="text-[10px] font-instrument font-semibold px-2 py-0.5 rounded-full bg-[#EDE3D6] text-[#1A1008]">
                            {translateStatus(tk.status)}
                          </span>
                        </div>
                      </div>
                      <div className="text-sm font-semibold text-[#1A1008]">
                        {tk.subject}
                      </div>
                      <div className="flex items-center justify-between text-[11px] text-[#6B6358]">
                        <span>
                          {tk.reporter
                            ? `${tk.reporter.name} (${tk.reporter.identity_number})`
                            : "-"}
                        </span>
                        <span className="font-mono-code text-[#8C6C16] font-semibold">
                          {tk.support_tier === "L2" ? "Tim Teknis" : "Helpdesk"}
                        </span>
                      </div>
                    </div>
                  );
                })}
              </div>

              {/* Right Officer Workbench */}
              <div className="lg:col-span-7">
                {!officerSelectedTicket ? (
                  <div className="campus-card p-10 bg-white text-center text-xs text-[#6B6358]">
                    {locale === "en"
                      ? "Select a ticket from the queue on the left to respond, update status, or escalate."
                      : "Pilih salah satu tiket pada antrean di sebelah kiri untuk menindaklanjuti, membalas, atau memperbarui status."}
                  </div>
                ) : (
                  <div className="campus-card p-6 bg-white space-y-6">
                    <div className="flex flex-wrap items-start justify-between gap-3 pb-4 border-b border-[#F0EAE1]">
                      <div>
                        <div className="flex items-center gap-2">
                          <span className="font-mono-code text-xs font-bold text-[#8C6C16]">
                            {officerSelectedTicket.ticket_number}
                          </span>
                          <span
                            className={`text-[10px] font-instrument font-semibold uppercase px-2.5 py-0.5 rounded-full border ${priorityTagStyle(
                              officerSelectedTicket.priority
                            )}`}
                          >
                            {translatePriority(officerSelectedTicket.priority)}
                          </span>
                          <span className="text-[10px] font-mono-code px-2 py-0.5 rounded bg-[#EDE3D6] text-[#1A1008]">
                            {officerSelectedTicket.support_tier === "L2"
                              ? "Tim Teknis"
                              : "Helpdesk"}
                          </span>
                        </div>
                        <h3 className="font-cormorant text-2xl font-semibold text-[#1A1008] mt-1">
                          {officerSelectedTicket.subject}
                        </h3>
                        <p className="text-xs text-[#6B6358] mt-0.5">
                          Pelapor: {officerSelectedTicket.reporter?.name} (
                          {officerSelectedTicket.reporter?.identity_number}) •{" "}
                          {officerSelectedTicket.spada_course_context || "SPADA"}
                        </p>
                      </div>
                      <span className="px-3 py-1 rounded-full bg-[#1A1008] text-[#F5EFE7] font-instrument text-xs font-semibold">
                        {translateStatus(officerSelectedTicket.status)}
                      </span>
                    </div>

                    {/* Issue Description */}
                    <div className="p-4 rounded-[12px] bg-[#FAF7F2] border border-[#E6DFD5] text-xs space-y-1.5">
                      <div className="kicker-label">Uraian Kendala Pelapor</div>
                      <p className="whitespace-pre-line text-[#1A1008] leading-relaxed">
                        {officerSelectedTicket.description}
                      </p>
                    </div>

                    {/* Status Update Controls */}
                    <div className="p-4 rounded-[12px] bg-[#FAF7F2] border border-[#E6DFD5] space-y-3 text-xs">
                      <div className="kicker-label">
                        Perbarui Status Penanganan
                      </div>
                      <div className="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                        <select
                          value={officerNewStatus}
                          onChange={(e) =>
                            setOfficerNewStatus(
                              e.target.value as TicketItem["status"]
                            )
                          }
                          className="px-3 py-2.5 rounded-[9px] border border-[#E6DFD5] bg-white font-instrument text-xs"
                        >
                          {ticketStages.map((st) => (
                            <option key={st} value={st}>
                              {translateStatus(st)}
                            </option>
                          ))}
                        </select>
                        <input
                          type="text"
                          value={officerStatusNote}
                          onChange={(e) => setOfficerStatusNote(e.target.value)}
                          placeholder="Catatan tindak lanjut untuk pelapor..."
                          className="sm:col-span-2 px-3.5 py-2.5 rounded-[9px] border border-[#E6DFD5] bg-white text-xs"
                        />
                      </div>
                      <button
                        type="button"
                        onClick={handleOfficerStatusUpdate}
                        className="px-4 py-2 rounded-[9px] bg-[#1A1008] hover:bg-[#8C6C16] text-[#F5EFE7] font-instrument text-xs font-semibold transition"
                      >
                        Simpan Perubahan Status
                      </button>
                    </div>

                    {/* Escalation to Technical Team (If currently L1) */}
                    {officerSelectedTicket.support_tier === "L1" && (
                      <div className="p-4 rounded-[12px] bg-[#FFFBF0] border border-[#F5E8C0] space-y-2.5 text-xs">
                        <div className="font-instrument text-[11px] font-bold uppercase tracking-wider text-[#7A6020]">
                          Eskalasi ke Tim Teknis & Server
                        </div>
                        <div className="flex flex-col sm:flex-row gap-2">
                          <input
                            type="text"
                            value={officerEscalationNote}
                            onChange={(e) =>
                              setOfficerEscalationNote(e.target.value)
                            }
                            placeholder="Catatan teknis untuk Administrator Server/LMS..."
                            className="flex-1 px-3.5 py-2 rounded-[9px] border border-[#E6DFD5] bg-white text-xs"
                          />
                          <button
                            type="button"
                            onClick={handleOfficerEscalateL2}
                            className="px-4 py-2 rounded-[9px] bg-[#8C6C16] hover:bg-[#1A1008] text-white font-instrument text-xs font-semibold transition shrink-0"
                          >
                            Teruskan ke Tim Teknis
                          </button>
                        </div>
                      </div>
                    )}

                    {/* Officer Reply Thread */}
                    <div className="space-y-3 pt-2 border-t border-[#F0EAE1]">
                      <h4 className="kicker-label">Korespondensi dengan Pelapor</h4>
                      <div className="space-y-2 max-h-56 overflow-y-auto">
                        {(officerSelectedTicket.replies || []).map((r) => (
                          <div
                            key={r.id}
                            className="p-3 rounded-[10px] bg-[#FAF7F2] border border-[#E6DFD5] text-xs space-y-1"
                          >
                            <div className="flex items-center justify-between">
                              <span className="font-semibold text-[#1A1008]">
                                {r.user?.name}
                              </span>
                              <span className="text-[10px] font-instrument uppercase text-[#8C6C16] font-semibold">
                                {r.user ? translateRoleLabel(r.user.role) : ""}
                              </span>
                            </div>
                            <p className="text-[#2F2A24]">{r.message}</p>
                          </div>
                        ))}
                      </div>
                      <div className="flex items-center gap-2">
                        <input
                          type="text"
                          value={officerReplyText}
                          onChange={(e) => setOfficerReplyText(e.target.value)}
                          placeholder="Kirim pesan balasan resmi ke pelapor..."
                          className="flex-1 px-3.5 py-2.5 rounded-[10px] border border-[#E6DFD5] bg-[#FAF7F2] focus:bg-white text-xs"
                        />
                        <button
                          type="button"
                          onClick={() =>
                            handleSendTicketReply(
                              officerSelectedTicket.ticket_number,
                              officerReplyText,
                              true
                            )
                          }
                          className="px-4 py-2.5 rounded-[10px] bg-[#1A1008] hover:bg-[#8C6C16] text-[#F5EFE7] font-instrument text-xs font-semibold transition"
                        >
                          Kirim Balasan
                        </button>
                      </div>
                    </div>
                  </div>
                )}
              </div>
            </section>
          )}

          {/* OFFICER TAB 2: FAQ MANAGEMENT */}
          {officerTab === "faq" && (
            <section className="grid grid-cols-1 lg:grid-cols-12 gap-6">
              <div className="lg:col-span-5">
                <form
                  onSubmit={handleCreateFaq}
                  className="campus-card p-6 bg-white space-y-4 text-xs"
                >
                  <span className="kicker-label">Basis Pengetahuan Mandiri</span>
                  <h3 className="font-cormorant text-2xl font-semibold text-[#1A1008]">
                    Tambah Artikel Panduan (FAQ)
                  </h3>
                  <div>
                    <label className="block font-instrument text-[11px] font-semibold text-[#5B5346] mb-1">
                      Kategori Kendala
                    </label>
                    <select
                      value={newFaqCategoryId}
                      onChange={(e) => setNewFaqCategoryId(e.target.value)}
                      className="w-full px-3 py-2 rounded-[9px] border border-[#E6DFD5] bg-[#FAF7F2]"
                    >
                      <option value="">Umum</option>
                      {categories.map((c) => (
                        <option key={c.id} value={c.id}>
                          {c.name_id}
                        </option>
                      ))}
                    </select>
                  </div>
                  <div>
                    <label className="block font-instrument text-[11px] font-semibold text-[#5B5346] mb-1">
                      Pertanyaan (Bahasa Indonesia) *
                    </label>
                    <input
                      type="text"
                      required
                      value={newFaqQuestionId}
                      onChange={(e) => setNewFaqQuestionId(e.target.value)}
                      className="w-full px-3 py-2 rounded-[9px] border border-[#E6DFD5] bg-[#FAF7F2]"
                    />
                  </div>
                  <div>
                    <label className="block font-instrument text-[11px] font-semibold text-[#5B5346] mb-1">
                      Pertanyaan (Bahasa Inggris - Opsional)
                    </label>
                    <input
                      type="text"
                      value={newFaqQuestionEn}
                      onChange={(e) => setNewFaqQuestionEn(e.target.value)}
                      className="w-full px-3 py-2 rounded-[9px] border border-[#E6DFD5] bg-[#FAF7F2]"
                    />
                  </div>
                  <div>
                    <label className="block font-instrument text-[11px] font-semibold text-[#5B5346] mb-1">
                      Penjelasan Solusi *
                    </label>
                    <textarea
                      rows={3}
                      required
                      value={newFaqAnswerId}
                      onChange={(e) => setNewFaqAnswerId(e.target.value)}
                      className="w-full px-3 py-2 rounded-[9px] border border-[#E6DFD5] bg-[#FAF7F2]"
                    />
                  </div>
                  <div>
                    <label className="block font-instrument text-[11px] font-semibold text-[#5B5346] mb-1">
                      Langkah Penyelesaian (Satu langkah per baris)
                    </label>
                    <textarea
                      rows={3}
                      value={newFaqStepsId}
                      onChange={(e) => setNewFaqStepsId(e.target.value)}
                      placeholder="1. Buka menu My Courses&#10;2. Klik tombol Submit"
                      className="w-full px-3 py-2 rounded-[9px] border border-[#E6DFD5] bg-[#FAF7F2]"
                    />
                  </div>
                  <div>
                    <label className="block font-instrument text-[11px] font-semibold text-[#5B5346] mb-1">
                      Kata Kunci Pencarian (Pisahkan dengan koma)
                    </label>
                    <input
                      type="text"
                      value={newFaqKeywords}
                      onChange={(e) => setNewFaqKeywords(e.target.value)}
                      placeholder="kuis, nilai, upload tugas"
                      className="w-full px-3 py-2 rounded-[9px] border border-[#E6DFD5] bg-[#FAF7F2]"
                    />
                  </div>
                  <button
                    type="submit"
                    className="w-full py-2.5 rounded-[10px] bg-[#1A1008] hover:bg-[#8C6C16] text-[#F5EFE7] font-instrument font-semibold transition"
                  >
                    Terbitkan Artikel Panduan
                  </button>
                </form>
              </div>

              <div className="lg:col-span-7 space-y-3">
                {allFaqs.map((f) => (
                  <div
                    key={f.id}
                    className="campus-card p-5 bg-white space-y-2 text-xs"
                  >
                    <div className="flex items-start justify-between gap-3">
                      <div>
                        <span className="kicker-label">
                          {f.category?.name_id || "Panduan Umum"}
                        </span>
                        <h4 className="font-cormorant text-xl font-semibold text-[#1A1008]">
                          {f.question}
                        </h4>
                      </div>
                      {currentUser.role === "admin_l2" && (
                        <button
                          type="button"
                          onClick={() => handleDeleteFaq(f.id)}
                          className="px-2.5 py-1 rounded-[8px] border border-[#F5C6CB] bg-[#FDF2F2] text-[#C0392B] font-instrument text-[11px] font-semibold hover:bg-[#C0392B] hover:text-white transition"
                        >
                          Hapus
                        </button>
                      )}
                    </div>
                    <p className="text-[#5B5346] leading-relaxed">{f.answer}</p>
                  </div>
                ))}
              </div>
            </section>
          )}

          {/* OFFICER TAB: CHATBOT QUERY TRENDS, WORD CLOUD & STUDENT HISTORY */}
          {officerTab === "chatbot" && (
            <section className="space-y-6">
              {analyticsData?.chatbot_query_trends && (
                <ChatbotTrendsAnalytics
                  locale={locale}
                  trends={analyticsData.chatbot_query_trends}
                  trendDays={trendDays}
                  onChangeTrendDays={handleChangeTrendDays}
                  selectedKeyword={chatHistoryKeyword}
                  onSelectKeyword={(kw) => setChatHistoryKeyword(kw)}
                />
              )}

              <StudentChatbotHistoryPanel
                locale={locale}
                sessions={chatbotInteractions}
                isLoading={isLoadingChatbotHistory}
                searchQuery={chatHistorySearch}
                onSearchChange={setChatHistorySearch}
                statusFilter={chatHistoryStatus}
                onStatusFilterChange={setChatHistoryStatus}
                feedbackFilter={chatHistoryFeedback}
                onFeedbackFilterChange={setChatHistoryFeedback}
                selectedKeyword={chatHistoryKeyword}
                onClearKeyword={() => setChatHistoryKeyword("")}
                onOpenTicket={async (ticketNumber) => {
                  await fetchTicketDetail(ticketNumber, token, locale, true);
                  setOfficerTab("queue");
                }}
              />
            </section>
          )}

          {/* OFFICER TAB 3: ANALYTICS */}
          {officerTab === "analytics" && analyticsData && (
            <section className="space-y-6">
              {analyticsData.chatbot_query_trends && (
                <ChatbotTrendsAnalytics
                  locale={locale}
                  trends={analyticsData.chatbot_query_trends}
                  trendDays={trendDays}
                  onChangeTrendDays={handleChangeTrendDays}
                  selectedKeyword={chatHistoryKeyword}
                  onSelectKeyword={(kw) => {
                    setChatHistoryKeyword(kw);
                    setOfficerTab("chatbot");
                  }}
                />
              )}

              <div className="campus-card p-6 bg-white space-y-4">
                <span className="kicker-label">Distribusi Kategori Laporan</span>
                <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                  {analyticsData.tickets_by_category.map((c) => (
                    <div
                      key={c.category_slug}
                      className="p-4 rounded-[12px] bg-[#FAF7F2] border border-[#E6DFD5]"
                    >
                      <div className="text-xs font-semibold text-[#1A1008]">
                        {c.category_name}
                      </div>
                      <div className="font-cormorant text-2xl font-bold text-[#8C6C16] mt-1">
                        {c.tickets_count} laporan
                      </div>
                    </div>
                  ))}
                </div>
              </div>
            </section>
          )}

          {/* OFFICER TAB 4: SYSTEM & SLA SETTINGS (ADMIN L2 ONLY) */}
          {officerTab === "settings" && currentUser.role === "admin_l2" && (
            <section className="campus-card p-6 sm:p-8 bg-white space-y-5">
              <div>
                <span className="kicker-label">Konfigurasi Sistem & SLA</span>
                <h2 className="font-cormorant text-2xl font-semibold text-[#1A1008]">
                  Parameter Jam Pelayanan & Target Waktu Tanggap
                </h2>
              </div>
              <form
                onSubmit={handleSaveSettings}
                className="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs"
              >
                {systemSettings.map((s) => (
                  <div
                    key={s.key}
                    className="p-4 rounded-[12px] bg-[#FAF7F2] border border-[#E6DFD5] space-y-1.5"
                  >
                    <label className="block font-mono-code font-bold text-[#1A1008]">
                      {s.key}
                    </label>
                    <p className="text-[11px] text-[#6B6358]">
                      {s.description}
                    </p>
                    <input
                      type="text"
                      value={settingEdits[s.key] ?? String(s.value)}
                      onChange={(e) =>
                        setSettingEdits((prev) => ({
                          ...prev,
                          [s.key]: e.target.value,
                        }))
                      }
                      className="w-full px-3 py-2 rounded-[8px] border border-[#E6DFD5] bg-white font-mono-code text-xs"
                    />
                  </div>
                ))}
                <div className="md:col-span-2 pt-2">
                  <button
                    type="submit"
                    className="px-6 py-3 rounded-[10px] bg-[#1A1008] hover:bg-[#8C6C16] text-[#F5EFE7] font-instrument text-xs font-semibold transition"
                  >
                    Simpan Konfigurasi Sistem
                  </button>
                </div>
              </form>
            </section>
          )}
        </main>
      )}

      {/* ===================================================================
          WORKSPACE 3: PIMPINAN UNIT (DASHBOARD EKSEKUTIF LAYANAN)
         =================================================================== */}
      {isPimpinan && (
        <main className="flex-1 max-w-[1200px] w-full mx-auto px-5 py-8 space-y-8">
          <section className="campus-card p-7 sm:p-9 bg-white space-y-6">
            <div>
              <span className="kicker-label">
                LAPORAN EKSEKUTIF •{" "}
                {currentUser.faculty || "LP3M & UPA TIK UNG"}
              </span>
              <h1 className="font-cormorant text-3xl sm:text-4xl font-semibold text-[#1A1008] mt-1">
                {locale === "en"
                  ? "SPADA Helpdesk Service Performance & SLA Dashboard"
                  : "Dashboard Kinerja Layanan & Kepatuhan Waktu Tanggap SPADA UNG"}
              </h1>
              <div className="gold-rule mt-3" />
            </div>

            {analyticsData && (
              <div className="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div className="p-5 rounded-[14px] bg-[#FAF7F2] border border-[#E6DFD5]">
                  <div className="font-instrument text-xs text-[#6B6358]">
                    Total Laporan Masuk
                  </div>
                  <div className="font-cormorant text-4xl font-bold text-[#1A1008] mt-1">
                    {analyticsData.summary.total_tickets}
                  </div>
                </div>
                <div className="p-5 rounded-[14px] bg-[#FAF7F2] border border-[#E6DFD5]">
                  <div className="font-instrument text-xs text-[#6B6358]">
                    Kepatuhan Tanggap Mendesak (&lt; 15m)
                  </div>
                  <div className="font-cormorant text-4xl font-bold text-[#5E7D5E] mt-1">
                    {
                      analyticsData.sla_performance_kn01
                        .urgent_within_15m_compliance_percent
                    }
                    %
                  </div>
                </div>
                <div className="p-5 rounded-[14px] bg-[#FAF7F2] border border-[#E6DFD5]">
                  <div className="font-instrument text-xs text-[#6B6358]">
                    Total Sesi Asisten Virtual
                  </div>
                  <div className="font-cormorant text-4xl font-bold text-[#8C6C16] mt-1">
                    {analyticsData.chatbot_metrics_kf05_kf06.total_sessions}
                  </div>
                </div>
                <div className="p-5 rounded-[14px] bg-[#FAF7F2] border border-[#E6DFD5]">
                  <div className="font-instrument text-xs text-[#6B6358]">
                    Artikel Panduan Aktif
                  </div>
                  <div className="font-cormorant text-4xl font-bold text-[#1A1008] mt-1">
                    {
                      analyticsData.chatbot_metrics_kf05_kf06
                        .total_published_faqs
                    }
                  </div>
                </div>
              </div>
            )}
          </section>

          {analyticsData && (
            <>
              {/* Chatbot Query Trends & Word Cloud (Aggregated / Anonymized) */}
              {analyticsData.chatbot_query_trends && (
                <ChatbotTrendsAnalytics
                  locale={locale}
                  trends={analyticsData.chatbot_query_trends}
                  trendDays={trendDays}
                  onChangeTrendDays={handleChangeTrendDays}
                />
              )}

              {/* Category Distribution */}
              <section className="campus-card p-6 sm:p-8 bg-white space-y-4">
                <span className="kicker-label">
                  Sebaran Kendala Pembelajaran Daring
                </span>
                <h2 className="font-cormorant text-2xl font-semibold text-[#1A1008]">
                  Rekapitulasi Laporan Berdasarkan Kategori
                </h2>
                <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
                  {analyticsData.tickets_by_category.map((cat) => (
                    <div
                      key={cat.category_slug}
                      className="p-4 rounded-[12px] bg-[#FAF7F2] border border-[#E6DFD5] flex flex-col justify-between"
                    >
                      <span className="text-xs font-semibold text-[#1A1008]">
                        {cat.category_name}
                      </span>
                      <span className="font-cormorant text-3xl font-bold text-[#8C6C16] mt-2">
                        {cat.tickets_count}
                      </span>
                    </div>
                  ))}
                </div>
              </section>

              {/* Anonymized Ticket Registry */}
              <section className="campus-card p-6 sm:p-8 bg-white space-y-4 overflow-x-auto">
                <div>
                  <span className="kicker-label">
                    PERLINDUNGAN PRIVASI CIVITAS AKADEMIKA
                  </span>
                  <h2 className="font-cormorant text-2xl font-semibold text-[#1A1008]">
                    Log Laporan Terbaru (Identitas Pelapor Disamarkan)
                  </h2>
                </div>

                <table className="w-full text-left border-collapse text-xs">
                  <thead>
                    <tr className="border-b border-[#E6DFD5] text-[#6B6358] font-instrument uppercase text-[10px]">
                      <th className="py-3 pr-4">No. Tiket</th>
                      <th className="py-3 pr-4">Pelapor (Disamarkan)</th>
                      <th className="py-3 pr-4">Kategori & Subjek</th>
                      <th className="py-3 pr-4">Prioritas</th>
                      <th className="py-3 pr-4">Status</th>
                      <th className="py-3">Waktu Tanggap</th>
                    </tr>
                  </thead>
                  <tbody className="divide-y divide-[#F0EAE1]">
                    {analyticsData.anonymized_recent_tickets.map((row) => (
                      <tr key={row.id}>
                        <td className="py-3.5 pr-4 font-mono-code font-semibold text-[#1A1008]">
                          {row.ticket_number}
                        </td>
                        <td className="py-3.5 pr-4">
                          <div className="font-semibold text-[#1A1008]">
                            {row.reporter_masked.name}
                          </div>
                          <div className="font-mono-code text-[11px] text-[#6B6358]">
                            {row.reporter_masked.identity_number}
                          </div>
                        </td>
                        <td className="py-3.5 pr-4">
                          <div className="font-semibold text-[#1A1008]">
                            {row.subject}
                          </div>
                          <div className="text-[11px] text-[#6B6358]">
                            {row.category || "-"} • [Rincian Aduan Dirahasiakan]
                          </div>
                        </td>
                        <td className="py-3.5 pr-4">
                          <span
                            className={`text-[10px] font-instrument font-semibold uppercase px-2.5 py-0.5 rounded-full border ${priorityTagStyle(
                              row.priority
                            )}`}
                          >
                            {translatePriority(row.priority)}
                          </span>
                        </td>
                        <td className="py-3.5 pr-4 font-instrument font-semibold">
                          {translateStatus(row.status)}
                        </td>
                        <td className="py-3.5 font-mono-code">
                          {row.first_response_minutes !== null
                            ? `${row.first_response_minutes} menit`
                            : "Menunggu"}
                        </td>
                      </tr>
                    ))}
                  </tbody>
                </table>
              </section>
            </>
          )}
        </main>
      )}

      {/* ===================================================================
          FLOATING WIDGET BUTTON & DRAWER (FOR MAHASISWA & DOSEN)
         =================================================================== */}
      {isCivitas && (
        <>
          <button
            type="button"
            onClick={() => setWidgetOpen((prev) => !prev)}
            className="fixed bottom-5 right-5 z-50 px-4 py-3 rounded-full bg-[#1A1008] hover:bg-[#8C6C16] text-[#F5EFE7] border border-[#8C6C16] shadow-[0_12px_30px_rgba(26,16,8,0.28)] flex items-center gap-2.5 font-instrument text-xs font-semibold transition"
          >
            <span className="w-2 h-2 rounded-full bg-[#5E7D5E]" />
            <span>{t.openWidgetBtn}</span>
            {unreadCount > 0 && (
              <span className="px-1.5 py-0.2 rounded-full bg-[#F1C40B] text-[#1A1008] text-[10px] font-bold">
                {unreadCount}
              </span>
            )}
          </button>

          <SpadaWidgetDrawer
            isOpen={widgetOpen}
            onClose={() => setWidgetOpen(false)}
            activeTab={widgetTab}
            setActiveTab={setWidgetTab}
            locale={locale}
            user={currentUser}
            spadaPageUrl={currentCourse.pageUrl}
            spadaCourseName={currentCourse.courseName}
            messages={chatMessages}
            onSendChatMessage={handleSendChatMessage}
            onHandoverToOfficer={handleHandoverToOfficer}
            onSendFeedback={handleSendBotFeedback}
            recentTickets={recentTickets}
            onSelectTicket={async (ticketNumber) => {
              await fetchTicketDetail(ticketNumber, token, locale, false);
              setCivitasTab("tickets");
              setWidgetOpen(false);
            }}
            onSubmitWidgetTicket={async (subj, desc) => {
              await handleCreateTicket(subj, desc);
              setWidgetTab("track");
            }}
            notifications={notifications}
            unreadCount={unreadCount}
            onMarkNotificationRead={handleMarkNotificationRead}
            onMarkAllNotificationsRead={handleMarkAllNotificationsRead}
            isSendingChat={isSendingChat}
          />
        </>
      )}

      {/* Footer */}
      <footer className="border-t border-[#E6DFD5] py-5 px-5 text-center text-xs text-[#6B6358] mt-auto">
        © {new Date().getFullYear()} Pusat Bantuan & Layanan Terpadu SPADA — UPA
        TIK Universitas Negeri Gorontalo.
      </footer>
    </div>
  );
}

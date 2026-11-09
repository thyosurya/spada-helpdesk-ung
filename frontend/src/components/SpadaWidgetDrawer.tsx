"use client";

import React, { useEffect, useRef, useState } from "react";
import {
  ChatbotMessageItem,
  LocaleType,
  TicketItem,
  TicketNotificationItem,
  UserProfile,
} from "@/lib/types";
import { DICTIONARY } from "@/lib/i18n";

interface SpadaWidgetDrawerProps {
  isOpen: boolean;
  onClose: () => void;
  activeTab: "chat" | "create" | "track" | "notifications";
  setActiveTab: (tab: "chat" | "create" | "track" | "notifications") => void;
  locale: LocaleType;
  user: UserProfile | null;
  spadaPageUrl: string;
  spadaCourseName: string;
  messages: ChatbotMessageItem[];
  onSendChatMessage: (text: string) => Promise<void>;
  onHandoverToOfficer: () => Promise<void>;
  onSendFeedback: (messageId: number, isHelpful: boolean) => Promise<void>;
  recentTickets: TicketItem[];
  onSelectTicket: (ticketNumber: string) => void;
  onSubmitWidgetTicket: (subject: string, description: string) => Promise<void>;
  notifications: TicketNotificationItem[];
  unreadCount: number;
  onMarkNotificationRead: (
    id: number,
    ticketNumber: string | null
  ) => Promise<void>;
  onMarkAllNotificationsRead: () => Promise<void>;
  isSendingChat: boolean;
}

const QUICK_PROMPTS: Record<
  LocaleType,
  Array<{ label: string; query: string }>
> = {
  id: [
    {
      label: "Gagal Unggah Tugas",
      query:
        "Bagaimana cara mengatasi gagal upload tugas karena ukuran file terlalu besar?",
    },
    {
      label: "Nilai Belum Tampil",
      query:
        "Mengapa nilai tugas atau feedback dosen belum tampil di SPADA?",
    },
    {
      label: "Reset Kata Sandi",
      query:
        "Bagaimana prosedur reset password jika lupa kata sandi akun SPADA UNG?",
    },
    {
      label: "Sesi Kembali ke Login",
      query:
        "Mengapa saat membuka kursus selalu dikembalikan ke halaman login Anda sudah login?",
    },
  ],
  en: [
    {
      label: "Assignment Upload Failed",
      query: "How do I fix failed assignment upload or submission in SPADA?",
    },
    {
      label: "Grades Not Showing",
      query:
        "Why are my assignment/exam grades or lecturer feedback not showing in SPADA?",
    },
    {
      label: "Password Reset",
      query:
        "How do I reset my password if I forgot my SPADA UNG account password?",
    },
    {
      label: "Session Login Loop",
      query:
        "Why does opening a course redirect me back to login You are already logged in?",
    },
  ],
};

export default function SpadaWidgetDrawer({
  isOpen,
  onClose,
  activeTab,
  setActiveTab,
  locale,
  user,
  spadaCourseName,
  messages,
  onSendChatMessage,
  onHandoverToOfficer,
  onSendFeedback,
  recentTickets,
  onSelectTicket,
  onSubmitWidgetTicket,
  notifications,
  unreadCount,
  onMarkNotificationRead,
  onMarkAllNotificationsRead,
  isSendingChat,
}: SpadaWidgetDrawerProps) {
  const t = DICTIONARY[locale];
  const [chatInput, setChatInput] = useState("");
  const [ticketSubject, setTicketSubject] = useState("");
  const [ticketDesc, setTicketDesc] = useState("");
  const [submittingTicket, setSubmittingTicket] = useState(false);
  const messagesEndRef = useRef<HTMLDivElement | null>(null);

  useEffect(() => {
    if (isOpen && activeTab === "chat") {
      messagesEndRef.current?.scrollIntoView({ behavior: "smooth" });
    }
  }, [messages, isSendingChat, isOpen, activeTab]);

  if (!isOpen) return null;

  const handleChatSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    const trimmed = chatInput.trim();
    if (!trimmed || isSendingChat) return;
    setChatInput("");
    await onSendChatMessage(trimmed);
  };

  const handleCreateSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    if (!ticketSubject.trim() || !ticketDesc.trim() || submittingTicket) return;
    setSubmittingTicket(true);
    try {
      await onSubmitWidgetTicket(ticketSubject.trim(), ticketDesc.trim());
      setTicketSubject("");
      setTicketDesc("");
    } finally {
      setSubmittingTicket(false);
    }
  };

  const tabOrder: Array<"chat" | "create" | "track" | "notifications"> = [
    "chat",
    "create",
    "track",
    "notifications",
  ];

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

  return (
    <aside
      aria-label="Asisten Bantuan SPADA UNG"
      className="fixed bottom-20 right-5 z-50 w-[94vw] sm:w-[436px] max-h-[82vh] bg-white rounded-[20px] border border-[#E6DFD5] shadow-[0_24px_60px_rgba(26,16,8,0.16)] flex flex-col overflow-hidden font-instrument"
    >
      {/* Top Header Bar */}
      <div className="pt-3 pb-1 flex flex-col items-center bg-[#FAF7F2] border-b border-[#F0EAE1]">
        <div className="w-9 h-1 rounded-full bg-[#DED6C8] mb-2.5" />
        <div className="w-full px-5 pb-3 flex items-start justify-between gap-3">
          <div>
            <div className="flex items-center gap-2 mb-1">
              <span className="inline-flex items-center gap-1.5 bg-[#EDE3D6] rounded-full px-2.5 py-0.5 text-[10px] font-semibold tracking-wider uppercase text-[#1A1008]">
                <span className="w-1.5 h-1.5 rounded-full bg-[#5E7D5E]" />
                {locale === "en" ? "24/7 ONLINE" : "AKTIF 24 JAM"}
              </span>
              <span className="text-[11px] text-[#8C6C16] font-medium truncate max-w-[190px]">
                SPADA UNG
              </span>
            </div>
            <h3 className="font-cormorant text-[22px] font-semibold leading-tight text-[#1A1008]">
              {t.widgetHeaderTitle}
            </h3>
            <p className="text-[11px] text-[#6B6358] mt-0.5 truncate max-w-[310px]">
              {user ? `${user.name} (${user.identity_number})` : "SPADA UNG"} •{" "}
              {spadaCourseName}
            </p>
          </div>

          <button
            type="button"
            onClick={onClose}
            aria-label="Tutup jendela bantuan"
            className="w-8 h-8 rounded-[9px] border-[1.5px] border-[#E6DFD5] bg-white hover:border-[#1A1008] flex items-center justify-center text-[#6B6358] hover:text-[#1A1008] transition shrink-0"
          >
            <svg
              width="14"
              height="14"
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              strokeWidth="2"
              strokeLinecap="round"
              strokeLinejoin="round"
            >
              <line x1="18" y1="6" x2="6" y2="18" />
              <line x1="6" y1="6" x2="18" y2="18" />
            </svg>
          </button>
        </div>

        {/* Pill Tab Navigation */}
        <div className="w-full px-4 pb-2.5 grid grid-cols-4 gap-1.5">
          {(
            [
              {
                id: "chat",
                label: locale === "en" ? "Assistant" : "Asisten",
              },
              { id: "create", label: locale === "en" ? "Report" : "Lapor" },
              { id: "track", label: "Status" },
              {
                id: "notifications",
                label: locale === "en" ? "Inbox" : "Notifikasi",
              },
            ] as const
          ).map((item) => {
            const isActive = activeTab === item.id;
            return (
              <button
                key={item.id}
                type="button"
                onClick={() => setActiveTab(item.id)}
                className={`py-2 px-2 rounded-[10px] text-[11px] font-semibold transition flex items-center justify-center gap-1 border ${
                  isActive
                    ? "bg-[#1A1008] text-[#F5EFE7] border-[#1A1008]"
                    : "bg-white text-[#6B6358] border-[#E6DFD5] hover:border-[#8C6C16] hover:text-[#1A1008]"
                }`}
              >
                <span>{item.label}</span>
                {item.id === "notifications" && unreadCount > 0 && (
                  <span
                    className={`px-1.5 py-0.2 rounded-full text-[9px] font-bold ${
                      isActive
                        ? "bg-[#F1C40B] text-[#1A1008]"
                        : "bg-[#8C6C16] text-white"
                    }`}
                  >
                    {unreadCount}
                  </span>
                )}
              </button>
            );
          })}
        </div>

        {/* Step Indicator Pills */}
        <div className="flex items-center gap-1.5 pb-1">
          {tabOrder.map((stepId) => {
            const active = activeTab === stepId;
            return (
              <span
                key={stepId}
                style={{ width: active ? 22 : 8 }}
                className={`h-1.5 rounded-full transition-all duration-300 ${
                  active ? "bg-[#8C6C16]" : "bg-[#DED6C8]"
                }`}
              />
            );
          })}
        </div>
      </div>

      {/* TAB 1: VIRTUAL ASSISTANT */}
      {activeTab === "chat" && (
        <div className="flex-1 flex flex-col overflow-hidden bg-white">
          {/* Quick FAQ Chips */}
          <div className="px-4 py-2.5 bg-[#FAF7F2] border-b border-[#F0EAE1] flex items-center gap-1.5 overflow-x-auto">
            {QUICK_PROMPTS[locale].map((item, i) => (
              <button
                key={i}
                type="button"
                onClick={() => onSendChatMessage(item.query)}
                className="shrink-0 text-[11px] font-medium px-3 py-1.5 rounded-full bg-white border border-[#E6DFD5] text-[#1A1008] hover:border-[#8C6C16] hover:text-[#8C6C16] transition"
              >
                {item.label}
              </button>
            ))}
          </div>

          {/* Chat Transcript */}
          <div className="flex-1 px-4 py-3.5 space-y-3 overflow-y-auto max-h-[310px] text-xs">
            {messages.length === 0 ? (
              <div className="py-8 text-center text-[#6B6358]">
                {locale === "en"
                  ? "Select a topic above or type your question about SPADA below."
                  : "Pilih salah satu topik kendala di atas atau tuliskan pertanyaan Anda di bawah."}
              </div>
            ) : (
              messages.map((m) => {
                if (m.sender_type === "user") {
                  return (
                    <div key={m.id} className="flex justify-end">
                      <div className="max-w-[84%] rounded-[14px] rounded-tr-[4px] bg-[#1A1008] text-[#F5EFE7] px-3.5 py-2.5 shadow-sm">
                        <p className="leading-relaxed">{m.message}</p>
                      </div>
                    </div>
                  );
                }

                const steps = m.metadata?.steps || [];

                return (
                  <div key={m.id} className="flex justify-start">
                    <div className="max-w-[92%] rounded-[14px] rounded-tl-[4px] bg-[#FAF7F2] border border-[#E6DFD5] p-3.5 text-[#1A1008] space-y-2.5">
                      <div className="flex items-center justify-between gap-2 pb-1.5 border-b border-[#EAE3D9]">
                        <span className="kicker-label">
                          {locale === "en"
                            ? "SPADA Virtual Assistant"
                            : "Asisten Virtual SPADA"}
                        </span>
                      </div>

                      <p className="leading-relaxed text-[#1A1008]">
                        {m.message}
                      </p>

                      {steps.length > 0 && (
                        <div className="bg-white rounded-[12px] border border-[#E6DFD5] p-3 space-y-1.5">
                          <div className="text-[10px] font-bold uppercase tracking-wider text-[#6B6358]">
                            {locale === "en"
                              ? "Recommended Steps:"
                              : "Langkah Penyelesaian:"}
                          </div>
                          <ol className="list-decimal pl-4 space-y-1 text-[11px] text-[#2F2A24] leading-relaxed">
                            {steps.map((step, idx) => (
                              <li key={idx}>{step}</li>
                            ))}
                          </ol>
                        </div>
                      )}

                      {m.suggest_handover && (
                        <div className="p-2.5 rounded-[12px] bg-[#FFFBF0] border border-[#F5E8C0] flex items-center justify-between gap-2">
                          <span className="text-[11px] text-[#7A6020] font-medium">
                            {locale === "en"
                              ? "Need direct assistance from our support team?"
                              : "Butuh penanganan langsung dari petugas Helpdesk?"}
                          </span>
                          <button
                            type="button"
                            onClick={onHandoverToOfficer}
                            className="shrink-0 px-2.5 py-1.5 rounded-[8px] bg-[#1A1008] text-[#F5EFE7] text-[10px] font-semibold hover:bg-[#8C6C16] transition"
                          >
                            {locale === "en"
                              ? "Forward to Officer"
                              : "Teruskan ke Petugas"}
                          </button>
                        </div>
                      )}

                      {m.matched_faq_id && (
                        <div className="pt-1.5 border-t border-[#EAE3D9] flex items-center justify-between gap-2 text-[11px] text-[#6B6358]">
                          <span>{t.accuracyQuestion}</span>
                          <div className="flex items-center gap-1.5">
                            <button
                              type="button"
                              onClick={() => onSendFeedback(m.id, true)}
                              className={`px-2.5 py-1 rounded-[8px] border text-[10px] font-semibold transition ${
                                m.is_helpful === true
                                  ? "bg-[#F0F8F0] border-[#4A8A4A] text-[#4A8A4A]"
                                  : "bg-white border-[#E6DFD5] text-[#1A1008] hover:border-[#4A8A4A]"
                              }`}
                            >
                              {t.helpfulYes}
                            </button>
                            <button
                              type="button"
                              onClick={() => onSendFeedback(m.id, false)}
                              className={`px-2.5 py-1 rounded-[8px] border text-[10px] font-semibold transition ${
                                m.is_helpful === false
                                  ? "bg-[#FDF2F2] border-[#C0392B] text-[#C0392B]"
                                  : "bg-white border-[#E6DFD5] text-[#1A1008] hover:border-[#C0392B]"
                              }`}
                            >
                              {t.helpfulNo}
                            </button>
                          </div>
                        </div>
                      )}
                    </div>
                  </div>
                );
              })
            )}
            {isSendingChat && (
              <div className="flex justify-start">
                <div className="rounded-[14px] rounded-tl-[4px] bg-[#FAF7F2] border border-[#E6DFD5] px-3.5 py-2.5 text-[#6B6358] text-[11px] flex items-center gap-2">
                  <span className="w-2 h-2 rounded-full bg-[#8C6C16] animate-pulse" />
                  <span>
                    {locale === "en"
                      ? "SPADA Virtual Assistant is typing..."
                      : "Asisten Virtual SPADA sedang mengetik..."}
                  </span>
                </div>
              </div>
            )}
            <div ref={messagesEndRef} />
          </div>

          {/* Warm Callout Bar for Handover */}
          <div className="mx-4 mb-2 px-3 py-2 rounded-[12px] bg-[#FFFBF0] border border-[#F5E8C0] flex items-center justify-between gap-2">
            <span className="text-[11px] text-[#7A6020] font-medium">
              {t.handoverBannerText}
            </span>
            <button
              type="button"
              onClick={onHandoverToOfficer}
              className="shrink-0 px-3 py-1.5 rounded-[9px] bg-[#1A1008] hover:bg-[#8C6C16] text-[#F5EFE7] text-[11px] font-semibold transition"
            >
              {t.handoverBtnLabel}
            </button>
          </div>

          {/* Chat Input */}
          <form
            onSubmit={handleChatSubmit}
            className="px-4 py-3 bg-white border-t border-[#F0EAE1] flex items-center gap-2"
          >
            <input
              type="text"
              value={chatInput}
              onChange={(e) => setChatInput(e.target.value)}
              placeholder={
                locale === "en"
                  ? "Ask a question about SPADA..."
                  : "Tuliskan kendala atau pertanyaan SPADA..."
              }
              className="flex-1 text-xs px-3.5 py-2.5 rounded-[10px] border border-[#E6DFD5] bg-[#FAF7F2] focus:bg-white focus:outline-none focus:border-[#8C6C16]"
            />
            <button
              type="submit"
              disabled={isSendingChat}
              className="px-4 py-2.5 rounded-[10px] bg-[#1A1008] hover:bg-[#8C6C16] text-[#F5EFE7] text-xs font-semibold disabled:opacity-50 transition"
            >
              {isSendingChat ? "..." : locale === "en" ? "Send" : "Kirim"}
            </button>
          </form>
        </div>
      )}

      {/* TAB 2: CREATE TICKET IN WIDGET */}
      {activeTab === "create" && (
        <form
          onSubmit={handleCreateSubmit}
          className="p-4 space-y-3.5 overflow-y-auto max-h-[410px] text-xs bg-white"
        >
          <div className="p-3 rounded-[12px] bg-[#FFFBF0] border border-[#F5E8C0] text-[11px] text-[#7A6020]">
            {locale === "en"
              ? "Your report will be automatically categorized and prioritized. Urgent issues during exams receive priority handling (< 15 minutes)."
              : "Laporan Anda akan dikelompokkan dan diprioritaskan secara otomatis. Kendala mendesak saat ujian ditangani dengan target respon < 15 menit."}
          </div>

          <div>
            <label className="block text-[11px] font-semibold uppercase tracking-wider text-[#6B6358] mb-1.5">
              {t.subjectLabel} *
            </label>
            <input
              type="text"
              required
              value={ticketSubject}
              onChange={(e) => setTicketSubject(e.target.value)}
              placeholder={
                locale === "en"
                  ? "e.g., Midterm quiz locked during active exam"
                  : "Contoh: Halaman kuis UTS terkunci saat ujian berlangsung"
              }
              className="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E6DFD5] bg-[#FAF7F2] focus:bg-white focus:outline-none focus:border-[#8C6C16]"
            />
          </div>

          <div>
            <label className="block text-[11px] font-semibold uppercase tracking-wider text-[#6B6358] mb-1.5">
              {t.descriptionLabel} *
            </label>
            <textarea
              rows={4}
              required
              value={ticketDesc}
              onChange={(e) => setTicketDesc(e.target.value)}
              placeholder={
                locale === "en"
                  ? "Describe chronology and course context..."
                  : "Jelaskan kronologi kendala yang Anda alami..."
              }
              className="w-full px-3.5 py-2.5 rounded-[10px] border border-[#E6DFD5] bg-[#FAF7F2] focus:bg-white focus:outline-none focus:border-[#8C6C16]"
            />
          </div>

          <button
            type="submit"
            disabled={submittingTicket}
            className="w-full py-3 rounded-[12px] bg-[#1A1008] hover:bg-[#8C6C16] text-[#F5EFE7] text-xs font-semibold transition"
          >
            {submittingTicket ? "..." : t.submitTicketBtn}
          </button>
        </form>
      )}

      {/* TAB 3: TRACK TICKET STATUS */}
      {activeTab === "track" && (
        <div className="p-4 space-y-2.5 overflow-y-auto max-h-[410px] text-xs bg-white">
          {recentTickets.length === 0 ? (
            <div className="py-8 text-center text-[#6B6358]">
              {locale === "en"
                ? "No support reports submitted yet."
                : "Belum ada laporan yang diajukan."}
            </div>
          ) : (
            recentTickets.map((tk) => (
              <div
                key={tk.id}
                onClick={() => onSelectTicket(tk.ticket_number)}
                className="p-3.5 rounded-[14px] border border-[#E6DFD5] hover:border-[#1A1008] bg-[#FAF7F2] cursor-pointer transition space-y-1.5"
              >
                <div className="flex items-center justify-between">
                  <span className="font-mono-code font-semibold text-[#1A1008]">
                    {tk.ticket_number}
                  </span>
                  <span className="text-[10px] font-semibold px-2.5 py-0.5 rounded-full bg-[#EDE3D6] text-[#1A1008]">
                    {translateStatus(tk.status)}
                  </span>
                </div>
                <div className="font-semibold text-[#1A1008]">{tk.subject}</div>
                <div className="flex items-center justify-between text-[11px] text-[#6B6358]">
                  <span className="uppercase font-mono-code">
                    {locale === "en" ? "Priority" : "Prioritas"}:{" "}
                    {translatePriority(tk.priority)}
                  </span>
                  <span className="font-mono-code">
                    {tk.support_tier === "L2"
                      ? locale === "en"
                        ? "Technical Team"
                        : "Tim Teknis"
                      : "Helpdesk"}
                  </span>
                </div>
              </div>
            ))
          )}
        </div>
      )}

      {/* TAB 4: NOTIFICATIONS */}
      {activeTab === "notifications" && (
        <div className="p-4 space-y-2.5 overflow-y-auto max-h-[410px] text-xs bg-white">
          <div className="flex items-center justify-between pb-2 border-b border-[#F0EAE1]">
            <span className="kicker-label">
              {locale === "en" ? "Recent Updates" : "Pemberitahuan Terbaru"}
            </span>
            <button
              type="button"
              onClick={onMarkAllNotificationsRead}
              className="text-[11px] text-[#8C6C16] hover:underline font-semibold"
            >
              {t.markAllReadBtn}
            </button>
          </div>

          {notifications.length === 0 ? (
            <div className="py-8 text-center text-[#6B6358]">
              {locale === "en"
                ? "No notifications yet."
                : "Belum ada pemberitahuan."}
            </div>
          ) : (
            notifications.map((n) => (
              <div
                key={n.id}
                onClick={() => onMarkNotificationRead(n.id, n.ticket_number)}
                className={`p-3.5 rounded-[14px] border cursor-pointer transition ${
                  n.is_read
                    ? "border-[#E6DFD5] bg-white text-[#6B6358]"
                    : "border-[#8C6C16] bg-[#FFFBF0] text-[#1A1008]"
                }`}
              >
                <div className="flex items-center justify-between gap-2">
                  <span className="font-semibold text-xs">{n.title}</span>
                  {!n.is_read && (
                    <span className="w-2 h-2 rounded-full bg-[#8C6C16] shrink-0" />
                  )}
                </div>
                <p className="text-[11px] mt-1 leading-relaxed">{n.message}</p>
              </div>
            ))
          )}
        </div>
      )}
    </aside>
  );
}

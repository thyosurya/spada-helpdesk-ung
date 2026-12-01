"use client";

import React, { useState } from "react";
import {
  LocaleType,
  StudentChatbotSessionHistoryItem,
} from "@/lib/types";

interface StudentChatbotHistoryPanelProps {
  locale: LocaleType;
  sessions: StudentChatbotSessionHistoryItem[];
  isLoading: boolean;
  searchQuery: string;
  onSearchChange: (value: string) => void;
  statusFilter: string;
  onStatusFilterChange: (value: string) => void;
  feedbackFilter: string;
  onFeedbackFilterChange: (value: string) => void;
  selectedKeyword: string;
  onClearKeyword: () => void;
  onOpenTicket?: (ticketNumber: string) => void;
}

export default function StudentChatbotHistoryPanel({
  locale,
  sessions,
  isLoading,
  searchQuery,
  onSearchChange,
  statusFilter,
  onStatusFilterChange,
  feedbackFilter,
  onFeedbackFilterChange,
  selectedKeyword,
  onClearKeyword,
  onOpenTicket,
}: StudentChatbotHistoryPanelProps) {
  const [selectedSessionUuid, setSelectedSessionUuid] = useState<string | null>(
    null
  );

  const activeSession =
    sessions.find((s) => s.session_uuid === selectedSessionUuid) ||
    sessions[0] ||
    null;

  const sessionStatusBadge = (
    status: StudentChatbotSessionHistoryItem["status"]
  ) => {
    switch (status) {
      case "resolved_by_bot":
        return {
          label: locale === "en" ? "Resolved by Bot" : "Selesai di Bot",
          cls: "bg-[#F0F8F0] text-[#426142] border-[#C5DEC5]",
        };
      case "handed_over_to_ticket":
        return {
          label: locale === "en" ? "Handed Over" : "Dialihkan ke Tiket",
          cls: "bg-[#FFFBF0] text-[#8C6C16] border-[#F5E8C0]",
        };
      case "active":
        return {
          label: locale === "en" ? "Active" : "Aktif",
          cls: "bg-[#EDE3D6] text-[#1A1008] border-[#DED3C2]",
        };
      default:
        return {
          label: locale === "en" ? "Closed" : "Selesai / Tutup",
          cls: "bg-[#F5F5F5] text-[#6B6358] border-[#E5E5E5]",
        };
    }
  };

  return (
    <div className="space-y-4">
      {/* Header & Filters */}
      <div className="campus-card p-5 sm:p-6 bg-white space-y-4">
        <div className="flex flex-wrap items-end justify-between gap-3">
          <div>
            <span className="kicker-label">
              {locale === "en"
                ? "CONVERSATION AUDIT LOG"
                : "REKAM JEJAK INTERAKSI PENGGUNA"}
            </span>
            <h3 className="font-cormorant text-2xl sm:text-3xl font-semibold text-[#1A1008] mt-0.5">
              {locale === "en"
                ? "Student & Lecturer Chatbot Interaction History"
                : "Riwayat Interaksi Mahasiswa terhadap Chatbot"}
            </h3>
          </div>

          <span className="font-mono-code text-xs px-3 py-1 rounded-full bg-[#EDE3D6] text-[#1A1008] font-semibold">
            {sessions.length}{" "}
            {locale === "en" ? "conversations" : "sesi percakapan"}
          </span>
        </div>

        <div className="grid grid-cols-1 md:grid-cols-12 gap-3 text-xs">
          <input
            type="text"
            value={searchQuery}
            onChange={(e) => onSearchChange(e.target.value)}
            placeholder={
              locale === "en"
                ? "Search student name, NIM, course context, or chat message..."
                : "Cari nama mahasiswa, NIM, mata kuliah, atau isi pertanyaan chatbot..."
            }
            className="md:col-span-6 px-3.5 py-2.5 rounded-[10px] border border-[#E6DFD5] bg-[#FAF7F2] focus:bg-white focus:outline-none focus:border-[#8C6C16]"
          />

          <select
            value={statusFilter}
            onChange={(e) => onStatusFilterChange(e.target.value)}
            className="md:col-span-3 px-3 py-2.5 rounded-[10px] border border-[#E6DFD5] bg-[#FAF7F2] font-instrument"
          >
            <option value="">
              {locale === "en" ? "All Session Statuses" : "Semua Status Sesi"}
            </option>
            <option value="resolved_by_bot">
              {locale === "en" ? "Resolved by Bot" : "Selesai di Bot"}
            </option>
            <option value="handed_over_to_ticket">
              {locale === "en" ? "Handed Over to Ticket" : "Dialihkan ke Tiket"}
            </option>
            <option value="active">
              {locale === "en" ? "Active Session" : "Sesi Aktif"}
            </option>
            <option value="closed">
              {locale === "en" ? "Closed" : "Ditutup"}
            </option>
          </select>

          <select
            value={feedbackFilter}
            onChange={(e) => onFeedbackFilterChange(e.target.value)}
            className="md:col-span-3 px-3 py-2.5 rounded-[10px] border border-[#E6DFD5] bg-[#FAF7F2] font-instrument"
          >
            <option value="">
              {locale === "en" ? "All Feedback" : "Semua Umpan Balik"}
            </option>
            <option value="helpful">
              {locale === "en" ? "Marked Helpful" : "Dinilai Membantu"}
            </option>
            <option value="not_helpful">
              {locale === "en" ? "Marked Unhelpful" : "Dinilai Belum Sesuai"}
            </option>
            <option value="none">
              {locale === "en" ? "No Feedback Yet" : "Tanpa Penilaian"}
            </option>
          </select>
        </div>

        {selectedKeyword && (
          <div className="flex items-center gap-2 text-xs">
            <span className="text-[#6B6358]">
              {locale === "en"
                ? "Active Word Cloud filter:"
                : "Filter kata kunci Word Cloud aktif:"}
            </span>
            <button
              type="button"
              onClick={onClearKeyword}
              className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#1A1008] text-[#F5EFE7] font-semibold text-[11px] hover:bg-[#8C6C16] transition"
            >
              <span>{selectedKeyword}</span>
              <span>×</span>
            </button>
          </div>
        )}
      </div>

      {/* Master-Detail Session List & Transcript Viewer */}
      <div className="grid grid-cols-1 lg:grid-cols-12 gap-6">
        {/* Left List */}
        <div className="lg:col-span-5 space-y-2.5 max-h-[620px] overflow-y-auto pr-1">
          {isLoading ? (
            <div className="campus-card p-8 bg-white text-center text-xs text-[#6B6358]">
              {locale === "en"
                ? "Loading student chatbot interactions..."
                : "Memuat riwayat interaksi mahasiswa..."}
            </div>
          ) : sessions.length === 0 ? (
            <div className="campus-card p-8 bg-white text-center text-xs text-[#6B6358]">
              {locale === "en"
                ? "No chatbot sessions match the current filters."
                : "Tidak ada riwayat percakapan chatbot yang cocok dengan filter."}
            </div>
          ) : (
            sessions.map((s) => {
              const badge = sessionStatusBadge(s.status);
              const isSelected = activeSession?.session_uuid === s.session_uuid;
              return (
                <div
                  key={s.session_uuid}
                  onClick={() => setSelectedSessionUuid(s.session_uuid)}
                  className={`campus-card p-4 cursor-pointer transition space-y-2 ${
                    isSelected
                      ? "border-[#1A1008] bg-[#FAF7F2]"
                      : "bg-white hover:border-[#8C6C16]"
                  }`}
                >
                  <div className="flex items-start justify-between gap-2">
                    <div>
                      <div className="font-semibold text-sm text-[#1A1008]">
                        {s.student?.name || "Pengguna SPADA"}
                      </div>
                      <div className="font-mono-code text-[11px] text-[#6B6358]">
                        {s.student?.identity_number || "-"} •{" "}
                        {s.student?.role === "dosen" ? "Dosen" : "Mahasiswa"}
                      </div>
                    </div>
                    <span
                      className={`text-[10px] font-instrument font-semibold px-2.5 py-0.5 rounded-full border shrink-0 ${badge.cls}`}
                    >
                      {badge.label}
                    </span>
                  </div>

                  {s.first_query_preview && (
                    <p className="text-xs text-[#2F2A24] line-clamp-2 italic">
                      &ldquo;{s.first_query_preview}&rdquo;
                    </p>
                  )}

                  <div className="flex flex-wrap items-center justify-between gap-2 pt-1 border-t border-[#F0EAE1] text-[11px] text-[#6B6358]">
                    <div className="flex items-center gap-2 font-mono-code">
                      <span>{s.user_queries_count} query</span>
                      {s.escalated_ticket && (
                        <span className="px-2 py-0.5 rounded bg-[#FFFBF0] border border-[#F5E8C0] text-[#8C6C16] font-semibold">
                          {s.escalated_ticket.ticket_number}
                        </span>
                      )}
                    </div>
                    <span>
                      {s.last_interaction_at
                        ? new Date(s.last_interaction_at).toLocaleString(
                            locale === "en" ? "en-US" : "id-ID",
                            {
                              day: "2-digit",
                              month: "short",
                              hour: "2-digit",
                              minute: "2-digit",
                            }
                          )
                        : "-"}
                    </span>
                  </div>
                </div>
              );
            })
          )}
        </div>

        {/* Right Conversation Transcript Inspector */}
        <div className="lg:col-span-7">
          {!activeSession ? (
            <div className="campus-card p-10 bg-white text-center text-xs text-[#6B6358]">
              {locale === "en"
                ? "Select a conversation on the left to inspect its full transcript."
                : "Pilih salah satu sesi mahasiswa di sebelah kiri untuk melihat transkrip percakapan lengkap."}
            </div>
          ) : (
            <div className="campus-card p-6 bg-white space-y-5">
              {/* Session Header */}
              <div className="flex flex-wrap items-start justify-between gap-3 pb-4 border-b border-[#F0EAE1]">
                <div className="space-y-1">
                  <div className="flex flex-wrap items-center gap-2">
                    <span className="font-mono-code text-xs font-bold text-[#8C6C16]">
                      {activeSession.student?.identity_number}
                    </span>
                    <span className="text-xs font-instrument uppercase px-2 py-0.5 rounded bg-[#EDE3D6] text-[#1A1008] font-semibold">
                      {activeSession.student?.role === "dosen"
                        ? "Dosen"
                        : "Mahasiswa"}
                    </span>
                    {activeSession.student?.study_program && (
                      <span className="text-xs text-[#6B6358]">
                        {activeSession.student.study_program}
                      </span>
                    )}
                  </div>
                  <h4 className="font-cormorant text-2xl font-semibold text-[#1A1008]">
                    {activeSession.student?.name}
                  </h4>
                  <p className="text-xs text-[#6B6358]">
                    {activeSession.spada_course_name || "SPADA UNG"}
                    {activeSession.spada_page_context
                      ? ` • ${activeSession.spada_page_context}`
                      : ""}
                  </p>
                </div>

                <div className="flex flex-col items-end gap-2">
                  <span
                    className={`text-[11px] font-instrument font-semibold px-3 py-1 rounded-full border ${
                      sessionStatusBadge(activeSession.status).cls
                    }`}
                  >
                    {sessionStatusBadge(activeSession.status).label}
                  </span>
                  {activeSession.escalated_ticket && onOpenTicket && (
                    <button
                      type="button"
                      onClick={() =>
                        onOpenTicket(
                          activeSession.escalated_ticket!.ticket_number
                        )
                      }
                      className="text-[11px] font-mono-code font-semibold px-3 py-1 rounded-[8px] bg-[#1A1008] text-[#F5EFE7] hover:bg-[#8C6C16] transition"
                    >
                      Buka Tiket {activeSession.escalated_ticket.ticket_number}{" "}
                      →
                    </button>
                  )}
                </div>
              </div>

              {/* Transcript Messages */}
              <div className="space-y-3 max-h-[450px] overflow-y-auto pr-1 text-xs">
                {activeSession.messages.map((msg) => {
                  if (msg.sender_type === "user") {
                    return (
                      <div key={msg.id} className="flex justify-end">
                        <div className="max-w-[85%] rounded-[14px] rounded-tr-[4px] bg-[#1A1008] text-[#F5EFE7] px-4 py-3 space-y-1">
                          <div className="flex items-center justify-between gap-4 text-[10px] text-[#C7BBA8] font-instrument">
                            <span className="font-semibold uppercase tracking-wider">
                              {activeSession.student?.name || "Mahasiswa"}
                            </span>
                            {msg.created_at && (
                              <span className="font-mono-code">
                                {new Date(msg.created_at).toLocaleTimeString(
                                  locale === "en" ? "en-US" : "id-ID",
                                  { hour: "2-digit", minute: "2-digit" }
                                )}
                              </span>
                            )}
                          </div>
                          <p className="leading-relaxed">{msg.message}</p>
                        </div>
                      </div>
                    );
                  }

                  return (
                    <div key={msg.id} className="flex justify-start">
                      <div className="max-w-[90%] rounded-[14px] rounded-tl-[4px] bg-[#FAF7F2] border border-[#E6DFD5] p-3.5 text-[#1A1008] space-y-2">
                        <div className="flex flex-wrap items-center justify-between gap-2 pb-1.5 border-b border-[#EAE3D9]">
                          <span className="kicker-label">
                            Asisten Virtual SPADA
                          </span>
                          <div className="flex items-center gap-1.5">
                            {msg.confidence_score !== null && (
                              <span className="font-mono-code text-[10px] px-2 py-0.5 rounded bg-[#EDE3D6] text-[#1A1008] font-semibold">
                                Confidence{" "}
                                {Math.round(msg.confidence_score * 100)}%
                              </span>
                            )}
                            {msg.is_helpful === true && (
                              <span className="text-[10px] font-semibold px-2 py-0.5 rounded bg-[#F0F8F0] text-[#426142] border border-[#C5DEC5]">
                                Membantu
                              </span>
                            )}
                            {msg.is_helpful === false && (
                              <span className="text-[10px] font-semibold px-2 py-0.5 rounded bg-[#FDF2F2] text-[#C0392B] border border-[#F5C6CB]">
                                Belum Sesuai
                              </span>
                            )}
                          </div>
                        </div>

                        {msg.matched_faq_question && (
                          <div className="text-[11px] text-[#8C6C16] font-semibold">
                            Topik FAQ: {msg.matched_faq_question}
                          </div>
                        )}

                        <p className="leading-relaxed">{msg.message}</p>

                        {msg.steps && msg.steps.length > 0 && (
                          <div className="bg-white rounded-[10px] border border-[#E6DFD5] p-2.5 text-[11px] text-[#2F2A24]">
                            <ol className="list-decimal pl-4 space-y-1">
                              {msg.steps.map((step, i) => (
                                <li key={i}>{step}</li>
                              ))}
                            </ol>
                          </div>
                        )}
                      </div>
                    </div>
                  );
                })}
              </div>
            </div>
          )}
        </div>
      </div>
    </div>
  );
}

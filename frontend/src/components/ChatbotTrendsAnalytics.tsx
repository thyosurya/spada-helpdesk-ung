"use client";

import React, { useMemo } from "react";
import {
  ChatbotQueryTrendsData,
  ChatbotWordCloudItem,
  LocaleType,
} from "@/lib/types";

interface ChatbotTrendsAnalyticsProps {
  locale: LocaleType;
  trends: ChatbotQueryTrendsData;
  trendDays: number;
  onChangeTrendDays: (days: number) => void;
  selectedKeyword?: string;
  onSelectKeyword?: (keyword: string) => void;
}

function arrangeWordCloudCenterOut(
  items: ChatbotWordCloudItem[]
): ChatbotWordCloudItem[] {
  const result: ChatbotWordCloudItem[] = [];
  items.forEach((item, index) => {
    if (index === 0) {
      result.push(item);
    } else if (index % 2 === 1) {
      result.unshift(item);
    } else {
      result.push(item);
    }
  });
  return result;
}

export default function ChatbotTrendsAnalytics({
  locale,
  trends,
  trendDays,
  onChangeTrendDays,
  selectedKeyword = "",
  onSelectKeyword,
}: ChatbotTrendsAnalyticsProps) {
  const { summary, word_cloud, daily_trend, top_topics, top_queries } = trends;

  const arrangedCloud = useMemo(
    () => arrangeWordCloudCenterOut(word_cloud),
    [word_cloud]
  );

  const maxDailyQueries = useMemo(
    () => Math.max(1, ...daily_trend.map((d) => d.queries_count)),
    [daily_trend]
  );

  const tierStyle = (item: ChatbotWordCloudItem, isSelected: boolean) => {
    const sizeClasses: Record<number, string> = {
      5: "font-cormorant text-[28px] sm:text-[34px] font-bold px-3.5 py-1",
      4: "font-cormorant text-[22px] sm:text-[26px] font-semibold px-3 py-1",
      3: "font-instrument text-[16px] sm:text-[18px] font-semibold px-2.5 py-1",
      2: "font-instrument text-[13px] sm:text-[14px] font-medium px-2.5 py-0.5",
      1: "font-instrument text-[11px] sm:text-[12px] font-medium px-2 py-0.5",
    };

    const toneClasses: Record<ChatbotWordCloudItem["tone"], string> = {
      urgent: isSelected
        ? "bg-[#C0392B] text-white border-[#C0392B]"
        : "text-[#C0392B] border-[#F5C6CB]/70 bg-[#FDF2F2]/60 hover:bg-[#FDF2F2] hover:border-[#C0392B]",
      high: isSelected
        ? "bg-[#8C6C16] text-white border-[#8C6C16]"
        : "text-[#8C6C16] border-[#E6DFD5] bg-[#FFFBF0]/80 hover:bg-[#FFFBF0] hover:border-[#8C6C16]",
      medium: isSelected
        ? "bg-[#5E7D5E] text-white border-[#5E7D5E]"
        : "text-[#426142] border-[#DCE6DC] bg-[#F4F8F4] hover:border-[#5E7D5E]",
      general: isSelected
        ? "bg-[#1A1008] text-[#F5EFE7] border-[#1A1008]"
        : "text-[#1A1008] border-[#E6DFD5] bg-white hover:border-[#1A1008]",
    };

    return `${sizeClasses[item.tier] || sizeClasses[2]} ${toneClasses[item.tone]}`;
  };

  return (
    <div className="space-y-6">
      {/* 1. Chatbot Engagement & Resolution KPIs */}
      <div className="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div className="campus-card p-5 bg-white">
          <div className="font-instrument text-[11px] font-semibold uppercase tracking-wider text-[#6B6358]">
            {locale === "en" ? "Total User Queries" : "Total Query Pengguna"}
          </div>
          <div className="font-cormorant text-4xl font-bold text-[#1A1008] mt-1">
            {summary.total_user_queries}
          </div>
          <div className="text-[11px] text-[#8C6C16] mt-1">
            {summary.interactive_sessions}{" "}
            {locale === "en" ? "sessions" : "sesi"} •{" "}
            {summary.unique_users_count}{" "}
            {locale === "en" ? "active users" : "pengguna unik"}
          </div>
        </div>

        <div className="campus-card p-5 bg-white">
          <div className="font-instrument text-[11px] font-semibold uppercase tracking-wider text-[#6B6358]">
            {locale === "en"
              ? "Resolved by Assistant"
              : "Selesai Mandiri di Bot"}
          </div>
          <div className="font-cormorant text-4xl font-bold text-[#5E7D5E] mt-1">
            {summary.bot_resolution_rate_percent}%
          </div>
          <div className="text-[11px] text-[#6B6358] mt-1">
            {summary.resolved_by_bot_count}{" "}
            {locale === "en" ? "sessions" : "sesi"} •{" "}
            {summary.helpful_feedback_count}{" "}
            {locale === "en" ? "helpful votes" : "umpan balik positif"}
          </div>
        </div>

        <div className="campus-card p-5 bg-white">
          <div className="font-instrument text-[11px] font-semibold uppercase tracking-wider text-[#6B6358]">
            {locale === "en" ? "Officer Handover Rate" : "Dialihkan ke Petugas"}
          </div>
          <div className="font-cormorant text-4xl font-bold text-[#8C6C16] mt-1">
            {summary.handover_rate_percent}%
          </div>
          <div className="text-[11px] text-[#6B6358] mt-1">
            {summary.handed_over_count}{" "}
            {locale === "en" ? "escalated to tickets" : "menjadi tiket resmi"}
          </div>
        </div>

        <div className="campus-card p-5 bg-white">
          <div className="font-instrument text-[11px] font-semibold uppercase tracking-wider text-[#6B6358]">
            {locale === "en" ? "Avg. Match Confidence" : "Rata-Rata Keyakinan AI"}
          </div>
          <div className="font-cormorant text-4xl font-bold text-[#1A1008] mt-1">
            {summary.average_confidence_score !== null
              ? `${Math.round(summary.average_confidence_score * 100)}%`
              : "—"}
          </div>
          <div className="text-[11px] text-[#6B6358] mt-1">
            {summary.not_helpful_feedback_count}{" "}
            {locale === "en" ? "unhelpful flags" : "tandai belum sesuai"}
          </div>
        </div>
      </div>

      {/* 2. Word Cloud (Tag Cloud) + Daily Query Volume Trend */}
      <div className="grid grid-cols-1 lg:grid-cols-12 gap-6">
        {/* Word Cloud Panel */}
        <div className="lg:col-span-7 campus-card p-6 sm:p-7 bg-white flex flex-col justify-between space-y-5">
          <div className="flex flex-wrap items-start justify-between gap-3">
            <div>
              <span className="kicker-label">
                {locale === "en"
                  ? "QUERY KEYWORD EXTRACTION"
                  : "ANALISIS KATA KUNCI PERCAKAPAN"}
              </span>
              <h3 className="font-cormorant text-2xl sm:text-3xl font-semibold text-[#1A1008] mt-0.5">
                Word Cloud (Tag Cloud) Query Mahasiswa
              </h3>
              <p className="text-xs text-[#6B6358] mt-1">
                {onSelectKeyword
                  ? locale === "en"
                    ? "Click any keyword to filter student chatbot interaction history below."
                    : "Klik salah satu kata kunci untuk langsung memfilter riwayat percakapan mahasiswa di bawah."
                  : locale === "en"
                  ? "Most frequent issue keywords extracted from student virtual assistant queries."
                  : "Representasi visual kata kunci kendala yang paling sering ditanyakan civitas akademika ke asisten virtual."}
              </p>
            </div>

            {onSelectKeyword && selectedKeyword && (
              <button
                type="button"
                onClick={() => onSelectKeyword("")}
                className="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#1A1008] text-[#F5EFE7] font-instrument text-[11px] font-semibold hover:bg-[#8C6C16] transition"
              >
                <span>Filter: &ldquo;{selectedKeyword}&rdquo;</span>
                <span aria-hidden="true">×</span>
              </button>
            )}
          </div>

          <div className="p-5 sm:p-6 rounded-[14px] bg-[#FAF7F2] border border-[#E6DFD5] min-h-[240px] flex flex-wrap items-center justify-center content-center gap-2.5 sm:gap-3">
            {arrangedCloud.length === 0 ? (
              <p className="text-xs text-[#6B6358] text-center">
                {locale === "en"
                  ? "Not enough student queries to build a Word Cloud yet."
                  : "Belum ada cukup query percakapan untuk membentuk Word Cloud."}
              </p>
            ) : (
              arrangedCloud.map((item) => {
                const isSelected =
                  selectedKeyword.toLowerCase() === item.text.toLowerCase();
                return (
                  <button
                    key={item.text}
                    type="button"
                    disabled={!onSelectKeyword}
                    onClick={() =>
                      onSelectKeyword?.(isSelected ? "" : item.text)
                    }
                    title={`${item.text} — ${item.count}× (${item.share_percent}%)`}
                    className={`rounded-full border leading-none transition duration-150 inline-flex items-baseline gap-1.5 ${tierStyle(
                      item,
                      isSelected
                    )} ${onSelectKeyword ? "cursor-pointer" : "cursor-default"}`}
                  >
                    <span>{item.text}</span>
                    <span className="font-mono-code text-[10px] opacity-70">
                      {item.count}
                    </span>
                  </button>
                );
              })
            )}
          </div>

          {/* Legend */}
          <div className="flex flex-wrap items-center justify-between gap-3 pt-1 text-[11px] text-[#6B6358] font-instrument">
            <div className="flex flex-wrap items-center gap-3">
              <span className="inline-flex items-center gap-1.5">
                <span className="w-2 h-2 rounded-full bg-[#C0392B]" />
                {locale === "en" ? "Urgent / Exam / Error" : "Kuis / Error Mendesak"}
              </span>
              <span className="inline-flex items-center gap-1.5">
                <span className="w-2 h-2 rounded-full bg-[#8C6C16]" />
                {locale === "en" ? "Access / Upload / Account" : "Tugas / Login / Akun"}
              </span>
              <span className="inline-flex items-center gap-1.5">
                <span className="w-2 h-2 rounded-full bg-[#5E7D5E]" />
                {locale === "en" ? "Grades / Course Feature" : "Nilai / Fitur Kuliah"}
              </span>
              <span className="inline-flex items-center gap-1.5">
                <span className="w-2 h-2 rounded-full bg-[#1A1008]" />
                {locale === "en" ? "General Term" : "Istilah Umum"}
              </span>
            </div>
            <span className="font-mono-code text-[10px] text-[#8C6C16]">
              Top {word_cloud.length} Terms
            </span>
          </div>
        </div>

        {/* Daily Interaction Trend Chart */}
        <div className="lg:col-span-5 campus-card p-6 sm:p-7 bg-white flex flex-col justify-between space-y-5">
          <div className="flex items-start justify-between gap-2">
            <div>
              <span className="kicker-label">
                {locale === "en" ? "TEMPORAL ACTIVITY" : "AKTIVITAS HARIAN"}
              </span>
              <h3 className="font-cormorant text-2xl font-semibold text-[#1A1008] mt-0.5">
                {locale === "en"
                  ? "Daily Chatbot Query Trend"
                  : "Tren Volume Query Harian"}
              </h3>
            </div>

            <div className="inline-flex rounded-[9px] bg-[#EDE3D6] p-0.5 border border-[#DED3C2] font-instrument shrink-0">
              {[7, 30].map((d) => (
                <button
                  key={d}
                  type="button"
                  onClick={() => onChangeTrendDays(d)}
                  className={`px-2.5 py-1 rounded-[7px] text-[11px] font-semibold transition ${
                    trendDays === d
                      ? "bg-[#1A1008] text-[#F5EFE7]"
                      : "text-[#6B6358] hover:text-[#1A1008]"
                  }`}
                >
                  {d} {locale === "en" ? "D" : "Hr"}
                </button>
              ))}
            </div>
          </div>

          <div className="p-4 rounded-[14px] bg-[#FAF7F2] border border-[#E6DFD5] flex-1 flex flex-col justify-end min-h-[220px]">
            <div className="h-[168px] flex items-end gap-1.5 sm:gap-2">
              {daily_trend.map((day) => {
                const heightPct =
                  day.queries_count > 0
                    ? Math.max(12, Math.round((day.queries_count / maxDailyQueries) * 100))
                    : 4;
                const handoverPct =
                  day.queries_count > 0 && day.handover_count > 0
                    ? Math.min(100, Math.round((day.handover_count / day.queries_count) * 100))
                    : 0;
                const showLabel =
                  daily_trend.length <= 10 ||
                  daily_trend.indexOf(day) % 5 === 0 ||
                  daily_trend.indexOf(day) === daily_trend.length - 1;

                return (
                  <div
                    key={day.date}
                    title={`${day.label}: ${day.queries_count} query, ${day.sessions_count} sesi, ${day.handover_count} eskalasi`}
                    className="flex-1 flex flex-col items-center justify-end h-full group"
                  >
                    <span className="font-mono-code text-[9px] text-[#6B6358] mb-1 opacity-80 group-hover:opacity-100">
                      {day.queries_count > 0 ? day.queries_count : ""}
                    </span>
                    <div
                      style={{ height: `${heightPct}%` }}
                      className={`w-full max-w-[28px] rounded-t-[6px] relative overflow-hidden transition-all ${
                        day.queries_count > 0
                          ? "bg-[#1A1008] group-hover:bg-[#8C6C16]"
                          : "bg-[#E6DFD5]"
                      }`}
                    >
                      {handoverPct > 0 && (
                        <div
                          style={{ height: `${handoverPct}%` }}
                          className="w-full bg-[#F1C40B] absolute bottom-0 left-0"
                        />
                      )}
                    </div>
                    <span className="font-mono-code text-[9px] text-[#6B6358] mt-1.5 truncate max-w-full">
                      {showLabel ? day.label : ""}
                    </span>
                  </div>
                );
              })}
            </div>
          </div>

          <div className="flex items-center justify-between text-[11px] text-[#6B6358] font-instrument">
            <div className="flex items-center gap-3">
              <span className="inline-flex items-center gap-1.5">
                <span className="w-2.5 h-2.5 rounded-[3px] bg-[#1A1008]" />
                {locale === "en" ? "User Queries" : "Query Mahasiswa"}
              </span>
              <span className="inline-flex items-center gap-1.5">
                <span className="w-2.5 h-2.5 rounded-[3px] bg-[#F1C40B]" />
                {locale === "en" ? "Escalated to Ticket" : "Eskalasi Tiket"}
              </span>
            </div>
            <span className="font-mono-code text-[10px]">WITA</span>
          </div>
        </div>
      </div>

      {/* 3. Top Trending Topics & Frequent Queries */}
      <div className="grid grid-cols-1 lg:grid-cols-12 gap-6">
        {/* Dominant Topics */}
        <div className="lg:col-span-6 campus-card p-6 bg-white space-y-4">
          <div>
            <span className="kicker-label">
              {locale === "en" ? "TOPIC CLUSTERING" : "KLASTER TOPIK KENDALA"}
            </span>
            <h3 className="font-cormorant text-2xl font-semibold text-[#1A1008]">
              {locale === "en"
                ? "Trending Topics Asked to Bot"
                : "Topik Pertanyaan Terbanyak"}
            </h3>
          </div>

          {top_topics.length === 0 ? (
            <p className="text-xs text-[#6B6358] py-4">
              {locale === "en"
                ? "No chatbot topic trends recorded yet."
                : "Belum ada tren topik percakapan."}
            </p>
          ) : (
            <div className="space-y-3">
              {top_topics.map((topic, idx) => (
                <div
                  key={`${topic.topic_slug}-${idx}`}
                  className="p-3.5 rounded-[12px] bg-[#FAF7F2] border border-[#E6DFD5] space-y-2 text-xs"
                >
                  <div className="flex items-start justify-between gap-3">
                    <div className="space-y-0.5">
                      <span className="text-[10px] font-instrument font-semibold uppercase tracking-wider text-[#8C6C16]">
                        {topic.category_name}
                      </span>
                      <div className="font-semibold text-[#1A1008] leading-snug">
                        {topic.topic_title}
                      </div>
                    </div>
                    <div className="text-right shrink-0">
                      <span className="font-cormorant text-xl font-bold text-[#1A1008]">
                        {topic.query_count}×
                      </span>
                      <div className="font-mono-code text-[10px] text-[#6B6358]">
                        {topic.share_percent}%
                      </div>
                    </div>
                  </div>

                  <div className="w-full h-1.5 rounded-full bg-[#E6DFD5] overflow-hidden">
                    <div
                      style={{ width: `${Math.min(100, Math.max(4, topic.share_percent))}%` }}
                      className="h-full rounded-full bg-[#8C6C16]"
                    />
                  </div>
                </div>
              ))}
            </div>
          )}
        </div>

        {/* Most Frequent Raw Queries */}
        <div className="lg:col-span-6 campus-card p-6 bg-white space-y-4">
          <div>
            <span className="kicker-label">
              {locale === "en" ? "FREQUENT QUERIES" : "PERTANYAAN POPULER"}
            </span>
            <h3 className="font-cormorant text-2xl font-semibold text-[#1A1008]">
              {locale === "en"
                ? "Top Repeated Student Queries"
                : "Daftar Query Pengguna Teratas"}
            </h3>
          </div>

          {top_queries.length === 0 ? (
            <p className="text-xs text-[#6B6358] py-4">
              {locale === "en"
                ? "No student queries recorded yet."
                : "Belum ada query mahasiswa yang tercatat."}
            </p>
          ) : (
            <div className="space-y-2.5 max-h-[420px] overflow-y-auto pr-1">
              {top_queries.map((q, idx) => (
                <div
                  key={idx}
                  className="p-3.5 rounded-[12px] bg-[#FAF7F2] border border-[#E6DFD5] flex items-start justify-between gap-3 text-xs"
                >
                  <div className="space-y-1">
                    <div className="font-medium text-[#1A1008] leading-relaxed">
                      &ldquo;{q.query_text}&rdquo;
                    </div>
                    <div className="flex flex-wrap items-center gap-2 text-[10px] text-[#6B6358] font-instrument">
                      <span className="px-2 py-0.5 rounded-full bg-white border border-[#E6DFD5] text-[#8C6C16] font-semibold">
                        {q.category_name}
                      </span>
                      {q.avg_confidence !== null && (
                        <span className="font-mono-code">
                          Confidence {Math.round(q.avg_confidence * 100)}%
                        </span>
                      )}
                      {q.handover_suggested_count > 0 && (
                        <span className="text-[#C0392B] font-semibold">
                          • {locale === "en" ? "Escalation suggested" : "Saran alih petugas"}
                        </span>
                      )}
                    </div>
                  </div>

                  <span className="shrink-0 px-2.5 py-1 rounded-full bg-[#1A1008] text-[#F5EFE7] font-mono-code text-[11px] font-bold">
                    {q.count}×
                  </span>
                </div>
              ))}
            </div>
          )}
        </div>
      </div>
    </div>
  );
}

export type RoleType =
  | "mahasiswa"
  | "dosen"
  | "petugas_l1"
  | "admin_l2"
  | "pimpinan";

export type LocaleType = "id" | "en";

export interface PermissionsMatrix {
  use_chatbot_and_create_ticket: boolean;
  view_own_tickets: boolean;
  view_all_tickets: boolean;
  update_status_and_reply_ticket: boolean;
  manage_faq_and_categories: "full" | "limited" | false;
  view_anonymized_analytics_dashboard: boolean;
  manage_sla_and_system_config: boolean;
}

export interface DemoAccount {
  identity_number: string;
  name: string;
  email: string;
  role: RoleType;
  faculty: string | null;
  study_program: string | null;
  default_password: string;
  permissions_matrix_tabel_2_23: PermissionsMatrix;
}

export interface UserProfile {
  id: number;
  identity_number: string;
  name: string;
  email: string;
  role: RoleType;
  faculty: string | null;
  study_program: string | null;
  preferred_locale: LocaleType;
  unread_notifications_count?: number;
  permissions_matrix_tabel_2_23: PermissionsMatrix;
}

export interface OperationalStatus {
  timezone: string;
  current_time_wita: string;
  mode: "formal_work_hours" | "extended_hours" | "night_self_service_24h";
  is_formal_work_hours: boolean;
  is_extended_hours: boolean;
  chatbot_24h_active: boolean;
  urgent_first_response_target_minutes: number;
  urgent_first_response_max_minutes: number;
  message: string;
}

export interface TicketCategory {
  id: number;
  slug: string;
  name: string;
  name_id: string;
  name_en: string;
  description: string | null;
  default_priority: "urgent" | "high" | "medium" | "low";
  sla_first_response_minutes: number;
  is_active: boolean;
}

export interface FaqItem {
  id: number;
  slug: string;
  category: TicketCategory | null;
  question: string;
  question_id: string;
  question_en: string;
  answer: string;
  answer_id: string;
  answer_en: string;
  steps: string[];
  keywords_id: string[];
  keywords_en: string[];
  view_count: number;
  helpful_count: number;
  not_helpful_count: number;
  is_published: boolean;
}

export interface ChatbotMessageItem {
  id: number;
  chatbot_session_id?: number;
  sender_type: "user" | "bot" | "system";
  message: string;
  matched_faq_id?: number | null;
  confidence_score?: number | null;
  suggest_handover?: boolean;
  is_helpful?: boolean | null;
  metadata?: {
    source?: string;
    confidence_threshold?: number;
    steps?: string[];
    matched_faq_slug?: string | null;
    candidate_faqs?: Array<{ id: number; slug: string; question: string }>;
  } | null;
  created_at?: string;
}

export interface TicketStatusHistoryItem {
  id: number;
  old_status: string | null;
  new_status: string;
  support_tier: string;
  note: string | null;
  changed_by: {
    id: number;
    name: string;
    role: string;
  } | null;
  created_at: string;
}

export interface TicketReplyItem {
  id: number;
  user: {
    id: number;
    name: string;
    role: string;
  } | null;
  message: string;
  is_internal_note: boolean;
  created_at: string;
}

export interface TicketItem {
  id: number;
  ticket_number: string;
  subject: string;
  description?: string;
  spada_course_context?: string | null;
  category: TicketCategory | null;
  priority: "urgent" | "high" | "medium" | "low";
  priority_reason: string | null;
  auto_classified: boolean;
  classification_confidence?: number | null;
  matched_keywords?: string[] | null;
  status: "Submitted" | "In Review" | "In Progress" | "Resolved" | "Closed";
  support_tier: "L1" | "L2";
  escalation_note?: string | null;
  reporter: {
    id: number;
    identity_number: string;
    name: string;
    role: string;
    faculty?: string | null;
    study_program?: string | null;
  } | null;
  assignee: {
    id: number;
    name: string;
    role: string;
  } | null;
  sla_kn01: {
    first_response_due_at: string | null;
    first_response_max_due_at: string | null;
    first_responded_at: string | null;
    first_response_minutes: number | null;
    within_target: boolean | null;
  };
  submitted_outside_work_hours: boolean;
  status_histories?: TicketStatusHistoryItem[];
  replies?: TicketReplyItem[];
  created_at: string;
  updated_at?: string;
}

export interface ClassificationPreviewResult {
  detected_category: TicketCategory | null;
  priority: "urgent" | "high" | "medium" | "low";
  priority_reason: string;
  auto_classified: boolean;
  classification_confidence: number;
  matched_keywords: string[];
  sla_target_minutes: number;
  sla_max_minutes: number;
  first_response_due_at: string;
}

export interface TicketNotificationItem {
  id: number;
  ticket_id: number;
  ticket_number: string | null;
  type: string;
  old_status: string | null;
  new_status: string | null;
  title: string;
  message: string;
  is_read: boolean;
  read_at: string | null;
  created_at: string;
}

export interface ChatbotWordCloudItem {
  text: string;
  count: number;
  weight: number;
  tier: number;
  tone: "urgent" | "high" | "medium" | "general";
  share_percent: number;
}

export interface ChatbotTopicTrendItem {
  topic_slug: string;
  topic_title: string;
  category_name: string;
  query_count: number;
  share_percent: number;
  avg_confidence: number | null;
  handover_count: number;
}

export interface ChatbotTopQueryItem {
  query_text: string;
  count: number;
  share_percent: number;
  matched_topic: string;
  category_name: string;
  avg_confidence: number | null;
  handover_suggested_count: number;
  last_asked_at: string | null;
}

export interface ChatbotDailyTrendItem {
  date: string;
  label: string;
  queries_count: number;
  sessions_count: number;
  handover_count: number;
  resolved_count: number;
}

export interface ChatbotQueryTrendsData {
  summary: {
    total_sessions: number;
    interactive_sessions: number;
    total_user_queries: number;
    unique_users_count: number;
    active_sessions_count: number;
    resolved_by_bot_count: number;
    handed_over_count: number;
    bot_resolution_rate_percent: number;
    handover_rate_percent: number;
    average_confidence_score: number | null;
    helpful_feedback_count: number;
    not_helpful_feedback_count: number;
  };
  top_topics: ChatbotTopicTrendItem[];
  top_queries: ChatbotTopQueryItem[];
  daily_trend: ChatbotDailyTrendItem[];
  word_cloud: ChatbotWordCloudItem[];
}

export interface StudentChatbotMessageDetail {
  id: number;
  sender_type: "user" | "bot" | "system";
  message: string;
  confidence_score: number | null;
  suggest_handover: boolean;
  is_helpful: boolean | null;
  matched_faq_question: string | null;
  category_name: string | null;
  source: string | null;
  steps: string[];
  created_at: string | null;
}

export interface StudentChatbotSessionHistoryItem {
  id: number;
  session_uuid: string;
  status: "active" | "resolved_by_bot" | "handed_over_to_ticket" | "closed";
  locale: string;
  spada_page_context: string | null;
  spada_course_name: string | null;
  last_confidence_score: number | null;
  handed_over_at: string | null;
  created_at: string | null;
  last_interaction_at: string | null;
  student: {
    id: number;
    identity_number: string;
    name: string;
    role: string;
    faculty: string | null;
    study_program: string | null;
  } | null;
  escalated_ticket: {
    ticket_number: string;
    status: string;
    priority: string;
    support_tier: string;
  } | null;
  user_queries_count: number;
  total_messages_count: number;
  helpful_count: number;
  not_helpful_count: number;
  first_query_preview: string | null;
  last_query_preview: string | null;
  matched_topics: string[];
  keywords_detected: string[];
  messages: StudentChatbotMessageDetail[];
}

export interface AnalyticsDashboardData {
  summary: {
    total_tickets: number;
    open_tickets: number;
    resolved_or_closed_tickets: number;
    escalated_l2_tickets: number;
    submitted_outside_work_hours: number;
  };
  sla_performance_kn01: {
    target_urgent_first_response_minutes: number;
    max_urgent_first_response_minutes: number;
    average_first_response_minutes: number | null;
    urgent_within_15m_compliance_percent: number;
  };
  chatbot_metrics_kf05_kf06: {
    total_sessions: number;
    resolved_by_bot_count: number;
    handed_over_to_officer_count: number;
    total_published_faqs: number;
  };
  chatbot_query_trends?: ChatbotQueryTrendsData;
  tickets_by_status: Record<string, number>;
  tickets_by_priority: Record<string, number>;
  tickets_by_category: Array<{
    category_slug: string;
    category_name: string;
    tickets_count: number;
  }>;
  anonymized_recent_tickets: Array<{
    id: number;
    ticket_number: string;
    reporter_masked: {
      identity_number: string;
      name: string;
      role: string;
      faculty: string | null;
      study_program: string | null;
    };
    category: string | null;
    subject: string;
    description_masked: string;
    priority: string;
    status: string;
    support_tier: string;
    auto_classified: boolean;
    first_response_minutes: number | null;
    within_target_15m: boolean | null;
    submitted_outside_work_hours: boolean;
    created_at: string;
  }>;
}

export interface SystemSettingItem {
  key: string;
  value: string | number | boolean;
  type: string;
  description: string;
  updated_at: string;
}


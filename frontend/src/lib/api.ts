import { LocaleType } from "./types";

export interface ApiResponse<T = unknown> {
  status: number;
  ok: boolean;
  body: {
    success?: boolean;
    message?: string;
    error_code?: string;
    requirement_trace?: string[];
    privacy_notice_kn05?: string;
    data: T;
  };
}

export async function apiRequest<T = unknown>(
  path: string,
  options: {
    method?: string;
    body?: unknown;
    token?: string | null;
    locale?: LocaleType;
  } = {}
): Promise<ApiResponse<T>> {
  const locale = options.locale || "id";
  const separator = path.includes("?") ? "&" : "?";
  const url = `${path}${separator}lang=${locale}`;

  const headers: Record<string, string> = {
    Accept: "application/json",
    "Content-Type": "application/json",
    "X-Locale": locale,
  };

  if (options.token) {
    headers["Authorization"] = `Bearer ${options.token}`;
  }

  const response = await fetch(url, {
    method: options.method || "GET",
    headers,
    body: options.body !== undefined ? JSON.stringify(options.body) : undefined,
    cache: "no-store",
  });

  const json = await response.json().catch(() => ({ data: null as unknown as T }));

  return {
    status: response.status,
    ok: response.ok,
    body: json,
  };
}


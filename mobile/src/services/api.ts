// Lapisan service: satu-satunya tempat yang memanggil REST API.
// Layar tidak pernah memanggil fetch() langsung.
import { PER_PAGE, REQUEST_TIMEOUT_MS } from '../config';
import { ApiEnvelope, LoginData, Meta, PermintaanDetail, PermintaanRingkas, Status, User } from '../types';
import { getApiUrl, getToken } from './storage';

export class ApiError extends Error {
  constructor(
    message: string,
    public status: number, // 0 = tidak ada respons (galat jaringan)
    public errors?: Record<string, string[]>,
    public network = false,
  ) {
    super(message);
    this.name = 'ApiError';
  }
}

// Dipanggil bila server menjawab 401 untuk permintaan bertoken (token kedaluwarsa/dicabut)
let onUnauthorized: (() => void) | null = null;
export function setUnauthorizedHandler(fn: (() => void) | null) {
  onUnauthorized = fn;
}

interface Opsi {
  method?: 'GET' | 'POST';
  body?: unknown;
  auth?: boolean; // default true: sertakan Bearer token
}

async function request<T>(path: string, { method = 'GET', body, auth = true }: Opsi = {}): Promise<ApiEnvelope<T>> {
  const base = await getApiUrl();
  const token = auth ? await getToken() : null;

  const pengendali = new AbortController();
  const timer = setTimeout(() => pengendali.abort(), REQUEST_TIMEOUT_MS);

  let res: Response;
  try {
    res = await fetch(`${base}/api${path}`, {
      method,
      headers: {
        Accept: 'application/json',
        ...(body ? { 'Content-Type': 'application/json' } : {}),
        ...(token ? { Authorization: `Bearer ${token}` } : {}),
      },
      body: body ? JSON.stringify(body) : undefined,
      signal: pengendali.signal,
    });
  } catch {
    throw new ApiError(
      'Tidak dapat terhubung ke server. Periksa jaringan dan alamat server di Pengaturan.',
      0,
      undefined,
      true,
    );
  } finally {
    clearTimeout(timer);
  }

  let json: ApiEnvelope<T> | null = null;
  try {
    json = (await res.json()) as ApiEnvelope<T>;
  } catch {
    json = null; // bukan JSON (mis. halaman galat dari proxy)
  }

  if (!res.ok || !json || json.success === false) {
    if (res.status === 401 && token && onUnauthorized) {
      onUnauthorized();
    }
    throw new ApiError(json?.message ?? `Server mengembalikan galat (HTTP ${res.status}).`, res.status, json?.errors);
  }

  return json;
}

export const api = {
  async login(username: string, password: string): Promise<LoginData> {
    const res = await request<LoginData>('/login', { method: 'POST', body: { username, password }, auth: false });
    return res.data;
  },

  async logout(): Promise<void> {
    await request<null>('/logout', { method: 'POST' });
  },

  async me(): Promise<User> {
    return (await request<User>('/me')).data;
  },

  async daftarPermintaan(opsi: { status?: Status | ''; page?: number }): Promise<{ data: PermintaanRingkas[]; meta: Meta }> {
    const query = new URLSearchParams({ page: String(opsi.page ?? 1), per_page: String(PER_PAGE) });
    if (opsi.status) {
      query.set('status', opsi.status);
    }
    const res = await request<PermintaanRingkas[]>(`/permintaan?${query.toString()}`);
    return { data: res.data, meta: res.meta ?? { page: 1, per_page: PER_PAGE, total: res.data.length } };
  },

  async detailPermintaan(id: number): Promise<PermintaanDetail> {
    return (await request<PermintaanDetail>(`/permintaan/${id}`)).data;
  },

  /** Tes koneksi: server yang hidup menjawab 401 berformat JSON untuk /me tanpa token. */
  async tesKoneksi(): Promise<boolean> {
    try {
      await request<User>('/me', { auth: false });
      return true;
    } catch (e) {
      return e instanceof ApiError && !e.network && e.status === 401;
    }
  },
};

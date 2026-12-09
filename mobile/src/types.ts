// Model data: bentuknya mengikuti respons REST API Laravel (Bagian 4.2 soal).

export type Peran = 'admin' | 'developer' | 'operator';
export type Status = 'diajukan' | 'diverifikasi' | 'ditolak' | 'disetujui' | 'dikerjakan' | 'selesai';
export type Prioritas = 'rendah' | 'sedang' | 'tinggi';

export interface User {
  id: number;
  nama: string;
  username: string;
  email: string | null;
  peran: Peran;
  perangkat_daerah: string | null;
}

export interface PermintaanRingkas {
  id: number;
  nomor: string;
  judul: string;
  jenis: string;
  status: Status;
  prioritas: Prioritas | null;
  perangkat_daerah: string | null;
  target_tanggal: string | null;
  updated_at: string;
}

export interface Riwayat {
  status_dari: Status | null;
  status_ke: Status;
  oleh: { id: number; nama: string };
  catatan: string | null;
  waktu: string;
}

export interface Lampiran {
  id: number;
  nama_file: string;
  ukuran: number;
  tipe: string;
}

export interface PermintaanDetail extends PermintaanRingkas {
  deskripsi: string;
  pemohon: { id: number; nama: string };
  developer: { id: number; nama: string } | null;
  lampiran: Lampiran[];
  riwayat: Riwayat[];
}

export interface Meta {
  page: number;
  per_page: number;
  total: number;
  last_page?: number;
}

// Pembungkus respons seragam: { success, message, data, meta? } atau { success:false, message, errors? }
export interface ApiEnvelope<T> {
  success: boolean;
  message: string;
  data: T;
  meta?: Meta;
  errors?: Record<string, string[]>;
}

export interface LoginData {
  token: string;
  token_type: string;
  expires_at: string | null;
  user: User;
}

// Parameter tiap layar untuk React Navigation
export type RootStackParamList = {
  Login: undefined;
  Daftar: undefined;
  Detail: { id: number; nomor: string };
  Pengaturan: undefined;
};

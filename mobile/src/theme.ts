import { Prioritas, Status } from './types';

export const WARNA = {
  primary: '#0d6efd',
  teks: '#212529',
  redup: '#6c757d',
  garis: '#dee2e6',
  latar: '#f8f9fa',
  putih: '#ffffff',
  bahaya: '#dc3545',
};

export const STATUS_META: Record<Status, { label: string; warna: string; teks: string }> = {
  diajukan: { label: 'Diajukan', warna: '#6c757d', teks: '#ffffff' },
  diverifikasi: { label: 'Diverifikasi', warna: '#0dcaf0', teks: '#000000' },
  ditolak: { label: 'Ditolak', warna: '#dc3545', teks: '#ffffff' },
  disetujui: { label: 'Disetujui', warna: '#0d6efd', teks: '#ffffff' },
  dikerjakan: { label: 'Dikerjakan', warna: '#ffc107', teks: '#000000' },
  selesai: { label: 'Selesai', warna: '#198754', teks: '#ffffff' },
};

export const PRIORITAS_META: Record<Prioritas, { label: string; warna: string; teks: string }> = {
  rendah: { label: 'Rendah', warna: '#198754', teks: '#ffffff' },
  sedang: { label: 'Sedang', warna: '#ffc107', teks: '#000000' },
  tinggi: { label: 'Tinggi', warna: '#dc3545', teks: '#ffffff' },
};

export const JENIS_LABEL: Record<string, string> = {
  aplikasi_baru: 'Aplikasi baru',
  pengembangan_fitur: 'Pengembangan fitur',
  perbaikan_bug: 'Perbaikan bug',
};

export const STATUS_URUT = Object.keys(STATUS_META) as Status[];

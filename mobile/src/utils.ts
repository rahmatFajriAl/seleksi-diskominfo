const dua = (n: number) => String(n).padStart(2, '0');

/** "2027-02-01" -> "01/02/2027" */
export function formatTanggal(iso: string | null): string {
  if (!iso) return '-';
  const [t, b, h] = iso.slice(0, 10).split('-');
  return `${h}/${b}/${t}`;
}

/** ISO 8601 -> "09/12/2026 09:15" (jam lokal perangkat) */
export function formatWaktu(iso: string): string {
  const d = new Date(iso);
  if (Number.isNaN(d.getTime())) return iso;
  return `${dua(d.getDate())}/${dua(d.getMonth() + 1)}/${d.getFullYear()} ${dua(d.getHours())}:${dua(d.getMinutes())}`;
}

export function formatUkuran(byte: number): string {
  return byte >= 1024 * 1024 ? `${(byte / 1024 / 1024).toFixed(1)} MB` : `${Math.max(1, Math.round(byte / 1024))} KB`;
}

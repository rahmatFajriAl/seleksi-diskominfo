import { NativeStackScreenProps } from '@react-navigation/native-stack';
import React, { useCallback, useEffect, useState } from 'react';
import { RefreshControl, ScrollView, StyleSheet, Text, View } from 'react-native';
import { PrioritasBadge, StatusBadge } from '../components/Badge';
import { Galat, Loading } from '../components/StateViews';
import { api, ApiError } from '../services/api';
import { JENIS_LABEL, WARNA } from '../theme';
import { PermintaanDetail, RootStackParamList } from '../types';
import { formatTanggal, formatUkuran, formatWaktu } from '../utils';

type Props = NativeStackScreenProps<RootStackParamList, 'Detail'>;

export default function DetailScreen({ route }: Props) {
  const { id } = route.params;
  const [data, setData] = useState<PermintaanDetail | null>(null);
  const [memuat, setMemuat] = useState(true);
  const [menyegarkan, setMenyegarkan] = useState(false);
  const [galat, setGalat] = useState<string | null>(null);

  const muat = useCallback(
    async (segarkan = false) => {
      if (segarkan) setMenyegarkan(true);
      else setMemuat(true);
      setGalat(null);
      try {
        setData(await api.detailPermintaan(id));
      } catch (e) {
        // 403 (bukan hak akses) dan 404 (tidak ada) tampil dengan pesan dari server
        setGalat(e instanceof ApiError ? e.message : 'Terjadi kesalahan yang tidak terduga.');
      } finally {
        setMemuat(false);
        setMenyegarkan(false);
      }
    },
    [id],
  );

  useEffect(() => {
    muat();
  }, [muat]);

  if (memuat) return <Loading />;
  if (galat && !data) return <Galat pesan={galat} onUlangi={() => muat()} />;
  if (!data) return null;

  return (
    <ScrollView
      style={{ backgroundColor: WARNA.latar }}
      contentContainerStyle={gaya.isi}
      refreshControl={<RefreshControl refreshing={menyegarkan} onRefresh={() => muat(true)} />}
    >
      {galat && <Text style={gaya.bannerGalat}>{galat}</Text>}

      <View style={gaya.kartu}>
        <Text style={gaya.nomor}>{data.nomor}</Text>
        <Text style={gaya.judul}>{data.judul}</Text>
        <View style={gaya.baris}>
          <StatusBadge status={data.status} />
          <PrioritasBadge prioritas={data.prioritas} />
        </View>
      </View>

      <View style={gaya.kartu}>
        <Text style={gaya.bagian}>Data permintaan</Text>
        <Baris label="Jenis" nilai={JENIS_LABEL[data.jenis] ?? data.jenis} />
        <Baris label="Perangkat daerah" nilai={data.perangkat_daerah ?? '-'} />
        <Baris label="Pemohon" nilai={data.pemohon.nama} />
        <Baris label="Developer" nilai={data.developer?.nama ?? 'Belum ditugaskan'} />
        <Baris label="Target" nilai={formatTanggal(data.target_tanggal)} />
        <Text style={gaya.label}>Deskripsi</Text>
        <Text style={gaya.nilai}>{data.deskripsi}</Text>
      </View>

      {data.lampiran.length > 0 && (
        <View style={gaya.kartu}>
          <Text style={gaya.bagian}>Lampiran</Text>
          {data.lampiran.map((l) => (
            <Text key={l.id} style={gaya.nilai}>
              📎 {l.nama_file} ({formatUkuran(l.ukuran)})
            </Text>
          ))}
        </View>
      )}

      <View style={gaya.kartu}>
        <Text style={gaya.bagian}>Riwayat status</Text>
        {data.riwayat.map((r, i) => (
          <View key={`${r.waktu}-${i}`} style={gaya.riwayat}>
            <View style={gaya.baris}>
              {r.status_dari === r.status_ke ? (
                <Text style={gaya.catatanProgres}>Catatan progres</Text>
              ) : (
                <>
                  {r.status_dari && <StatusBadge status={r.status_dari} />}
                  {r.status_dari && <Text>→</Text>}
                  <StatusBadge status={r.status_ke} />
                </>
              )}
            </View>
            {r.catatan ? <Text style={gaya.nilai}>{r.catatan}</Text> : null}
            <Text style={gaya.redup}>{r.oleh.nama} · {formatWaktu(r.waktu)}</Text>
          </View>
        ))}
      </View>
    </ScrollView>
  );
}

function Baris({ label, nilai }: { label: string; nilai: string }) {
  return (
    <View style={gaya.barisData}>
      <Text style={gaya.label}>{label}</Text>
      <Text style={[gaya.nilai, { flexShrink: 1, textAlign: 'right' }]}>{nilai}</Text>
    </View>
  );
}

const gaya = StyleSheet.create({
  isi: { padding: 12, gap: 12 },
  kartu: { backgroundColor: WARNA.putih, borderRadius: 10, padding: 14, gap: 6, borderWidth: 1, borderColor: WARNA.garis },
  nomor: { color: WARNA.redup, fontSize: 12, fontWeight: '600' },
  judul: { fontSize: 18, fontWeight: '700', color: WARNA.teks },
  bagian: { fontWeight: '700', fontSize: 15, marginBottom: 4, color: WARNA.teks },
  baris: { flexDirection: 'row', gap: 8, alignItems: 'center', flexWrap: 'wrap' },
  barisData: { flexDirection: 'row', justifyContent: 'space-between', gap: 12 },
  label: { color: WARNA.redup, fontSize: 13 },
  nilai: { color: WARNA.teks, fontSize: 14 },
  redup: { color: WARNA.redup, fontSize: 12 },
  riwayat: { borderLeftWidth: 3, borderLeftColor: WARNA.primary, paddingLeft: 10, gap: 3, marginBottom: 8 },
  catatanProgres: { fontSize: 12, fontWeight: '600', color: WARNA.teks },
  bannerGalat: { backgroundColor: '#f8d7da', color: '#842029', padding: 10, borderRadius: 8 },
});

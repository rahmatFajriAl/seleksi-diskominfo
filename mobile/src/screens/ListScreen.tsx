import { NativeStackScreenProps } from '@react-navigation/native-stack';
import React, { useCallback, useEffect, useRef, useState } from 'react';
import { ActivityIndicator, Alert, FlatList, Pressable, ScrollView, StyleSheet, Text, View } from 'react-native';
import { PrioritasBadge, StatusBadge } from '../components/Badge';
import { Galat, Kosong, Loading } from '../components/StateViews';
import { useAuth } from '../context/AuthContext';
import { api, ApiError } from '../services/api';
import { JENIS_LABEL, STATUS_META, STATUS_URUT, WARNA } from '../theme';
import { PermintaanRingkas, RootStackParamList, Status } from '../types';
import { formatTanggal } from '../utils';

type Props = NativeStackScreenProps<RootStackParamList, 'Daftar'>;

export default function ListScreen({ navigation }: Props) {
  const { user, logout } = useAuth();

  const [items, setItems] = useState<PermintaanRingkas[]>([]);
  const [filter, setFilter] = useState<Status | ''>('');
  const [halaman, setHalaman] = useState(1);
  const [halamanAkhir, setHalamanAkhir] = useState(1);
  const [total, setTotal] = useState(0);

  const [memuatAwal, setMemuatAwal] = useState(true);
  const [menyegarkan, setMenyegarkan] = useState(false);
  const [memuatLagi, setMemuatLagi] = useState(false);
  const [galat, setGalat] = useState<string | null>(null);

  // penanda permintaan terbaru: jawaban lama (mis. setelah filter diganti cepat) diabaikan
  const idPermintaan = useRef(0);

  const muatHalamanPertama = useCallback(
    async (mode: 'awal' | 'segarkan') => {
      const id = ++idPermintaan.current;
      if (mode === 'awal') setMemuatAwal(true);
      else setMenyegarkan(true);
      setGalat(null);

      try {
        const hasil = await api.daftarPermintaan({ status: filter, page: 1 });
        if (id !== idPermintaan.current) return;
        setItems(hasil.data);
        setHalaman(hasil.meta.page);
        setHalamanAkhir(hasil.meta.last_page ?? 1);
        setTotal(hasil.meta.total);
      } catch (e) {
        if (id !== idPermintaan.current) return;
        setGalat(e instanceof ApiError ? e.message : 'Terjadi kesalahan yang tidak terduga.');
      } finally {
        if (id === idPermintaan.current) {
          setMemuatAwal(false);
          setMenyegarkan(false);
        }
      }
    },
    [filter],
  );

  // jalan saat layar dibuka dan setiap filter berubah
  useEffect(() => {
    muatHalamanPertama('awal');
  }, [muatHalamanPertama]);

  async function muatBerikutnya() {
    if (memuatLagi || memuatAwal || menyegarkan || halaman >= halamanAkhir) return;
    setMemuatLagi(true);
    try {
      const hasil = await api.daftarPermintaan({ status: filter, page: halaman + 1 });
      setItems((lama) => [...lama, ...hasil.data]);
      setHalaman(hasil.meta.page);
    } catch (e) {
      setGalat(e instanceof ApiError ? e.message : 'Gagal memuat halaman berikutnya.');
    } finally {
      setMemuatLagi(false);
    }
  }

  function konfirmasiKeluar() {
    Alert.alert('Keluar', 'Anda yakin ingin keluar?', [
      { text: 'Batal', style: 'cancel' },
      { text: 'Keluar', style: 'destructive', onPress: () => logout() },
    ]);
  }

  useEffect(() => {
    navigation.setOptions({
      headerRight: () => (
        <View style={{ flexDirection: 'row', gap: 16 }}>
          <Pressable onPress={() => navigation.navigate('Pengaturan')} accessibilityLabel="Pengaturan">
            <Text style={{ fontSize: 20 }}>⚙️</Text>
          </Pressable>
          <Pressable onPress={konfirmasiKeluar} accessibilityLabel="Keluar">
            <Text style={{ fontSize: 20 }}>🚪</Text>
          </Pressable>
        </View>
      ),
    });
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [navigation]);

  return (
    <View style={gaya.layar}>
      <View style={gaya.sapaan}>
        <Text style={gaya.nama}>Halo, {user?.nama}</Text>
        <Text style={gaya.redup}>{user?.perangkat_daerah ?? 'Diskominfo'} · {total} permintaan</Text>
      </View>

      <View>
        <ScrollView horizontal showsHorizontalScrollIndicator={false} contentContainerStyle={gaya.filter}>
          {(['', ...STATUS_URUT] as (Status | '')[]).map((s) => (
            <Pressable key={s || 'semua'} onPress={() => setFilter(s)} style={[gaya.chip, filter === s && gaya.chipAktif]}>
              <Text style={[gaya.teksChip, filter === s && { color: WARNA.putih }]}>{s ? STATUS_META[s].label : 'Semua'}</Text>
            </Pressable>
          ))}
        </ScrollView>
      </View>

      {memuatAwal ? (
        <Loading />
      ) : galat && items.length === 0 ? (
        <Galat pesan={galat} onUlangi={() => muatHalamanPertama('awal')} />
      ) : (
        <FlatList
          data={items}
          keyExtractor={(p) => String(p.id)}
          contentContainerStyle={items.length === 0 ? { flexGrow: 1 } : gaya.daftar}
          refreshing={menyegarkan}
          onRefresh={() => muatHalamanPertama('segarkan')} // tarik untuk muat ulang
          onEndReached={muatBerikutnya}
          onEndReachedThreshold={0.4}
          ListHeaderComponent={galat ? <Text style={gaya.bannerGalat}>{galat}</Text> : undefined}
          ListEmptyComponent={<Kosong teks={filter ? 'Tidak ada permintaan dengan status ini.' : 'Belum ada permintaan.'} />}
          ListFooterComponent={memuatLagi ? <ActivityIndicator style={{ margin: 16 }} color={WARNA.primary} /> : undefined}
          renderItem={({ item }) => (
            <Pressable
              style={gaya.kartu}
              onPress={() => navigation.navigate('Detail', { id: item.id, nomor: item.nomor })}
              accessibilityRole="button"
            >
              <View style={gaya.barisAtas}>
                <Text style={gaya.nomor}>{item.nomor}</Text>
                <StatusBadge status={item.status} />
              </View>
              <Text style={gaya.judul}>{item.judul}</Text>
              <Text style={gaya.redup}>{JENIS_LABEL[item.jenis] ?? item.jenis} · {item.perangkat_daerah ?? '-'}</Text>
              <View style={gaya.barisBawah}>
                <Text style={gaya.redup}>Target: {formatTanggal(item.target_tanggal)}</Text>
                <PrioritasBadge prioritas={item.prioritas} />
              </View>
            </Pressable>
          )}
        />
      )}
    </View>
  );
}

const gaya = StyleSheet.create({
  layar: { flex: 1, backgroundColor: WARNA.latar },
  sapaan: { paddingHorizontal: 16, paddingTop: 12 },
  nama: { fontSize: 18, fontWeight: '700', color: WARNA.teks },
  redup: { color: WARNA.redup, fontSize: 13 },
  filter: { paddingHorizontal: 12, paddingVertical: 10, gap: 8 },
  chip: { paddingHorizontal: 14, paddingVertical: 7, borderRadius: 20, backgroundColor: WARNA.putih, borderWidth: 1, borderColor: WARNA.garis },
  chipAktif: { backgroundColor: WARNA.primary, borderColor: WARNA.primary },
  teksChip: { color: WARNA.teks, fontSize: 13, fontWeight: '600' },
  daftar: { padding: 12, gap: 10 },
  kartu: { backgroundColor: WARNA.putih, borderRadius: 10, padding: 14, gap: 4, borderWidth: 1, borderColor: WARNA.garis },
  barisAtas: { flexDirection: 'row', justifyContent: 'space-between', alignItems: 'center' },
  barisBawah: { flexDirection: 'row', justifyContent: 'space-between', alignItems: 'center', marginTop: 6 },
  nomor: { color: WARNA.redup, fontSize: 12, fontWeight: '600' },
  judul: { fontSize: 16, fontWeight: '700', color: WARNA.teks },
  bannerGalat: { backgroundColor: '#f8d7da', color: '#842029', padding: 10, borderRadius: 8, marginBottom: 10 },
});

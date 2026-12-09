import React, { useEffect, useState } from 'react';
import { ActivityIndicator, Pressable, ScrollView, StyleSheet, Text, TextInput } from 'react-native';
import { DEFAULT_API_URL } from '../config';
import { api } from '../services/api';
import { getApiUrl, resetApiUrl, saveApiUrl, urlValid } from '../services/storage';
import { WARNA } from '../theme';

// Alamat server disimpan di perangkat, jadi bisa diganti tanpa mengubah kode / build ulang.
export default function SettingsScreen() {
  const [url, setUrl] = useState('');
  const [pesan, setPesan] = useState<{ teks: string; sukses: boolean } | null>(null);
  const [menguji, setMenguji] = useState(false);

  useEffect(() => {
    getApiUrl().then(setUrl);
  }, []);

  async function simpan() {
    if (!urlValid(url)) {
      setPesan({ teks: 'Alamat tidak valid. Contoh: http://192.168.1.10:8000', sukses: false });
      return;
    }
    await saveApiUrl(url);
    setUrl(await getApiUrl());
    setPesan({ teks: 'Alamat server disimpan.', sukses: true });
  }

  async function aturUlang() {
    await resetApiUrl();
    setUrl(await getApiUrl());
    setPesan({ teks: 'Dikembalikan ke alamat bawaan.', sukses: true });
  }

  async function tes() {
    if (!urlValid(url)) {
      setPesan({ teks: 'Alamat tidak valid. Contoh: http://192.168.1.10:8000', sukses: false });
      return;
    }
    await saveApiUrl(url); // tes memakai alamat yang sedang diketik
    setMenguji(true);
    setPesan(null);
    const ok = await api.tesKoneksi();
    setMenguji(false);
    setPesan(
      ok
        ? { teks: 'Server API terjangkau. ✅', sukses: true }
        : { teks: 'Server tidak terjangkau. Periksa alamat, port, dan pastikan satu jaringan Wi-Fi.', sukses: false },
    );
  }

  return (
    <ScrollView contentContainerStyle={gaya.isi} keyboardShouldPersistTaps="handled">
      <Text style={gaya.label}>Alamat server API</Text>
      <TextInput
        style={gaya.input}
        value={url}
        onChangeText={setUrl}
        autoCapitalize="none"
        autoCorrect={false}
        keyboardType="url"
        placeholder="http://192.168.1.10:8000"
      />
      <Text style={gaya.bantuan}>
        Tanpa "/api" di belakang. Emulator Android: {DEFAULT_API_URL}. HP fisik: gunakan IP komputer di jaringan Wi-Fi yang sama.
      </Text>

      {pesan && <Text style={[gaya.pesan, pesan.sukses ? gaya.sukses : gaya.galat]}>{pesan.teks}</Text>}

      <Pressable style={gaya.tombol} onPress={simpan} accessibilityRole="button">
        <Text style={gaya.teksTombol}>Simpan</Text>
      </Pressable>
      <Pressable style={[gaya.tombol, gaya.tombolSekunder]} onPress={tes} disabled={menguji} accessibilityRole="button">
        {menguji ? <ActivityIndicator color={WARNA.primary} /> : <Text style={[gaya.teksTombol, { color: WARNA.primary }]}>Tes koneksi</Text>}
      </Pressable>
      <Pressable onPress={aturUlang} style={{ alignItems: 'center', padding: 10 }}>
        <Text style={{ color: WARNA.redup }}>Kembalikan ke bawaan</Text>
      </Pressable>
    </ScrollView>
  );
}

const gaya = StyleSheet.create({
  isi: { padding: 20, gap: 10 },
  label: { fontWeight: '600', color: WARNA.teks },
  input: { backgroundColor: WARNA.putih, borderWidth: 1, borderColor: WARNA.garis, borderRadius: 8, padding: 12, fontSize: 16 },
  bantuan: { color: WARNA.redup, fontSize: 12 },
  pesan: { padding: 10, borderRadius: 8 },
  sukses: { backgroundColor: '#d1e7dd', color: '#0f5132' },
  galat: { backgroundColor: '#f8d7da', color: '#842029' },
  tombol: { backgroundColor: WARNA.primary, padding: 13, borderRadius: 8, alignItems: 'center' },
  tombolSekunder: { backgroundColor: WARNA.putih, borderWidth: 1, borderColor: WARNA.primary },
  teksTombol: { color: WARNA.putih, fontWeight: '700' },
});

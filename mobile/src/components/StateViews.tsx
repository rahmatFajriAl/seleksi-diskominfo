// Tampilan keadaan: loading, data kosong, dan galat (dengan tombol coba lagi).
import React from 'react';
import { ActivityIndicator, Pressable, StyleSheet, Text, View } from 'react-native';
import { WARNA } from '../theme';

export function Loading({ teks = 'Memuat...' }: { teks?: string }) {
  return (
    <View style={gaya.tengah}>
      <ActivityIndicator size="large" color={WARNA.primary} />
      <Text style={gaya.redup}>{teks}</Text>
    </View>
  );
}

export function Kosong({ teks }: { teks: string }) {
  return (
    <View style={gaya.tengah}>
      <Text style={gaya.ikon}>📭</Text>
      <Text style={gaya.redup}>{teks}</Text>
    </View>
  );
}

export function Galat({ pesan, onUlangi }: { pesan: string; onUlangi: () => void }) {
  return (
    <View style={gaya.tengah}>
      <Text style={gaya.ikon}>⚠️</Text>
      <Text style={gaya.pesanGalat}>{pesan}</Text>
      <Pressable style={gaya.tombol} onPress={onUlangi} accessibilityRole="button">
        <Text style={gaya.teksTombol}>Coba lagi</Text>
      </Pressable>
    </View>
  );
}

const gaya = StyleSheet.create({
  tengah: { flex: 1, alignItems: 'center', justifyContent: 'center', padding: 24, gap: 10 },
  ikon: { fontSize: 40 },
  redup: { color: WARNA.redup, textAlign: 'center' },
  pesanGalat: { color: WARNA.bahaya, textAlign: 'center' },
  tombol: { backgroundColor: WARNA.primary, paddingHorizontal: 20, paddingVertical: 10, borderRadius: 8, marginTop: 4 },
  teksTombol: { color: WARNA.putih, fontWeight: '600' },
});

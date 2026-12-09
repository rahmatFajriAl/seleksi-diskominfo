import React from 'react';
import { StyleSheet, Text, View } from 'react-native';
import { PRIORITAS_META, STATUS_META } from '../theme';
import { Prioritas, Status } from '../types';

function Label({ teks, warna, warnaTeks }: { teks: string; warna: string; warnaTeks: string }) {
  return (
    <View style={[gaya.badge, { backgroundColor: warna }]}>
      <Text style={[gaya.teks, { color: warnaTeks }]}>{teks}</Text>
    </View>
  );
}

export function StatusBadge({ status }: { status: Status }) {
  const m = STATUS_META[status];
  return <Label teks={m.label} warna={m.warna} warnaTeks={m.teks} />;
}

export function PrioritasBadge({ prioritas }: { prioritas: Prioritas | null }) {
  if (!prioritas) return null;
  const m = PRIORITAS_META[prioritas];
  return <Label teks={`Prioritas ${m.label}`} warna={m.warna} warnaTeks={m.teks} />;
}

const gaya = StyleSheet.create({
  badge: { alignSelf: 'flex-start', paddingHorizontal: 8, paddingVertical: 3, borderRadius: 6 },
  teks: { fontSize: 12, fontWeight: '600' },
});

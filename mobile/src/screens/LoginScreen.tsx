import { NativeStackScreenProps } from '@react-navigation/native-stack';
import React, { useState } from 'react';
import {
  ActivityIndicator,
  KeyboardAvoidingView,
  Platform,
  Pressable,
  ScrollView,
  StyleSheet,
  Text,
  TextInput,
  View,
} from 'react-native';
import { useAuth } from '../context/AuthContext';
import { ApiError } from '../services/api';
import { WARNA } from '../theme';
import { RootStackParamList } from '../types';

type Props = NativeStackScreenProps<RootStackParamList, 'Login'>;

export default function LoginScreen({ navigation }: Props) {
  const { login } = useAuth();
  const [username, setUsername] = useState('');
  const [password, setPassword] = useState('');
  const [memuat, setMemuat] = useState(false);
  const [galat, setGalat] = useState<string | null>(null);
  const [galatField, setGalatField] = useState<Record<string, string[]>>({});

  async function masuk() {
    // validasi sisi klien dulu agar tidak membebani server
    if (!username.trim() || !password) {
      setGalat('Username dan password wajib diisi.');
      setGalatField({});
      return;
    }

    setMemuat(true);
    setGalat(null);
    setGalatField({});
    try {
      await login(username, password);
      // berhasil: AuthContext mengubah user -> navigator otomatis pindah ke layar Daftar
    } catch (e) {
      if (e instanceof ApiError) {
        setGalat(e.message);
        setGalatField(e.errors ?? {});
      } else {
        setGalat('Terjadi kesalahan yang tidak terduga.');
      }
      setMemuat(false);
    }
  }

  return (
    <KeyboardAvoidingView style={{ flex: 1 }} behavior={Platform.OS === 'ios' ? 'padding' : undefined}>
      <ScrollView contentContainerStyle={gaya.isi} keyboardShouldPersistTaps="handled">
        <Text style={gaya.ikon}>📋</Text>
        <Text style={gaya.judul}>Permintaan Aplikasi</Text>
        <Text style={gaya.subjudul}>Dinas Komunikasi dan Informatika</Text>

        {galat && <Text style={gaya.galat}>{galat}</Text>}

        <Text style={gaya.label}>Username</Text>
        <TextInput
          style={[gaya.input, galatField.username && gaya.inputGalat]}
          value={username}
          onChangeText={setUsername}
          autoCapitalize="none"
          autoCorrect={false}
          placeholder="mis. operator.dinas"
          editable={!memuat}
        />
        {galatField.username?.map((m) => (
          <Text key={m} style={gaya.galatField}>{m}</Text>
        ))}

        <Text style={gaya.label}>Password</Text>
        <TextInput
          style={[gaya.input, galatField.password && gaya.inputGalat]}
          value={password}
          onChangeText={setPassword}
          secureTextEntry
          placeholder="Password"
          editable={!memuat}
          onSubmitEditing={masuk}
        />
        {galatField.password?.map((m) => (
          <Text key={m} style={gaya.galatField}>{m}</Text>
        ))}

        <Pressable style={[gaya.tombol, memuat && { opacity: 0.7 }]} onPress={masuk} disabled={memuat} accessibilityRole="button">
          {memuat ? <ActivityIndicator color={WARNA.putih} /> : <Text style={gaya.teksTombol}>Masuk</Text>}
        </Pressable>

        <Pressable onPress={() => navigation.navigate('Pengaturan')} style={gaya.tautan}>
          <Text style={gaya.teksTautan}>⚙️ Pengaturan alamat server</Text>
        </Pressable>
      </ScrollView>
    </KeyboardAvoidingView>
  );
}

const gaya = StyleSheet.create({
  isi: { flexGrow: 1, justifyContent: 'center', padding: 24, backgroundColor: WARNA.latar },
  ikon: { fontSize: 48, textAlign: 'center' },
  judul: { fontSize: 22, fontWeight: '700', textAlign: 'center', color: WARNA.teks },
  subjudul: { textAlign: 'center', color: WARNA.redup, marginBottom: 24 },
  galat: { backgroundColor: '#f8d7da', color: '#842029', padding: 12, borderRadius: 8, marginBottom: 12 },
  label: { fontWeight: '600', marginBottom: 4, marginTop: 8, color: WARNA.teks },
  input: { backgroundColor: WARNA.putih, borderWidth: 1, borderColor: WARNA.garis, borderRadius: 8, padding: 12, fontSize: 16 },
  inputGalat: { borderColor: WARNA.bahaya },
  galatField: { color: WARNA.bahaya, fontSize: 12, marginTop: 2 },
  tombol: { backgroundColor: WARNA.primary, padding: 14, borderRadius: 8, alignItems: 'center', marginTop: 20 },
  teksTombol: { color: WARNA.putih, fontWeight: '700', fontSize: 16 },
  tautan: { marginTop: 20, alignItems: 'center', padding: 8 },
  teksTautan: { color: WARNA.primary },
});

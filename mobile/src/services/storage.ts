// Penyimpanan lokal.
//  - Token login  -> expo-secure-store (Keystore Android, terenkripsi)
//  - Alamat server -> AsyncStorage (bukan rahasia, hanya pengaturan)
import AsyncStorage from '@react-native-async-storage/async-storage';
import * as SecureStore from 'expo-secure-store';
import { DEFAULT_API_URL } from '../config';

const KUNCI_TOKEN = 'auth_token';
const KUNCI_URL = 'api_base_url';

export const getToken = () => SecureStore.getItemAsync(KUNCI_TOKEN);
export const saveToken = (token: string) => SecureStore.setItemAsync(KUNCI_TOKEN, token);
export const clearToken = () => SecureStore.deleteItemAsync(KUNCI_TOKEN);

/** Rapikan input pengguna: buang spasi, garis miring akhir, dan "/api" bila ikut diketik. */
export function normalisasiUrl(input: string): string {
  let url = input.trim().replace(/\/+$/, '');
  if (url.toLowerCase().endsWith('/api')) {
    url = url.slice(0, -4).replace(/\/+$/, '');
  }
  return url;
}

export function urlValid(input: string): boolean {
  return /^https?:\/\/[^\s/]+/i.test(normalisasiUrl(input));
}

export async function getApiUrl(): Promise<string> {
  const tersimpan = await AsyncStorage.getItem(KUNCI_URL);
  return normalisasiUrl(tersimpan || DEFAULT_API_URL);
}

export const saveApiUrl = (url: string) => AsyncStorage.setItem(KUNCI_URL, normalisasiUrl(url));
export const resetApiUrl = () => AsyncStorage.removeItem(KUNCI_URL);

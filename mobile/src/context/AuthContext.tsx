// State management: React Context untuk status login (pengguna aktif).
import React, { createContext, useCallback, useContext, useEffect, useMemo, useState } from 'react';
import { api, setUnauthorizedHandler } from '../services/api';
import { clearToken, getToken, saveToken } from '../services/storage';
import { User } from '../types';

interface AuthValue {
  user: User | null;
  booting: boolean; // true selama aplikasi memeriksa token tersimpan
  login: (username: string, password: string) => Promise<void>;
  logout: () => Promise<void>;
}

const AuthContext = createContext<AuthValue | null>(null);

export function AuthProvider({ children }: { children: React.ReactNode }) {
  const [user, setUser] = useState<User | null>(null);
  const [booting, setBooting] = useState(true);

  const bersihkanSesi = useCallback(async () => {
    await clearToken();
    setUser(null);
  }, []);

  // Saat aplikasi dibuka: bila ada token tersimpan, cek ke server lewat /api/me
  useEffect(() => {
    (async () => {
      try {
        if (await getToken()) {
          setUser(await api.me());
        }
      } catch {
        // token ditolak (401 sudah ditangani handler) atau server tidak terjangkau -> ke layar login
        setUser(null);
      } finally {
        setBooting(false);
      }
    })();
  }, []);

  // Token kedaluwarsa/dicabut di tengah pemakaian -> otomatis kembali ke login
  useEffect(() => {
    setUnauthorizedHandler(() => {
      bersihkanSesi();
    });
    return () => setUnauthorizedHandler(null);
  }, [bersihkanSesi]);

  const login = useCallback(async (username: string, password: string) => {
    const hasil = await api.login(username.trim(), password);
    await saveToken(hasil.token);
    setUser(hasil.user);
  }, []);

  const logout = useCallback(async () => {
    try {
      await api.logout(); // cabut token di server
    } catch {
      // tetap lanjut: token lokal harus terhapus walau server tidak terjangkau
    }
    await bersihkanSesi();
  }, [bersihkanSesi]);

  const nilai = useMemo(() => ({ user, booting, login, logout }), [user, booting, login, logout]);

  return <AuthContext.Provider value={nilai}>{children}</AuthContext.Provider>;
}

export function useAuth(): AuthValue {
  const ctx = useContext(AuthContext);
  if (!ctx) {
    throw new Error('useAuth harus dipakai di dalam AuthProvider');
  }
  return ctx;
}

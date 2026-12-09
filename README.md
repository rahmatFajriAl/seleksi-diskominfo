# Sistem Pengelolaan Permintaan Pengembangan Aplikasi Perangkat Daerah

Prototipe seleksi Tenaga Ahli Full Stack Developer (Web & Mobile), Diskominfo Kabupaten Lampung Utara 2026.
Perangkat daerah mengajukan permintaan aplikasi; admin Diskominfo memverifikasi, memprioritaskan, dan menugaskan developer; developer mengerjakan sampai selesai. Setiap perubahan status tercatat di riwayat.

## 1. Identitas

| | |
|---|---|
| Nama peserta | ISI NAMA ANDA |
| Backend | Laravel 13 (PHP 8.3), Laravel Sanctum |
| Mobile | React Native dengan Expo SDK 58 (TypeScript), target Android |
| Database | MySQL 8 / MariaDB 10.6+ (diuji di MariaDB 10.11) |
| Frontend web | Blade, Bootstrap 5.3, DataTables 2, jQuery (aset ada di `backend/public/vendor`, tanpa CDN) |

## 2. Arsitektur singkat

```
 Android (React Native) --HTTP JSON + Bearer token--> /api/*  --\
                                                                 +--> Laravel (Policy + PermintaanWorkflow) --> MySQL/MariaDB
 Browser (Blade + Bootstrap, sesi + CSRF) ----------> /web  ---/
```

- Web dan API memakai **aturan bisnis yang sama** di `app/Services/PermintaanWorkflow.php` (tabel perpindahan status, syarat, pencatatan riwayat dalam satu transaksi).
- Hak akses ditegakkan di backend: `PermintaanPolicy`, scope `Permintaan::untuk($user)`, middleware `peran:admin`.
- Error API dipetakan di `bootstrap/app.php` ke format JSON seragam (401/403/404/422/500, tanpa stack trace).
- Lampiran disimpan di storage **privat** dan hanya bisa diunduh lewat route yang dicek policy.

## 3. Instalasi (dari clone baru)

Kebutuhan: PHP 8.3+ (ext: mbstring, xml, curl, zip, pdo_mysql, fileinfo), Composer, MySQL/MariaDB.
(Node.js hanya dibutuhkan untuk aplikasi mobile.)

```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
```

Buat database, lalu sesuaikan `DB_*` di `.env`:

```sql
CREATE DATABASE diskominfo_permintaan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

```bash
php artisan migrate --seed        # membuat tabel + data uji
php artisan serve --host=0.0.0.0 --port=8000
```

Web: http://localhost:8000. Pengujian otomatis: `php artisan test` (47 test, memakai SQLite in-memory).

Untuk Nginx/Apache arahkan document root ke `backend/public`. Pastikan `storage/` dan `bootstrap/cache/` dapat ditulis web server. Zona waktu aplikasi Asia/Jakarta, bahasa Indonesia.

Mode produksi: set `APP_ENV=production` dan `APP_DEBUG=false` agar tidak ada stack trace.

## 4. Aplikasi mobile dan APK

```bash
cd mobile
npm install
npx expo start            # jalankan di emulator / Expo Go
```

**Alamat server API** tidak ditulis di kode. Buka layar **Pengaturan alamat server** (di layar login atau ikon gerigi), isi mis. `http://192.168.1.10:8000` (tanpa `/api`), lalu **Tes koneksi**. Bawaan: `http://10.0.2.2:8000` (emulator Android). HP dan komputer harus satu Wi-Fi, dan server dijalankan dengan `--host=0.0.0.0`.

**Build APK** (salah satu):

1. EAS Build (akun Expo gratis): `npm i -g eas-cli && eas login && eas build -p android --profile preview`, lalu unduh `.apk`.
2. Lokal (butuh JDK 17 + Android SDK): `npx expo prebuild -p android` lalu `cd android && ./gradlew assembleRelease`; hasil di `android/app/build/outputs/apk/release/`.

Letakkan APK di `release/`. Pasang di Android 10+ (izinkan "pasang dari sumber tidak dikenal"). Lalu atur alamat server di aplikasi. Trafik HTTP lokal diizinkan lewat `expo-build-properties` (`usesCleartextTraffic`).

Struktur kode mobile: `src/screens` (tampilan), `src/services` (API dan penyimpanan), `src/types.ts` (model), `src/context/AuthContext.tsx` (state login). Token disimpan di `expo-secure-store`.

## 5. Akun uji (dari seeder)

| Peran | Username | Password | Perangkat daerah |
|---|---|---|---|
| Admin Diskominfo | `admin` | `Admin#2026` | Diskominfo |
| Developer | `dev1` | `Dev#2026` | Diskominfo |
| Developer | `dev2` | `Dev#2026` | Diskominfo |
| Operator | `operator.dinas` | `Operator#2026` | Dinas Contoh A |
| Operator | `operator.kecamatan` | `Operator#2026` | Kecamatan Contoh B |

Tambahan: `operator.badan` (Badan Contoh C) dan `operator.kecamatan2` (Kecamatan Contoh D), password `Operator#2026`.
Seeder membuat 5 perangkat daerah fiktif dan 15 permintaan di semua status dan prioritas beserta riwayatnya.

## 6. Endpoint API

Semua respons: `{ "success", "message", "data", "meta"? }`; galat: `{ "success": false, "message", "errors"? }`.

| Metode | Path | Auth | Fungsi |
|---|---|---|---|
| POST | `/api/login` | tidak | `username` (atau `email`) + `password` → token + data pengguna |
| POST | `/api/logout` | Bearer | cabut token yang dipakai |
| GET | `/api/me` | Bearer | data pengguna login |
| GET | `/api/permintaan?status=&page=&per_page=` | Bearer | daftar sesuai hak akses |
| GET | `/api/permintaan/{id}` | Bearer | detail + riwayat (403 bila bukan hak) |
| POST | `/api/permintaan` | Bearer | tambahan: operator mengajukan |
| PATCH | `/api/permintaan/{id}/status` | Bearer | tambahan: ubah status |
| POST | `/api/permintaan/{id}/catatan` | Bearer | tambahan: catatan progres developer |

```bash
TOKEN=$(curl -s -X POST http://localhost:8000/api/login -H "Accept: application/json" \
  -H "Content-Type: application/json" -d '{"username":"admin","password":"Admin#2026"}' | jq -r .data.token)
curl -H "Accept: application/json" -H "Authorization: Bearer $TOKEN" "http://localhost:8000/api/permintaan?per_page=5"
```

Koleksi Postman: `docs/postman_collection.json`.

## 7. Status fitur

Selesai:
- Login/logout sesi, 3 peran, hak akses di backend (web dan API)
- CRUD permintaan, nomor otomatis, lampiran (PDF/JPG/PNG maks 2 MB, privat)
- 6 status dengan aturan perpindahan di server + riwayat otomatis, catatan progres
- Dashboard (per status; admin: per perangkat daerah dan prioritas), tabel DataTables via AJAX dengan filter status, formulir dengan validasi client dan server, detail + aksi per peran (via Fetch API)
- Data master pengguna dan perangkat daerah (admin)
- REST API 5 endpoint wajib + 3 tambahan, token Sanctum (kedaluwarsa 7 hari)
- Mobile: login, daftar (loading, kosong, galat jaringan, tarik-untuk-muat-ulang, paginasi, filter status), detail + riwayat, logout, pengaturan alamat server
- ERD (`docs/erd.png`, `docs/erd.pdf`), migration, seeder, 47 test otomatis

Belum / catatan jujur:
- Mobile hanya membaca data (belum membuat permintaan atau ubah status dari aplikasi).
- Unduh lampiran dari mobile belum ada.
- ISI jika ada yang belum Anda uji sendiri (mis. build APK di perangkat nyata).

## 8. Library dan template pihak ketiga

Laravel 13, Laravel Sanctum, Bootstrap 5.3.3, Bootstrap Icons 1.11.3, jQuery 3.7.1, DataTables 2.1.8 (+ integrasi Bootstrap 5), Expo SDK 58, React Native, React Navigation (native-stack), expo-secure-store, @react-native-async-storage/async-storage, expo-build-properties.
Tidak memakai template admin atau starter kit.

## Struktur repositori

```
/backend   Laravel (web + API)      /mobile   React Native (Expo)
/docs      ERD, Postman, AI         /release  APK
README.md
```

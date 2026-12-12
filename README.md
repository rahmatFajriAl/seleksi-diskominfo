# Sistem Pengelolaan Permintaan Pengembangan Aplikasi Perangkat Daerah
![Views](https://hits.sh/github.com/rahmatFajriAI/seleksi-diskominfo.svg?label=Views&color=blue)
Prototipe tugas seleksi Tenaga Ahli Full Stack Developer (Web & Mobile Application), Dinas Komunikasi dan Informatika Kabupaten Lampung Utara 2026.

Perangkat daerah mengajukan permintaan pembuatan atau perbaikan aplikasi. Admin Diskominfo memverifikasi, memberi prioritas, dan menugaskan developer. Developer mengerjakan sampai selesai. Setiap perubahan status tercatat di riwayat, dan pemohon bisa memantaunya dari web maupun aplikasi Android.

## 1. Identitas

| | |
|---|---|
| Nama peserta | Rahmat Alfajri |
| Repositori | https://github.com/rahmatFajriAl/seleksi-diskominfo |
| Backend | Laravel 13.46 (PHP 8.3), Laravel Sanctum 4.5 |
| Mobile | React Native 0.88 dengan Expo SDK 58 (TypeScript), target Android |
| Database | MySQL 8 / MariaDB 10.6+ (diuji manual di MariaDB 10.11) |
| Frontend web | Blade, Bootstrap 5.3.3, DataTables 2.1.8, jQuery 3.7.1 |

## 2. Arsitektur singkat

```
 Android (React Native) --JSON + Bearer token--> /api/*  --+
                                                           +--> Laravel --> MySQL / MariaDB
 Browser (Blade, Bootstrap) --sesi + CSRF-------> web   ---+      |
                                                              Policy + PermintaanWorkflow
```

- **Web** memakai sesi dan token CSRF. **API** memakai token Bearer (Sanctum).
- Web dan API memanggil satu service yang sama, `app/Services/PermintaanWorkflow.php`. Aturan perpindahan status, syarat, dan pencatatan riwayat (dalam satu transaksi) hanya ditulis di sana.
- Hak akses ditegakkan di backend: `PermintaanPolicy` (per data), scope `Permintaan::untuk($user)` (per daftar), dan middleware `peran:admin` (halaman master data).
- Galat API dipetakan di `bootstrap/app.php` ke format JSON seragam (401, 403, 404, 422, 500) tanpa stack trace.
- Lampiran disimpan di storage privat (bukan folder publik) dan diunduh lewat route yang dicek Policy.
- Aset Bootstrap dan DataTables disimpan lokal di `backend/public/vendor` sehingga web berjalan tanpa internet.

Struktur repositori:

```
/backend    Laravel (web + API)
/mobile     React Native (Expo)
/docs       ERD, koleksi Postman, pernyataan AI, screenshots
/release    APK hasil build
README.md
```

## 3. Kebutuhan sistem dan instalasi

Kebutuhan:

- PHP 8.3 atau lebih baru dengan ekstensi: mbstring, xml, curl, zip, fileinfo, pdo_mysql
- Composer 2
- MySQL 8 atau MariaDB 10.6+
- Node.js 20+ (hanya untuk menjalankan atau membangun aplikasi mobile)

Langkah dari clone baru sampai berjalan:

```bash
git clone https://github.com/rahmatFajriAl/seleksi-diskominfo.git
cd seleksi-diskominfo/backend

composer install
cp .env.example .env          # Windows: copy .env.example .env
php artisan key:generate
```

Buat database kosong:

```sql
CREATE DATABASE diskominfo_permintaan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Sesuaikan `DB_USERNAME` dan `DB_PASSWORD` di `backend/.env`, lalu jalankan migration dan seeder:

```bash
php artisan migrate --seed
php artisan serve --host=0.0.0.0 --port=8000
```

Buka http://localhost:8000 dan login dengan salah satu akun uji di bagian 5.

Migration dan seeder membuat database dapat dibangun ulang dari nol kapan saja:

```bash
php artisan migrate:fresh --seed
```

Pengujian otomatis (memakai SQLite in-memory, tidak menyentuh database MySQL):

```bash
php artisan test
```

Hasil yang diharapkan: 47 test lulus.

Catatan server (Ubuntu dengan Nginx atau Apache):

- Arahkan document root ke `backend/public`.
- `storage/` dan `bootstrap/cache/` harus bisa ditulis oleh user web server.
- Untuk mode produksi isi `.env` dengan `APP_ENV=production` dan `APP_DEBUG=false` agar galat tidak menampilkan stack trace.
- Zona waktu aplikasi Asia/Jakarta, bahasa antarmuka Indonesia.

## 4. Aplikasi mobile: mengatur alamat API dan memasang APK

### Memasang APK

1. Salin `release/permintaan-diskominfo.apk` ke ponsel Android 10 atau lebih baru.
2. Buka file tersebut dan izinkan pemasangan dari sumber tidak dikenal bila diminta.
3. Buka aplikasi **Permintaan Diskominfo**.

### Mengatur alamat API (tanpa mengubah kode)

Alamat server disimpan di ponsel dan dapat diubah kapan saja:

1. Di layar login, tekan **Pengaturan alamat server** (atau ikon pengaturan setelah login).
2. Isi alamat server **tanpa** `/api` dan tanpa garis miring di akhir, misalnya `http://192.168.1.10:8000`.
3. Tekan **Tes koneksi**. Bila berhasil muncul pesan server terjangkau.
4. Tekan **Simpan**, kembali ke layar login, lalu masuk.

Syarat agar ponsel bisa menjangkau server di jaringan lokal:

- Ponsel dan komputer server berada di jaringan Wi-Fi yang sama.
- Server dijalankan dengan `php artisan serve --host=0.0.0.0 --port=8000`.
- Port 8000 diizinkan di firewall komputer server.
- Alamat IP komputer dilihat dengan `ipconfig` (Windows) atau `ip a` (Linux).

Alamat bawaan `http://10.0.2.2:8000` hanya berlaku untuk emulator Android. Koneksi `http://` untuk pengujian lokal diizinkan melalui `usesCleartextTraffic` pada `mobile/app.json` (plugin `expo-build-properties`). Untuk produksi sebaiknya memakai HTTPS.

### Menjalankan dari kode sumber

```bash
cd mobile
npm install
npx expo start          # pindai QR dengan aplikasi Expo Go, atau tekan "a" untuk emulator
npx tsc --noEmit        # pemeriksaan tipe
```

### Membangun APK sendiri

```bash
cd mobile
npm install -g eas-cli
eas login
eas build -p android --profile preview
```

Profil `preview` di `mobile/eas.json` menghasilkan berkas `.apk`.

### Struktur kode mobile

- `src/screens`: lapisan tampilan (Login, Daftar, Detail, Pengaturan)
- `src/components`: komponen berulang (badge status, tampilan loading, kosong, dan galat)
- `src/services`: lapisan API (`api.ts`) dan penyimpanan lokal (`storage.ts`)
- `src/types.ts`: model data
- `src/context/AuthContext.tsx`: state management (React Context) untuk sesi login
- Token login disimpan di `expo-secure-store` (Keystore Android). Alamat server disimpan di AsyncStorage.

## 5. Akun uji (dibuat oleh seeder)

Data uji bersifat fiktif.

| Peran | Username | Password | Perangkat daerah |
|---|---|---|---|
| Admin Diskominfo | `admin` | `Admin#2026` | Diskominfo |
| Developer | `dev1` | `Dev#2026` | Diskominfo |
| Developer | `dev2` | `Dev#2026` | Diskominfo |
| Operator | `operator.dinas` | `Operator#2026` | Dinas Contoh A |
| Operator | `operator.kecamatan` | `Operator#2026` | Kecamatan Contoh B |

Akun tambahan: `operator.badan` (Badan Contoh C) dan `operator.kecamatan2` (Kecamatan Contoh D), keduanya dengan password `Operator#2026`.

Seeder juga membuat 5 perangkat daerah fiktif dan 15 permintaan yang tersebar di semua status dan prioritas, lengkap dengan riwayat statusnya.

## 6. Endpoint API

Semua respons berformat JSON: `{ "success", "message", "data", "meta" }`. Respons galat memakai `"success": false`, pesan yang jelas, dan kode HTTP yang sesuai (401, 403, 404, 422 dengan rincian `errors` per field, dan 500 tanpa stack trace).

| Metode | Path | Auth | Fungsi |
|---|---|---|---|
| POST | `/api/login` | tidak | Menerima `username` (atau `email`) dan `password`, mengembalikan token dan data pengguna |
| POST | `/api/logout` | Bearer | Mencabut token yang sedang dipakai |
| GET | `/api/me` | Bearer | Data pengguna yang sedang login |
| GET | `/api/permintaan` | Bearer | Daftar permintaan sesuai hak akses. Parameter opsional: `status`, `page`, `per_page` |
| GET | `/api/permintaan/{id}` | Bearer | Detail permintaan beserta riwayat status. 403 bila bukan hak pengguna |
| POST | `/api/permintaan` | Bearer | Tambahan: operator mengajukan permintaan |
| PATCH | `/api/permintaan/{id}/status` | Bearer | Tambahan: mengubah status (aturan sama dengan web) |
| POST | `/api/permintaan/{id}/catatan` | Bearer | Tambahan: catatan progres oleh developer |

Contoh pemakaian:

```bash
# login, simpan token
curl -X POST http://localhost:8000/api/login \
  -H "Accept: application/json" -H "Content-Type: application/json" \
  -d '{"username":"operator.dinas","password":"Operator#2026"}'

# daftar permintaan (ganti TOKEN)
curl "http://localhost:8000/api/permintaan?status=diajukan&page=1&per_page=5" \
  -H "Accept: application/json" -H "Authorization: Bearer TOKEN"

# detail permintaan
curl http://localhost:8000/api/permintaan/1 \
  -H "Accept: application/json" -H "Authorization: Bearer TOKEN"

# logout
curl -X POST http://localhost:8000/api/logout \
  -H "Accept: application/json" -H "Authorization: Bearer TOKEN"
```

Selalu kirim header `Accept: application/json`. Token berlaku 7 hari. Login web dibatasi 5 percobaan per menit dan login API 10 percobaan per menit.

Koleksi Postman ada di `docs/postman_collection.json`.

## 7. Status fitur

**Sudah selesai**

- Login dan logout berbasis sesi untuk web, password di-hash (bcrypt)
- Tiga peran dengan hak akses yang ditegakkan di backend (web dan API)
- CRUD permintaan dengan nomor otomatis (REQ-tahun-nomor) dan validasi server-side
- Enam status dengan aturan perpindahan di server, pesan galat jelas, dan riwayat otomatis
- Lampiran PDF, JPG, PNG maksimal 2 MB, disimpan di storage privat
- Dashboard (jumlah per status, dan untuk admin per perangkat daerah dan per prioritas)
- Daftar permintaan dengan DataTables (cari, urut, paginasi) dan filter status lewat AJAX
- Formulir dengan validasi client-side dan server-side, pesan galat per field
- Halaman detail dengan riwayat dan tombol aksi sesuai peran (dikirim lewat Fetch API)
- Data master pengguna dan perangkat daerah (admin)
- Tampilan responsif (diuji sampai lebar 360 px)
- REST API: lima endpoint wajib dan tiga endpoint tambahan, token Sanctum
- Mobile: login, daftar permintaan (loading, data kosong, galat jaringan, tarik-untuk-muat-ulang, paginasi, filter status), detail dengan riwayat, logout, pengaturan alamat server
- ERD, migration, seeder, koleksi Postman, dan 47 test otomatis

**Belum selesai atau keterbatasan**

- Aplikasi mobile baru membaca data. Mengajukan permintaan dan mengubah status dari mobile belum ada (endpoint API-nya sudah tersedia). Alasan: waktu pengerjaan fokus pada alur utama dari web sampai mobile.
- Unduh lampiran dari aplikasi mobile belum ada.
- Tabel web memuat seluruh data milik pengguna lalu disaring di browser (DataTables sisi klien). Untuk data yang sangat besar perlu paginasi sisi server.
- APK memakai koneksi HTTP untuk pengujian di jaringan lokal. Untuk produksi perlu HTTPS.
- `docker-compose.yml` (opsional) tidak dibuat.
- Belum ada tes otomatis untuk aplikasi mobile.
- Deployment ke server publik tidak dilakukan.

## 8. Library dan template pihak ketiga

Backend:

- Laravel 13 dan Laravel Sanctum
- PHPUnit (pengujian)

Frontend web (disimpan lokal di `backend/public/vendor`):

- Bootstrap 5.3.3
- Bootstrap Icons 1.11.3
- jQuery 3.7.1
- DataTables 2.1.8 dengan integrasi Bootstrap 5

Mobile:

- Expo SDK 58 dan React Native 0.88, React 19
- React Navigation (native-stack)
- expo-secure-store
- @react-native-async-storage/async-storage
- expo-build-properties
- react-native-screens dan react-native-safe-area-context

Tidak memakai template admin atau starter kit.

## 9. Tangkapan layar

Berkas ada di `docs/screenshots/` (web: login, dashboard, daftar, formulir, detail, master data; mobile: login, daftar, detail).

## 10. Dokumen lain

- ERD: `docs/erd.png` dan `docs/erd.pdf`
- Koleksi Postman: `docs/postman_collection.json`
- Pernyataan penggunaan AI: `docs/pernyataan-ai.md`

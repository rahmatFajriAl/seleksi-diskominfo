# Pernyataan Penggunaan AI

Nama peserta: Rahmat AlFajri
Alat AI yang dipakai: Claude.Ai

| Bagian / berkas | Bentuk bantuan AI | Cara saya memverifikasi |
| --- | --- | --- |
| Migration, model, seeder (`backend/database`, `backend/app/Models`) | AI membantu merancang skema dan menulis kode | Menjalankan `php artisan migrate:fresh --seed`, memeriksa tabel dan data contoh di database, memeriksa ERD terhadap skema |
| `PermintaanWorkflow`, `PermintaanPolicy`, scope `untuk()`, middleware `PastikanPeran` | AI membantu menulis aturan perpindahan status dan hak akses | Membaca kode baris per baris, menjalankan `php artisan test`, mencoba login tiap peran dan membuka data yang bukan haknya |
| REST API dan format respons (`app/Http/Controllers/Api`, `app/Support`, `bootstrap/app.php`) | AI membantu menulis | Menjalankan test otomatis (401, 403, 404, 422) dan memanggil endpoint dari aplikasi mobile |
| Tampilan web (`backend/resources/views`, `backend/public/js`, `backend/public/css`) | AI membantu menulis Blade, Bootstrap, DataTables, dan Fetch API | Membuka halaman di browser pada server lokal dan mencoba alur tiap peran |
| Pengujian otomatis (`backend/tests`) | AI membantu menulis test | Menjalankan `php artisan test` sampai seluruh 47 test lulus |
| Aplikasi mobile (`mobile/`) | AI membantu menulis kode React Native (Expo) | Menjalankan di ponsel Android lewat Expo Go, mencoba login, daftar, filter, detail, dan riwayat status |
| Build APK, pengaturan jaringan, dan alamat server | AI memberi panduan perintah dan langkah pemecahan masalah | Mengerjakan sendiri `eas build`, membuka firewall, mengatur alamat server di aplikasi, dan mencoba dari ponsel |
| ERD, README, koleksi Postman, catatan belajar | AI membantu menyusun | Mencocokkan isinya dengan skema dan endpoint yang berjalan |

Saya menyatakan memahami seluruh kode yang saya serahkan dan
sanggup menjelaskan serta mengubahnya tanpa bantuan AI.

Tanggal: 10 Desember 2026 Tanda tangan / nama: Rahmat AlFajri

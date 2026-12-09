# Pernyataan Penggunaan AI

Nama peserta: ISI NAMA ANDA
Alat AI yang dipakai: ISI SESUAI KENYATAAN (mis. Claude)

| Bagian / berkas | Bentuk bantuan AI | Cara saya memverifikasi |
| --- | --- | --- |
| Migration, model, seeder (`backend/database`, `app/Models`) | AI membantu menulis dan merancang skema | Menjalankan `migrate:fresh --seed`, memeriksa tabel dan data di database |
| `PermintaanWorkflow`, Policy, middleware peran | AI membantu menulis aturan perpindahan status dan hak akses | Membaca baris per baris, menjalankan `php artisan test`, mencoba tiap peran |
| REST API dan format respons (`Api/`, `Support/`, `bootstrap/app.php`) | AI membantu menulis | Menguji dengan Postman dan test otomatis (401/403/404/422) |
| Tampilan web (`resources/views`, `public/js`) | AI membantu menulis Blade, Bootstrap, DataTables, Fetch API | Membuka di browser pada 360 px dan desktop, mencoba tiap peran |
| Aplikasi mobile (`mobile/`) | AI membantu menulis | Menjalankan di emulator/HP, mencoba login, daftar, detail, logout |
| ERD, README, koleksi Postman | AI membantu menyusun | Mencocokkan dengan skema dan endpoint yang berjalan |

Saya menyatakan memahami seluruh kode yang saya serahkan dan
sanggup menjelaskan serta mengubahnya tanpa bantuan AI.

Tanggal: ........ Tanda tangan / nama: ........

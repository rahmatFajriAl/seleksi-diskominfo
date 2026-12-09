// Alamat server API bawaan (tanpa "/api" di belakangnya).
//   - Emulator Android  : http://10.0.2.2:8000  (10.0.2.2 = komputer yang menjalankan emulator)
//   - HP fisik, 1 Wi-Fi : http://<IP-LAN-komputer>:8000, mis. http://192.168.1.10:8000
// Alamat ini bisa diganti kapan saja lewat layar "Pengaturan Server" tanpa build ulang.
export const DEFAULT_API_URL = 'http://10.0.2.2:8000';

// Batas waktu tunggu setiap permintaan ke server (milidetik)
export const REQUEST_TIMEOUT_MS = 15000;

// Jumlah data per halaman pada daftar permintaan
export const PER_PAGE = 10;

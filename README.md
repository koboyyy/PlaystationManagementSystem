# PlaystationManagementSystem

Aplikasi web berbasis **Laravel** untuk mengelola operasional bisnis rental PlayStation secara efisien, mulai dari manajemen unit konsol, transaksi penyewaan (billing), hingga laporan pendapatan.

## 🚀 Fitur Utama

- **Dashboard Ringkasan**: Pantauan real-time status unit (tersedia/sedang disewa), total transaksi harian, dan ringkasan pendapatan.
- **Manajemen Unit & Konsol**: Kelola data konsol (PS3, PS4, PS5), nomor meja/TV, serta tarif sewa per jam atau paket.
- **Transaksi & Billing Otomatis**:
  - Sistem sewa berbasis paket waktu (Prabayar) dan sistem *open billing* (Pascabayar).
  - Penghitungan durasi dan total biaya secara otomatis.
  - Tambahan item makanan/minuman (F&B) atau aksesori (stik tambahan) ke dalam tagihan.
- **Manajemen Pelanggan**: Pencatatan data member atau pelanggan reguler.
- **Laporan Keuangan**: Rekapitulasi transaksi harian, bulanan, dan ekspor laporan (PDF/Excel).
- **Manajemen Pengguna & Hak Akses**: Pembagian peran antara **Admin** (akses penuh) dan **Kasir/Operator** (akses transaksi).

## 🛠️ Teknologi yang Digunakan

- **Framework**: Laravel 11.x
- **Bahasa Pemrograman**: PHP 8.2+
- **Database**: MySQL / MariaDB
- **Frontend**: Blade Templates, Tailwind CSS / Bootstrap, Alpine.js / jQuery
- **Package Pendukung**: Laravel Breeze / Sanctum (Autentikasi)

## 📋 Prasyarat Sistem

Pastikan perangkat Anda sudah terpasang:
- PHP >= 8.2
- Composer
- Node.js & NPM
- MySQL / MariaDB
- Web Server (Apache/Nginx) atau Laragon/XAMPP

## ⚙️ Panduan Instalasi

1. **Clone repositori ini**
   ```bash
   git clone https://github.com
   cd PlaystationManagementSystem
   ```

2. **Install dependensi PHP dan JavaScript**
   ```bash
   composer install
   npm install
   ```

3. **Konfigurasi file environment**
   Salin file `.env.example` menjadi `.env`:
   ```bash
   cp .env.example .env
   ```
   Sesuaikan pengaturan database di dalam file `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=playstation_management
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Generate Application Key**
   ```bash
   php artisan key:generate
   ```

5. **Jalankan Migrasi & Seeder Database**
   ```bash
   php artisan migrate --seed
   ```

6. **Compile aset frontend**
   ```bash
   npm run build
   ```

7. **Jalankan server lokal**
   ```bash
   php artisan serve
   ```
   Buka browser dan akses `http://127.0.0.1:8000`.

## 🔐 Akun Default (Seeder)

Jika Anda menjalankan perintah `--seed`, Anda dapat masuk menggunakan kredensial berikut:

| Role | Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@psrental.test` | `password` |
| **Kasir** | `kasir@psrental.test` | `password` |

*(Harap segera ubah password setelah login pertama kali di lingkungan produksi).*

## 🤝 Kontribusi

Kontribusi selalu terbuka! Jika Anda ingin menambahkan fitur atau memperbaiki bug:
1. *Fork* repositori ini.
2. Buat *branch* fitur baru (`git checkout -b fitur-baru`).
3. *Commit* perubahan Anda (`git commit -m 'Menambahkan fitur baru'`).
4. *Push* ke *branch* tersebut (`git push origin fitur-baru`).
5. Buat *Pull Request*.

## 📄 Lisensi

Proyek ini dilisensikan di bawah [MIT License](LICENSE).

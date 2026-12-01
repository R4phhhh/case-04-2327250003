# GRANDSTAY: Case 04 Pemesanan Kamar Hotel

> Asesmen Kompetensi Pengembang Web (Web Developer) | LSP UMDP | Batch 8
> Asesor: Ahmad Farisi, M.Kom.

## Identitas Asesi

| | |
|---|---|
| Nama | Raphael Lee |
| NPM | 2327250003 |
| Case | 04: Pemesanan Kamar Hotel |

## Deskripsi Aplikasi

GRANDSTAY merupakan aplikasi reservasi hotel berbasis web yang dibangun untuk memudahkan pelanggan dalam melakukan pemesanan kamar hotel secara online. Aplikasi ini bertujuan untuk mempermudah proses reservasi, pengelolaan pemesanan, konfirmasi pembayaran, serta penyampaian informasi kepada pelanggan.

Aplikasi GRANDSTAY memiliki dua aktor utama, yaitu:

Pelanggan: Dapat melakukan pendaftaran akun, melihat status pendaftaran, login, melihat informasi kamar, melakukan pemesanan, memantau status pemesanan, melakukan konfirmasi pembayaran, dan melihat pengumuman.

Admin: Bertugas mengelola data kamar, memverifikasi pendaftaran pelanggan, mengelola pemesanan, memverifikasi pembayaran, serta mengelola pengumuman.

## Fitur Utama

**Pelanggan**
- [ ] Pendaftaran akun dan melihat status pendaftaran
- [ ] Login
- [ ] Melihat informasi kamar dan melakukan pemesanan kamar hotel
- [ ] Melihat status pemesanan
- [ ] Konfirmasi pembayaran
- [ ] Melihat pengumuman

**Admin**
- [ ] Login
- [ ] Verifikasi pendaftaran akun (terima/tolak)
- [ ] Verifikasi transaksi pemesanan (terima/tolak)
- [ ] Verifikasi pembayaran (terima/tolak)
- [ ] Kelola pengumuman (tambah, ubah, hapus)

## Spesifikasi Teknis

| Komponen | Versi / Keterangan |
|---|---|
| PHP | 8.6.0 |
| Laravel | 13.44.1 |
| Database | MySQL 8.4.3, minimal 3 tabel |
| Framework CSS | Custom CSS, Alpine.js, Tailwind |
| Library tambahan | Vite, Laravel Echo, Pusher JS, Laravel Vite Plugin |

## Struktur Database

Daftar Tabel Database GRANDSTAY
1. users
2. room_types
3. rooms
4. bookings
5. booking_details
6. payments
7. announcements

Relasi Antar Tabel:
- users → bookings (1:N)
- users → announcements (1:N)
- room_types → rooms (1:N)
- bookings → booking_details (1:N)
- rooms → booking_details (1:N)
- bookings → payments (1:N)

## Instalasi

```bash
git clone https://github.com/R4phhhh/case-04-2327250003
cd case-04-2327250003
composer install
cp .env.example .env
php artisan key:generate
# atur koneksi database di .env
php artisan migrate --seed
php artisan serve
```

## Akun Demo

| Role | Email | Password |
|---|---|---|
| Admin | admin@gmail.com | admin12345 |
| Pelanggan | pengguna@gmail.com | pengguna123 |

## Dependensi

laravel/framework   : Framework utama aplikasi.
laravel/tinker      : Menjalankan perintah Laravel melalui terminal.
vite	            : Mengelola aset frontend.
laravel-vite-plugin : Menghubungkan Vite dengan Laravel.
alpinejs	        : Menambahkan interaksi pada halaman web.
laravel/echo        : Menghubungkan Laravel dengan layanan broadcasting untuk notifikasi realtime.
pusher-js           : Menghubungkan frontend dengan Pusher Channels melalui WebSocket.
pusher              : Mengirimkan event broadcasting dari backend Laravel ke Pusher.
tailwindcss         : Mengatur tampilan dan desain antarmuka website.

## Penggunaan AI

| Tools AI | Dipakai untuk | Link percakapan |
|---|---|---|
| ChatGPT | Pembuatan dasar website | https://chatgpt.com/share/6b0bf503-e330-83ec-937e-cf5c92282571 |
| ChatGPT | Penyesuaian dengan tema | https://chatgpt.com/share/6b0e7b6c-2dd0-83ec-8598-ea7f183e01e3 |

## Screenshot

![Admin - Halaman Login](screenshots/adminlogin.jpeg)
![Admin - Halaman Dashboard](screenshots/admindashboard.jpeg)
![Admin - Halaman Pendaftaran](screenshots/adminpendaftaran.jpeg)
![Admin - Halaman Data Kamar](screenshots/admindatakamar.jpeg)
![Admin - Halaman Tipe Kamar](screenshots/admintipekamar.jpeg)
![Admin - Halaman Edit Tipe Kamar](screenshots/adminedittipekamar.jpeg)
![Admin - Halaman Pemesanan](screenshots/adminpemesanan.jpeg)
![Admin - Halaman Pembayaran](screenshots/adminpembayaran.jpeg)
![Admin - Halaman Pengumuman](screenshots/adminpengumuman.jpeg)
![Admin - Halaman Tambah Pengumuman](screenshots/admintambahpengumuman.jpeg)
![Admin - Halaman Edit Pengumuman](screenshots/admineditpengumuman.jpeg)
![Pengguna - Halaman Login](screenshots/penggunalogin.jpeg)
![Pengguna - Halaman Registrasi](screenshots/penggunaregistrasi.jpeg)
![Pengguna - Halaman Dashboard](screenshots/penggunadashboard.jpeg)
![Pengguna - Halaman Kamar](screenshots/penggunakamar.jpeg)
![Pengguna - Halaman Detail Kamar](screenshots/penggunadetailkamar.jpeg)
![Pengguna - Halaman Form Pemesanan Kamar](screenshots/penggunaformpemesanankamar.jpeg)
![Pengguna - Halaman Pemesanan](screenshots/penggunapemesanan.jpeg)
![Pengguna - Halaman Detail Pemesanan](screenshots/penggunadetailpemesanan.jpeg)
![Pengguna - Halaman Detail Pembayaran](screenshots/penggunadetailpembayaran.jpeg)
![Pengguna - Halaman Pengumuman](screenshots/penggunapengumuman.jpeg)

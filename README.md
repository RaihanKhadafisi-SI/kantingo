# Kantin Go

Aplikasi web pemesanan makanan kantin. Pembeli dapat memilih menu dari berbagai kantin, memasukkannya ke keranjang, lalu memesan. Penjual mengelola menu dan memproses pesanan yang masuk, sedangkan admin mengelola seluruh data dan memantau semua pesanan.

Dibuat sebagai tugas mata kuliah **Startup Digital**.

## Pembuat

- Nama: Raihan Khadafi
- NIM: 2330407022
- Program Studi: Sistem Informasi, Fakultas Ekonomi dan Bisnis Islam
- Kampus: UIN Mahmud Yunus Batusangkar

## Fitur

Aplikasi memiliki tiga peran (role) dengan hak akses berbeda.

### Admin
- Dashboard statistik: total pesanan, total pendapatan, jumlah kantin, jumlah menu, pesanan terbaru, dan menu terlaris
- Mengelola data kategori (tambah, ubah, hapus)
- Mengelola data kantin, termasuk unggah foto
- Mengelola data menu
- Melihat semua pesanan, dengan filter status, filter kantin, dan pencarian kode pesanan atau nama pembeli, serta halaman detail pesanan

### Penjual
- Dashboard statistik kantin sendiri: pesanan baru, sedang diproses, selesai, dan total pendapatan
- Mengelola menu kantin
- Menerima pesanan masuk dan mengubah statusnya (menunggu, diproses, siap, selesai) atau membatalkannya

### Pembeli
- Dashboard ringkasan pesanan dan total belanja
- Melihat katalog menu
- Keranjang belanja (tambah, ubah jumlah, hapus, kosongkan)
- Membuat pesanan beserta catatan, melihat riwayat dan detail pesanan, serta membatalkan pesanan

## Teknologi

- Laravel 13 (PHP 8.4) dengan Laravel Breeze untuk autentikasi
- MySQL
- AdminLTE 3 (Bootstrap 4) dan Font Awesome untuk tampilan
- Blade sebagai template

## Struktur Database

| Tabel | Keterangan |
|---|---|
| users | Data pengguna dan role (admin, penjual, pembeli) |
| kategori | Kategori menu |
| kantin | Data kantin, dimiliki oleh satu penjual |
| menu | Daftar menu per kantin beserta harga, stok, dan foto |
| pesanan | Data pesanan: kode, pembeli, kantin, total, status, catatan |
| detail_pesanan | Rincian item dalam setiap pesanan |

Status pesanan: `menunggu`, `diproses`, `siap`, `selesai`, `dibatalkan`.

## Cara Menjalankan

Prasyarat: PHP 8.2 atau lebih baru, Composer, Node.js, dan MySQL (misalnya melalui Laragon).

```bash
git clone https://github.com/RaihanKhadafisi-SI/kantingo.git
cd kantingo

composer install
cp .env.example .env
php artisan key:generate
```

Buat database kosong bernama `kantingo`, lalu sesuaikan pengaturan database di file `.env`:

```
DB_DATABASE=kantingo
DB_USERNAME=root
DB_PASSWORD=
```

Lanjutkan dengan perintah berikut:

```bash
php artisan migrate
php artisan storage:link
npm install
npm run build
php artisan serve
```

Buka `http://127.0.0.1:8000` di browser.

## Membuat Akun

1. Daftar akun baru lewat halaman Register (akun baru berperan sebagai pembeli).
2. Untuk mengubah peran menjadi admin atau penjual, gunakan `php artisan tinker`:

```php
\App\Models\User::where('email', 'email@contoh.com')->update(['role' => 'admin']);
```

3. Admin membuat kantin dan menghubungkannya dengan akun penjual lewat menu Data Kantin.

## Alur Penggunaan

1. Admin membuat kategori dan kantin, lalu penjual menambahkan menu.
2. Pembeli memilih menu di katalog, memasukkannya ke keranjang, lalu membuat pesanan.
3. Penjual memproses pesanan masuk sampai berstatus selesai.
4. Admin memantau seluruh pesanan dan statistik dari dashboard.

Dibuat untuk memenuhi tugas mata kuliah Startup Digital.
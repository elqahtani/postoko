# Aplikasi Kasir / Point of Sale (POS) Toko

Aplikasi kasir berbasis web sederhana untuk toko, dibangun dengan **PHP (PDO)** dan **MySQL**.
Fitur: login multi-user, manajemen produk & kategori, transaksi penjualan (kasir) dengan
pengurangan stok otomatis, cetak nota, riwayat transaksi, dan laporan penjualan.

## Fitur Utama
- 🔐 Login & otentikasi (password ter-hash bcrypt)
- 📦 CRUD Produk dan Kategori
- 🛒 Kasir / POS dengan keranjang dan validasi stok
- 🧾 Cetak nota transaksi
- 📊 Laporan penjualan (omzet, produk terlaris, penjualan harian)
- ⚠️ Peringatan stok menipis di dashboard

## Teknologi
| Komponen   | Teknologi                       |
|------------|---------------------------------|
| Bahasa     | PHP 7.4+ (PDO)                  |
| Database   | MySQL / MariaDB                 |
| Antarmuka  | HTML, Bootstrap 5, Bootstrap Icons |
| Server     | Apache (XAMPP / MAMP / Laragon) |

## Cara Menjalankan (XAMPP)

1. **Install & jalankan XAMPP** (Apache + MySQL). Download: <https://www.apachefriends.org>.
2. **Salin folder proyek** ini ke dalam folder `htdocs`, contoh:
   `C:\xampp\htdocs\tugas\` (Windows) atau `/Applications/XAMPP/htdocs/tugas/` (Mac).
3. **Buat database**: buka <http://localhost/phpmyadmin> → menu **Import** → pilih file
   `database.sql` → klik **Go**. (Atau via terminal: `mysql -u root < database.sql`.)
4. **Buat akun admin**: buka <http://localhost/tugas/setup.php> di browser satu kali.
5. **Login**: buka <http://localhost/tugas/> lalu masuk dengan:
   - Username: `admin`
   - Password: `admin123`
6. (Opsional, demi keamanan) hapus file `setup.php` setelah login berhasil.

> **Pengguna MAMP**: ubah `config/db.php` → `$DB_PORT = 8889;` dan `$DB_PASS = 'root';`

## Cara Menjalankan (Docker — tanpa install XAMPP)

Jika sudah punya Docker:
```bash
cd tugas
docker compose up -d          # jalankan PHP 8.2 + MySQL 8
# tunggu ~15 detik, lalu:
open http://localhost:8080/setup.php   # buat akun admin (sekali)
open http://localhost:8080/            # login: admin / admin123
```
Hentikan dengan `docker compose down`. Database otomatis di-import dari `database.sql`
saat pertama kali dijalankan, dan datanya tersimpan di volume `dbdata`.

## Struktur Folder
```
tugas/
├── config/db.php             # Koneksi database (PDO)
├── includes/                 # Header, sidebar, footer, fungsi helper
│   ├── functions.php
│   ├── header.php
│   ├── sidebar.php
│   └── footer.php
├── assets/css/style.css      # Gaya tampilan
├── database.sql              # Struktur + data contoh
├── setup.php                 # Pembuat akun admin (sekali jalan)
├── index.php                 # Halaman login
├── dashboard.php             # Ringkasan
├── produk.php / kategori.php # CRUD master data
├── kasir.php                 # Transaksi penjualan (POS)
├── transaksi.php             # Riwayat transaksi
├── transaksi_detail.php      # Nota / struk
├── laporan.php               # Laporan penjualan
└── LAPORAN.md                # Laporan proyek akhir
```

## Cara Upload ke GitHub
```bash
cd tugas
git init
git add .
git commit -m "Aplikasi Kasir POS Toko (PHP + MySQL)"
git branch -M main
git remote add origin https://github.com/USERNAME/pos-toko.git
git push -u origin main
```
Lalu salin link repository tersebut ke dalam laporan (komponen ke-7).

## Akun Default
| Username | Password   | Role  |
|----------|------------|-------|
| admin    | admin123   | admin |

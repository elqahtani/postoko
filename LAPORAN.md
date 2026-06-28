# LAPORAN PROYEK AKHIR
## Aplikasi Basis Data: Sistem Kasir / Point of Sale (POS) Toko

| | |
|---|---|
| **Nama** | _(isi nama Anda)_ |
| **NIM** | _(isi NIM Anda)_ |
| **Mata Kuliah** | Basis Data / Aplikasi Basis Data |
| **Pertemuan** | 16 (Ujian Akhir) |
| **Tanggal** | 28 Juni 2026 |

---

## 1. Latar Belakang Masalah

Banyak toko kelontong dan retail kecil masih melakukan pencatatan penjualan secara
manual menggunakan buku atau nota tulis tangan. Cara ini menimbulkan beberapa masalah:

1. **Rentan kesalahan hitung.** Penjumlahan total belanja dan penghitungan kembalian
   dilakukan manual sehingga sering keliru.
2. **Stok sulit dipantau.** Pemilik toko tidak mengetahui secara pasti sisa stok tiap
   barang sehingga sering kehabisan atau kelebihan stok.
3. **Rekap penjualan memakan waktu.** Untuk mengetahui omzet harian/bulanan, pemilik
   harus menjumlahkan ulang seluruh nota.
4. **Data mudah hilang atau rusak.** Nota kertas dapat hilang, sobek, atau sulit dicari
   kembali.

Untuk mengatasi masalah tersebut dibangunlah **Aplikasi Kasir (Point of Sale)** berbasis
web dengan basis data MySQL. Aplikasi ini bertujuan:

- Mempercepat dan menstandarkan proses transaksi penjualan,
- Menghitung total dan kembalian secara otomatis,
- Memperbarui stok produk secara otomatis setiap terjadi penjualan,
- Menyediakan riwayat transaksi dan laporan penjualan yang akurat,
- Menyimpan data secara terstruktur dalam basis data sehingga aman dan mudah dicari.

---

## 2. Rancangan Database

Basis data bernama **`pos_toko`** terdiri atas **5 tabel** yang saling berelasi.

### 2.1 Daftar Tabel dan Atribut

**Tabel `users`** — data pengguna yang dapat login (admin/kasir).

| Kolom    | Tipe Data        | Keterangan                         |
|----------|------------------|------------------------------------|
| id (PK)  | INT, AUTO_INCREMENT | Primary key                     |
| nama     | VARCHAR(100)     | Nama lengkap pengguna              |
| username | VARCHAR(50), UNIQUE | Nama untuk login                |
| password | VARCHAR(255)     | Password ter-hash (bcrypt)         |
| role     | ENUM('admin','kasir') | Hak akses                     |
| dibuat   | TIMESTAMP        | Waktu pembuatan akun               |

**Tabel `kategori`** — pengelompokan produk.

| Kolom         | Tipe Data        | Keterangan      |
|---------------|------------------|-----------------|
| id (PK)       | INT, AUTO_INCREMENT | Primary key  |
| nama_kategori | VARCHAR(80)      | Nama kategori   |

**Tabel `produk`** — data barang yang dijual.

| Kolom           | Tipe Data        | Keterangan                          |
|-----------------|------------------|-------------------------------------|
| id (PK)         | INT, AUTO_INCREMENT | Primary key                      |
| kode            | VARCHAR(30), UNIQUE | Kode/SKU produk                  |
| nama            | VARCHAR(120)     | Nama produk                         |
| id_kategori (FK)| INT              | Relasi ke `kategori(id)`            |
| harga           | INT              | Harga jual per unit                 |
| stok            | INT              | Jumlah stok tersedia                |

**Tabel `transaksi`** — header/nota tiap penjualan.

| Kolom         | Tipe Data        | Keterangan                       |
|---------------|------------------|----------------------------------|
| id (PK)       | INT, AUTO_INCREMENT | Primary key                   |
| no_transaksi  | VARCHAR(30), UNIQUE | Nomor nota (TRX-YYYYMMDD-XXXX)|
| tanggal       | DATETIME         | Waktu transaksi                  |
| id_user (FK)  | INT              | Relasi ke `users(id)` (kasir)    |
| total         | INT              | Total belanja                    |
| bayar         | INT              | Uang yang dibayarkan             |
| kembali       | INT              | Uang kembalian                   |

**Tabel `detail_transaksi`** — rincian item tiap transaksi.

| Kolom            | Tipe Data        | Keterangan                       |
|------------------|------------------|----------------------------------|
| id (PK)          | INT, AUTO_INCREMENT | Primary key                   |
| id_transaksi (FK)| INT              | Relasi ke `transaksi(id)`        |
| id_produk (FK)   | INT              | Relasi ke `produk(id)`           |
| nama_produk      | VARCHAR(120)     | Salinan nama saat transaksi      |
| harga            | INT              | Harga saat transaksi             |
| qty              | INT              | Jumlah unit dibeli               |
| subtotal         | INT              | harga × qty                      |

### 2.2 Relasi Antar Tabel (ERD)

```
   users (1) ───────< (N) transaksi (1) ───────< (N) detail_transaksi
                                                          │ (N)
                                                          ▼ (1)
   kategori (1) ──────────< (N) produk (1) ──────────────┘

Keterangan kardinalitas:
- 1 user dapat membuat banyak transaksi          (users 1 — N transaksi)
- 1 transaksi memiliki banyak detail             (transaksi 1 — N detail_transaksi)
- 1 produk dapat muncul di banyak detail          (produk 1 — N detail_transaksi)
- 1 kategori menaungi banyak produk              (kategori 1 — N produk)
```

> Relasi diterapkan dengan **FOREIGN KEY** beserta aturan `ON DELETE`/`ON UPDATE`
> agar integritas data terjaga (lihat `database.sql`).

---

## 3. Alur Sistem — Diagram Konteks (DFD Level 0)

```
                        ┌──────────────────────────────┐
                        │                              │
        data login,     │                              │   nota transaksi,
        data produk,    │                              │   laporan penjualan,
        data kategori,  │     SISTEM APLIKASI KASIR     │   info stok,
   ────────────────────▶│        (POS Toko)            │──────────────────────▶
        data transaksi  │                              │   data produk
        (KASIR/ADMIN)   │                              │   (KASIR/ADMIN)
                        │                              │
                        └──────────────┬───────────────┘
                                       │
                       data tersimpan / terbaca
                                       │
                                       ▼
                        ┌──────────────────────────────┐
                        │   Basis Data  "pos_toko"     │
                        │ (users, kategori, produk,    │
                        │  transaksi, detail_transaksi)│
                        └──────────────────────────────┘
```

**Penjelasan:**
Terdapat **satu entitas eksternal** utama, yaitu **Kasir/Admin** (pengguna). Pengguna
memberikan masukan berupa data login, data master (produk & kategori), dan data
transaksi penjualan. Sistem memproses masukan tersebut, menyimpannya ke basis data
`pos_toko`, lalu mengembalikan keluaran berupa nota transaksi, informasi stok, dan
laporan penjualan.

---

## 4. Rancangan Antarmuka (Mockup) — Halaman Kasir

Berikut rancangan tampilan **halaman Kasir** (halaman inti transaksi):

```
┌──────────┬──────────────────────────────────────────────────────────────┐
│ POS Toko │  Kasir                                   👤 Administrator [ADMIN]│
│──────────│──────────────────────────────────────────────────────────────│
│ Dashboard│  ┌─ Pilih Produk ───────────────┐  ┌─ Keranjang ────────────┐ │
│ ▣ Kasir  │  │ Kode  Nama       Harga  Stok │  │ Item        Qty Subtotal│ │
│ Produk   │  │ P001  Indomie    3.500   100 [+]│  │ Indomie      2   7.000 ✕│ │
│ Kategori │  │ P003  Aqua 600   4.000   120 [+]│  │ Aqua         1   4.000 ✕│ │
│ Riwayat  │  │ P004  Teh Sosro  5.000    80 [+]│  │────────────────────────│ │
│ Laporan  │  │ ...                          │  │ TOTAL          Rp 11.000│ │
│          │  │                              │  │ Bayar : [ 15000        ]│ │
│ Logout   │  │                              │  │ Kembali: Rp 4.000       │ │
│          │  │                              │  │ [  Bayar & Cetak Nota  ]│ │
│          │  └──────────────────────────────┘  └─────────────────────────┘ │
└──────────┴──────────────────────────────────────────────────────────────┘
```

**Penjelasan elemen:**
- **Sidebar** (kiri): menu navigasi utama aplikasi.
- **Panel "Pilih Produk"**: daftar produk dengan tombol `[+]` dan input qty untuk
  menambahkan barang ke keranjang.
- **Panel "Keranjang"**: item yang dipilih, total otomatis, input uang bayar, dan
  perhitungan kembalian otomatis, lalu tombol untuk menyimpan transaksi & mencetak nota.

---

## 5. Implementasi Antarmuka — Halaman Kasir

Halaman Kasir telah diimplementasikan pada file **`kasir.php`** menggunakan Bootstrap 5.
Berikut tangkapan layar (_screenshot_) hasil implementasinya saat dijalankan:

![Implementasi Halaman Kasir](docs/screenshot-kasir.png)

Implementasi nyata sudah mencakup seluruh elemen pada rancangan di bagian 4:
tabel produk dengan tombol tambah, keranjang dinamis berisi item yang dipilih, total
otomatis (Rp 23.500), input pembayaran, serta perhitungan kembalian secara _real-time_
menggunakan JavaScript.

Sebagai pelengkap, berikut tangkapan layar **nota/struk** yang otomatis dihasilkan setelah
transaksi disimpan, dan **dashboard** ringkasan:

![Nota Transaksi](docs/screenshot-nota.png)

![Dashboard](docs/screenshot-dashboard.png)

---

## 6. Implementasi Kode Pemrograman — Fungsi `proses_transaksi()`

Fungsi inti aplikasi adalah **`proses_transaksi()`** pada file `kasir.php`. Fungsi ini
menyimpan transaksi secara **atomik** menggunakan _database transaction_
(`beginTransaction` / `commit` / `rollBack`): bila salah satu langkah gagal (mis. stok
kurang), seluruh perubahan dibatalkan sehingga data tetap konsisten. Fungsi ini juga
mengunci baris produk dengan `FOR UPDATE` agar stok tidak salah saat diakses bersamaan.

```php
/**
 * Memproses satu transaksi penjualan secara atomik:
 *  - validasi & kunci stok,
 *  - simpan header + detail,
 *  - kurangi stok produk.
 * Mengembalikan id transaksi yang baru dibuat.
 */
function proses_transaksi(PDO $pdo, array $cart, int $bayar, ?int $idUser): int
{
    $pdo->beginTransaction();
    try {
        $total = 0;
        $items = [];

        // Ambil & kunci tiap produk, hitung subtotal
        $sel = $pdo->prepare("SELECT id, nama, harga, stok FROM produk WHERE id = ? FOR UPDATE");
        foreach ($cart as $idProduk => $qty) {
            $sel->execute([$idProduk]);
            $p = $sel->fetch();
            if (!$p)                throw new Exception('Produk tidak ditemukan.');
            if ($qty > $p['stok'])  throw new Exception('Stok "' . $p['nama'] . '" tidak mencukupi.');

            $subtotal = (int) $p['harga'] * $qty;
            $total   += $subtotal;
            $items[]  = ['id' => $p['id'], 'nama' => $p['nama'],
                         'harga' => (int) $p['harga'], 'qty' => $qty, 'subtotal' => $subtotal];
        }

        if ($bayar < $total) throw new Exception('Uang bayar kurang dari total belanja.');

        // Simpan header transaksi
        $noTransaksi = generate_no_transaksi($pdo);
        $insT = $pdo->prepare(
            "INSERT INTO transaksi (no_transaksi, tanggal, id_user, total, bayar, kembali)
             VALUES (?, NOW(), ?, ?, ?, ?)"
        );
        $insT->execute([$noTransaksi, $idUser, $total, $bayar, $bayar - $total]);
        $idTransaksi = (int) $pdo->lastInsertId();

        // Simpan detail + kurangi stok
        $insD = $pdo->prepare(
            "INSERT INTO detail_transaksi (id_transaksi, id_produk, nama_produk, harga, qty, subtotal)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $updS = $pdo->prepare("UPDATE produk SET stok = stok - ? WHERE id = ?");
        foreach ($items as $it) {
            $insD->execute([$idTransaksi, $it['id'], $it['nama'], $it['harga'], $it['qty'], $it['subtotal']]);
            $updS->execute([$it['qty'], $it['id']]);
        }

        $pdo->commit();           // simpan permanen
        return $idTransaksi;
    } catch (Exception $ex) {
        $pdo->rollBack();         // batalkan semua bila ada error
        throw $ex;
    }
}
```

**Poin penting kode di atas:**
- Menggunakan **prepared statement** (PDO) untuk mencegah **SQL Injection**.
- Membungkus seluruh operasi dalam satu **transaksi database** demi konsistensi data.
- Memvalidasi stok dan jumlah pembayaran sebelum menyimpan.
- Memperbarui stok produk secara otomatis.

---

## 7. Link Aplikasi (Repository)

Kode sumber lengkap aplikasi diunggah ke GitHub pada tautan berikut:

> **🔗 Link Repository:** `https://github.com/USERNAME/pos-toko`
> _(ganti dengan link repository GitHub Anda yang sebenarnya)_

Langkah singkat menjalankan: import `database.sql` ke MySQL → buka `setup.php` →
login dengan `admin` / `admin123`. Panduan lengkap ada pada file `README.md`.

---

_Dokumen ini dapat disalin ke Microsoft Word/Google Docs dan diekspor ke PDF sebelum
diunggah ke assignment pertemuan 16._

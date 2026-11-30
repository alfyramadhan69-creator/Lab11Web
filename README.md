# Lab10Web - Praktikum 10: PHP OOP dan Framework Modular

**Nama:** Alfy Ramadhan  
**NIM:** 312510298  
**Kelas:** I251C  
**Mata Kuliah:** Pemrograman Web  
**Praktikum:** 10 - PHP OOP dan Framework Modular

Aplikasi **Data Barang** berbasis PHP OOP dan MySQL dengan struktur modular: class library (`Form`, `Database`, `Helper`), template bersama (header, sidebar, footer), front controller `index.php` dengan routing whitelist, halaman 404, dan URL rewrite lewat `.htaccess`. Latihan OOP dan integrasi Form + Database ada di folder `latihan/`, sedangkan tugas integrasi CRUD ada di `module/barang/`.

## Tujuan Project

1. Memahami konsep dasar OOP pada PHP: class, object, property, method, constructor, dan visibility.
2. Membuat class dan object menggunakan operator `new` serta menerapkan method.
3. Membuat class library yang dapat dipakai ulang, yaitu `Form` dan `Database`.
4. Menggunakan `Form` untuk membuat field text, password, textarea, select, radio, dan checkbox.
5. Mengelola koneksi dan operasi database melalui class `Database` (prepared statement).
6. Menyusun aplikasi dengan direktori `class`, `module`, `template`, dan konfigurasi.
7. Menerapkan front controller, routing whitelist, halaman 404, dan URL rewrite (`.htaccess`).

## Kebutuhan Perangkat

- XAMPP (Apache + MySQL/MariaDB) atau Laragon
- PHP 8.1 atau lebih baru (dikembangkan dengan PHP 8.4), ekstensi `mysqli` dan `fileinfo` aktif
- Apache dengan `mod_rewrite` aktif dan `AllowOverride All`
- Browser (Chrome) dan phpMyAdmin
- Visual Studio Code
- Git

## Cara Menjalankan

1. Salin folder project ke `htdocs` (XAMPP), sehingga path-nya `C:\xampp\htdocs\lab10_php_oop`.
2. Jalankan **Apache** dan **MySQL** dari XAMPP Control Panel.
3. Buka phpMyAdmin (`http://localhost/phpmyadmin`), buka tab **SQL**, lalu jalankan isi file `database/latihan_oop.sql`. File ini membuat database `latihan_oop`, tabel `users`, tabel `data_barang`, dan data awal tiga barang.
4. Jika perlu, sesuaikan kredensial di `config.php` (bawaan: host `localhost`, user `root`, tanpa password, database `latihan_oop`).
5. Buka di browser: `http://localhost/lab10_php_oop/`.

> Nama folder harus `lab10_php_oop`. Bila berbeda, ubah `RewriteBase` di `.htaccess` dan konstanta `BASE_URL` di `index.php`.

## Struktur Direktori

```
lab10_php_oop/
├── .htaccess                 # URL rewrite ke index.php
├── config.php                # konfigurasi koneksi database
├── index.php                 # front controller + router whitelist
├── class/
│   ├── Database.php          # koneksi + operasi data (prepared statement)
│   ├── Form.php              # pembuat form dinamis
│   └── Helper.php            # escape, CSRF, validasi, upload, redirect
├── module/
│   ├── artikel/              # modul contoh dari modul praktikum
│   │   ├── index.php
│   │   ├── tambah.php
│   │   └── ubah.php
│   └── barang/               # modul CRUD (tugas integrasi)
│       ├── index.php         # Read
│       ├── tambah.php        # Create
│       ├── ubah.php          # Update
│       └── hapus.php         # Delete (hanya POST + CSRF)
├── template/
│   ├── header.php
│   ├── sidebar.php
│   └── footer.php
├── assets/
│   ├── css/style.css
│   └── img/                  # gambar barang yang diunggah
├── database/
│   └── latihan_oop.sql       # struktur dan data awal
├── latihan/                  # latihan 1-3 dan integrasi Form + Database
└── screenshots/              # bukti hasil praktikum
```

Tanggung jawab tiap bagian:

| Bagian | Tanggung jawab |
|---|---|
| `index.php` | Front controller: memuat class, membaca `PATH_INFO`, mencocokkan route whitelist, merakit header + konten + footer, mengirim 404 bila route tidak ada |
| `config.php` | Konfigurasi koneksi database (dipisahkan dari class `Database`) |
| `class/` | Class library yang dipakai ulang: `Form`, `Database`, `Helper` |
| `module/` | Halaman fitur yang dikelompokkan per modul |
| `template/` | Layout bersama: header, sidebar, footer |
| `.htaccess` | Meneruskan URL bersih ke `index.php` |
| `assets/` | File statis (CSS dan gambar) |

## Daftar Route

Semua route didaftarkan pada whitelist di `index.php`. URL yang tidak terdaftar, atau yang memiliki lebih dari dua segmen, menghasilkan **404**.

| Route | File | Keterangan |
|---|---|---|
| `/artikel/index` | `module/artikel/index.php` | Daftar artikel (contoh, route default) |
| `/artikel/tambah` | `module/artikel/tambah.php` | Form tambah artikel (contoh) |
| `/artikel/ubah` | `module/artikel/ubah.php` | Halaman ubah artikel (contoh) |
| `/barang/index` | `module/barang/index.php` | Menampilkan data barang |
| `/barang/tambah` | `module/barang/tambah.php` | Form dan proses tambah barang |
| `/barang/ubah?id=N` | `module/barang/ubah.php` | Form dan proses ubah barang; id tidak ada → 404 |
| `/barang/hapus` | `module/barang/hapus.php` | Hapus barang. **Hanya menerima POST** dengan token CSRF |

Contoh: `http://localhost/lab10_php_oop/barang/index`.

## Fitur Keamanan

- **Prepared statement** pada semua query yang memakai input pengguna.
- **Whitelist skema** di class `Database`: nama tabel dan kolom yang tidak terdaftar ditolak (identifier tidak bisa diparameterisasi).
- **Whitelist routing**: input URL tidak pernah dipakai langsung sebagai path file.
- **Token CSRF** pada form tambah, ubah, dan hapus; hapus hanya lewat POST (GET ditolak 405, token salah ditolak 403).
- **Validasi server-side** untuk nama, kategori, harga, stok, dan file gambar (ukuran, ekstensi, dan isi file via `finfo`).
- **Escaping output** dengan `htmlspecialchars` (`Helper::e()` dan `Form::e()`).
- Detail error koneksi/database hanya masuk `error_log`, pengguna hanya melihat pesan umum.

## Langkah Praktikum

1. **Latihan 1, class dan object** (`latihan/mobil.php`, `latihan/mahasiswa.php`): class `Mobil` dan `Mahasiswa` dengan constructor, visibility `private`, dan bukti object independen.
2. **Class Form** (`class/Form.php`, `latihan/form_input.php`, `latihan/terima.php`): field dinamis, `required`, nilai default, field tanggal, dan halaman penerima POST.
3. **Class Database** (`class/Database.php`, `latihan/tes_koneksi.php`, `latihan/uji_database.php`): koneksi, baca, tambah, dan hapus dengan prepared statement.
4. **Integrasi Form + Database** (`latihan/form_user.php`): validasi server, simpan, dan penanganan email duplikat.
5. **Kerangka modular dan routing** (`index.php`, `.htaccess`, `template/`, `module/artikel/`): route whitelist dan halaman 404.
6. **Tugas integrasi CRUD** (`module/barang/`, `class/Helper.php`): CRUD Data Barang dengan Form, Database, upload gambar, dan proteksi CSRF.

## Hasil Pengujian (Screenshot)

### Latihan 1 - Class dan Object

| Uji | Screenshot |
|---|---|
| Class `Mobil` (dua object independen) | ![](screenshots/01-class-mobil.png) |
| Class `Mahasiswa` (tiga object, ubah program studi) | ![](screenshots/02-class-mahasiswa.png) |

### Class Form

| Uji | Screenshot |
|---|---|
| Form tampil | ![](screenshots/03-form-tampil.png) |
| Form terisi (termasuk beberapa checkbox) | ![](screenshots/04-form-terisi.png) |
| Hasil penerimaan data POST | ![](screenshots/05-form-hasil.png) |

### Class Database

| Uji | Screenshot |
|---|---|
| Struktur tabel `users` di phpMyAdmin | ![](screenshots/06-db-latihan-oop.png) |
| Koneksi berhasil | ![](screenshots/07-database-koneksi.png) |
| Koneksi gagal (pesan umum) | ![](screenshots/08-database-koneksi-gagal.png) |
| Insert user | ![](screenshots/09-database-tambah.png) |
| Insert data dengan tanda kutip | ![](screenshots/10-database-kutip.png) |
| Insert email duplikat gagal | ![](screenshots/11-database-gagal.png) |
| Hapus user | ![](screenshots/12-database-hapus.png) |

### Integrasi Form dan Database

| Uji | Screenshot |
|---|---|
| Tampilan awal | ![](screenshots/13-form-database-tampil.png) |
| Validasi server-side | ![](screenshots/14-form-database-validasi.png) |
| Simpan data valid | ![](screenshots/15-form-database-simpan.png) |
| Email duplikat ditolak | ![](screenshots/16-form-database-duplikat.png) |

### Routing

| Uji | Screenshot |
|---|---|
| `/artikel/index` | ![](screenshots/17-routing-artikel-index.png) |
| `/artikel/tambah` | ![](screenshots/18-routing-artikel-tambah.png) |
| `/artikel/ubah` | ![](screenshots/19-routing-artikel-ubah.png) |
| 404, route tidak terdaftar (`/admin/rahasia`) | ![](screenshots/20-routing-404.png) |
| `.htaccess` dan status HTTP 404 (curl) | ![](screenshots/21-routing-404-status.png) |

### CRUD Data Barang

| Uji | Screenshot |
|---|---|
| Tabel `data_barang` di phpMyAdmin | ![](screenshots/22-crud-db-barang.png) |
| Daftar barang | ![](screenshots/23-crud-daftar.png) |
| Form tambah | ![](screenshots/24-crud-tambah-form.png) |
| Validasi form tambah | ![](screenshots/25-crud-tambah-validasi.png) |
| Form tambah terisi | ![](screenshots/26-crud-tambah-isi.png) |
| Hasil tambah | ![](screenshots/27-crud-tambah-hasil.png) |
| Form ubah | ![](screenshots/28-crud-ubah-form.png) |
| Mengubah stok | ![](screenshots/29-crud-ubah-hasil.png) |
| Daftar setelah barang uji dihapus | ![](screenshots/30-crud-hapus-hasil.png) |

### Pengujian Keamanan Hapus

| Uji | Hasil yang diharapkan | Screenshot |
|---|---|---|
| Membuka `/barang/hapus` lewat URL (GET) | 405, data tidak terhapus | ![](screenshots/31-crud-hapus-get-ditolak.png) |
| POST tanpa token CSRF via `curl` | 403, data tidak terhapus | ![](screenshots/32-crud-hapus-csrf-ditolak.png) |

## Pengujian Manual

```
curl.exe -i http://localhost/lab10_php_oop/admin/rahasia
curl.exe -i -X POST -d "id=1" http://localhost/lab10_php_oop/barang/hapus
```

Perintah pertama harus menghasilkan `404 Not Found`, perintah kedua `403 Forbidden`.

## Pemecahan Masalah Umum

| Gejala | Pemeriksaan |
|---|---|
| Semua route selain `/` menghasilkan 404 bawaan Apache | Aktifkan `mod_rewrite`, set `AllowOverride All`, cek `RewriteBase /lab10_php_oop/` |
| `Class not found` / `Cannot redeclare class` | Periksa `require_once` dan path `__DIR__` |
| Koneksi database gagal | Periksa `config.php` dan service MySQL; detail ada di error log PHP |
| Gambar tidak tampil | Pastikan file ada di `assets/img/` dan sesuai kolom `gambar` |
| CSS tidak tampil | Periksa `BASE_URL` di `index.php` (`/lab10_php_oop/`) |
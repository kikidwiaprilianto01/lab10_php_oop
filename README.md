# Lab10Web - PHP OOP dan Framework Modular

Praktikum 10 Pemrograman Web: class & object, class library (Form dan Database), serta kerangka aplikasi modular dengan front controller, routing whitelist, template, dan URL rewrite.

- **Nama / NIM / Kelas:** _(isi sendiri)_

## Deskripsi Project

Aplikasi manajemen artikel (CRUD) yang disusun secara modular:

- `index.php` menjadi gerbang tunggal (front controller) dan router.
- Form dibangun dengan **class `Form`**, akses database dengan **class `Database`** (MySQLi + prepared statement).
- Halaman dikelompokkan per modul di `module/`, tampilan bersama di `template/`.
- Ada halaman demo bawaan modul: class `Mobil`, class `Form`, integrasi Form + Database, dan tes koneksi.

## Kebutuhan Perangkat

- PHP 8.x (diuji di PHP 8.3) dengan ekstensi `mysqli` dan `mbstring` (aktif secara bawaan di XAMPP/Laragon)
- Apache dengan `mod_rewrite` aktif dan `AllowOverride All`
- MySQL / MariaDB
- Browser dan Visual Studio Code

## Instalasi

1. Salin folder `lab10_php_oop` ke docroot web server (`htdocs` pada XAMPP, `www` pada Laragon).
2. Jalankan Apache dan MySQL.
3. Buat database dan tabel: impor `database.sql` lewat phpMyAdmin (tab **Import**) atau terminal:
   ```bash
   mysql -u root -p < database.sql
   ```
4. Sesuaikan `config.php` (lihat bagian berikut).
5. Buka `http://localhost/lab10_php_oop/`.

## Konfigurasi Database

Semua pengaturan ada di `config.php`:

| Kunci      | Nilai bawaan      | Keterangan                                      |
|------------|-------------------|-------------------------------------------------|
| `host`     | `localhost`       | Alamat server database                          |
| `username` | `root`            | User database                                   |
| `password` | _(kosong)_        | Password database                               |
| `db_name`  | `latihan_oop`     | Nama database (dibuat oleh `database.sql`)      |
| `base_url` | `/lab10_php_oop`  | Path folder project di web server (untuk link)  |

> Jika nama folder project diganti (atau project dipasang di root virtual host), ubah **`base_url`** di `config.php` **dan** **`RewriteBase`** di `.htaccess` agar keduanya sama. Untuk root domain, isi `base_url` dengan `""` dan `RewriteBase /`.
> Jangan mengunggah kredensial database produksi ke repository publik.

## Struktur Folder

```
lab10_php_oop/
├── .htaccess              # URL rewrite -> index.php
├── config.php             # konfigurasi database & base_url
├── database.sql           # skema + data awal
├── index.php              # front controller + router (whitelist)
├── class/
│   ├── Form.php           # class Form (text, textarea, select, radio, checkbox, password)
│   └── Database.php       # class Database (MySQLi, prepared statement)
├── module/
│   └── artikel/
│       ├── index.php      # daftar artikel
│       ├── tambah.php     # tambah artikel
│       ├── ubah.php       # ubah artikel
│       └── hapus.php      # hapus artikel (POST)
├── template/
│   ├── header.php
│   ├── sidebar.php
│   └── footer.php
├── assets/
│   └── style.css
├── mobil.php              # demo class Mobil (Modul 2.2)
├── form_input.php         # demo class Form (Modul 4.2)
├── form_user.php          # integrasi Form + Database (Modul 6)
└── test_koneksi.php       # tes koneksi database (Modul 5.3)
```

## Daftar Route

Router memakai `PATH_INFO` dan hanya memuat route yang terdaftar di whitelist `$routes` pada `index.php`. Route lain menghasilkan **404**.

| URL                                  | File yang dimuat               | Fungsi                              |
|--------------------------------------|--------------------------------|-------------------------------------|
| `/lab10_php_oop/`                    | `module/artikel/index.php`     | Route bawaan (sama dengan artikel/index) |
| `/lab10_php_oop/artikel/index`       | `module/artikel/index.php`     | Daftar artikel                      |
| `/lab10_php_oop/artikel/tambah`      | `module/artikel/tambah.php`    | Form tambah artikel                 |
| `/lab10_php_oop/artikel/ubah?id=1`   | `module/artikel/ubah.php`      | Form ubah artikel                   |
| `/lab10_php_oop/artikel/hapus`       | `module/artikel/hapus.php`     | Hapus artikel (hanya POST, GET -> 405) |
| `/lab10_php_oop/<lainnya>`           | -                              | Halaman 404                         |

Halaman demo (file nyata, tidak lewat router): `mobil.php`, `form_input.php`, `form_user.php`, `test_koneksi.php`.

## Alur Kerja

```
Browser -> Apache + .htaccess -> index.php (router)
        -> memuat class library -> memilih route (whitelist)
        -> template/header.php -> module/<modul>/<halaman>.php (Form + Database)
        -> template/footer.php -> HTML ke browser
```

## Langkah Pengujian

1. **Koneksi:** buka `/lab10_php_oop/test_koneksi.php` -> muncul "Koneksi database berhasil."
2. **Class Mobil:** buka `/lab10_php_oop/mobil.php` -> mobil pertama berwarna Biru lalu Merah setelah `gantiWarna()`, mobil kedua tetap Hijau (object saling independen).
3. **Class Form:** buka `/lab10_php_oop/form_input.php` -> semua tipe field tampil.
4. **Form + Database:** buka `/lab10_php_oop/form_user.php`, simpan pengguna; coba email tidak valid dan email yang sama dua kali.
5. **Routing:**
   - `/lab10_php_oop/artikel/index` -> daftar artikel tampil.
   - `/lab10_php_oop/artikel/tambah` -> form tampil.
   - `/lab10_php_oop/artikel/ubah?id=1` -> form terisi data artikel 1.
   - `/lab10_php_oop/admin/rahasia` -> **404**.
6. **CRUD artikel:**
   - Tambah artikel (coba juga judul berisi tanda kutip, `<b>` dan karakter khusus -> tersimpan apa adanya, tampil ter-escape).
   - Kosongkan judul lalu simpan -> pesan kesalahan muncul dan isi yang sudah diketik tidak hilang.
   - Ubah artikel, lalu hapus artikel (ada konfirmasi).
   - `/lab10_php_oop/artikel/ubah?id=99999` -> 404.

## Catatan Implementasi

- **Prepared statement:** seluruh nilai dari pengguna dikirim lewat `bind_param`, tidak digabung ke string SQL. Nama tabel/kolom tidak bisa menjadi parameter, sehingga dibatasi lewat daftar `$schema` di `Database.php`.
- **Escaping:** semua nilai yang dicetak ke HTML melalui `htmlspecialchars` (`e()` pada halaman, `Form::e()` pada form).
- **Validasi server-side** pada tambah/ubah artikel (judul wajib dan maksimal 200 karakter, isi wajib).
- **`Form::setValues()`** ditambahkan agar form ubah dapat terisi data lama dan input tidak hilang saat validasi gagal. Field password tidak pernah diisi ulang.
- **Route `artikel/hapus`** ditambahkan ke whitelist agar CRUD lengkap; hanya menerima POST.
- **Pesan flash** (berhasil/gagal) disimpan di session dan ditampilkan sekali setelah redirect.
- Aplikasi ini belum memakai token CSRF dan autentikasi karena tidak dibahas di modul.

## Troubleshooting

| Gejala                 | Pemeriksaan                                                                   |
|------------------------|-------------------------------------------------------------------------------|
| 404 pada semua URL     | `mod_rewrite` aktif? `AllowOverride All`? `RewriteBase` sama dengan nama folder? |
| CSS tidak tampil       | `base_url` di `config.php` tidak sama dengan nama folder                      |
| Koneksi database gagal | Periksa `config.php` dan pastikan MySQL berjalan                              |
| Unknown table/column   | Impor `database.sql` ke database `latihan_oop`                                |
| Class not found        | Periksa `require_once` dan `__DIR__`                                          |

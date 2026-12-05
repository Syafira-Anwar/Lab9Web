# Lab9Web - Praktikum 9: PHP Modular

Praktikum Pemrograman Web - **PHP Modular** (modularisasi program, function, template, dan routing).

| | |
|---|---|
| Nama | _(isi nama)_ |
| NIM | _(isi NIM)_ |
| Kelas | _(isi kelas)_ |
| Mata kuliah | Pemrograman Web |

## 1. Tujuan Project

Project ini memodularisasi aplikasi PHP dan database (CRUD pengguna) dari praktikum sebelumnya sehingga:

1. Header, navigasi, dan footer dipakai bersama lewat template (`views/`).
2. Function umum dikumpulkan dalam satu file helper (`helpers/functions.php`).
3. Koneksi database hanya dikelola di satu file (`config/database.php`).
4. Semua halaman diakses melalui satu router (`index.php?page=...`) dengan whitelist rute dan halaman 404.

## 2. Kebutuhan Perangkat

- Web server lokal: Apache (XAMPP/Laragon)
- PHP 8.0 atau lebih baru (ekstensi PDO MySQL aktif)
- MySQL/MariaDB
- Browser dan editor kode (Visual Studio Code)
- Git (untuk repository)

## 3. Cara Menjalankan

1. Salin folder `Lab9Web` ke docroot web server (`htdocs` pada XAMPP atau `www` pada Laragon).
2. Jalankan Apache dan MySQL.
3. Impor `database.sql` melalui phpMyAdmin (membuat database `db_latihan` dan tabel `user` beserta data contoh).
4. Sesuaikan `config/database.php` jika user/password MySQL berbeda.
5. Buka `http://localhost/Lab9Web/index.php` di browser.

Praktik dasar (include/require dan template) dapat dibuka di:

- `http://localhost/Lab9Web/lab9_php_modular/uji-include.php`
- `http://localhost/Lab9Web/lab9_php_modular/home.php`
- `http://localhost/Lab9Web/latihan/latihan-function.php`

## 4. Struktur Direktori

```
Lab9Web/
├── index.php                  # titik masuk + router
├── .htaccess                  # URL ringkas (opsional)
├── database.sql               # skema dan data contoh
├── config/
│   └── database.php           # koneksi PDO (satu-satunya)
├── views/
│   ├── header.php             # awal HTML + navigasi (menu aktif)
│   ├── footer.php             # penutup halaman
│   ├── dashboard.php
│   └── 404.php
├── helpers/
│   └── functions.php          # kumpulan function umum
├── modules/
│   ├── page/
│   │   ├── profil.php
│   │   └── kontak.php
│   └── user/
│       ├── list.php
│       ├── add.php
│       ├── edit.php
│       └── delete.php
├── assets/
│   ├── css/style.css
│   └── js/app.js
├── lab9_php_modular/          # praktik dasar (include, require, template)
│   ├── pesan.php
│   ├── uji-include.php
│   ├── header.php
│   ├── footer.php
│   ├── home.php
│   ├── about.php
│   ├── kontak.php
│   └── style.css
└── latihan/
    └── latihan-function.php   # demo function bagian E
```

| Direktori/File | Tanggung jawab |
|---|---|
| `index.php` | Router: membaca parameter `page`, memeriksa whitelist, memuat template dan konten |
| `config/` | Konfigurasi aplikasi dan koneksi database |
| `views/` | Komponen tampilan bersama |
| `helpers/` | Function umum yang dipakai banyak modul |
| `modules/` | Fitur aplikasi dikelompokkan per domain |
| `assets/` | File statis (CSS, JavaScript) |

## 5. Daftar Rute

| Rute (`?page=`) | File | Keterangan |
|---|---|---|
| `dashboard` (default) | `views/dashboard.php` | Ringkasan jumlah pengguna |
| `profil` | `modules/page/profil.php` | Halaman profil |
| `kontak` | `modules/page/kontak.php` | Halaman kontak |
| `user/list` | `modules/user/list.php` | Daftar pengguna (Read) |
| `user/add` | `modules/user/add.php` | Tambah pengguna (Create) |
| `user/edit&id=N` | `modules/user/edit.php` | Ubah pengguna (Update) |
| `user/delete` | `modules/user/delete.php` | Hapus pengguna (Delete, hanya POST) |
| _(lainnya)_ | `views/404.php` | Status HTTP 404 |

Contoh: `http://localhost/Lab9Web/index.php?page=user/list`

## 6. Fitur Keamanan

- **Whitelist rute**: nilai `page` tidak pernah digabung langsung menjadi path file, sehingga terhindar dari path traversal.
- **Prepared statement PDO** pada seluruh query yang memakai input.
- **Escaping output** dengan function `e()` (`htmlspecialchars`).
- **Hapus via POST + token CSRF**, bukan lewat URL GET.
- **Validasi input di server** (nama wajib, format email, ID bertipe integer).
- Detail error koneksi dicatat ke log, tidak ditampilkan ke pengguna.

## 7. Langkah Praktikum

### 7.1 Menguji `include` dan `require`
1. Membuat folder `lab9_php_modular` dan file `pesan.php`.
2. Membuat `uji-include.php` yang memanggil `pesan.php` dengan `include`.
3. Mengubah nama `pesan.php` sementara, lalu mengamati hasilnya.
4. Mengulangi dengan `require` dan mencatat perbedaannya.

| Konstruksi | File tidak ditemukan |
|---|---|
| `include` | Peringatan (warning), eksekusi berlanjut sehingga teks "Sesudah pemanggilan" tetap tampil |
| `require` | Error fatal, eksekusi berhenti sehingga teks "Sesudah pemanggilan" tidak tampil |

### 7.2 Template layout
Membuat `header.php`, `footer.php`, `home.php`, `about.php`, `kontak.php`, dan `style.css`. Setiap halaman hanya berisi konten khusus dan memanggil template dengan `require_once`.

**Analisis hasil**

- *Bagian yang digunakan bersama:* header (judul dan navigasi) serta footer.
- *Jika teks navigasi diubah di `header.php`:* perubahan langsung muncul di semua halaman karena header hanya ditulis satu kali.
- *Mengapa konten tidak seluruhnya di `header.php`:* header adalah bagian bersama; jika konten ditaruh di sana, semua halaman menampilkan konten yang sama.
- *Manfaat `require_once` dibanding menyalin kode:* tidak ada duplikasi, perubahan cukup di satu file, file wajib dijamin tersedia (error fatal bila hilang), dan tidak dimuat ganda.

### 7.3 Function
Function dibuat dengan berbagai bentuk (tanpa parameter, dengan parameter, dengan `return`, type declaration, nilai default) dan dipindahkan ke `helpers/functions.php`:

`e()`, `formatRupiah()`, `hitungDiskon()`, `validasiEmail()`, `ringkasTeks()`, `konversiCelciusKeFahrenheit()`, `tentukanStatusNilai()`, `hitungTotal()`, serta helper `url()`, `asset()`, `isActive()`, flash message, dan CSRF.

### 7.4 Struktur direktori dan routing
Membuat struktur direktori pada bagian 4, lalu `index.php` sebagai router dengan whitelist `$routes`, halaman `404`, dan parameter `page` yang divalidasi (`is_string` + `array_key_exists`).

### 7.5 Refactoring CRUD
Langkah integrasi yang dilakukan:

1. Menyalin project CRUD sebelumnya sebagai project baru.
2. Membuat direktori `config`, `views`, `helpers`, `modules`, `assets`.
3. Memindahkan koneksi database ke `config/database.php` (dimuat dengan `require_once`).
4. Memindahkan header, navigasi, footer ke `views/`.
5. Memindahkan function umum ke `helpers/functions.php`.
6. Mengelompokkan halaman CRUD ke `modules/user/`.
7. Membuat `index.php` sebagai router dan mendaftarkan semua rute.
8. Mengubah semua tautan menjadi pola `index.php?page=...` memakai function `url()`.
9. Menguji setiap fitur CRUD.

### 7.6 Tantangan mandiri
- **Menu aktif**: `isActive()` memberi kelas `active` pada menu sesuai rute.
- **Flash message**: `setFlash()` dan `tampilkanFlash()` untuk pesan sukses/gagal setelah CRUD.
- **URL rewrite**: file `.htaccess` (lihat bagian 8).

## 8. URL Ringkas dengan `.htaccess` (Opsional)

```apache
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.+)$ index.php?page=$1 [QSA,L]
```

- `RewriteCond ... !-f` dan `!-d`: jika yang diminta adalah file/direktori fisik, layani langsung.
- `RewriteRule`: selain itu, teruskan ke router, misalnya `/Lab9Web/user/list` menjadi `index.php?page=user/list`.
- Syarat: `mod_rewrite` aktif dan `AllowOverride All` pada konfigurasi Apache.

## 9. Pengujian

| No | Skenario | Hasil yang diharapkan |
|---|---|---|
| 1 | Buka `index.php` | Dashboard tampil |
| 2 | Buka `?page=user/list` | Daftar pengguna tampil |
| 3 | Buka `?page=user/add` lalu simpan data valid | Data tersimpan, muncul pesan sukses |
| 4 | Simpan dengan email tidak valid | Pesan error validasi tampil |
| 5 | Buka `?page=user/edit&id=1` lalu ubah data | Data berubah, muncul pesan sukses |
| 6 | Klik Hapus pada satu pengguna | Data terhapus setelah konfirmasi |
| 7 | Buka `?page=admin/rahasia` | Halaman 404 (status HTTP 404) |
| 8 | Buka `?page=` (kosong) | Halaman 404 |
| 9 | Buka `?page[]=x` (bukan string) | Halaman 404, tanpa error |
| 10 | Buka `?page=user/delete` lewat GET | Ditolak, kembali ke daftar dengan pesan gagal |

> Tempatkan screenshot hasil pengujian (struktur direktori, template, function, routing, CRUD) pada folder `screenshots/` lalu tautkan di sini.

## 10. Kendala dan Solusi

| Kendala | Penyebab | Solusi |
|---|---|---|
| `Failed opening required` | Path file salah | Menggunakan `__DIR__` untuk membentuk path |
| `Function already declared` | File function dimuat lebih dari sekali | Menggunakan `require_once` |
| CSS tidak tampil | Path aset relatif berubah saat URL berubah | Menggunakan function `asset()` yang berbasis `basePath()` |
| Redirect gagal ("headers already sent") | Output sudah dikirim sebelum `header()` | Menggunakan output buffering (`ob_start()`) di `index.php` |
| Halaman 404 dari router | Nilai `page` tidak ada di whitelist | Memeriksa ejaan dan daftar rute |
| URL rewrite tidak bekerja | `mod_rewrite`/`AllowOverride` belum aktif | Mengaktifkan modul dan `AllowOverride All` |

_(Tambahkan kendala yang Anda alami sendiri di tabel ini.)_

## 11. Jawaban Pertanyaan Pemahaman

1. **Modularisasi** adalah teknik membagi aplikasi menjadi bagian-bagian kecil berdasarkan tanggung jawabnya. Manfaat: (a) kode tidak ditulis berulang, (b) perubahan cukup di satu modul, (c) mudah dipelihara dan ditelusuri, (d) pekerjaan tim dapat dibagi per modul.
2. `include` menghasilkan *warning* dan eksekusi berlanjut; `require` menghasilkan *fatal error* dan eksekusi berhenti.
3. Konfigurasi database wajib ada dan tidak boleh dimuat ganda, sehingga `require_once` sesuai: berhenti bila file hilang dan mencegah pemuatan berulang.
4. **Parameter** adalah variabel pada deklarasi function; **argumen** adalah nilai yang dikirim saat function dipanggil; **nilai return** adalah nilai yang dikembalikan function kepada pemanggilnya.
5. Header dan footer bersifat umum untuk semua halaman, sehingga cukup ditulis sekali dan konten tiap halaman tetap terpisah.
6. `index.php` adalah titik masuk dan router: membaca parameter `page`, memvalidasinya, lalu memuat template dan konten yang sesuai.
7. Whitelist memastikan hanya halaman yang diizinkan aplikasi yang bisa dimuat, sehingga input URL tidak bisa memuat file sembarangan.
8. Risiko path traversal atau pemanggilan file yang tidak dimaksudkan (misalnya file konfigurasi atau file di luar folder aplikasi), yang dapat membocorkan data atau menjalankan kode tak diinginkan.
9. `RewriteCond` menetapkan syarat aturan berlaku (di sini: bukan file/direktori fisik); `RewriteRule` menulis ulang URL menjadi `index.php?page=...`.
10. `config` : koneksi database; `views` : header, footer, dashboard, 404; `helpers` : function validasi, format, escaping, CSRF; `modules` : halaman CRUD (list, add, edit, delete).

## 12. Commit dan Pengumpulan

```bash
git init
git add .
git commit -m "Praktikum 9: PHP modular, function, dan routing"
git branch -M main
git remote add origin https://github.com/<username>/Lab9Web.git
git push -u origin main
```

Kirim URL repository melalui e-learning sesuai instruksi dosen.

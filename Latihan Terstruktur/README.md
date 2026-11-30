# Latihan Terstruktur PHP (Latihan 1–4 + Tantangan Mandiri)

## Struktur Direktori
```
latihan_terstruktur/
├── .htaccess              # URL rewrite + blokir folder internal
├── index.php              # front controller (satu pintu masuk)
├── routes.php             # tabel rute (whitelist)
├── config/
│   ├── config.php         # pengaturan aplikasi & akun login
│   └── database.php       # SATU-SATUNYA konfigurasi koneksi DB
├── helpers/
│   ├── functions.php      # Latihan 2: formatRupiah, hitungDiskon, validasiEmail, ringkasTeks
│   └── app.php            # url(), redirect(), flash, auth, validasi barang
├── templates/             # header.php & footer.php (dipakai semua halaman)
├── pages/                 # home, profil, kontak, login, logout, 404
│   └── barang/            # CRUD: index, tambah, ubah, hapus, _form
├── database/latihan1.sql  # skema + data contoh
└── assets/style.css
```

## Cara Menjalankan
1. Salin folder ke `C:\xampp\htdocs\latihan_terstruktur`.
2. Start Apache & MySQL, buka phpMyAdmin, lalu impor `database/latihan1.sql`.
3. Buka `http://localhost/latihan_terstruktur/`.
4. Login: `admin` / `admin123` (halaman Data Barang butuh login).

## Pemenuhan Kriteria
| Latihan | Penjelasan |
|---|---|
| 1 Template | Home, Profil, Kontak memakai `templates/header.php` & `footer.php`; tidak ada salinan kode. |
| 2 Library function | `helpers/functions.php` berisi 4 fungsi; dipakai di Home, Data Barang, dan Kontak. |
| 3 Router aman | 9 rute di `routes.php`; rute tak dikenal -> status 404. URL hanya dipakai sebagai kunci array, bukan path file (anti path traversal). |
| 4 Refactoring CRUD | CRUD tetap berjalan, koneksi DB hanya di `config/database.php`, tautan memakai `url()`. |

## Tantangan Mandiri
- **Menu aktif:** tiap rute punya kunci `nav`; `header.php` memberi class `active` pada menu yang cocok.
- **Pesan sukses/gagal:** `setFlash()` dan `getFlashes()` di `helpers/app.php`, ditampilkan di header.
- **Pembatasan akses:** rute dengan `'auth' => true` mengalihkan ke `/login` jika belum login.
- **URL rewrite (.htaccess):** lihat bagian di bawah.

## Konfigurasi URL Rewrite
1. Aktifkan `mod_rewrite` di `httpd.conf` (XAMPP: sudah aktif), pastikan `AllowOverride All` untuk folder `htdocs`.
2. `.htaccess` mengarahkan semua request yang bukan file/folder asli ke `index.php`.
3. Jika URL cantik tidak berfungsi, aktifkan `RewriteBase /latihan_terstruktur/` di `.htaccess`, atau ubah `PRETTY_URLS` menjadi `false` di `config/config.php` (URL menjadi `index.php?r=/barang`).

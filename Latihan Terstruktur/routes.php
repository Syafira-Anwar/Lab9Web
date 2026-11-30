<?php
// Tabel rute (whitelist). URL hanya dicocokkan dengan KUNCI di sini,
// tidak pernah dipakai langsung sebagai path file -> aman dari path traversal / LFI.
//
// 'file'  : file di folder pages/
// 'title' : judul halaman
// 'nav'   : menu yang ditandai aktif
// 'auth'  : true jika harus login

return [
    '/'              => ['file' => 'home.php',          'title' => 'Home',          'nav' => 'home'],
    '/profil'        => ['file' => 'profil.php',        'title' => 'Profil',        'nav' => 'profil'],
    '/kontak'        => ['file' => 'kontak.php',        'title' => 'Kontak',        'nav' => 'kontak'],
    '/login'         => ['file' => 'login.php',         'title' => 'Login',         'nav' => ''],
    '/logout'        => ['file' => 'logout.php',        'title' => 'Logout',        'nav' => ''],
    '/barang'        => ['file' => 'barang/index.php',  'title' => 'Data Barang',   'nav' => 'barang', 'auth' => true],
    '/barang/tambah' => ['file' => 'barang/tambah.php', 'title' => 'Tambah Barang', 'nav' => 'barang', 'auth' => true],
    '/barang/ubah'   => ['file' => 'barang/ubah.php',   'title' => 'Ubah Barang',   'nav' => 'barang', 'auth' => true],
    '/barang/hapus'  => ['file' => 'barang/hapus.php',  'title' => 'Hapus Barang',  'nav' => 'barang', 'auth' => true],
];

<?php
// Front controller: satu pintu masuk untuk semua halaman.
session_start();

require __DIR__ . '/config/config.php';
require __DIR__ . '/config/database.php';
require __DIR__ . '/helpers/functions.php';
require __DIR__ . '/helpers/app.php';

$routes = require __DIR__ . '/routes.php';
$path   = currentRoute();

if (!array_key_exists($path, $routes)) {
    notFound();                                   // rute tidak dikenal -> 404
}

$route = $routes[$path];

if (!empty($route['auth']) && !isLoggedIn()) {    // pembatasan akses
    setFlash('gagal', 'Silakan login terlebih dahulu untuk membuka halaman tersebut.');
    redirect('/login');
}

$judul         = $route['title'];
$halaman_aktif = $route['nav'] ?? '';

require __DIR__ . '/pages/' . $route['file'];     // nama file berasal dari tabel rute, bukan dari input URL

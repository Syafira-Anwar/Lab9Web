<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle ?? 'Aplikasi') ?> | Lab9Web</title>
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
</head>
<body>
<div class="container">
    <header>
        <h1>Aplikasi PHP Modular</h1>
        <p>Praktikum 9 - Template, function, dan routing</p>
    </header>
    <nav>
        <a class="<?= isActive('dashboard', $currentPage ?? '') ?>" href="<?= url('dashboard') ?>">Dashboard</a>
        <a class="<?= isActive('user/list', $currentPage ?? '') ?>" href="<?= url('user/list') ?>">Pengguna</a>
        <a class="<?= isActive('profil', $currentPage ?? '') ?>" href="<?= url('profil') ?>">Profil</a>
        <a class="<?= isActive('kontak', $currentPage ?? '') ?>" href="<?= url('kontak') ?>">Kontak</a>
    </nav>
    <main>
        <?php tampilkanFlash(); ?>

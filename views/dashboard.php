<?php
require_once __DIR__ . '/../config/database.php';
$total = (int) $pdo->query('SELECT COUNT(*) FROM user')->fetchColumn();
?>
<section class="content">
    <h2>Dashboard</h2>
    <p>Selamat datang di aplikasi PHP modular.</p>
    <p>Jumlah pengguna terdaftar: <strong><?= $total ?></strong></p>
    <p><a class="btn" href="<?= url('user/list') ?>">Kelola Pengguna</a></p>
</section>

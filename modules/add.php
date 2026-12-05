<?php
require_once __DIR__ . '/../../config/database.php';

$nama = '';
$email = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifikasiCsrf()) {
        $errors[] = 'Token keamanan tidak valid. Muat ulang halaman.';
    }
    $nama  = trim((string) ($_POST['nama'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));

    if ($nama === '')                 $errors[] = 'Nama wajib diisi.';
    if (mb_strlen($nama) > 100)       $errors[] = 'Nama maksimal 100 karakter.';
    if (!validasiEmail($email))       $errors[] = 'Format email tidak valid.';

    if (!$errors) {
        $stmt = $pdo->prepare('INSERT INTO user (nama, email) VALUES (:nama, :email)');
        $stmt->execute([':nama' => $nama, ':email' => $email]);
        setFlash('sukses', 'Pengguna berhasil ditambahkan.');
        redirect('user/list');
    }
}
?>
<section>
    <h2>Tambah Pengguna</h2>
    <?php foreach ($errors as $err): ?>
        <div class="alert alert-gagal"><?= e($err) ?></div>
    <?php endforeach; ?>
    <form method="post" action="<?= url('user/add') ?>">
        <?= csrfField() ?>
        <label for="nama">Nama</label>
        <input type="text" id="nama" name="nama" value="<?= e($nama) ?>" required>
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= e($email) ?>" required>
        <button type="submit" class="btn">Simpan</button>
        <a href="<?= url('user/list') ?>">Batal</a>
    </form>
</section>

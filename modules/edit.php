<?php
require_once __DIR__ . '/../../config/database.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    setFlash('gagal', 'ID pengguna tidak valid.');
    redirect('user/list');
}

$stmt = $pdo->prepare('SELECT id, nama, email FROM user WHERE id = :id');
$stmt->execute([':id' => $id]);
$user = $stmt->fetch();
if (!$user) {
    setFlash('gagal', 'Pengguna tidak ditemukan.');
    redirect('user/list');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifikasiCsrf()) {
        $errors[] = 'Token keamanan tidak valid. Muat ulang halaman.';
    }
    $user['nama']  = trim((string) ($_POST['nama'] ?? ''));
    $user['email'] = trim((string) ($_POST['email'] ?? ''));

    if ($user['nama'] === '')            $errors[] = 'Nama wajib diisi.';
    if (mb_strlen($user['nama']) > 100)  $errors[] = 'Nama maksimal 100 karakter.';
    if (!validasiEmail($user['email']))  $errors[] = 'Format email tidak valid.';

    if (!$errors) {
        $upd = $pdo->prepare('UPDATE user SET nama = :nama, email = :email WHERE id = :id');
        $upd->execute([':nama' => $user['nama'], ':email' => $user['email'], ':id' => $id]);
        setFlash('sukses', 'Data pengguna berhasil diubah.');
        redirect('user/list');
    }
}
?>
<section>
    <h2>Ubah Pengguna</h2>
    <?php foreach ($errors as $err): ?>
        <div class="alert alert-gagal"><?= e($err) ?></div>
    <?php endforeach; ?>
    <form method="post" action="<?= url('user/edit', ['id' => $id]) ?>">
        <?= csrfField() ?>
        <label for="nama">Nama</label>
        <input type="text" id="nama" name="nama" value="<?= e($user['nama']) ?>" required>
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= e($user['email']) ?>" required>
        <button type="submit" class="btn">Perbarui</button>
        <a href="<?= url('user/list') ?>">Batal</a>
    </form>
</section>

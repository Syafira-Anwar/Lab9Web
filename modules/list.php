<?php
require_once __DIR__ . '/../../config/database.php';
$users = $pdo->query('SELECT id, nama, email, created_at FROM user ORDER BY id DESC')->fetchAll();
?>
<section>
    <h2>Data Pengguna</h2>
    <p><a class="btn" href="<?= url('user/add') ?>">Tambah Pengguna</a></p>
    <table>
        <thead>
            <tr><th>No</th><th>Nama</th><th>Email</th><th>Dibuat</th><th>Aksi</th></tr>
        </thead>
        <tbody>
        <?php if (!$users): ?>
            <tr><td colspan="5">Belum ada data.</td></tr>
        <?php endif; ?>
        <?php foreach ($users as $i => $u): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= e($u['nama']) ?></td>
                <td><?= e($u['email']) ?></td>
                <td><?= e($u['created_at']) ?></td>
                <td class="aksi">
                    <a href="<?= url('user/edit', ['id' => $u['id']]) ?>">Ubah</a>
                    <form method="post" action="<?= url('user/delete') ?>"
                          onsubmit="return confirm('Hapus pengguna ini?');">
                        <?= csrfField() ?>
                        <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
                        <button type="submit" class="btn-hapus">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>

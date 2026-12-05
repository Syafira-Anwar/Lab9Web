<?php
// Penghapusan hanya diproses lewat POST + token CSRF, bukan lewat URL GET.
require_once __DIR__ . '/../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifikasiCsrf()) {
    setFlash('gagal', 'Permintaan hapus tidak valid.');
    redirect('user/list');
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    setFlash('gagal', 'ID pengguna tidak valid.');
    redirect('user/list');
}

$stmt = $pdo->prepare('DELETE FROM user WHERE id = :id');
$stmt->execute([':id' => $id]);

setFlash($stmt->rowCount() ? 'sukses' : 'gagal',
         $stmt->rowCount() ? 'Pengguna berhasil dihapus.' : 'Pengguna tidak ditemukan.');
redirect('user/list');

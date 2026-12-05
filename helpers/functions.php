<?php
// helpers/functions.php
// Kumpulan function umum. Dimuat dengan require_once agar tidak dideklarasikan ganda.

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* ---------- Tampilan & URL ---------- */

/** Escape teks sebelum ditampilkan ke HTML. */
function e(?string $nilai): string
{
    return htmlspecialchars((string) $nilai, ENT_QUOTES, 'UTF-8');
}

/** Direktori dasar aplikasi (misal /Lab9Web), agar path aset konsisten. */
function basePath(): string
{
    $dir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
    return $dir;
}

/** Membuat URL berpola index.php?page=... */
function url(string $page = 'dashboard', array $params = []): string
{
    $query = http_build_query(array_merge(['page' => $page], $params));
    return basePath() . '/index.php?' . $query;
}

/** URL aset statis. */
function asset(string $path): string
{
    return basePath() . '/assets/' . ltrim($path, '/');
}

/** Menentukan menu aktif berdasarkan rute yang sedang dibuka. */
function isActive(string $page, string $current): string
{
    return $page === $current ? 'active' : '';
}

/* ---------- Function Latihan 2 ---------- */

function formatRupiah(float $angka): string
{
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

function hitungDiskon(float $harga, float $persen = 10): float
{
    return $harga * ($persen / 100);
}

function validasiEmail(string $email): bool
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function ringkasTeks(string $teks, int $batas = 100): string
{
    if (mb_strlen($teks) <= $batas) {
        return $teks;
    }
    return rtrim(mb_substr($teks, 0, $batas)) . '...';
}

/* ---------- Function latihan bagian E ---------- */

function konversiCelciusKeFahrenheit(float $c): float
{
    return ($c * 9 / 5) + 32;
}

function tentukanStatusNilai(float $nilai): string
{
    if ($nilai >= 85) return 'A';
    if ($nilai >= 70) return 'B';
    if ($nilai >= 55) return 'C';
    if ($nilai >= 40) return 'D';
    return 'E';
}

function hitungTotal(float $harga, int $jumlah): float
{
    return $harga * $jumlah;
}

/* ---------- Pesan sukses / gagal (tantangan) ---------- */

function setFlash(string $tipe, string $pesan): void
{
    $_SESSION['flash'] = ['tipe' => $tipe, 'pesan' => $pesan];
}

function tampilkanFlash(): void
{
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        $kelas = $f['tipe'] === 'sukses' ? 'alert-sukses' : 'alert-gagal';
        echo '<div class="alert ' . $kelas . '">' . e($f['pesan']) . '</div>';
    }
}

/* ---------- Keamanan: CSRF ---------- */

function csrfToken(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrfField(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrfToken()) . '">';
}

function verifikasiCsrf(): bool
{
    $token = $_POST['csrf'] ?? '';
    return is_string($token) && hash_equals($_SESSION['csrf'] ?? '', $token);
}

/** Redirect lalu hentikan eksekusi. */
function redirect(string $page, array $params = []): void
{
    header('Location: ' . url($page, $params));
    exit;
}

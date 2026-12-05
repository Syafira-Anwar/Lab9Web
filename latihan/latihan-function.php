<?php
// Latihan function (bagian E) - memanggil helper dari helpers/functions.php
require_once __DIR__ . '/../helpers/functions.php';
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><title>Latihan Function</title></head>
<body>
<h2>Latihan Function</h2>
<ul>
 <li>37&deg;C = <?= konversiCelciusKeFahrenheit(37) ?>&deg;F</li>
 <li>Nilai 78 = predikat <?= tentukanStatusNilai(78) ?></li>
 <li>Total 3 x <?= formatRupiah(25000) ?> = <?= formatRupiah(hitungTotal(25000, 3)) ?></li>
 <li>Diskon 15% dari <?= formatRupiah(200000) ?> = <?= formatRupiah(hitungDiskon(200000, 15)) ?></li>
 <li>Email "a@b.com" valid? <?= validasiEmail('a@b.com') ? 'Ya' : 'Tidak' ?></li>
 <li>Ringkas: <?= e(ringkasTeks('Modularisasi membagi aplikasi menjadi bagian kecil yang punya tanggung jawab jelas.', 40)) ?></li>
 <li>Escape: <?= e('<script>alert("uji")</script>') ?></li>
</ul>
</body></html>

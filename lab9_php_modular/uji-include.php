<?php
echo "<h2>Pengujian include</h2>";
echo "<p>Baris 1: Sebelum memanggil pesan.php</p>";

include 'pesan.php';

echo "<p>Baris 2: Setelah memanggil pesan.php (tetap dijalankan jika terjadi error pada include)</p>";
?>
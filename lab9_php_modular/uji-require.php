<?php
echo "<h2>Pengujian require</h2>";
echo "<p>Baris 1: Sebelum memanggil pesan.php</p>";

require 'pesan.php';

echo "<p>Baris 2: Setelah memanggil pesan.php (tidak dijalankan jika terjadi error pada require)</p>";
?>
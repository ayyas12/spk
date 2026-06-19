<?php
include 'includes/koneksi.php';
include 'includes/functions.php';
$data = getHotelData();
$bobot = getBobot();
$hasil = hitungWP($data, $bobot);
?>
<h2>Hasil Metode WP</h2>
<table border="1">
<tr><th>Hotel</th><th>Nilai WP</th></tr>
<?php foreach ($hasil as $h): ?>
<tr><td><?= $h['nama'] ?></td><td><?= $h['nilai'] ?></td></tr>
<?php endforeach; ?>
</table>
<a href="index.php">Kembali</a>

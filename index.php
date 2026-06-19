<?php include("includes/koneksi.php"); include("includes/functions.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SPK Hotel Palembang</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">
        <h1>SPK Pemilihan Hotel di Palembang</h1>

        <form action="data_hotel.php" method="post" class="card">
            <h2>Input Data Hotel</h2>
            <label>Nama Hotel:</label><input type="text" name="nama" required><br>
            <label>Harga (1-5):</label><input type="number" name="harga" min="1" max="5" required><br>
            <label>Lokasi (1-5):</label><input type="number" name="lokasi" min="1" max="5" required><br>
            <label>Fasilitas (1-5):</label><input type="number" name="fasilitas" min="1" max="5" required><br>
            <label>Kelas (1-5):</label><input type="number" name="kelas" min="1" max="5" required><br>
            <input type="submit" value="Simpan Hotel">
        </form>

        <div class="methods">
            <h2>Perhitungan Metode</h2>
            <a href="proses_saw.php" class="btn">Metode SAW</a>
            <a href="proses_wp.php" class="btn">Metode WP</a>
            <a href="proses_topsis.php" class="btn">Metode TOPSIS</a>
        </div>
    </div>
</body>
</html>

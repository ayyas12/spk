<?php
include 'includes/koneksi.php';

$nama = $_POST['nama'];
$harga = $_POST['harga'];
$lokasi = $_POST['lokasi'];
$fasilitas = $_POST['fasilitas'];
$kelas = $_POST['kelas'];

$sql = "INSERT INTO hotel (nama, harga, lokasi, fasilitas, kelas) VALUES ('$nama', '$harga', '$lokasi', '$fasilitas', '$kelas')";

if (mysqli_query($conn, $sql)) {
    header("Location: index.php");
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
<?php
include 'koneksi.php';

$nama      = mysqli_real_escape_string($conn, $_POST['nama_kuliner']);
$kategori  = mysqli_real_escape_string($conn, $_POST['kategori']);
$menu      = mysqli_real_escape_string($conn, $_POST['menu_andalan']);
$kecamatan = mysqli_real_escape_string($conn, $_POST['kecamatan']);
$alamat    = mysqli_real_escape_string($conn, $_POST['alamat']);
$jam       = !empty($_POST['jam_buka']) ? mysqli_real_escape_string($conn, $_POST['jam_buka']) : '-';

$lat = ($_POST['latitude'] !== '') ? (float) $_POST['latitude'] : 'NULL';
$lng = ($_POST['longitude'] !== '') ? (float) $_POST['longitude'] : 'NULL';

$sql = "INSERT INTO kuliner_salatiga (nama_kuliner, kategori, menu_andalan, kecamatan, alamat, jam_buka, latitude, longitude)
        VALUES ('$nama', '$kategori', '$menu', '$kecamatan', '$alamat', '$jam', $lat, $lng)";
mysqli_query($conn, $sql);

header("Location: tabel.php");
exit;
?>
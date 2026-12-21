<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id        = (int) $_POST['id'];
    $nama      = mysqli_real_escape_string($conn, $_POST['nama_kuliner']);
    $kategori  = mysqli_real_escape_string($conn, $_POST['kategori']);
    $menu      = mysqli_real_escape_string($conn, $_POST['menu_andalan']);
    $kecamatan = mysqli_real_escape_string($conn, $_POST['kecamatan']);
    $alamat    = mysqli_real_escape_string($conn, $_POST['alamat']);
    $jam       = trim($_POST['jam_buka']) !== '' ? mysqli_real_escape_string($conn, $_POST['jam_buka']) : '-';

    $lat = trim($_POST['latitude']) !== '' ? (float) $_POST['latitude'] : 'NULL';
    $lng = trim($_POST['longitude']) !== '' ? (float) $_POST['longitude'] : 'NULL';

    $sql = "UPDATE kuliner_salatiga SET
                nama_kuliner = '$nama',
                kategori     = '$kategori',
                menu_andalan = '$menu',
                kecamatan    = '$kecamatan',
                alamat       = '$alamat',
                jam_buka     = '$jam',
                latitude     = $lat,
                longitude    = $lng
            WHERE id = $id";

    mysqli_query($conn, $sql);
}

header("Location: tabel.php");
exit;
?>
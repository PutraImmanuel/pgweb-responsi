<?php
include 'koneksi.php';

$id = (int) $_GET['id'];
mysqli_query($conn, "DELETE FROM kuliner_salatiga WHERE id = $id");

header("Location: tabel.php");
exit;
?>
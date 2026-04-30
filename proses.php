<?php
include 'koneksi.php';

$nama = $_POST['nama'];
$email = $_POST['email'];
$judul = $_POST['judul'];
$tanggal = $_POST['tanggal'];
$rating = $_POST['rating'];
$komentar = $_POST['komentar'];
$genre = $_POST['genre'];

mysqli_query($conn,"
INSERT INTO review
(nama,email,judul,tanggal,rating,komentar,genre)

VALUES

('$nama','$email','$judul','$tanggal','$rating','$komentar','$genre')
");

header("Location:index.php");
?>

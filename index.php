<?php
session_start();

if(!isset($_SESSION['login'])){
header("Location:login.php");
}

include 'koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
<title>Review Buku</title>
</head>

<body>

<header>
<p class="title">Review Buku</p>
<p class="center">Website Mencatat dan Mereview Buku.</p>
</header>

<nav>
<a href="index.php">Home</a>
<a href="page2.html">Tambah Review</a>
<a href="logout.php">Logout</a>
</nav>

<div class="container">
<section>

<h2>Daftar Buku yang Sudah Dibaca</h2>

<img src="Gambar_1/026174800_1620899775-Laskar_Pelangi_0.jpg"
class="book-img"
width="150">

<p>
Buku Laskar Pelangi oleh <b>Andrea Hirata</b>.
</p>

<h3>List Buku</h3>

<table>
<tr>
<th>No</th>
<th>Judul Buku</th>
<th>Penulis</th>
<th>Rating</th>
</tr>

<tr>
<td>1</td>
<td>Rumah Kaca</td>
<td>Pramoedya Ananta Toer</td>
<td>★★★★</td>
</tr>

<tr>
<td>2</td>
<td>Perahu Kertas</td>
<td>Dee Lestari</td>
<td>★★★★★</td>
</tr>

<tr>
<td>3</td>
<td>The Hobbit</td>
<td>J.R.R Tolkien</td>
<td>★★★</td>
</tr>

</table>

<br>

<h3>Review Pengunjung</h3>

<table>
<tr>
<th>No</th>
<th>Nama</th>
<th>Judul Buku</th>
<th>Rating</th>
<th>Genre</th>
<th>Komentar</th>
</tr>

<?php
$no=1;
$data=mysqli_query($conn,"SELECT * FROM review");

while($d=mysqli_fetch_array($data)){
?>

<tr>
<td><?= $no++; ?></td>
<td><?= $d['nama']; ?></td>
<td><?= $d['judul']; ?></td>
<td>⭐<?= $d['rating']; ?></td>
<td><?= $d['genre']; ?></td>
<td><?= $d['komentar']; ?></td>
</tr>

<?php } ?>

</table>

</section>
</div>

</body>
</html>

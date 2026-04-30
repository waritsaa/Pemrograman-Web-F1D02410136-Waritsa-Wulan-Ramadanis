<?php
include 'koneksi.php';

$id = $_GET['id'];

mysqli_query($conn,"DELETE FROM review WHERE id_review='$id'");

header("Location:index.php");
?>

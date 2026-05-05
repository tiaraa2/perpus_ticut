<?php
include '../koneksi.php';

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM books WHERE id='$id'");

header("location:index.php");
?>
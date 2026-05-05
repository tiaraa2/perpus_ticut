<?php
include '../koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Kategori</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    margin:0;
    background:#f4f6f9;
    font-family:'Segoe UI',sans-serif;
}

.wrapper{display:flex;}

/* SIDEBAR */
.sidebar{
    width:240px;
    height:100vh;
    background:white;
    padding:20px;
    border-right:1px solid #eee;
}

.logo{
    font-weight:700;
    font-size:20px;
    color:#2563eb;
    margin-bottom:30px;
}

.menu a{
    display:block;
    padding:12px;
    border-radius:8px;
    text-decoration:none;
    color:#555;
    margin-bottom:8px;
}

.menu a.active,
.menu a:hover{
    background:#2563eb;
    color:white;
}

/* CONTENT */
.content{
    flex:1;
    padding:30px;
}

.title{
    font-size:20px;
    font-weight:600;
    margin-bottom:20px;
}

/* BOX */
.kategori-box{
    background:white;
    padding:15px;
    border-radius:10px;
    margin-bottom:10px;
    display:flex;
    justify-content:space-between;
    border:1px solid #eee;
    transition:0.2s;
}

.kategori-box:hover{
    background:#2563eb;
    color:white;
}
</style>
</head>

<body>

<div class="wrapper">

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="logo">📚 Admin Panel</div>

    <div class="menu">
        <a href="index.php">Dashboard</a>
        <a href="buku.php">Data Buku</a>
        <a href="kategori.php" class="active">Kategori</a>
        <a href="peminjaman.php">Peminjaman</a>
        <a href="logout.php">Keluar</a>
    </div>
</div>

<!-- CONTENT -->
<div class="content">

<div class="title">Kategori Buku</div>

<?php
$data = mysqli_query($conn,"
    SELECT k.nama_kategori,
    (SELECT COUNT(*) FROM books b WHERE b.kategori = k.nama_kategori) as jumlah
    FROM kategori k
    ORDER BY k.nama_kategori ASC
");

while($k = mysqli_fetch_array($data)){
?>

<div class="kategori-box">
    <b><?= $k['nama_kategori'] ?></b>
    <span><?= $k['jumlah'] ?> buku</span>
</div>

<?php } ?>

</div>
</div>

</body>
</html>
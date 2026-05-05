<?php 
include 'koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Kategori Buku</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f4f6f9;
    font-family:'Segoe UI',sans-serif;
}

/* NAVBAR */
        .navbar{
            background:white;
            padding:15px 60px;
            box-shadow:0 6px 25px rgba(0,0,0,0.05);
        }

        .logo{
            font-weight:700;
            font-size:24px; /* tadinya 20px */
            color:#2563eb;
            text-decoration:none;
        }

        .nav-link{
            color: #333; important;
            font-size:16px; /* tadinya 14px */
            text-decoration:none;
        }

        .nav-menu{
            display:flex;
            gap:30px; /* biar lebih lega */
        }

            .nav-link.active{
            color:#2563eb !important;
            font-weight:600;
        }

/* CONTENT */
.content{
    padding:30px;
}

/* KATEGORI */
.kategori-box{
    background:white;
    padding:15px;
    border-radius:10px;
    margin-bottom:15px;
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

<!-- NAVBAR -->
<nav class="navbar">
    <div class="container d-flex justify-content-between align-items-center">

        <!-- LOGO (LOGIN ADMIN HIDDEN) -->
        <a href="#" class="logo" ondblclick="window.location='admin/login.php'">
            📚 Perpus Digital
        </a>

        <div class="nav-menu">
            <a href="index.php" class="nav-link">Beranda</a>
            <a href="koleksi.php" class="nav-link">Koleksi</a>
            <a href="kategori.php" class="nav-link active">Kategori</a>
        </div>

    </div>
</nav>

<!-- CONTENT -->
<div class="content container">

<h5 class="mb-3">Kategori Buku</h5>

<?php
$data = mysqli_query($conn,"
    SELECT k.nama_kategori,
    (SELECT COUNT(*) FROM books b WHERE b.kategori = k.nama_kategori) as jumlah
    FROM kategori k
    ORDER BY k.nama_kategori ASC
");

while($k = mysqli_fetch_array($data)){
?>

<a href="koleksi.php?kategori=<?= $k['nama_kategori'] ?>" style="text-decoration:none; color:inherit;">

<div class="kategori-box">
    <b><?= $k['nama_kategori'] ?></b>
    <span><?= $k['jumlah'] ?> buku</span>
</div>

</a>

<?php } ?>

</div>

</body>
</html>
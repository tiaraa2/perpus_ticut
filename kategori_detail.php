<?php
include 'koneksi.php';
$kategori = $_GET['kategori'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Kategori Buku</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f8fafc;
    font-family:'Segoe UI';
}

/* NAVBAR */
.navbar{
    background:white;
    padding:0px 40px;
    box-shadow:0 6px 25px rgba(0,0,0,0.05);
}

.logo{
    font-weight:700;
    font-size:26px;
    color:#2563eb;
    text-decoration:none;
}

.nav-menu{
    display:flex;
    gap:25px;
}

.nav-link{
    color:#555 !important;
    font-size:16px;
}

.nav-link.active{
    color:#2563eb !important;
    font-weight:600;
}

/* CONTENT */
.container{
    padding:30px;
}

.title{
    font-size:22px;
    font-weight:600;
    margin-bottom:20px;
}

/* CARD */
.card-book{
    background:white;
    border-radius:14px;
    overflow:hidden;
    border:1px solid #eee;
    transition:0.25s;
    cursor:pointer;
}

.card-book:hover{
    transform:translateY(-6px);
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
}

/* IMAGE */
.card-book img{
    width:100%;
    height:220px;
    object-fit:cover;
}

/* BODY */
.card-body{
    padding:14px;
}

.judul{
    font-weight:600;
    font-size:15px;
    height:40px;
    overflow:hidden;
}

.penulis{
    font-size:13px;
    color:#777;
}

/* STATUS */
.status{
    font-size:12px;
    padding:5px 10px;
    border-radius:6px;
    display:inline-block;
    margin-top:8px;
}

.tersedia{
    background:#dcfce7;
    color:#16a34a;
}

.dipinjam{
    background:#fee2e2;
    color:#dc2626;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar">
<div class="container d-flex justify-content-between align-items-center">

<a href="#" class="logo" ondblclick="window.location='admin/login.php'">
📚 Perpus Digital
</a>

<div class="nav-menu">
<a href="index.php" class="nav-link active">Kembali</a>
</div>

</div>
</nav>

<!-- CONTENT -->
<div class="container">

<div class="title">
Kategori: <?= ucfirst($kategori) ?>
</div>

<div class="row">

<?php
$data = mysqli_query($conn,"
    SELECT * FROM books
    WHERE kategori='$kategori'
");

while($d = mysqli_fetch_array($data)){
    $foto = !empty($d['foto'])
        ? "upload/".$d['foto']
        : "https://via.placeholder.com/300x200";
?>

<div class="col-md-3 mb-4">

<!-- 🔥 INI YANG PENTING (LINK KE PINJAM) -->
<a href="pinjam.php?id=<?= $d['id'] ?>" style="text-decoration:none; color:inherit;">

<div class="card-book">

<img src="<?= $foto ?>">

<div class="card-body">

<div class="judul"><?= $d['judul'] ?></div>
<div class="penulis"><?= $d['penulis'] ?></div>

<?php if($d['stok'] > 0){ ?>
    <div class="status tersedia">Tersedia</div>
<?php } else { ?>
    <div class="status dipinjam">Dipinjam</div>
<?php } ?>

</div>

</div>

</a>

</div>

<?php } ?>

</div>
</div>

</body>
</html>
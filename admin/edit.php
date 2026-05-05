<?php
include '../koneksi.php';

// ================= TAMBAH BUKU =================
if(isset($_POST['tambah'])){

    $judul     = $_POST['judul'];
    $penulis   = $_POST['penulis'];
    $kategori  = $_POST['kategori'];
    $stok      = $_POST['stok'];

    mysqli_query($conn,"
        INSERT INTO books
        (judul, penulis, kategori, stok, status)

        VALUES
        ('$judul','$penulis','$kategori','$stok','tersedia')
    ");

    header("Location: buku.php");
}



// ================= HAPUS BUKU =================
if(isset($_GET['hapus'])){

    $id = $_GET['hapus'];

    mysqli_query($conn,"
        DELETE FROM books
        WHERE id='$id'
    ");

    header("Location: buku.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Buku</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    margin:0;
    background:#f4f6f9;
    font-family:'Segoe UI',sans-serif;
}

.wrapper{
    display:flex;
}

/* SIDEBAR */
.sidebar{
    width:240px;
    height:100vh;
    background:white;
    padding:25px 20px;
    border-right:1px solid #eee;
    position:fixed;
}

.logo{
    font-size:22px;
    font-weight:700;
    color:#2563eb;
    margin-bottom:35px;
}

.menu a{
    display:block;
    padding:12px 15px;
    border-radius:10px;
    text-decoration:none;
    color:#555;
    margin-bottom:10px;
    transition:0.2s;
}

.menu a.active,
.menu a:hover{
    background:#2563eb;
    color:white;
}

/* CONTENT */
.content{
    margin-left:240px;
    width:100%;
    padding:35px;
}

.card-box{
    background:white;
    padding:25px;
    border-radius:15px;
    margin-bottom:25px;
    box-shadow:0 4px 15px rgba(0,0,0,0.05);
}

.table{
    background:white;
    border-radius:15px;
    overflow:hidden;
}

.table thead{
    background:#2563eb;
    color:white;
}

.form-control{
    border-radius:10px;
    height:45px;
}

.btn{
    border-radius:8px;
}

.action{
    display:flex;
    gap:8px;
}

</style>
</head>

<body>

<div class="wrapper">

<!-- SIDEBAR -->
<div class="sidebar">

    <div class="logo">📚 Admin</div>

    <div class="menu">
        <a href="index.php">Dashboard</a>
        <a href="buku.php" class="active">Data Buku</a>
        <a href="kategori.php">Kategori</a>
        <a href="peminjaman.php">Peminjaman</a>
    </div>

</div>



<!-- CONTENT -->
<div class="content">

<h3 class="mb-4">Data Buku</h3>

<!-- FORM TAMBAH -->
<div class="card-box">

<form method="POST">

<div class="row g-3">

<div class="col-md-3">
<input type="text"
       name="judul"
       class="form-control"
       placeholder="Judul Buku"
       required>
</div>

<div class="col-md-2">
<input type="text"
       name="penulis"
       class="form-control"
       placeholder="Penulis"
       required>
</div>

<div class="col-md-2">
<input type="text"
       name="kategori"
       class="form-control"
       placeholder="Kategori">
</div>

<div class="col-md-2">
<input type="number"
       name="stok"
       class="form-control"
       placeholder="Stok"
       required>
</div>

<div class="col-md-2">
<button type="submit"
        name="tambah"
        class="btn btn-primary w-100">
Tambah
</button>
</div>

</div>

</form>

</div>


<!-- TABEL -->
<div class="card-box">

<table class="table table-bordered table-hover">

<thead>
<tr>
    <th>No</th>
    <th>Judul</th>
    <th>Penulis</th>
    <th>Kategori</th>
    <th>Stok</th>
    <th>Status</th>
    <th width="180">Aksi</th>
</tr>
</thead>

<tbody>

<?php
$no = 1;

$data = mysqli_query($conn,"
    SELECT * FROM books
    ORDER BY id DESC
");

while($d = mysqli_fetch_array($data)){
?>

<tr>

<td><?= $no++ ?></td>

<td><?= $d['judul']; ?></td>

<td><?= $d['penulis']; ?></td>

<td><?= $d['kategori']; ?></td>

<td><?= $d['stok']; ?></td>

<td>

<?php if($d['stok'] > 0){ ?>

<span class="badge bg-success">
Tersedia
</span>

<?php } else { ?>

<span class="badge bg-danger">
Habis
</span>

<?php } ?>

</td>

<td>

<div class="action">

<!-- EDIT -->
<a href="edit_buku.php?id=<?= $d['id']; ?>"
   class="btn btn-warning btn-sm">

Edit

</a>

<!-- HAPUS -->
<a href="?hapus=<?= $d['id']; ?>"
   onclick="return confirm('Hapus buku?')"
   class="btn btn-danger btn-sm">

Hapus

</a>

</div>

</td>

</tr>

<?php } ?>

</tbody>
</table>

</div>

</div>
</div>

</body>
</html>
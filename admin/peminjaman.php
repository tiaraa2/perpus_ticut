<?php
include '../koneksi.php';

// ambil id buku dari koleksi
$id_buku = isset($_GET['id']) ? $_GET['id'] : '';

// ambil data buku kalau ada id
if($id_buku != ''){
    $buku = mysqli_query($conn,"
        SELECT * FROM books WHERE id='$id_buku'
    ");
    $bk = mysqli_fetch_array($buku);
}

// PROSES PINJAM
if(isset($_POST['pinjam'])){
    $nama = $_POST['nama'];

    mysqli_query($conn,"
        INSERT INTO peminjaman
        (id_buku, nama_peminjam, tanggal_pinjam, status)
        VALUES
        ('$id_buku','$nama',NOW(),'dipinjam')
    ");

    // kurangi stok
    mysqli_query($conn,"
        UPDATE books 
        SET stok = stok - 1 
        WHERE id='$id_buku'
    ");

    header("Location: peminjaman.php");
    exit;
}

// PROSES KEMBALI
if(isset($_GET['kembali'])){
    $id = $_GET['kembali'];

    // ambil id buku dulu
    $ambil = mysqli_query($conn,"
        SELECT * FROM peminjaman WHERE id='$id'
    ");
    $p = mysqli_fetch_array($ambil);

    // update status
    mysqli_query($conn,"
        UPDATE peminjaman 
        SET status='kembali'
        WHERE id='$id'
    ");

    // balikin stok
    mysqli_query($conn,"
        UPDATE books 
        SET stok = stok + 1 
        WHERE id='".$p['id_buku']."'
    ");

    header("Location: peminjaman.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Peminjaman</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f4f6f9;
    font-family:'Segoe UI';
}

.wrapper{display:flex;}

/* SIDEBAR */
.sidebar{
    width:240px;
    background:white;
    height:100vh;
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
    padding:10px;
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

.card{
    border-radius:12px;
}

/* TABLE */
.table{
    background:white;
    border-radius:12px;
    overflow:hidden;
}
</style>
</head>

<body>

<div class="wrapper">

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="logo">📚 BookNest</div>

    <div class="menu">
        <a href="index.php">Dashboard</a>
        <a href="buku.php">Data Buku</a>
        <a href="kategori.php">Kategori</a>
        <a href="peminjaman.php" class="active">Peminjaman</a>
        <a href="../index.php">Keluar</a>
    </div>
</div>

<!-- CONTENT -->
<div class="content">

<h3 class="mb-4">Peminjaman Buku</h3>

<!-- FORM PINJAM -->
<?php if($id_buku != '' && !empty($bk)){ ?>

<div class="card p-3 mb-4">
    <h5>Pinjam Buku</h5>

    <p><b><?= $bk['judul'] ?></b></p>
    <p>Stok: <?= $bk['stok'] ?></p>

    <?php if($bk['stok'] > 0){ ?>
    <form method="POST">
        <input type="text" name="nama" class="form-control mb-2" placeholder="Nama Peminjam" required>

        <button name="pinjam" class="btn btn-primary">
            Pinjam Sekarang
        </button>
    </form>
    <?php } else { ?>
        <div class="text-danger">Stok habis</div>
    <?php } ?>

</div>

<?php } ?>

<!-- TABEL -->
<table class="table table-bordered table-hover">
<thead class="table-light">
<tr>
    <th>No</th>
    <th>Judul Buku</th>
    <th>Nama Peminjam</th>
    <th>Tanggal</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>
</thead>

<tbody>

<?php
$no = 1;

$data = mysqli_query($conn,"
    SELECT p.*, b.judul
    FROM peminjaman p
    LEFT JOIN books b ON p.id_buku = b.id
    ORDER BY p.id DESC
");

while($d = mysqli_fetch_array($data)){
?>

<tr>
<td><?= $no++ ?></td>

<td>
<?= !empty($d['judul']) ? $d['judul'] : '<i>Tidak ditemukan</i>' ?>
</td>

<td><?= $d['nama_peminjam'] ?></td>
<td><?= $d['tanggal_pinjam'] ?></td>

<td>
<?php if($d['status']=='kembali'){ ?>
    <span class="badge bg-success">Dikembalikan</span>
<?php } else { ?>
    <span class="badge bg-danger">Dipinjam</span>
<?php } ?>
</td>

<td>
<?php if($d['status']=='dipinjam'){ ?>
    <a href="?kembali=<?= $d['id'] ?>" 
       class="btn btn-success btn-sm">
       Kembalikan
    </a>
<?php } ?>
</td>

</tr>

<?php } ?>

</tbody>
</table>

</div>
</div>

</body>
</html>
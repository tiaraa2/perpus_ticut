<?php
include 'koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($conn,"
    SELECT * FROM books WHERE id='$id'
");

$d = mysqli_fetch_array($data);

// proses pinjam
if(isset($_POST['pinjam'])){
    $nama = $_POST['nama'];

    mysqli_query($conn,"
        INSERT INTO peminjaman
        (id_buku, nama_peminjam, tanggal_pinjam, status)
        VALUES
        ('$id','$nama',NOW(),'dipinjam')
    ");

    // kurangi stok
    mysqli_query($conn,"
        UPDATE books SET stok = stok - 1 WHERE id='$id'
    ");

    header("Location: detail.php?id=$id");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Detail Buku</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{background:#f1f5f9;font-family:'Segoe UI';}
.container{padding:40px;}
.card{
    border-radius:15px;
    padding:25px;
}
img{
    width:100%;
    height:300px;
    object-fit:cover;
    border-radius:10px;
}
.status{
    padding:6px 12px;
    border-radius:20px;
    font-size:13px;
}
.tersedia{background:#dcfce7;color:#16a34a;}
.dipinjam{background:#fee2e2;color:#dc2626;}
</style>
</head>

<body>

<div class="container">

<a href="index.php" class="btn btn-secondary mb-3">← Kembali</a>

<div class="card">
<div class="row">

<div class="col-md-4">
    <?php
    $foto = !empty($d['foto'])
        ? "upload/".$d['foto']
        : "https://via.placeholder.com/300x200";
    ?>
    <img src="<?= $foto ?>">
</div>

<div class="col-md-8">

<h3><?= $d['judul'] ?></h3>
<p>Penulis: <?= $d['penulis'] ?></p>
<p>Kategori: <?= $d['kategori'] ?></p>
<p>Stok: <?= $d['stok'] ?></p>

<?php if($d['stok'] > 0){ ?>
    <span class="status tersedia">Tersedia</span>
<?php } else { ?>
    <span class="status dipinjam">Dipinjam</span>
<?php } ?>

<hr>

<?php if($d['stok'] > 0){ ?>
<form method="POST">
    <input type="text" name="nama" class="form-control mb-2" placeholder="Nama kamu" required>
    <button name="pinjam" class="btn btn-primary">
        Pinjam Buku
    </button>
</form>
<?php } else { ?>
    <div class="text-danger">Buku sedang tidak tersedia</div>
<?php } ?>

</div>

</div>
</div>

</div>

</body>
</html>
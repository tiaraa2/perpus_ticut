<?php
include 'koneksi.php';

$id = $_GET['id'];

// ambil data buku
$buku = mysqli_fetch_array(mysqli_query($conn,"
    SELECT * FROM books WHERE id='$id'
"));

// proses pinjam
if(isset($_POST['pinjam'])){

    $nama = $_POST['nama'];

    // simpan ke peminjaman
    mysqli_query($conn,"
        INSERT INTO peminjaman
        (id_buku, nama_peminjam, tanggal_pinjam, status)
        VALUES
        ('$id','$nama',NOW(),'dipinjam')
    ");

    // kurangi stok
    mysqli_query($conn,"
        UPDATE books
        SET stok = stok - 1
        WHERE id='$id'
    ");

    header("Location: koleksi.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Pinjam Buku</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f6f8fb;
    font-family:'Segoe UI';
}

/* CONTAINER */
.box{
    max-width:900px;
    margin:50px auto;
    background:white;
    border-radius:20px;
    padding:30px;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
    display:flex;
    gap:30px;
}

/* GAMBAR */
.book-img{
    width:220px;
    aspect-ratio:2/3;
    object-fit:cover;
    border-radius:12px;
}

/* DETAIL */
.title{
    font-size:20px;
    font-weight:600;
}

.author{
    color:#777;
    margin-bottom:10px;
}

/* STATUS */
.badge{
    padding:6px 12px;
    border-radius:50px;
    font-size:12px;
}

.available{
    background:#dcfce7;
    color:#166534;
}

.borrowed{
    background:#fee2e2;
    color:#991b1b;
}

/* FORM */
.form-control{
    border-radius:10px;
}

/* BUTTON */
.btn-pinjam{
    background:#2563eb;
    color:white;
    border:none;
    padding:10px;
    border-radius:10px;
    width:100%;
}

.btn-pinjam:hover{
    background:#1d4ed8;
}
</style>

</head>

<body>

<div class="box">

<!-- GAMBAR -->
<?php
$gambar = !empty($buku['foto'])
    ? "upload/".$buku['foto']
    : "https://via.placeholder.com/300x400";
?>

<img src="<?= $gambar ?>" class="book-img">

<!-- DETAIL -->
<div style="flex:1">

<div class="title"><?= $buku['judul'] ?></div>
<div class="author"><?= $buku['penulis'] ?></div>

<?php if($buku['stok'] > 0){ ?>
    <span class="badge available">Tersedia</span>
<?php } else { ?>
    <span class="badge borrowed">Dipinjam</span>
<?php } ?>

<hr>

<?php if($buku['stok'] > 0){ ?>

<form method="POST">

<label>Nama Kamu</label>
<input type="text" name="nama" class="form-control mb-3" required>

<button name="pinjam" class="btn-pinjam">
    Pinjam Buku
</button>

</form>

<?php } else { ?>

<div class="alert alert-danger mt-3">
    Buku sedang tidak tersedia
</div>

<?php } ?>

</div>

</div>

</body>
</html>
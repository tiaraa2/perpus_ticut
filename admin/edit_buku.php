<?php
include '../koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($conn,"SELECT * FROM books WHERE id='$id'");
$d = mysqli_fetch_array($data);

if(isset($_POST['update'])){

    $judul    = $_POST['judul'];
    $penulis  = $_POST['penulis'];
    $kategori = $_POST['kategori'];
    $stok     = $_POST['stok'];

    // default foto lama
    $foto = $d['foto'];

    // upload foto baru
    if($_FILES['foto']['name'] != ''){

        // bikin folder upload otomatis
        if(!is_dir("../upload")){
            mkdir("../upload",0777,true);
        }

        $namaFoto = time().$_FILES['foto']['name'];
        $tmp      = $_FILES['foto']['tmp_name'];

        move_uploaded_file($tmp, "../upload/".$namaFoto);

        $foto = $namaFoto;
    }

    mysqli_query($conn,"
        UPDATE books SET

        judul    ='$judul',
        penulis  ='$penulis',
        kategori ='$kategori',
        stok     ='$stok',
        foto     ='$foto'

        WHERE id='$id'
    ");

    header("Location: buku.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Buku</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f4f6f9;
    font-family:'Segoe UI',sans-serif;
}

.card{
    max-width:700px;
    margin:auto;
    margin-top:40px;
    border:none;
    border-radius:18px;
    padding:30px;
    box-shadow:0 5px 20px rgba(0,0,0,0.05);
}

.preview{
    width:120px;
    height:160px;
    object-fit:cover;
    border-radius:10px;
    border:1px solid #ddd;
}
</style>

</head>
<body>

<div class="card">

<h3 class="mb-4">Edit Buku</h3>

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">
<label>Judul</label>
<input type="text"
       name="judul"
       class="form-control"
       value="<?= $d['judul']; ?>"
       required>
</div>

<div class="mb-3">
<label>Penulis</label>
<input type="text"
       name="penulis"
       class="form-control"
       value="<?= $d['penulis']; ?>"
       required>
</div>

<div class="mb-3">
<label>Kategori</label>
<input type="text"
       name="kategori"
       class="form-control"
       value="<?= $d['kategori']; ?>">
</div>

<div class="mb-3">
<label>Stok</label>
<input type="number"
       name="stok"
       class="form-control"
       value="<?= $d['stok']; ?>">
</div>

<div class="mb-3">

<label>Foto Saat Ini</label><br>

<?php if(!empty($d['foto'])){ ?>

<img src="../upload/<?= $d['foto']; ?>"
     class="preview">

<?php } ?>

</div>

<div class="mb-3">
<label>Upload Foto Baru</label>
<input type="file"
       name="foto"
       class="form-control">
</div>

<button type="submit"
        name="update"
        class="btn btn-primary">

Update

</button>

<a href="buku.php"
   class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</body>
</html>
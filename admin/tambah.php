<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}
include '../koneksi.php';

// proses tambah
if(isset($_POST['simpan'])){
    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $status = $_POST['status'];

    $gambar = "default.jpg"; // default

    // upload gambar
    if(!empty($_FILES['gambar']['name'])){
        $folder = "../assets/img/";

        if(!is_dir($folder)){
            mkdir($folder, 0777, true);
        }

        $nama = $_FILES['gambar']['name'];
        $tmp = $_FILES['gambar']['tmp_name'];

        $gambar = time().'_'.str_replace(' ', '_', $nama);

        move_uploaded_file($tmp, $folder.$gambar);
    }

    mysqli_query($conn, "INSERT INTO books (judul, penulis, status, gambar)
    VALUES ('$judul','$penulis','$status','$gambar')");

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Buku</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        body{
            font-family:'Poppins',sans-serif;
            background:#f5f7fb;
        }

        .navbar-custom{
            background:white;
            box-shadow:0 5px 20px rgba(0,0,0,0.05);
        }

        .logo{
            font-weight:600;
            color:#4A90E2;
            font-size:20px;
        }

        .card{
            border:none;
            border-radius:15px;
            box-shadow:0 10px 20px rgba(0,0,0,0.05);
        }

        .btn-primary{
            background:#4A90E2;
            border:none;
        }

        .btn-primary:hover{
            background:#357ABD;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-custom px-4">
    <div class="container-fluid">
        <div class="logo">📚 Perpus Digital</div>
        <a href="index.php" class="btn btn-secondary ms-auto">Kembali</a>
    </div>
</nav>

<div class="container mt-5">

    <div class="card p-4">
        <h5 class="mb-4">➕ Tambah Buku</h5>

        <!-- WAJIB enctype -->
        <form method="POST" enctype="multipart/form-data">

            <div class="mb-3">
                <label>Judul</label>
                <input type="text" name="judul" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Penulis</label>
                <input type="text" name="penulis" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="tersedia">Tersedia</option>
                    <option value="dipinjam">Dipinjam</option>
                </select>
            </div>

            <div class="mb-3">
                <label>Upload Gambar</label>
                <input type="file" name="gambar" class="form-control">
            </div>

            <button name="simpan" class="btn btn-primary">Simpan</button>
            <a href="index.php" class="btn btn-secondary">Batal</a>

        </form>

    </div>

</div>

</body>
</html>
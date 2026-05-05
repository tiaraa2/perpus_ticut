<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:#f4f6f9;
            font-family:'Segoe UI',sans-serif;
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

        .topbar{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:25px;
        }

        /* CARD */
        .card-box{
            background:white;
            padding:20px;
            border-radius:12px;
            box-shadow:0 5px 15px rgba(0,0,0,0.05);
        }

        .card-title{
            font-size:13px;
            color:#888;
        }

        .card-value{
            font-size:22px;
            font-weight:700;
        }

        /* LIST */
        .list-item{
            display:flex;
            justify-content:space-between;
            margin-bottom:12px;
        }

        .badge{
            font-size:10px;
            padding:4px 10px;
            border-radius:50px;
        }

        .badge-warning{
            background:#fef3c7;
            color:#92400e;
        }

    </style>
</head>

<body>

<div class="wrapper">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <div class="logo">📚 BookNest</div>

        <div class="menu">
            <a href="dashboard.php" class="active">Dashboard</a>
            <a href="buku.php">Data Buku</a>
            <a href="kategori.php">Kategori</a>
            <a href="peminjaman.php">Peminjaman</a>
            <a href="#">Laporan</a>
            <a href="#">Pengguna</a>
            <a href="#">Pengaturan</a>
        </div>
    </div>

    <!-- CONTENT -->
    <div class="content">

        <!-- TOP -->
        <div class="topbar">
            <h4>Dashboard</h4>
            <span>Halo, Admin 👋</span>
        </div>

        <?php
        $total = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM books"));
        $tersedia = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM books WHERE status='tersedia'"));
        $dipinjam = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM books WHERE status='dipinjam'"));
        $kategori = mysqli_num_rows(mysqli_query($conn,"SELECT DISTINCT kategori FROM books"));
        ?>

        <!-- CARD ATAS -->
        <div class="row g-3 mb-4">

            <div class="col-md-3">
                <div class="card-box">
                    <div class="card-title">Total Buku</div>
                    <div class="card-value"><?= $total ?></div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card-box">
                    <div class="card-title">Buku Tersedia</div>
                    <div class="card-value"><?= $tersedia ?></div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card-box">
                    <div class="card-title">Buku Dipinjam</div>
                    <div class="card-value"><?= $dipinjam ?></div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card-box">
                    <div class="card-title">Total Kategori</div>
                    <div class="card-value"><?= $kategori ?></div>
                </div>
            </div>

        </div>

        <!-- BAWAH -->
        <div class="row g-4">

            <!-- STATISTIK (SIMPLE) -->
            <div class="col-md-7">
                <div class="card-box">
                    <b>Statistik Peminjaman</b>
                    <p class="text-muted">Grafik bisa ditambahkan nanti (chart.js)</p>
                </div>
            </div>

            <!-- PEMINJAMAN TERBARU -->
            <div class="col-md-5">
                <div class="card-box">
                    <b>Peminjaman Terbaru</b>
                    <hr>

                    <?php
                    $data = mysqli_query($conn,"SELECT * FROM books WHERE status='dipinjam' ORDER BY id DESC LIMIT 5");
                    while($d = mysqli_fetch_array($data)){
                    ?>

                    <div class="list-item">
                        <div>
                            <b><?= $d['judul'] ?></b><br>
                            <small><?= $d['penulis'] ?></small>
                        </div>
                        <span class="badge badge-warning">Dipinjam</span>
                    </div>

                    <?php } ?>

                </div>
            </div>

        </div>

    </div>

</div>

</body>
</html>
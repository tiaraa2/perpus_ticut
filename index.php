<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Beranda</title>

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FONT -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        body{
            font-family:'Outfit',sans-serif;
            background:#f1f5f9;
        }

        .navbar{
    background:white;
    padding:15px 60px; /* ini yang bikin sama */
    box-shadow:0 6px 25px rgba(0,0,0,0.05);
}

.logo{
    font-weight:700;
    font-size:24px; /* tadinya 20px */
    color:#2563eb;
    text-decoration:none;
}

.nav-link{
    color:#555 !important;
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

        /* HERO */
        .hero{
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:40px;
            margin-top:40px;
        }

        .hero-text{
            flex:1;
            max-width:650px;
        }

        .hero-text h1{
            font-size:34px;
            font-weight:700;
        }

        .hero-text span{
            color:#2563eb;
        }

        .hero-text p{
            color:#666;
            font-size:14px;
        }

        /* SEARCH (🔥 DIPANJANGIN) */
        .search-box{
            margin-top:20px;
            display:flex;
            background:white;
            border-radius:50px;
            padding:16px 20px;
            width:100%;
            max-width:650px;
            box-shadow:0 10px 25px rgba(0,0,0,0.06);
        }

        .search-box input{
            border:none;
            background:none;
            flex:1;
            outline:none;
        }

        .btn-search{
            background:#2563eb;
            color:white;
            border:none;
            border-radius:50px;
            padding:8px 18px;
        }

        /* IMAGE */
        .hero img{
            width:380px;
        }

        /* STATS */
        .stats{
            margin-top:25px;
        }

        .stat-card{
            background:white;
            border-radius:18px;
            padding:15px;
            text-align:center;
            box-shadow:0 8px 20px rgba(0,0,0,0.05);
        }

        .stat-card h4{
            color:#2563eb;
            font-weight:700;
        }

        .stat-card small{
            color:#777;
        }

        /* KATEGORI */
        .kategori-box{
            background:white;
            border-radius:20px;
            padding:15px;
            text-align:center;
            transition:0.3s;
            cursor:pointer;
            text-decoration:none;
            color:black;
            display:block;
        }

        .kategori-box:hover{
            transform:translateY(-5px);
            box-shadow:0 10px 25px rgba(0,0,0,0.08);
        }

        .kategori-icon{
            font-size:24px;
            margin-bottom:8px;
        }

        .kategori-box small{
            color:#777;
        }

        /* RESPONSIVE */
        @media(max-width:768px){
            .hero{
                flex-direction:column;
                text-align:center;
            }

            .hero img{
                width:260px;
            }

            .search-box{
                margin:auto;
            }
        }
    </style>
</head>

<body>

<nav class="navbar">
    <div class="container d-flex justify-content-between align-items-center">

        <!-- LOGO (LOGIN ADMIN HIDDEN) -->
        <a href="#" class="logo" ondblclick="window.location='admin/login.php'">
            📚 Perpus Digital
        </a>

        <div class="nav-menu">
            <a href="index.php" class="nav-link active">Beranda</a>
            <a href="koleksi.php" class="nav-link">Koleksi</a>
            <a href="kategori.php" class="nav-link">Kategori</a>
        </div>

    </div>
</nav>

<!-- HERO -->
<div class="container">

    <div class="hero">

        <div class="hero-text">
            <h1>
                Cari Buku yang Kamu Butuhkan,<br>
                <span>Lebih Mudah & Cepat</span>
            </h1>

            <p>Temukan buku favorit kamu 📚</p>

            <!-- SEARCH -->
            <form method="GET" action="koleksi.php" class="search-box">
                <input type="text" name="cari" placeholder="Cari judul buku...">
                <button class="btn-search">Cari</button>
            </form>

            <!-- STATS -->
            <div class="row stats">
                <?php
                $total = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM books"));
                $tersedia = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM books WHERE status='tersedia'"));
                $dipinjam = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM books WHERE status='dipinjam'"));
                ?>

                <div class="col-4">
                    <div class="stat-card">
                        <h4><?= $total ?></h4>
                        <small>Total Buku</small>
                    </div>
                </div>

                <div class="col-4">
                    <div class="stat-card">
                        <h4><?= $tersedia ?></h4>
                        <small>Tersedia</small>
                    </div>
                </div>

                <div class="col-4">
                    <div class="stat-card">
                        <h4><?= $dipinjam ?></h4>
                        <small>Dipinjam</small>
                    </div>
                </div>
            </div>

        </div>

        <!-- GAMBAR BAGUS -->
        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135755.png">

    </div>

</div>

<!-- KATEGORI -->
<div class="container mt-5 pb-5">

    <h5 class="fw-bold mb-3">Kategori Populer</h5>

    <div class="row g-3">

    <?php
    $kategori = [
        ["Fiksi","📘"],
        ["Non-Fiksi","📗"],
        ["Komik","📕"],
        ["Sejarah","📜"],
        ["Pelajar","📙"],
        ["Lainnya","✨"]
    ];

    foreach($kategori as $k){
        $count = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM books WHERE kategori='$k[0]'"));
    ?>

        <div class="col-md-2 col-4">
            <a href="kategori_detail.php?kategori=<?= $k[0] ?>" class="kategori-box">
                <div class="kategori-icon"><?= $k[1] ?></div>
                <div><?= $k[0] ?></div>
                <small><?= $count ?> buku</small>
            </a>
        </div>

    <?php } ?>

    </div>
</div>

</body>
</html>
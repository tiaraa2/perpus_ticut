<?php
include '../koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body{
    margin:0;
    background:#f4f6f9;
    font-family:'Segoe UI',sans-serif;
}

.wrapper{display:flex;}

/* SIDEBAR */
.sidebar{
    width:240px;
    height:100vh;
    background:white;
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
    padding:12px;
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

.title{
    font-size:20px;
    font-weight:600;
    margin-bottom:20px;
}

/* CARD */
.card-box{
    background:white;
    padding:20px;
    border-radius:12px;
    box-shadow:0 5px 15px rgba(0,0,0,0.05);
}
</style>
</head>

<body>

<div class="wrapper">

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="logo">📚 Admin Panel</div>

    <div class="menu">
        <a href="index.php" class="active">Dashboard</a>
        <a href="buku.php">Data Buku</a>
        <a href="kategori.php">Kategori</a>
        <a href="peminjaman.php">Peminjaman</a>
        <a href="logout.php">Keluar</a>
    </div>
</div>

<!-- CONTENT -->
<div class="content">

<div class="title">Dashboard</div>

<div class="row">

<?php
$total = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as jml FROM books"))['jml'];
$kategori = mysqli_num_rows(mysqli_query($conn,"SELECT DISTINCT kategori FROM books"));
?>

<div class="col-md-3 mb-3">
    <div class="card-box">
        <small>Total Buku</small>
        <h4><?= $total ?></h4>
    </div>
</div>

<div class="col-md-3 mb-3">
    <div class="card-box">
        <small>Total Kategori</small>
        <h4><?= $kategori ?></h4>
    </div>
</div>

<div class="col-md-3 mb-3">
    <div class="card-box">
        <small>Buku Dipinjam</small>
        <h4>0</h4>
    </div>
</div>

<div class="col-md-3 mb-3">
    <div class="card-box">
        <small>Status</small>
        <h4>Aktif</h4>
    </div>
</div>

</div>

<!-- GRAFIK + PEMINJAMAN -->
<div class="row mt-4">

<!-- KIRI (GRAFIK) -->
<div class="col-md-8">
    <div class="card-box">
        <h6>Statistik Peminjaman</h6>
        <canvas id="chart"></canvas>
    </div>
</div>

<!-- KANAN (PEMINJAMAN TERBARU) -->
<div class="col-md-4">
    <div class="card-box">
        <h6>Peminjaman Terbaru</h6>

        <?php
        $data = mysqli_query($conn,"
            SELECT p.*, b.judul 
            FROM peminjaman p
            JOIN books b ON p.id_buku = b.id
            ORDER BY p.id DESC
            LIMIT 5
        ");

        if(mysqli_num_rows($data) > 0){
            while($d = mysqli_fetch_array($data)){
        ?>

        <div class="mt-3">
            <b><?= $d['judul'] ?></b><br>
            <small><?= $d['nama_peminjam'] ?></small>
        </div>

        <?php 
            }
        } else {
            echo "<small>Belum ada peminjaman</small>";
        }
        ?>

    </div>
</div>

</div>

</div>
</div>

<!-- SCRIPT GRAFIK -->
<script>
new Chart(document.getElementById('chart'), {
    type: 'line',
    data: {
        labels: ['Jan','Feb','Mar','Apr','Mei','Jun','Jul'],
        datasets: [{
            data: [10,20,15,25,30,28,35],
            borderColor:'#2563eb',
            backgroundColor:'rgba(37,99,235,0.1)',
            fill:true,
            tension:0.4
        }]
    },
    options: {
        plugins:{ legend:{display:false} }
    }
});
</script>

</body>
</html>
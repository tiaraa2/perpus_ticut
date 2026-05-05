<?php
session_start();
include 'koneksi.php';

if(isset($_POST['login'])){
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $data = mysqli_query($conn, "SELECT * FROM admin WHERE username='$user' AND password='$pass'");

    if(mysqli_num_rows($data) > 0){
        $_SESSION['admin'] = $user;
        header("Location: index.php");
        exit;
    } else {
        $error = "Login gagal 😢";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Admin</title>

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FONT -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        body{
            font-family:'Poppins',sans-serif;
            background:#f5f7fb;
        }

        /* NAVBAR SAMA */
        .navbar-custom{
            background:white;
            box-shadow:0 5px 20px rgba(0,0,0,0.05);
        }

        .logo{
            font-weight:600;
            color:#4A90E2;
            font-size:20px;
        }

        /* LOGIN CARD */
        .login-box{
            max-width:400px;
            margin:80px auto;
            background:white;
            padding:30px;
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

<!-- ✅ NAVBAR (SAMA PERSIS BERANDA) -->
<nav class="navbar navbar-expand-lg navbar-custom px-4">
    <div class="container-fluid">
        <div class="logo">📚 Perpus Digital</div>
    </div>
</nav>

<!-- LOGIN -->
<div class="login-box">

    <h5 class="mb-3 text-center">Login Admin</h5>

    <?php if(isset($error)){ ?>
        <div class="alert alert-danger"><?= $error; ?></div>
    <?php } ?>

    <form method="POST">
        <input type="text" name="username" class="form-control mb-3" placeholder="Username" required>
        <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

        <button name="login" class="btn btn-primary w-100">Masuk</button>
    </form>

</div>

</body>
</html>
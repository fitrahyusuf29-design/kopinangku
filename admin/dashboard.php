<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

include '../koneksi.php';

$totalMenu = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM menu")
);

$totalGambar = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM menu WHERE gambar IS NOT NULL AND gambar != ''")
);

$totalAdmin = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM admin")
);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Dashboard Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    margin:0;
    background:#f5f6fa;
    font-family:Arial, sans-serif;
}

.sidebar{
    width:250px;
    height:100vh;
    position:fixed;
    left:0;
    top:0;
    background:#1e272e;
    overflow:auto;
}

.logo{
    color:white;
    text-align:center;
    padding:25px;
    font-size:24px;
    font-weight:bold;
    border-bottom:1px solid rgba(255,255,255,.1);
}

.sidebar a{
    display:block;
    color:white;
    text-decoration:none;
    padding:15px 25px;
    transition:.3s;
}

.sidebar a:hover{
    background:#2f3640;
}

.main{
    margin-left:250px;
    padding:30px;
}

.card-dashboard{
    border:none;
    border-radius:20px;
    color:white;
    overflow:hidden;
    transition:.3s;
}

.card-dashboard:hover{
    transform:translateY(-5px);
}

.card1{
    background:linear-gradient(135deg,#0d6efd,#4f8dfd);
}

.card2{
    background:linear-gradient(135deg,#198754,#4cd97b);
}

.card3{
    background:linear-gradient(135deg,#212529,#495057);
}

.table-box{
    background:white;
    padding:20px;
    border-radius:20px;
    box-shadow:0 5px 15px rgba(0,0,0,.08);
}

.menu-img{
    width:60px;
    height:60px;
    object-fit:cover;
    border-radius:10px;
}

</style>
</head>

<body>

<div class="sidebar">

    <div class="logo">
        ☕ KOPI nangku
    </div>

    <a href="dashboard.php">
        📊 Dashboard
    </a>

    <a href="menu.php">
        ☕ Kelola Menu
    </a>

    <a href="tambah.php">
        ➕ Tambah Menu
    </a>

    <a href="../index.php" target="_blank">
        🌐 Lihat Website
    </a>

    <a href="logout.php">
        🚪 Logout
    </a>

</div>

<div class="main">

    <h1 class="mb-2">
        Dashboard Admin
    </h1>

    <p class="text-secondary mb-4">
        Selamat datang di panel administrasi KOPI nangku.
    </p>

    <div class="row g-4">

        <div class="col-md-4">

            <div class="card card-dashboard card1">

                <div class="card-body">

                    <h5>Total Menu</h5>

                    <h1>
                        <?= $totalMenu ?>
                    </h1>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card card-dashboard card2">

                <div class="card-body">

                    <h5>Total Gambar</h5>

                    <h1>
                        <?= $totalGambar ?>
                    </h1>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card card-dashboard card3">

                <div class="card-body">

                    <h5>Total Admin</h5>

                    <h1>
                        <?= $totalAdmin ?>
                    </h1>

                </div>

            </div>

        </div>

    </div>

    <div class="table-box mt-5">

        <h3 class="mb-4">
            Menu Terbaru
        </h3>

        <table class="table table-bordered align-middle">

            <tr>
                <th>Gambar</th>
                <th>Nama Menu</th>
                <th>Harga</th>
            </tr>

            <?php

            $menuTerbaru = mysqli_query(
                $conn,
                "SELECT * FROM menu ORDER BY id DESC LIMIT 5"
            );

            while($row = mysqli_fetch_assoc($menuTerbaru)){
            ?>

            <tr>

                <td>

                    <?php if(!empty($row['gambar'])){ ?>

                    <img
                    src="../uploads/<?= $row['gambar'] ?>"
                    class="menu-img">

                    <?php } ?>

                </td>

                <td>
                    <?= $row['nama_menu'] ?>
                </td>

                <td>
                    Rp <?= number_format($row['harga'],0,',','.') ?>
                </td>

            </tr>

            <?php } ?>

        </table>

    </div>

</div>

</body>
</html>
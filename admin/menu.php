<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

include '../koneksi.php';

$cari = '';

if(isset($_GET['cari'])){
    $cari = mysqli_real_escape_string($conn, $_GET['cari']);
}

$data = mysqli_query($conn,"
SELECT * FROM menu
WHERE nama_menu LIKE '%$cari%'
ORDER BY id DESC
");

$totalMenu = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM menu")
);

$jmlMenu = $totalMenu;
?>

<!DOCTYPE html>

<html>
<head>
<meta charset="UTF-8">
<title>Kelola Menu</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

body{
    margin:0;
    background:#f5f6fa;
    font-family:'Segoe UI',sans-serif;
}

.sidebar{
    width:250px;
    height:100vh;
    position:fixed;
    left:0;
    top:0;
    background:#1e272e;
}

.logo{
    color:white;
    text-align:center;
    padding:25px;
    font-size:28px;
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

.active{
    background:#0d6efd;
}

.main{
    margin-left:250px;
    padding:30px;
}

.card-box{
    background:white;
    border-radius:20px;
    padding:25px;
    box-shadow:0 5px 15px rgba(0,0,0,.08);
}

.menu-img{
    width:80px;
    height:80px;
    object-fit:cover;
    border-radius:10px;
}

.table td{
    vertical-align:middle;
}

.badge-menu{
    float:right;
}

</style>

</head>
<body>

<div class="sidebar">


<div class="logo">
    ☕ KOPI nangku
</div>

<a href="dashboard.php">
    <i class="bi bi-speedometer2"></i>
    Dashboard
</a>

<a href="menu.php" class="active">
    <i class="bi bi-cup-hot"></i>
    Kelola Menu

    <span class="badge bg-light text-dark badge-menu">
        <?= $jmlMenu ?>
    </span>
</a>

<a href="tambah.php">
    <i class="bi bi-plus-circle"></i>
    Tambah Menu
</a>

<a href="../index.php" target="_blank">
    <i class="bi bi-globe"></i>
    Lihat Website
</a>

<a href="logout.php">
    <i class="bi bi-box-arrow-right"></i>
    Logout
</a>


</div>

<div class="main">

<?php if(isset($_GET['pesan'])){ ?>

<div class="alert alert-success alert-dismissible fade show">

    <?= $_GET['pesan']; ?>

    <button
    type="button"
    class="btn-close"
    data-bs-dismiss="alert">
    </button>

</div>

<?php } ?>


<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h1>Kelola Menu</h1>

        <p class="text-secondary mb-0">
            Kelola seluruh menu kopi yang tampil di website.
        </p>

    </div>

    <div class="d-flex gap-2">

        <a href="cetak.php"
           target="_blank"
           class="btn btn-danger">

            <i class="bi bi-file-earmark-pdf"></i>
            Cetak PDF

        </a>

        <a href="tambah.php"
           class="btn btn-success">

            <i class="bi bi-plus-circle"></i>
            Tambah Menu

        </a>

    </div>

</div>

<div class="card-box">

    <form method="GET" class="mb-3">

        <div class="input-group">

            <input
            type="text"
            name="cari"
            class="form-control"
            placeholder="Cari menu kopi..."
            value="<?= $cari ?>">

            <button class="btn btn-primary">
                <i class="bi bi-search"></i>
                Cari
            </button>

        </div>

    </form>

    <table class="table table-bordered table-hover">

        <thead>

        <tr>
            <th width="60">No</th>
            <th width="120">Gambar</th>
            <th>Nama Menu</th>
            <th width="180">Harga</th>
            <th width="180">Aksi</th>
        </tr>

        </thead>

        <tbody>

        <?php
        $no=1;

        while($row=mysqli_fetch_assoc($data)){
        ?>

        <tr>

            <td><?= $no++ ?></td>

            <td>

                <?php if(!empty($row['gambar'])){ ?>

                    <img
                    src="../uploads/<?= $row['gambar'] ?>"
                    class="menu-img">

                <?php }else{ ?>

                    <span class="text-danger">
                        Tidak ada gambar
                    </span>

                <?php } ?>

            </td>

            <td>

                <strong>
                    <?= $row['nama_menu'] ?>
                </strong>

                <br>

                <small class="text-secondary">
                    <?= $row['deskripsi'] ?>
                </small>

            </td>

            <td>

                <span class="badge bg-success fs-6">

                    Rp <?= number_format($row['harga'],0,',','.') ?>

                </span>

            </td>

            <td>

                <a
                href="edit.php?id=<?= $row['id'] ?>"
                class="btn btn-warning btn-sm">

                    <i class="bi bi-pencil-square"></i>

                </a>

                <a
                href="hapus.php?id=<?= $row['id'] ?>"
                class="btn btn-danger btn-sm"
                onclick="return confirm('Yakin hapus menu ini?')">

                    <i class="bi bi-trash"></i>

                </a>

            </td>

        </tr>

        <?php } ?>

        </tbody>

    </table>

</div>


</div>

</body>
</html>


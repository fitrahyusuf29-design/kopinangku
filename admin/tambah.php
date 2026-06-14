<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

include '../koneksi.php';

if(isset($_POST['simpan'])){

    $nama = $_POST['nama'];
    $deskripsi = $_POST['deskripsi'];
    $harga = $_POST['harga'];

    $gambar = $_FILES['gambar']['name'];

    if($gambar != ''){

        move_uploaded_file(
            $_FILES['gambar']['tmp_name'],
            "../uploads/".$gambar
        );
    }

    mysqli_query($conn,"
        INSERT INTO menu
        (nama_menu,deskripsi,harga,gambar)
        VALUES
        ('$nama','$deskripsi','$harga','$gambar')
    ");

    header("Location: menu.php?pesan=Data berhasil ditambahkan");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Tambah Menu</title>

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

.card-form{
    background:white;
    border-radius:20px;
    padding:30px;
    box-shadow:0 5px 15px rgba(0,0,0,.08);
}

.preview{
    width:200px;
    height:200px;
    object-fit:cover;
    border-radius:15px;
    border:1px solid #ddd;
    display:none;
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

    <a href="menu.php">
        <i class="bi bi-cup-hot"></i>
        Kelola Menu
    </a>

    <a href="tambah.php" class="active">
        <i class="bi bi-plus-circle"></i>
        Tambah Menu
    </a>

    <a href="profil.php">
        <i class="bi bi-person-circle"></i>
        Profil Admin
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

    <h1>Tambah Menu</h1>

    <p class="text-secondary">
        Tambahkan menu kopi baru ke website.
    </p>

    <div class="card-form">

        <form method="POST" enctype="multipart/form-data">

            <label>Nama Menu</label>

            <input
            type="text"
            name="nama"
            class="form-control mb-3"
            required>

            <label>Deskripsi</label>

            <textarea
            name="deskripsi"
            class="form-control mb-3"
            rows="4"
            required></textarea>

            <label>Harga</label>

            <input
            type="number"
            name="harga"
            class="form-control mb-3"
            required>

            <label>Gambar Menu</label>

            <input
            type="file"
            name="gambar"
            class="form-control mb-3"
            accept=".jpg,.jpeg,.png,.webp"
            onchange="previewImage(event)">

            <img id="preview" class="preview mb-3">

            <br>

            <button
            type="submit"
            name="simpan"
            class="btn btn-success">
                <i class="bi bi-save"></i>
                Simpan
            </button>

            <a
            href="menu.php"
            class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>

</div>

<script>

function previewImage(event){

    let img = document.getElementById('preview');

    img.src = URL.createObjectURL(event.target.files[0]);

    img.style.display = 'block';
}

</script>

</body>
</html>
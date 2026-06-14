```php
<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

include '../koneksi.php';

$id = $_GET['id'];

// Ambil data menu
$data = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT * FROM menu WHERE id='$id'"
    )
);

// Hapus gambar jika ada
if(!empty($data['gambar'])){

    $file = "../uploads/".$data['gambar'];

    if(file_exists($file)){
        unlink($file);
    }
}

// Hapus data dari database
mysqli_query(
    $conn,
    "DELETE FROM menu WHERE id='$id'"
);

header("Location: menu.php?pesan=Data berhasil dihapus");
exit;
?>
```

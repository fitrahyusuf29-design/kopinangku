<?php
$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "kopi_nangku"
);

if(!$conn){
    die("Koneksi gagal : " . mysqli_connect_error());
}
?>
<?php
include "../../config/koneksi.php";

$nama = $_POST['nama_kategori'];

// slug otomatis
$slug = strtolower(str_replace(' ', '-', $nama));

// validasi duplikat
$cek = mysqli_query($conn, "SELECT * FROM kategori WHERE nama_kategori='$nama'");
if(mysqli_num_rows($cek) > 0){
    die("Kategori sudah ada!");
}

mysqli_query($conn, "INSERT INTO kategori (nama_kategori, slug)
VALUES ('$nama','$slug')");

header("Location: index.php");
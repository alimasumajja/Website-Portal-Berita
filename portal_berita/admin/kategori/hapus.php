<?php
include "../../config/koneksi.php";

$id = $_GET['id'];

// cek relasi artikel
$cek = mysqli_query($conn, "SELECT * FROM artikel WHERE id_kategori=$id");

if(mysqli_num_rows($cek) > 0){
    die("Kategori masih digunakan oleh artikel!");
}

mysqli_query($conn, "DELETE FROM kategori WHERE id=$id");

header("Location: index.php");
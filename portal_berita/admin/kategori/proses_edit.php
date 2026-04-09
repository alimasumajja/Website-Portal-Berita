<?php
include "../../config/koneksi.php";

$id = $_POST['id'];
$nama = $_POST['nama_kategori'];

$slug = strtolower(str_replace(' ', '-', $nama));

mysqli_query($conn, "UPDATE kategori SET 
nama_kategori='$nama',
slug='$slug'
WHERE id=$id");

header("Location: index.php");
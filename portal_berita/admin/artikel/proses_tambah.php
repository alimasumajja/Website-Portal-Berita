<?php
include "../../config/koneksi.php";

$judul = $_POST['judul'];
$isi = $_POST['isi'];
$id_kategori = $_POST['id_kategori'];

$gambar = $_FILES['gambar']['name'];
$tmp = $_FILES['gambar']['tmp_name'];

move_uploaded_file($tmp, "../../gambar/".$gambar);

mysqli_query($conn, "INSERT INTO artikel 
(judul, isi, id_kategori, gambar) 
VALUES ('$judul','$isi','$id_kategori','$gambar')");

header("Location: index.php");
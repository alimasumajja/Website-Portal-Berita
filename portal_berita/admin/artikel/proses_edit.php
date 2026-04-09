<?php
include "../../config/koneksi.php";

$id = $_POST['id'];
$judul = $_POST['judul'];
$isi = $_POST['isi'];
$id_kategori = $_POST['id_kategori'];

if($_FILES['gambar']['name'] != ""){
    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];

    move_uploaded_file($tmp, "../../gambar/".$gambar);

    mysqli_query($conn, "UPDATE artikel SET
        judul='$judul',
        isi='$isi',
        id_kategori='$id_kategori',
        gambar='$gambar'
        WHERE id=$id
    ");
}else{
    mysqli_query($conn, "UPDATE artikel SET
        judul='$judul',
        isi='$isi',
        id_kategori='$id_kategori'
        WHERE id=$id
    ");
}

header("Location: index.php");
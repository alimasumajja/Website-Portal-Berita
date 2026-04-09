<?php
include $_SERVER['DOCUMENT_ROOT'] . "/portal_berita/config/koneksi.php";

$id = $_POST['id'];
$username = $_POST['username'];
$nama = $_POST['nama'];
$role = $_POST['role'];

if($_POST['password'] != ""){
    $password = md5($_POST['password']);
    mysqli_query($conn, "
    UPDATE staf SET 
    username='$username',
    password='$password',
    nama_lengkap='$nama',
    role='$role'
    WHERE id=$id
    ");
}else{
    mysqli_query($conn, "
    UPDATE staf SET 
    username='$username',
    nama_lengkap='$nama'
    WHERE id=$id
    ");
}

header("Location: index.php");
<?php
include $_SERVER['DOCUMENT_ROOT'] . "/portal_berita/config/koneksi.php";

$username = $_POST['username'];
$password = md5($_POST['password']);
$nama = $_POST['nama'];

// cek username
$cek = mysqli_query($conn, "SELECT * FROM staf WHERE username='$username'");
if(mysqli_num_rows($cek) > 0){
    die("Username sudah digunakan!");
}

mysqli_query($conn, "
INSERT INTO staf (username, password, nama_lengkap)
VALUES ('$username','$password','$nama')
");

header("Location: index.php");
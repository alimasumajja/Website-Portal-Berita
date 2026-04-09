<?php
session_start();
include '../config/koneksi.php';

$username = $_POST['username'];
$password = md5($_POST['password']);

$query = mysqli_query($conn, "SELECT * FROM staf WHERE username='$username' AND password='$password'");
$data  = mysqli_fetch_assoc($query);

if(mysqli_num_rows($query) > 0){
    $_SESSION['login'] = true;
    $_SESSION['username'] = $data['username'];
    $_SESSION['nama'] = $data['nama_lengkap'];
    
    header("Location: dashboard.php");
} else {
    $_SESSION['error'] = "Username atau password salah!";
    header("Location: login.php");
}
<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "portal_berita";

$conn = mysqli_connect($host, $user, $pass, $db);
$base_url = "http://localhost/portal_berita/";

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
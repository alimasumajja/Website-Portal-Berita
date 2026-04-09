<?php
include $_SERVER['DOCUMENT_ROOT'] . "/portal_berita/config/koneksi.php";

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM staf WHERE id=$id");

header("Location: index.php");
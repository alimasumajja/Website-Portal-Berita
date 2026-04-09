<?php
// PANGGIL KONEKSI DENGAN PATH AMAN
include $_SERVER['DOCUMENT_ROOT'] . "/portal_berita/config/koneksi.php";
?>

<div class="col-md-2 sidebar p-0">

    <h5 class="text-white text-center py-3 border-bottom">Admin Panel</h5>

    <a href="<?= $base_url ?>admin/dashboard.php" class="active">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>

    <a href="<?= $base_url ?>admin/artikel/index.php">
        <i class="bi bi-newspaper"></i> Artikel
    </a>

    <a href="<?= $base_url ?>admin/kategori/index.php">
        <i class="bi bi-tags"></i> Kategori
    </a>

    <a href="<?= $base_url ?>admin/trending.php">
        <i class="bi bi-fire"></i> Trending
    </a>

    <a href="<?= $base_url ?>admin/index.php">
        <i class="bi bi-people"></i> User/Admin
    </a>

    <a href="<?= $base_url ?>admin/logout.php" class="text-danger">
        <i class="bi bi-box-arrow-right"></i> Logout
    </a>

</div>
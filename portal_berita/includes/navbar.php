<?php
include $_SERVER['DOCUMENT_ROOT'] . "/portal_berita/config/koneksi.php";

$kategori = mysqli_query($conn, "SELECT * FROM kategori");
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
<div class="container">

<a class="navbar-brand" href="<?= $base_url ?>index.php">Portal Berita</a>

<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="navbarNav">

<ul class="navbar-nav ms-auto">

<form class="d-flex ms-3" method="GET" action="<?= $base_url ?>index.php">
    <input class="form-control me-2" type="search" name="search" placeholder="Cari berita..." required>
    <button class="btn btn-outline-light" type="submit">Cari</button>
</form>

<li class="nav-item">
    <a class="nav-link active" href="<?= $base_url ?>index.php">Home</a>
</li>

<!-- DROPDOWN KATEGORI -->
<li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle" href="<?= $base_url ?>page/kategori.php" role="button" data-bs-toggle="dropdown">
        Kategori
    </a>

    <ul class="dropdown-menu">
        <?php while($k = mysqli_fetch_assoc($kategori)): ?>
        <li>
            <a class="dropdown-item" href="<?= $base_url ?>page/kategori.php?slug=<?= $k['slug']; ?>">
                <?= $k['nama_kategori']; ?>
            </a>
        </li>
        <?php endwhile; ?>
    </ul>
</li>

<li class="nav-item">
    <a class="nav-link" href="<?= $base_url ?>page/trending.php">Trending</a>
</li>

<li class="nav-item">
    <a class="nav-link btn btn-primary text-white px-3 ms-2" href="<?= $base_url?>admin/login.php">
        Login
    </a>
</li>

</ul>

</div>
</div>
</nav>
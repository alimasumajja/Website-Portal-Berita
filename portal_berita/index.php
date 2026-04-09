<?php
include $_SERVER['DOCUMENT_ROOT'] . "/portal_berita/config/koneksi.php";

// ambil kategori untuk dropdown
$kategori = mysqli_query($conn, "SELECT * FROM kategori");

// headline
$headline = mysqli_query($conn, "
SELECT * FROM artikel ORDER BY created_at DESC LIMIT 5
");

$keyword = $_GET['search'] ?? '';

// trending
$trending = mysqli_query($conn, "
SELECT * FROM artikel ORDER BY views DESC LIMIT 6
");

// berita utama
if($keyword != ''){
    $utama = mysqli_query($conn, "
    SELECT artikel.*, kategori.nama_kategori 
    FROM artikel
    LEFT JOIN kategori ON artikel.id_kategori = kategori.id
    WHERE artikel.judul LIKE '%$keyword%' 
    OR artikel.isi LIKE '%$keyword%' 
    OR kategori.nama_kategori LIKE '%$keyword%'
    ORDER BY artikel.created_at DESC
    ");
}else{
    $utama = mysqli_query($conn, "
    SELECT * FROM artikel 
    ORDER BY created_at DESC 
    LIMIT 6
    ");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Portal Berita</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
.card img {
    transition: 0.3s;
}
.card:hover img {
    transform: scale(1.05);
}
</style>
</head>

<body>

<!-- 🔥 NAVBAR -->
<?php
include $_SERVER['DOCUMENT_ROOT'] . "/portal_berita/includes/navbar.php";
?>

<!-- 🔥 CONTENT -->
<div class="container mt-4">

<!-- TRENDING -->
<div class="row mb-4">
<?php while($t = mysqli_fetch_assoc($trending)): ?>
<div class="col-md-2 col-6 mb-3">
<div class="card border-0">
<img src="gambar/<?= $t['gambar']; ?>" class="card-img-top rounded" style="height:100px; object-fit:cover;">
<div class="card-body p-2">
<small class="fw-bold">
<a href="page/detail.php?id=<?= $t['id']; ?>" class="text-dark text-decoration-none">
<?= substr($t['judul'],0,40); ?>...
</a>
</small>
</div>
</div>
</div>
<?php endwhile; ?>
</div>

<!-- CAROUSEL -->
<div id="carouselBerita" class="carousel slide mb-4" data-bs-ride="carousel">

<div class="carousel-inner">
<?php $no=0; while($h=mysqli_fetch_assoc($headline)): ?>
<div class="carousel-item <?= $no==0 ? 'active' : '' ?>">
<img src="gambar/<?= $h['gambar']; ?>" class="d-block w-100" style="height:400px; object-fit:cover;">

<div class="carousel-caption bg-dark bg-opacity-50 rounded">
<h4>
<a href="page/detail.php?id=<?= $h['id']; ?>" class="text-white text-decoration-none">
<?= $h['judul']; ?>
</a>
</h4>
</div>

</div>
<?php $no++; endwhile; ?>
</div>

<button class="carousel-control-prev" type="button" data-bs-target="#carouselBerita" data-bs-slide="prev">
<span class="carousel-control-prev-icon"></span>
</button>

<button class="carousel-control-next" type="button" data-bs-target="#carouselBerita" data-bs-slide="next">
<span class="carousel-control-next-icon"></span>
</button>

</div>

<?php if($keyword != ''): ?>
    <h5>Hasil pencarian untuk: <strong><?= $keyword; ?></strong></h5>
<?php endif; ?>

<!-- BERITA -->
<div class="row">
<?php while($u=mysqli_fetch_assoc($utama)): ?>
<div class="col-md-4 mb-4">
<div class="card shadow-sm h-100">
<img src="gambar/<?= $u['gambar']; ?>" class="card-img-top" style="height:200px; object-fit:cover;">
<div class="card-body">
<h6>
<a href="page/detail.php?id=<?= $u['id']; ?>" class="text-dark text-decoration-none">
<?= $u['judul']; ?>
</a>
</h6>
</div>
</div>
</div>
<?php endwhile; ?>
</div>

<?php if(mysqli_num_rows($utama) == 0): ?>
    <div class="alert alert-warning">
        Berita tidak ditemukan
    </div>
<?php endif; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
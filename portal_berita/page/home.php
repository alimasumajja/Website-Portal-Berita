<?php
include "../config/koneksi.php";
include "../includes/header.php";
include "../includes/navbar.php";

$limit = 6;
$page = $_GET['page'] ?? 1;
$start = ($page - 1) * $limit;
$keyword = $_GET['cari'] ?? '';

// headline
$headline = mysqli_fetch_assoc(mysqli_query($conn, "
SELECT * FROM artikel ORDER BY created_at DESC LIMIT 1
"));

// trending
$trending = mysqli_query($conn, "
SELECT * FROM artikel ORDER BY views DESC LIMIT 5
");

// berita + search
if($keyword != ''){
    $query = "SELECT * FROM artikel 
              WHERE judul LIKE '%$keyword%' 
              ORDER BY created_at DESC 
              LIMIT $start, $limit";
}else{
    $query = "SELECT * FROM artikel 
              ORDER BY created_at DESC 
              LIMIT $start, $limit";
}

$berita = mysqli_query($conn, $query);

// total
$total = mysqli_fetch_assoc(mysqli_query($conn, "
SELECT COUNT(*) as total FROM artikel
"))['total'];

$pages = ceil($total / $limit);
?>

<div class="container mt-4">

<!-- SEARCH -->
<form method="GET" class="mb-4">
<div class="input-group">
<input type="text" name="cari" class="form-control" placeholder="Cari berita..." value="<?= $keyword ?>">
<button class="btn btn-primary">Cari</button>
</div>
</form>

<div class="row">

<!-- HEADLINE -->
<div class="col-md-8">
<div class="card shadow-sm mb-4">
<img src="../gambar/<?= $headline['gambar']; ?>" class="card-img-top">
<div class="card-body">
<h4>
<a href="detail.php?id=<?= $headline['id']; ?>" class="text-dark text-decoration-none">
<?= $headline['judul']; ?>
</a>
</h4>
</div>
</div>
</div>

<!-- TRENDING -->
<div class="col-md-4">
<h5>🔥 Trending</h5>
<ul class="list-group">
<?php while($t=mysqli_fetch_assoc($trending)): ?>
<li class="list-group-item d-flex justify-content-between">
<a href="detail.php?id=<?= $t['id']; ?>">
<?= $t['judul']; ?>
</a>
<span class="badge bg-danger"><?= $t['views']; ?></span>
</li>
<?php endwhile; ?>
</ul>
</div>

</div>

<!-- LIST BERITA -->
<div class="row">
<?php while($b=mysqli_fetch_assoc($berita)): ?>
<div class="col-md-4 mb-4">
<div class="card shadow-sm h-100">
<img src="../gambar/<?= $b['gambar']; ?>" class="card-img-top">
<div class="card-body">
<h6>
<a href="detail.php?id=<?= $b['id']; ?>" class="text-dark">
<?= $b['judul']; ?>
</a>
</h6>
</div>
</div>
</div>
<?php endwhile; ?>
</div>

<!-- PAGINATION -->
<nav>
<ul class="pagination justify-content-center">
<?php for($i=1;$i<=$pages;$i++): ?>
<li class="page-item <?= $i==$page?'active':'' ?>">
<a class="page-link" href="?page=<?= $i ?>&cari=<?= $keyword ?>">
<?= $i ?>
</a>
</li>
<?php endfor; ?>
</ul>
</nav>

</div>

<?php include "../includes/footer.php"; ?>
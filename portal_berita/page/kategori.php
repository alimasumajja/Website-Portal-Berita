<?php
// koneksi & layout
include $_SERVER['DOCUMENT_ROOT'] . "/portal_berita/config/koneksi.php";
include $_SERVER['DOCUMENT_ROOT'] . "/portal_berita/includes/header.php";
include $_SERVER['DOCUMENT_ROOT'] . "/portal_berita/includes/navbar.php";

// ambil slug
$slug = $_GET['slug'] ?? '';

// ambil data kategori
$kategori = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT * FROM kategori WHERE slug='$slug'
"));

// jika tidak ditemukan
if(!$kategori){
    echo "<div class='container mt-5'><div class='alert alert-danger'>Kategori tidak ditemukan</div></div>";
    include $_SERVER['DOCUMENT_ROOT'] . "/portal_berita/includes/footer.php";
    exit;
}

// pagination
$limit = 6;
$page = $_GET['page'] ?? 1;
$start = ($page - 1) * $limit;

// ambil artikel berdasarkan kategori
$data = mysqli_query($conn, "
    SELECT * FROM artikel 
    WHERE id_kategori=".$kategori['id']."
    ORDER BY created_at DESC
    LIMIT $start, $limit
");

// total data
$total = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) as total FROM artikel 
    WHERE id_kategori=".$kategori['id']."
"))['total'];

$pages = ceil($total / $limit);
?>

<div class="container mt-4">

<!-- JUDUL -->
<h3 class="mb-4">
    Kategori: <span class="text-primary"><?= $kategori['nama_kategori']; ?></span>
</h3>

<div class="row">

<?php if(mysqli_num_rows($data) > 0): ?>
<?php while($row = mysqli_fetch_assoc($data)): ?>

<div class="col-md-4 mb-4">
    <div class="card shadow-sm h-100">

        <img src="<?= $base_url ?>gambar/<?= $row['gambar']; ?>" 
             class="card-img-top" 
             style="height:200px; object-fit:cover;">

        <div class="card-body">
            <h6>
                <a href="<?= $base_url ?>page/detail.php?id=<?= $row['id']; ?>" 
                   class="text-dark text-decoration-none">
                    <?= $row['judul']; ?>
                </a>
            </h6>

            <small class="text-muted">
                <?= date('d M Y', strtotime($row['created_at'])); ?>
            </small>
        </div>

    </div>
</div>

<?php endwhile; ?>
<?php else: ?>

<div class="col-12">
    <div class="alert alert-warning">
        Belum ada artikel di kategori ini
    </div>
</div>

<?php endif; ?>

</div>

<!-- PAGINATION -->
<nav>
<ul class="pagination justify-content-center">

<?php for($i=1; $i <= $pages; $i++): ?>
<li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
    <a class="page-link" href="?slug=<?= $slug ?>&page=<?= $i ?>">
        <?= $i ?>
    </a>
</li>
<?php endfor; ?>

</ul>
</nav>

</div>

<?php include $_SERVER['DOCUMENT_ROOT'] . "/portal_berita/includes/footer.php"; ?>
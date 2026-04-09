<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: ../login.php");
    exit;
}

include $_SERVER['DOCUMENT_ROOT'] . "/portal_berita/config/koneksi.php";
include $_SERVER['DOCUMENT_ROOT'] . "/portal_berita/includes/header.php";
?>

<div class="container-fluid">
<div class="row">

<!-- SIDEBAR -->
<?php include $_SERVER['DOCUMENT_ROOT'] . "/portal_berita/includes/admin_sidebar.php"; ?>

<!-- CONTENT -->
<div class="col-md-10 p-4">

<h3 class="mb-4">🔥 Trending Berita</h3>
<a href="dashboard.php" class="btn btn-secondary mb-3">Kembali</a>

<?php
$data = mysqli_query($conn, "
SELECT artikel.*, kategori.nama_kategori 
FROM artikel
LEFT JOIN kategori ON artikel.id_kategori = kategori.id
ORDER BY artikel.views DESC
LIMIT 10
");

$no = 1;
while($row = mysqli_fetch_assoc($data)):
?>

<div class="card mb-3 shadow-sm">
    <div class="row g-0">

        <!-- Ranking -->
        <div class="col-md-2 text-center d-flex align-items-center justify-content-center bg-light">
            <h2 class="fw-bold text-primary">#<?= $no++; ?></h2>
        </div>

        <!-- Gambar -->
        <div class="col-md-3">
            <img src="<?= $base_url ?>gambar/<?= $row['gambar']; ?>" 
                 class="img-fluid h-100 w-100" 
                 style="object-fit: cover;">
        </div>

        <!-- Konten -->
        <div class="col-md-7">
            <div class="card-body">

                <small class="text-muted">
                    <?= $row['nama_kategori']; ?> • <?= date('d M Y', strtotime($row['created_at'])); ?>
                </small>

                <h5 class="mt-2">
                    <a href="<?= $base_url ?>page/detail.php?id=<?= $row['id']; ?>" 
                       class="text-dark text-decoration-none">
                        <?= $row['judul']; ?>
                    </a>
                </h5>

                <p class="mb-1 text-muted">
                    <?= substr(strip_tags($row['isi']), 0, 100); ?>...
                </p>

                <span class="badge bg-danger">
                    🔥 <?= $row['views']; ?> views
                </span>

            </div>
        </div>

    </div>
</div>

<?php endwhile; ?>

</div> <!-- END CONTENT -->

</div>
</div>

<?php include $_SERVER['DOCUMENT_ROOT'] . "/portal_berita/includes/footer.php"; ?>
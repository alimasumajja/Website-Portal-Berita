<?php
session_start();
include "../config/koneksi.php";
include "../includes/header.php";
include "../includes/navbar.php";

$id = $_GET['id'] ?? 0;

// tambah views
if(!isset($_SESSION['viewed'][$id])){
    mysqli_query($conn, "UPDATE artikel SET views=views+1 WHERE id=$id");
    $_SESSION['viewed'][$id] = true;
}

// ambil artikel
$data = mysqli_fetch_assoc(mysqli_query($conn, "
SELECT artikel.*, kategori.nama_kategori 
FROM artikel 
LEFT JOIN kategori ON artikel.id_kategori=kategori.id
WHERE artikel.id=$id
"));

// related post
$related = mysqli_query($conn, "
SELECT * FROM artikel 
WHERE id_kategori=".$data['id_kategori']." AND id!=$id 
LIMIT 3
");
?>

<div class="container mt-4">

<div class="row">

<div class="col-md-8">
<h3><?= $data['judul']; ?></h3>
<small><?= $data['nama_kategori']; ?> | <?= $data['views']; ?> views</small>

<img src="../gambar/<?= $data['gambar']; ?>" class="img-fluid my-3">

<p><?= nl2br($data['isi']); ?></p>
</div>

<!-- RELATED -->
<div class="col-md-4">
<h5>Artikel Terkait</h5>
<?php while($r=mysqli_fetch_assoc($related)): ?>
<div class="mb-3">
<a href="detail.php?id=<?= $r['id']; ?>">
<?= $r['judul']; ?>
</a>
</div>
<?php endwhile; ?>
</div>

</div>

</div>

<?php include "../includes/footer.php"; ?>
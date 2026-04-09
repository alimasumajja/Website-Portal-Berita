<?php
include "../../config/koneksi.php";
include "../../includes/header.php";

$id = $_GET['id'];

$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM artikel WHERE id=$id"));
$kategori = mysqli_query($conn, "SELECT * FROM kategori");
?>

<div class="container mt-4">
<h4>Edit Artikel</h4>

<form action="proses_edit.php" method="POST" enctype="multipart/form-data">

<input type="hidden" name="id" value="<?= $data['id']; ?>">

<div class="mb-3">
    <label>Judul</label>
    <input type="text" name="judul" value="<?= $data['judul']; ?>" class="form-control">
</div>

<div class="mb-3">
    <label>Kategori</label>
    <select name="id_kategori" class="form-control">
        <?php while($k=mysqli_fetch_assoc($kategori)): ?>
        <option value="<?= $k['id']; ?>" <?= $k['id']==$data['id_kategori']?'selected':''; ?>>
            <?= $k['nama_kategori']; ?>
        </option>
        <?php endwhile; ?>
    </select>
</div>

<div class="mb-3">
    <label>Isi</label>
    <textarea name="isi" class="form-control"><?= $data['isi']; ?></textarea>
</div>

<div class="mb-3">
    <label>Gambar</label><br>
    <img src="../../gambar/<?= $data['gambar']; ?>" width="100"><br><br>
    <input type="file" name="gambar" class="form-control">
</div>

<button class="btn btn-primary">Update</button>
<a href="index.php" class="btn btn-secondary">Kembali</a>

</form>
</div>

<?php include "../../includes/footer.php"; ?>
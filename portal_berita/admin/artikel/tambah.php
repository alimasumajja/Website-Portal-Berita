<?php
include "../../config/koneksi.php";
include "../../includes/header.php";

$kategori = mysqli_query($conn, "SELECT * FROM kategori");
?>

<div class="container mt-4">
<h4>Tambah Artikel</h4>

<form action="proses_tambah.php" method="POST" enctype="multipart/form-data">

<div class="mb-3">
    <label>Judul</label>
    <input type="text" name="judul" class="form-control" required>
</div>

<div class="mb-3">
    <label>Kategori</label>
    <select name="id_kategori" class="form-control">
        <?php while($k=mysqli_fetch_assoc($kategori)): ?>
            <option value="<?= $k['id']; ?>"><?= $k['nama_kategori']; ?></option>
        <?php endwhile; ?>
    </select>
</div>

<div class="mb-3">
    <label>Isi Artikel</label>
    <textarea name="isi" class="form-control" rows="5"></textarea>
</div>

<div class="mb-3">
    <label>Gambar</label>
    <input type="file" name="gambar" class="form-control">
</div>

<button class="btn btn-success">Simpan</button>
<a href="index.php" class="btn btn-secondary">Kembali</a>

</form>
</div>

<?php include "../../includes/footer.php"; ?>
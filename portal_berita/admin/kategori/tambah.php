<?php
session_start();
include "../../includes/header.php";
?>

<div class="container mt-4">
<h4>Tambah Kategori</h4>

<form action="proses_tambah.php" method="POST">

<div class="mb-3">
    <label>Nama Kategori</label>
    <input type="text" name="nama_kategori" class="form-control" required>
</div>

<button class="btn btn-primary">Simpan</button>
<a href="index.php" class="btn btn-secondary">Kembali</a>

</form>
</div>

<?php include "../../includes/footer.php"; ?>
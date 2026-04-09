<?php
include $_SERVER['DOCUMENT_ROOT'] . "/portal_berita/includes/header.php";
?>

<div class="container mt-4">
<h4>Tambah Staf</h4>

<form action="proses_tambah.php" method="POST">

<div class="mb-3">
    <label>Username</label>
    <input type="text" name="username" class="form-control" required>
</div>

<div class="mb-3">
    <label>Password</label>
    <input type="password" name="password" class="form-control" required>
</div>

<div class="mb-3">
    <label>Nama Lengkap</label>
    <input type="text" name="nama" class="form-control" required>
</div>

<button class="btn btn-success">Simpan</button>
<a href="index.php" class="btn btn-secondary">Kembali</a>

</form>
</div>

<?php include $_SERVER['DOCUMENT_ROOT'] . "/portal_berita/includes/footer.php"; ?>
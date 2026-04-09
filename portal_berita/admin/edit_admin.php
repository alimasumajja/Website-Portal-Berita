<?php
include $_SERVER['DOCUMENT_ROOT'] . "/portal_berita/config/koneksi.php";
include $_SERVER['DOCUMENT_ROOT'] . "/portal_berita/includes/header.php";

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM staf WHERE id=$id"));
?>

<div class="container mt-4">
<h4>Edit Staf</h4>

<form action="proses_edit.php" method="POST">

<input type="hidden" name="id" value="<?= $data['id']; ?>">

<div class="mb-3">
    <label>Username</label>
    <input type="text" name="username" value="<?= $data['username']; ?>" class="form-control">
</div>

<div class="mb-3">
    <label>Password (kosongkan jika tidak diubah)</label>
    <input type="password" name="password" class="form-control">
</div>

<div class="mb-3">
    <label>Nama Lengkap</label>
    <input type="text" name="nama" value="<?= $data['nama_lengkap']; ?>" class="form-control">
</div>

<button class="btn btn-primary">Update</button>
<a href="index.php" class="btn btn-secondary">Kembali</a>

</form>
</div>

<?php include $_SERVER['DOCUMENT_ROOT'] . "/portal_berita/includes/footer.php"; ?>
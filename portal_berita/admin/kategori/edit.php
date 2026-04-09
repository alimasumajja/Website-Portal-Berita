<?php
include "../../config/koneksi.php";
include "../../includes/header.php";

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM kategori WHERE id=$id"));
?>

<div class="container mt-4">
<h4>Edit Kategori</h4>

<form action="proses_edit.php" method="POST">

<input type="hidden" name="id" value="<?= $data['id']; ?>">

<div class="mb-3">
    <label>Nama Kategori</label>
    <input type="text" name="nama_kategori" value="<?= $data['nama_kategori']; ?>" class="form-control">
</div>

<button class="btn btn-success">Update</button>
<a href="index.php" class="btn btn-secondary">Kembali</a>

</form>
</div>

<?php include "../../includes/footer.php"; ?>
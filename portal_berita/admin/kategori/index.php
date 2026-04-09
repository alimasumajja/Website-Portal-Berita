<?php
session_start();
include "../../config/koneksi.php";
include "../../includes/header.php";

$data = mysqli_query($conn, "
    SELECT k.*, COUNT(a.id) as jumlah
    FROM kategori k
    LEFT JOIN artikel a ON a.id_kategori = k.id
    GROUP BY k.id
");
?>

<div class="container-fluid">
<div class="row">

<?php include "../../includes/admin_sidebar.php"; ?>

<div class="col-md-10 p-4">

<?php include "../../includes/admin_topbar.php"; ?>

<h4>Manajemen Kategori</h4>

<a href="tambah.php" class="btn btn-primary mb-3">
    <i class="bi bi-plus"></i> Tambah Kategori
</a>

<div class="card shadow-sm">
<div class="card-body">

<table class="table table-bordered table-hover">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Nama Kategori</th>
            <th>Slug</th>
            <th>Jumlah Artikel</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>

<?php $no=1; while($row = mysqli_fetch_assoc($data)): ?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= $row['nama_kategori']; ?></td>
    <td><?= $row['slug']; ?></td>
    <td><?= $row['jumlah']; ?></td>
    <td>
        <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
        <a href="hapus.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm"
           onclick="return confirm('Hapus kategori?')">Hapus</a>
    </td>
</tr>
<?php endwhile; ?>

    </tbody>
</table>

</div>
</div>

</div>
</div>
</div>

<?php include "../../includes/footer.php"; ?>
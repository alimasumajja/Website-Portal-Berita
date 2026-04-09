<?php
session_start();
include $_SERVER['DOCUMENT_ROOT'] . "/portal_berita/config/koneksi.php";
include $_SERVER['DOCUMENT_ROOT'] . "/portal_berita/includes/header.php";
?>

<div class="container-fluid">
<div class="row">

<?php include $_SERVER['DOCUMENT_ROOT'] . "/portal_berita/includes/admin_sidebar.php"; ?>

<div class="col-md-10 p-4">

<?php include $_SERVER['DOCUMENT_ROOT'] . "/portal_berita/includes/admin_topbar.php"; ?>

<h4>Manajemen Staf</h4>

<a href="tambah_admin.php" class="btn btn-primary mb-3">
    <i class="bi bi-plus"></i> Tambah Staf
</a>

<div class="card shadow-sm">
<div class="card-body">

<table class="table table-bordered table-hover">
<thead class="table-dark">
<tr>
    <th>No</th>
    <th>Username</th>
    <th>Nama</th>
    <th>Role</th>
    <th>Aksi</th>
</tr>
</thead>

<tbody>
<?php
$no=1;
$data = mysqli_query($conn, "SELECT * FROM staf");
while($row=mysqli_fetch_assoc($data)):
?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= $row['username']; ?></td>
    <td><?= $row['nama_lengkap']; ?></td>
    <td><?= $row['role']; ?></td>
    <td>
        <a href="edit_admin.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
        <a href="hapus.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm"
           onclick="return confirm('Hapus staf?')">Hapus</a>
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

<?php include $_SERVER['DOCUMENT_ROOT'] . "/portal_berita/includes/footer.php"; ?>
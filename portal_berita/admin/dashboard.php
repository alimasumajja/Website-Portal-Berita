<?php
session_start();
if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

include $_SERVER['DOCUMENT_ROOT'] . "/portal_berita/config/koneksi.php";

// statistik
$artikel = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM artikel"));
$kategori = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM kategori"));
$trending = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM artikel WHERE views > 0"));

include "../includes/header.php";
?>

<div class="container-fluid">
    <div class="row">

        <!-- Sidebar -->
        <?php include "../includes/admin_sidebar.php"; ?>

        <!-- Content -->
        <div class="col-md-10 p-4">

            <!-- Topbar -->
            <?php include "../includes/admin_topbar.php"; ?>

            <!-- Statistik -->
            <div class="row">

                <div class="col-md-4 mb-3">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h6>Total Artikel</h6>
                            <h3><?= $artikel['total']; ?></h3>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h6>Total Kategori</h6>
                            <h3><?= $kategori['total']; ?></h3>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h6>Trending</h6>
                            <h3><?= $trending['total']; ?></h3>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Artikel Terbaru -->
            <div class="card shadow-sm mt-4">
                <div class="card-body">
                    <h5>Artikel Terbaru</h5>

                    <table class="table table-bordered mt-3">
                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Judul</th>
                                <th>Gambar</th>
                                <th>Tanggal</th>
                                <th>Views</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        $no = 1;
                        $latest = mysqli_query($conn, "SELECT * FROM artikel ORDER BY created_at DESC LIMIT 5");
                        while($row = mysqli_fetch_assoc($latest)):
                        ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= $row['judul']; ?></td>
                                <td><img src="../gambar/<?= $row['gambar']; ?>" width="100"></td>
                                
                                <td><?= date('d-m-Y', strtotime($row['created_at'])); ?></td>
                                <td><?= $row['views']; ?></td>
                            </tr>
                        <?php endwhile; ?>
                        </tbody>
                    </table>

                </div>
            </div>

        </div>

    </div>
</div>

<?php include "../includes/footer.php"; ?>
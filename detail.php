<?php
require_once 'config/fungsi.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = mysqli_prepare($koneksi, "SELECT * FROM paket WHERE id_paket = ? AND aktif = 1");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$p = mysqli_fetch_assoc($res);

if (!$p) {
    die('Paket tidak ditemukan. <a href="katalog.php">Kembali</a>');
}

$judul = 'Detail Paket';
require 'includes/header.php';
?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card card-caterin shadow-sm">
                <div class="card-body p-4 p-md-5">
                    <span class="badge badge-soft px-3 py-2 mb-3">
                        Minimal Pemesanan <?= (int)$p['minimal_porsi']; ?> Porsi
                    </span>

                    <h2 class="fw-bold text-caterin mb-2"><?= aman($p['nama_paket']); ?></h2>
                    <p class="text-secondary mb-4"><?= aman($p['deskripsi']); ?></p>

                    <div class="p-3 rounded-3 mb-4" style="background-color: #f4f9f6; border: 1px solid #dce9e2;">
                        <small class="text-secondary d-block">Harga Paket</small>
                        <h3 class="text-success fw-bold mb-0">
                            <?= rupiah($p['harga_per_porsi']); ?>
                            <small class="text-secondary fs-6 fw-normal">/ porsi</small>
                        </h3>
                    </div>

                    <h6 class="fw-bold text-caterin mb-2">Isi Menu Paket:</h6>
                    <div class="text-secondary mb-4">
                        <?= nl2br(aman($p['isi_paket'])); ?>
                    </div>

                    <div class="d-flex flex-wrap gap-2 pt-3 border-top">
                        <?php if (sudahLogin() && $_SESSION['user']['role'] == 'user'): ?>
                            <a href="pesan.php?id=<?= (int)$p['id_paket']; ?>" class="btn btn-caterin px-4">
                                Pesan Paket
                            </a>
                        <?php elseif (!sudahLogin()): ?>
                            <a href="auth/login.php" class="btn btn-caterin px-4">
                                Login untuk Memesan
                            </a>
                        <?php endif; ?>

                        <a href="katalog.php" class="btn btn-outline-secondary px-4">Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require 'includes/footer.php'; ?>

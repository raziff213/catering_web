<?php
require_once 'config/fungsi.php';

$judul = 'Rekomendasi Paket';
$anggaran = '';
$porsi = '';
$hasil = [];
$dicari = false;

if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['anggaran']) && isset($_GET['porsi'])) {
    $anggaran = (int)$_GET['anggaran'];
    $porsi = (int)$_GET['porsi'];
    $dicari = true;

    if ($anggaran > 0 && $porsi > 0) {
        $stmt = mysqli_prepare($koneksi, "
            SELECT *, (harga_per_porsi * ?) AS total_harga
            FROM paket
            WHERE aktif = 1
              AND minimal_porsi <= ?
              AND (harga_per_porsi * ?) <= ?
            ORDER BY harga_per_porsi ASC
        ");
        mysqli_stmt_bind_param($stmt, "iiii", $porsi, $porsi, $porsi, $anggaran);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);

        while ($row = mysqli_fetch_assoc($res)) {
            $hasil[] = $row;
        }
    }
}

require 'includes/header.php';
?>

<div class="container">

    <div class="text-center mb-4">
        <h3 class="mb-1 text-caterin fw-bold">Cari Rekomendasi Paket</h3>
        <p class="text-secondary mb-0">Masukkan anggaran dan jumlah porsi untuk menemukan paket yang sesuai.</p>
    </div>

    <div class="row justify-content-center mb-5">
        <div class="col-md-7 col-lg-6">
            <div class="card card-caterin shadow-sm">
                <div class="card-body p-4">
                    <h5 class="fw-bold text-caterin mb-3">Kebutuhan Acara</h5>
                    <form method="get">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Anggaran (Rupiah)</label>
                            <input type="number" name="anggaran" class="form-control" placeholder="Contoh: 1000000" min="1" value="<?= aman($anggaran); ?>" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Jumlah Porsi</label>
                            <input type="number" name="porsi" class="form-control" placeholder="Contoh: 30" min="1" value="<?= aman($porsi); ?>" required>
                        </div>
                        <button type="submit" class="btn btn-caterin w-100 py-2">
                            Cari Rekomendasi
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <?php if ($dicari): ?>
        <?php if ($anggaran <= 0 || $porsi <= 0): ?>
            <div class="alert alert-danger">Anggaran dan jumlah porsi harus lebih dari 0.</div>
        <?php elseif (count($hasil) > 0): ?>
            <h4 class="mb-3 text-caterin fw-bold">Ditemukan <?= count($hasil); ?> Paket yang Sesuai</h4>
            <div class="row g-4">
                <?php foreach ($hasil as $p): ?>
                    <div class="col-md-4">
                        <div class="card card-caterin h-100 shadow-sm">
                            <div class="card-body p-4 d-flex flex-column">
                                <div class="mb-2">
                                    <span class="badge badge-soft">Min. <?= (int)$p['minimal_porsi']; ?> porsi</span>
                                </div>
                                <h5 class="fw-bold text-caterin mb-2"><?= aman($p['nama_paket']); ?></h5>
                                <p class="text-secondary small mb-3 flex-grow-1"><?= aman($p['deskripsi']); ?></p>
                                <div class="pt-3 border-top">
                                    <p class="small text-secondary mb-1">Harga: <strong><?= rupiah($p['harga_per_porsi']); ?></strong> / porsi</p>
                                    <h5 class="text-success fw-bold mb-0">Total: <?= rupiah($p['total_harga']); ?></h5>
                                    <small class="text-secondary">Untuk <?= $porsi; ?> porsi</small>
                                </div>
                            </div>
                            <div class="card-footer bg-transparent border-top-0 px-4 pb-4 pt-0">
                                <a href="detail.php?id=<?= (int)$p['id_paket']; ?>" class="btn btn-caterin w-100">Lihat Detail</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="alert alert-warning text-center">
                Belum ada paket yang sesuai dengan anggaran <strong><?= rupiah($anggaran); ?></strong> untuk <strong><?= $porsi; ?> porsi</strong>.
            </div>
        <?php endif; ?>
    <?php endif; ?>

</div>

<?php require 'includes/footer.php'; ?>

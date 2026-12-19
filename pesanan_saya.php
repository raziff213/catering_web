<?php
require_once 'config/fungsi.php';

if (!sudahLogin()) {
    header("Location: auth/login.php");
    exit;
}

if ($_SESSION['user']['role'] != 'user') {
    header("Location: index.php");
    exit;
}

$judul = 'Pesanan Saya';
$id_user = $_SESSION['user']['id_user'];

$stmt = mysqli_prepare($koneksi, "
    SELECT pesanan.*, paket.nama_paket, paket.harga_per_porsi
    FROM pesanan
    JOIN paket ON pesanan.id_paket = paket.id_paket
    WHERE pesanan.id_user = ?
    ORDER BY pesanan.dibuat_pada DESC
");
mysqli_stmt_bind_param($stmt, "i", $id_user);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);

require 'includes/header.php';
?>

<div class="container">

    <div class="mb-4">
        <h3 class="mb-1 text-caterin fw-bold">Pesanan Saya</h3>
        <p class="text-secondary mb-0">Daftar pesanan catering yang pernah kamu buat.</p>
    </div>

    <?php if (isset($_GET['status']) && $_GET['status'] == 'berhasil'): ?>
        <div class="alert alert-success alert-dismissible fade show">
            Pesanan berhasil disimpan! Silakan tunggu admin memproses pesanan kamu.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card card-caterin shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="card-title fw-bold text-caterin mb-0">Riwayat Pesanan</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">No</th>
                            <th>Paket</th>
                            <th>Jumlah Porsi</th>
                            <th>Harga/Porsi</th>
                            <th>Total Harga</th>
                            <th>Tanggal Acara</th>
                            <th class="pe-3">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($res) > 0): ?>
                            <?php $no = 1; ?>
                            <?php while ($p = mysqli_fetch_assoc($res)): ?>
                                <tr>
                                    <td class="ps-3"><?= $no++; ?></td>
                                    <td><strong><?= aman($p['nama_paket']); ?></strong></td>
                                    <td><?= (int)$p['jumlah_porsi']; ?> porsi</td>
                                    <td><?= rupiah($p['harga_per_porsi']); ?></td>
                                    <td class="fw-semibold text-success"><?= rupiah($p['total_harga']); ?></td>
                                    <td><?= date('d-m-Y', strtotime($p['tanggal_acara'])); ?></td>
                                    <td class="pe-3">
                                        <?php
                                        $warna = 'secondary';
                                        if ($p['status'] == 'Menunggu') {
                                            $warna = 'warning';
                                        } elseif ($p['status'] == 'Diproses') {
                                            $warna = 'primary';
                                        } elseif ($p['status'] == 'Selesai') {
                                            $warna = 'success';
                                        } elseif ($p['status'] == 'Ditolak') {
                                            $warna = 'danger';
                                        }
                                        ?>
                                        <span class="badge text-bg-<?= $warna; ?>">
                                            <?= aman($p['status']); ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center py-5 text-secondary">
                                    Belum ada pesanan. <a href="katalog.php" class="text-caterin fw-semibold">Lihat katalog paket</a>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<?php require 'includes/footer.php'; ?>

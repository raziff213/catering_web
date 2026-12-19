<?php
require_once '_header.php';

$qUser = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM users WHERE role = 'user'");
$totalUser = mysqli_fetch_assoc($qUser)['total'];

$qPaket = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM paket WHERE aktif = 1");
$totalPaket = mysqli_fetch_assoc($qPaket)['total'];

$qPesanan = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM pesanan");
$totalPesanan = mysqli_fetch_assoc($qPesanan)['total'];

$qMenunggu = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM pesanan WHERE status = 'Menunggu'");
$totalMenunggu = mysqli_fetch_assoc($qMenunggu)['total'];

$qTerbaru = mysqli_query($koneksi, "
    SELECT pesanan.*, users.nama, paket.nama_paket
    FROM pesanan
    JOIN users ON pesanan.id_user = users.id_user
    JOIN paket ON pesanan.id_paket = paket.id_paket
    ORDER BY pesanan.dibuat_pada DESC
    LIMIT 5
");
?>

<div class="app-content-header">
    <div class="container-fluid">
        <h3 class="mb-0">Dashboard</h3>
        <p class="text-secondary mb-0">Selamat datang di halaman admin Caterin.</p>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">

        <div class="row">
            <div class="col-lg-3 col-6">
                <div class="small-box text-bg-primary">
                    <div class="inner">
                        <h3><?= $totalUser; ?></h3>
                        <p>Total Pengguna</p>
                    </div>
                    <a href="pesanan.php" class="small-box-footer link-light">
                        Lihat pesanan
                    </a>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box text-bg-success">
                    <div class="inner">
                        <h3><?= $totalPaket; ?></h3>
                        <p>Paket Catering Aktif</p>
                    </div>
                    <a href="paket.php" class="small-box-footer link-light">
                        Kelola paket
                    </a>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box text-bg-warning">
                    <div class="inner">
                        <h3><?= $totalPesanan; ?></h3>
                        <p>Total Pesanan</p>
                    </div>
                    <a href="pesanan.php" class="small-box-footer link-dark">
                        Lihat pesanan
                    </a>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box text-bg-danger">
                    <div class="inner">
                        <h3><?= $totalMenunggu; ?></h3>
                        <p>Pesanan Menunggu</p>
                    </div>
                    <a href="pesanan.php" class="small-box-footer link-light">
                        Periksa pesanan
                    </a>
                </div>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header">
                <h3 class="card-title">
                    Pesanan Terbaru
                </h3>
                <div class="card-tools">
                    <a href="pesanan.php" class="btn btn-sm btn-success">Lihat Semua</a>
                </div>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped mb-0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Pemesan</th>
                                <th>Paket</th>
                                <th>Jumlah Porsi</th>
                                <th>Total Harga</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($qTerbaru) > 0): ?>
                                <?php $no = 1; ?>
                                <?php while ($pesanan = mysqli_fetch_assoc($qTerbaru)): ?>
                                    <tr>
                                        <td><?= $no++; ?></td>
                                        <td><?= aman($pesanan['nama']); ?></td>
                                        <td><?= aman($pesanan['nama_paket']); ?></td>
                                        <td><?= number_format($pesanan['jumlah_porsi']); ?> porsi</td>
                                        <td><?= rupiah($pesanan['total_harga']); ?></td>
                                        <td>
                                            <?php
                                            $warna = 'secondary';
                                            if ($pesanan['status'] == 'Menunggu') {
                                                $warna = 'warning';
                                            } elseif ($pesanan['status'] == 'Diproses') {
                                                $warna = 'primary';
                                            } elseif ($pesanan['status'] == 'Selesai') {
                                                $warna = 'success';
                                            } elseif ($pesanan['status'] == 'Ditolak') {
                                                $warna = 'danger';
                                            }
                                            ?>
                                            <span class="badge text-bg-<?= $warna; ?>">
                                                <?= aman($pesanan['status']); ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4">Belum ada pesanan masuk.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

<?php require_once '_footer.php'; ?>

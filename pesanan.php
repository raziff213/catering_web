<?php
require_once '../config/fungsi.php';
wajibAdmin();

$pesan = "";

if (isset($_POST['ubah_status'])) {
    $idPesanan = (int)$_POST['id_pesanan'];
    $status = $_POST['status'];
    $daftarStatus = ['Menunggu', 'Diproses', 'Selesai', 'Ditolak'];

    if ($idPesanan > 0 && in_array($status, $daftarStatus)) {
        $stmt = mysqli_prepare($koneksi, "UPDATE pesanan SET status = ? WHERE id_pesanan = ?");
        mysqli_stmt_bind_param($stmt, "si", $status, $idPesanan);
        mysqli_stmt_execute($stmt);

        header("Location: pesanan.php?status=berhasil");
        exit;
    } else {
        $pesan = "Data status pesanan tidak valid.";
    }
}

$qPesanan = mysqli_query($koneksi, "
    SELECT pesanan.*, users.nama, users.email, paket.nama_paket, paket.harga_per_porsi
    FROM pesanan
    JOIN users ON pesanan.id_user = users.id_user
    JOIN paket ON pesanan.id_paket = paket.id_paket
    ORDER BY pesanan.dibuat_pada DESC
");

$qJumlah = mysqli_query($koneksi, "
    SELECT
        COUNT(*) AS total,
        SUM(status = 'Menunggu') AS menunggu,
        SUM(status = 'Diproses') AS diproses,
        SUM(status = 'Selesai') AS selesai,
        SUM(status = 'Ditolak') AS ditolak
    FROM pesanan
");
$jumlah = mysqli_fetch_assoc($qJumlah);

require_once '_header.php';
?>

<div class="app-content-header">
    <div class="container-fluid">
        <h3 class="mb-0">Data Pesanan</h3>
        <p class="text-secondary">Kelola dan pantau seluruh pesanan pelanggan.</p>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">

        <?php if (isset($_GET['status']) && $_GET['status'] == 'berhasil'): ?>
            <div class="alert alert-success alert-dismissible fade show">
                Status pesanan berhasil diperbarui.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if ($pesan != ""): ?>
            <div class="alert alert-danger"><?= aman($pesan); ?></div>
        <?php endif; ?>

        <div class="row">
            <div class="col-lg-3 col-6">
                <div class="small-box text-bg-primary">
                    <div class="inner">
                        <h3><?= (int)$jumlah['total']; ?></h3>
                        <p>Total Pesanan</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box text-bg-warning">
                    <div class="inner">
                        <h3><?= (int)$jumlah['menunggu']; ?></h3>
                        <p>Menunggu</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box text-bg-info">
                    <div class="inner">
                        <h3><?= (int)$jumlah['diproses']; ?></h3>
                        <p>Diproses</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box text-bg-success">
                    <div class="inner">
                        <h3><?= (int)$jumlah['selesai']; ?></h3>
                        <p>Selesai</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <h3 class="card-title">
                    Daftar Pesanan Pelanggan
                </h3>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle mb-0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Pelanggan</th>
                                <th>Paket</th>
                                <th>Jumlah Porsi</th>
                                <th>Total Harga</th>
                                <th>Tanggal Acara</th>
                                <th>Status</th>
                                <th>Ubah Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($qPesanan) > 0): ?>
                                <?php $no = 1; ?>
                                <?php while ($pesanan = mysqli_fetch_assoc($qPesanan)): ?>
                                    <tr>
                                        <td><?= $no++; ?></td>
                                        <td>
                                            <strong><?= aman($pesanan['nama']); ?></strong><br>
                                            <small class="text-secondary"><?= aman($pesanan['email']); ?></small>
                                        </td>
                                        <td><?= aman($pesanan['nama_paket']); ?></td>
                                        <td><?= number_format($pesanan['jumlah_porsi']); ?> porsi</td>
                                        <td><?= rupiah($pesanan['total_harga']); ?></td>
                                        <td><?= date('d-m-Y', strtotime($pesanan['tanggal_acara'])); ?></td>
                                        <td>
                                            <?php
                                            $warna = 'secondary';
                                            if ($pesanan['status'] == 'Menunggu') {
                                                $warna = 'warning';
                                            } elseif ($pesanan['status'] == 'Diproses') {
                                                $warna = 'info';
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
                                        <td>
                                            <form method="post" class="d-flex gap-2">
                                                <input type="hidden" name="id_pesanan" value="<?= $pesanan['id_pesanan']; ?>">
                                                <select name="status" class="form-select form-select-sm">
                                                    <option value="Menunggu" <?= $pesanan['status'] == 'Menunggu' ? 'selected' : ''; ?>>Menunggu</option>
                                                    <option value="Diproses" <?= $pesanan['status'] == 'Diproses' ? 'selected' : ''; ?>>Diproses</option>
                                                    <option value="Selesai" <?= $pesanan['status'] == 'Selesai' ? 'selected' : ''; ?>>Selesai</option>
                                                    <option value="Ditolak" <?= $pesanan['status'] == 'Ditolak' ? 'selected' : ''; ?>>Ditolak</option>
                                                </select>
                                                <button type="submit" name="ubah_status" class="btn btn-sm btn-primary">Simpan</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="text-center py-4">Belum ada pesanan pelanggan.</td>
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

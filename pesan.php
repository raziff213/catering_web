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

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = mysqli_prepare($koneksi, "SELECT * FROM paket WHERE id_paket = ? AND aktif = 1");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$paket = mysqli_fetch_assoc($res);

if (!$paket) {
    die('Paket tidak ditemukan. <a href="katalog.php">Kembali ke katalog</a>');
}

$error = "";
$jumlah_porsi = "";
$tanggal_acara = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $jumlah_porsi = (int)$_POST['jumlah_porsi'];
    $tanggal_acara = $_POST['tanggal_acara'];

    if ($jumlah_porsi < $paket['minimal_porsi']) {
        $error = "Jumlah porsi minimal adalah " . $paket['minimal_porsi'] . " porsi.";
    } elseif ($tanggal_acara == "" || $tanggal_acara < date('Y-m-d')) {
        $error = "Tanggal acara tidak boleh sebelum hari ini.";
    } else {
        $total_harga = $paket['harga_per_porsi'] * $jumlah_porsi;
        $id_user = $_SESSION['user']['id_user'];
        $id_paket = $paket['id_paket'];

        $simpan = mysqli_prepare($koneksi, "INSERT INTO pesanan (id_user, id_paket, jumlah_porsi, total_harga, tanggal_acara) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($simpan, "iiiis", $id_user, $id_paket, $jumlah_porsi, $total_harga, $tanggal_acara);
        mysqli_stmt_execute($simpan);

        header("Location: pesanan_saya.php?status=berhasil");
        exit;
    }
}

$judul = 'Pemesanan Paket';
require 'includes/header.php';
?>

<div class="container">
    <div class="mb-4">
        <h3 class="mb-1 text-caterin fw-bold">Pesan Paket Catering</h3>
        <p class="text-secondary mb-0">Lengkapi jumlah porsi dan tanggal acara untuk mengirim pesanan.</p>
    </div>

    <div class="row g-4">
        <div class="col-md-5">
            <div class="card card-caterin shadow-sm h-100">
                <div class="card-body p-4">
                    <span class="badge badge-soft mb-2">Paket Dipilih</span>
                    <h4 class="fw-bold text-caterin mb-2"><?= aman($paket['nama_paket']); ?></h4>
                    <p class="text-secondary small mb-3"><?= aman($paket['deskripsi']); ?></p>
                    <div class="pt-3 border-top">
                        <h4 class="text-success fw-bold mb-1">
                            <?= rupiah($paket['harga_per_porsi']); ?>
                            <small class="text-secondary fs-6 fw-normal">/ porsi</small>
                        </h4>
                        <p class="small text-secondary mb-0">Minimal pemesanan: <?= (int)$paket['minimal_porsi']; ?> porsi</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-7">
            <div class="card card-caterin shadow-sm">
                <div class="card-body p-4">
                    <h5 class="fw-bold text-caterin mb-3">Formulir Pemesanan</h5>

                    <?php if ($error != ""): ?>
                        <div class="alert alert-danger"><?= aman($error); ?></div>
                    <?php endif; ?>

                    <form method="post">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Jumlah Porsi</label>
                            <input type="number" name="jumlah_porsi" class="form-control" min="<?= (int)$paket['minimal_porsi']; ?>" value="<?= $jumlah_porsi != '' ? aman($jumlah_porsi) : (int)$paket['minimal_porsi']; ?>" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Tanggal Acara</label>
                            <input type="date" name="tanggal_acara" class="form-control" min="<?= date('Y-m-d'); ?>" value="<?= aman($tanggal_acara); ?>" required>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-caterin px-4">Kirim Pesanan</button>
                            <a href="detail.php?id=<?= (int)$paket['id_paket']; ?>" class="btn btn-outline-secondary px-4">Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require 'includes/footer.php'; ?>

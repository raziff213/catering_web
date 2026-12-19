<?php
$judul = 'Katalog Paket';
require 'includes/header.php';

$qPaket = mysqli_query($koneksi, "SELECT * FROM paket WHERE aktif = 1 ORDER BY harga_per_porsi ASC");
$jumlahPaket = mysqli_num_rows($qPaket);
?>

<div class="container">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h3 class="mb-1 text-caterin fw-bold">Katalog Paket Catering</h3>
            <p class="text-secondary mb-0">Pilih paket catering yang sesuai dengan kebutuhan acaramu.</p>
        </div>
        <span class="badge badge-soft px-3 py-2 fs-6">
            <?= $jumlahPaket; ?> Paket Tersedia
        </span>
    </div>

    <div class="row g-4">
        <?php if ($jumlahPaket > 0): ?>
            <?php while ($p = mysqli_fetch_assoc($qPaket)): ?>
                <div class="col-md-4">
                    <div class="card card-caterin h-100 shadow-sm">
                        <div class="card-body p-4 d-flex flex-column">
                            <div class="mb-2">
                                <span class="badge badge-soft">Min. <?= (int)$p['minimal_porsi']; ?> porsi</span>
                            </div>
                            <h5 class="fw-bold text-caterin mb-2"><?= aman($p['nama_paket']); ?></h5>
                            <p class="text-secondary small mb-4 flex-grow-1"><?= aman($p['deskripsi']); ?></p>
                            <div class="pt-3 border-top">
                                <h5 class="text-success fw-bold mb-0">
                                    <?= rupiah($p['harga_per_porsi']); ?>
                                    <small class="text-secondary fw-normal fs-6">/ porsi</small>
                                </h5>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent border-top-0 px-4 pb-4 pt-0">
                            <a href="detail.php?id=<?= (int)$p['id_paket']; ?>" class="btn btn-caterin w-100">
                                Lihat Detail Paket
                            </a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="card card-caterin shadow-sm">
                    <div class="card-body text-center py-5">
                        <h5 class="text-caterin fw-bold">Belum Ada Paket Catering</h5>
                        <p class="text-secondary mb-0">Saat ini belum tersedia paket catering.</p>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <div class="card hero-box shadow-sm mt-5">
        <div class="card-body p-4 text-center">
            <h5 class="fw-bold text-caterin mb-2">Bingung Memilih Paket?</h5>
            <p class="text-secondary mb-3">Gunakan fitur rekomendasi untuk mencari paket berdasarkan anggaran dan jumlah porsi.</p>
            <a href="rekomendasi.php" class="btn btn-caterin px-4">
                Cari Rekomendasi Paket
            </a>
        </div>
    </div>

</div>

<?php require 'includes/footer.php'; ?>

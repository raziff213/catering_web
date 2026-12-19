<?php
require_once '../config/fungsi.php';
wajibAdmin();

$pesan = "";

if (isset($_POST['simpan'])) {
    $id = (int)$_POST['id_paket'];
    $nama = trim($_POST['nama_paket']);
    $deskripsi = trim($_POST['deskripsi']);
    $harga = (int)$_POST['harga_per_porsi'];
    $minimal = (int)$_POST['minimal_porsi'];
    $isi = trim($_POST['isi_paket']);
    $foto = trim($_POST['foto']);
    $aktif = isset($_POST['aktif']) ? 1 : 0;

    if ($nama == "" || $deskripsi == "" || $isi == "" || $harga <= 0 || $minimal <= 0) {
        $pesan = "Semua data wajib diisi dengan benar.";
    } else {
        if ($id > 0) {
            $stmt = mysqli_prepare($koneksi, "UPDATE paket SET nama_paket = ?, deskripsi = ?, harga_per_porsi = ?, minimal_porsi = ?, isi_paket = ?, foto = ?, aktif = ? WHERE id_paket = ?");
            mysqli_stmt_bind_param($stmt, "ssiissii", $nama, $deskripsi, $harga, $minimal, $isi, $foto, $aktif, $id);
            mysqli_stmt_execute($stmt);

            header("Location: paket.php?status=diubah");
            exit;
        } else {
            $stmt = mysqli_prepare($koneksi, "INSERT INTO paket (nama_paket, deskripsi, harga_per_porsi, minimal_porsi, isi_paket, foto, aktif) VALUES (?, ?, ?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "ssiissi", $nama, $deskripsi, $harga, $minimal, $isi, $foto, $aktif);
            mysqli_stmt_execute($stmt);

            header("Location: paket.php?status=ditambahkan");
            exit;
        }
    }
}

if (isset($_POST['nonaktifkan'])) {
    $id = (int)$_POST['id_paket'];
    $stmt = mysqli_prepare($koneksi, "UPDATE paket SET aktif = 0 WHERE id_paket = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    header("Location: paket.php?status=dinonaktifkan");
    exit;
}

$dataEdit = null;
if (isset($_GET['edit'])) {
    $idEdit = (int)$_GET['edit'];
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM paket WHERE id_paket = ?");
    mysqli_stmt_bind_param($stmt, "i", $idEdit);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $dataEdit = mysqli_fetch_assoc($res);
}

$qPaket = mysqli_query($koneksi, "SELECT * FROM paket ORDER BY id_paket DESC");

require_once '_header.php';
?>

<div class="app-content-header">
    <div class="container-fluid">
        <h3 class="mb-0">Data Paket Catering</h3>
        <p class="text-secondary">Kelola daftar paket catering yang tersedia.</p>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">

        <?php if (isset($_GET['status'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?php
                if ($_GET['status'] == 'ditambahkan') {
                    echo "Paket berhasil ditambahkan.";
                } elseif ($_GET['status'] == 'diubah') {
                    echo "Paket berhasil diperbarui.";
                } elseif ($_GET['status'] == 'dinonaktifkan') {
                    echo "Paket berhasil dinonaktifkan.";
                }
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if ($pesan != ""): ?>
            <div class="alert alert-danger"><?= aman($pesan); ?></div>
        <?php endif; ?>

        <div class="row">
            <div class="col-lg-4">
                <div class="card card-success card-outline">
                    <div class="card-header">
                        <h3 class="card-title"><?= $dataEdit ? "Edit Paket" : "Tambah Paket Baru"; ?></h3>
                    </div>

                    <form method="post">
                        <div class="card-body">
                            <input type="hidden" name="id_paket" value="<?= $dataEdit ? $dataEdit['id_paket'] : 0; ?>">

                            <div class="mb-3">
                                <label class="form-label">Nama Paket</label>
                                <input type="text" name="nama_paket" class="form-control" value="<?= $dataEdit ? aman($dataEdit['nama_paket']) : ''; ?>" placeholder="Contoh: Paket Hemat" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Deskripsi Paket</label>
                                <textarea name="deskripsi" class="form-control" rows="3" required><?= $dataEdit ? aman($dataEdit['deskripsi']) : ''; ?></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Harga Per Porsi</label>
                                <input type="number" name="harga_per_porsi" class="form-control" min="1" value="<?= $dataEdit ? aman($dataEdit['harga_per_porsi']) : ''; ?>" placeholder="Contoh: 25000" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Minimal Porsi</label>
                                <input type="number" name="minimal_porsi" class="form-control" min="1" value="<?= $dataEdit ? aman($dataEdit['minimal_porsi']) : '20'; ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Isi Paket</label>
                                <textarea name="isi_paket" class="form-control" rows="4" placeholder="Nasi, ayam, sayur, sambal..." required><?= $dataEdit ? aman($dataEdit['isi_paket']) : ''; ?></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">URL Foto Paket</label>
                                <input type="text" name="foto" class="form-control" value="<?= $dataEdit ? aman($dataEdit['foto']) : ''; ?>" placeholder="https://contoh.com/foto.jpg">
                                <small class="text-secondary">Boleh dikosongkan jika belum ada foto.</small>
                            </div>

                            <div class="form-check mb-3">
                                <input type="checkbox" name="aktif" class="form-check-input" id="aktif" value="1" <?= (!$dataEdit || $dataEdit['aktif'] == 1) ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="aktif">Paket aktif dan bisa direkomendasikan</label>
                            </div>
                        </div>

                        <div class="card-footer">
                            <button type="submit" name="simpan" class="btn btn-success">
                                Simpan Paket
                            </button>
                            <?php if ($dataEdit): ?>
                                <a href="paket.php" class="btn btn-secondary">Batal</a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Daftar Paket Catering</h3>
                    </div>

                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped mb-0">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Paket</th>
                                        <th>Harga/Porsi</th>
                                        <th>Minimal</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (mysqli_num_rows($qPaket) > 0): ?>
                                        <?php $no = 1; ?>
                                        <?php while ($paket = mysqli_fetch_assoc($qPaket)): ?>
                                            <tr>
                                                <td><?= $no++; ?></td>
                                                <td><strong><?= aman($paket['nama_paket']); ?></strong></td>
                                                <td><?= rupiah($paket['harga_per_porsi']); ?></td>
                                                <td><?= number_format($paket['minimal_porsi']); ?> porsi</td>
                                                <td>
                                                    <?php if ($paket['aktif'] == 1): ?>
                                                        <span class="badge text-bg-success">Aktif</span>
                                                    <?php else: ?>
                                                        <span class="badge text-bg-secondary">Nonaktif</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <a href="paket.php?edit=<?= $paket['id_paket']; ?>" class="btn btn-sm btn-warning mb-1">
                                                        Edit
                                                    </a>
                                                    <?php if ($paket['aktif'] == 1): ?>
                                                        <form method="post" class="d-inline" onsubmit="return confirm('Nonaktifkan paket ini?')">
                                                            <input type="hidden" name="id_paket" value="<?= $paket['id_paket']; ?>">
                                                            <button type="submit" name="nonaktifkan" class="btn btn-sm btn-danger mb-1">
                                                                Nonaktifkan
                                                            </button>
                                                        </form>
                                                    <?php else: ?>
                                                        <a href="paket.php?edit=<?= $paket['id_paket']; ?>" class="btn btn-sm btn-success mb-1">
                                                            Aktifkan
                                                        </a>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="6" class="text-center py-4">Belum ada paket catering.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<?php require_once '_footer.php'; ?>

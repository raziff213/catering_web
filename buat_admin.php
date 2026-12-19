<?php
require_once '../config/fungsi.php';

$error = "";
$berhasil = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if ($nama == "" || $email == "" || $password == "") {
        $error = "Semua kolom harus diisi.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid.";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter.";
    } else {
        $cek = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM users WHERE role = 'admin'");
        $data_admin = mysqli_fetch_assoc($cek);

        if ($data_admin['total'] > 0) {
            $error = "Akun admin sudah tersedia.";
        } else {
            $cek_email = mysqli_prepare($koneksi, "SELECT id_user FROM users WHERE email = ?");
            mysqli_stmt_bind_param($cek_email, "s", $email);
            mysqli_stmt_execute($cek_email);
            $hasil_email = mysqli_stmt_get_result($cek_email);

            if (mysqli_fetch_assoc($hasil_email)) {
                $error = "Email sudah digunakan.";
            } else {
                $password_hash = password_hash($password, PASSWORD_DEFAULT);
                $simpan = mysqli_prepare($koneksi, "INSERT INTO users (nama, email, password, role) VALUES (?, ?, ?, 'admin')");
                mysqli_stmt_bind_param($simpan, "sss", $nama, $email, $password_hash);
                mysqli_stmt_execute($simpan);
                $berhasil = true;
            }
        }
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Admin - Caterin</title>
    <link rel="stylesheet" href="../assets/css/adminlte.min.css">
</head>
<body class="register-page bg-body-secondary">
    <main class="register-box">
        <div class="register-logo">
            <a href="../index.php"><b>Caterin</b>Admin</a>
        </div>
        <div class="card">
            <div class="card-body register-card-body">
                <p class="register-box-msg">Buat akun admin pertama</p>

                <?php if ($berhasil): ?>
                    <div class="alert alert-success">
                        Akun admin berhasil dibuat. Silakan <a href="login.php">login</a> dan hapus file ini.
                    </div>
                <?php endif; ?>

                <?php if ($error != ""): ?>
                    <div class="alert alert-danger"><?= aman($error); ?></div>
                <?php endif; ?>

                <form method="post" action="">
                    <div class="mb-3">
                        <input type="text" name="nama" class="form-control" placeholder="Nama Admin" value="Admin Caterin" required>
                    </div>
                    <div class="mb-3">
                        <input type="email" name="email" class="form-control" placeholder="Email Admin" value="admin@caterin.test" required>
                    </div>
                    <div class="mb-3">
                        <input type="password" name="password" class="form-control" placeholder="Password" required>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary">Buat Admin</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/adminlte.min.js"></script>
</body>
</html>

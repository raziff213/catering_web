<?php
require_once '../config/fungsi.php';

if (sudahLogin()) {
    header("Location: ../index.php");
    exit;
}

$error = "";
$nama = "";
$email = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $konfirmasi = $_POST['konfirmasi'];

    if ($nama == "" || $email == "" || $password == "") {
        $error = "Semua kolom wajib diisi.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid.";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter.";
    } elseif ($password != $konfirmasi) {
        $error = "Konfirmasi password tidak sama.";
    } else {
        $cek = mysqli_prepare($koneksi, "SELECT id_user FROM users WHERE email = ?");
        mysqli_stmt_bind_param($cek, "s", $email);
        mysqli_stmt_execute($cek);
        $hasil = mysqli_stmt_get_result($cek);

        if (mysqli_fetch_assoc($hasil)) {
            $error = "Email sudah terdaftar.";
        } else {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $simpan = mysqli_prepare($koneksi, "INSERT INTO users (nama, email, password, role) VALUES (?, ?, ?, 'user')");
            mysqli_stmt_bind_param($simpan, "sss", $nama, $email, $password_hash);
            mysqli_stmt_execute($simpan);

            header("Location: login.php?status=daftar");
            exit;
        }
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Caterin</title>
    <link rel="stylesheet" href="../assets/css/adminlte.min.css">
    <style>
        body.register-page {
            background-color: #102019;
            min-height: 100vh;
        }
        .login-glow-box {
            position: relative;
            width: 400px;
            max-width: 92vw;
            border-radius: 16px;
            padding: 2px;
            overflow: hidden;
            background: rgba(255, 255, 255, 0.08);
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.45);
        }
        .login-glow-box::before {
            content: "";
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: conic-gradient(
                transparent 0deg,
                #52b788 45deg,
                transparent 95deg,
                transparent 180deg,
                #95d5b2 225deg,
                transparent 275deg
            );
            animation: putarCahaya 5s linear infinite;
        }
        @keyframes putarCahaya {
            100% {
                transform: rotate(360deg);
            }
        }
        .login-glow-inner {
            position: relative;
            z-index: 1;
            background: #172a22;
            border-radius: 14px;
            padding: 32px 28px;
            color: #ffffff;
        }
        .login-glow-inner .form-control {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(149, 213, 178, 0.25);
            color: #ffffff;
            border-radius: 8px;
        }
        .login-glow-inner .form-control::placeholder {
            color: #9cb5a8;
        }
        .login-glow-inner .form-control:focus {
            background: rgba(255, 255, 255, 0.09);
            border-color: #52b788;
            box-shadow: 0 0 0 0.15rem rgba(82, 183, 136, 0.25);
            color: #ffffff;
        }
        .login-glow-inner .input-group-text {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(149, 213, 178, 0.25);
            color: #95d5b2;
            cursor: pointer;
        }
        .btn-login-glow {
            background: #2d6a4f;
            border: 1px solid #52b788;
            color: #ffffff;
            border-radius: 999px;
            font-weight: 600;
            letter-spacing: 0.5px;
        }
        .btn-login-glow:hover {
            background: #3a8363;
            color: #ffffff;
        }
        .link-caterin {
            color: #95d5b2;
            text-decoration: none;
        }
        .link-caterin:hover {
            color: #d8f3dc;
            text-decoration: underline;
        }
    </style>
</head>
<body class="register-page">
    <main class="login-glow-box">
        <div class="login-glow-inner">
            <div class="text-center mb-4">
                <h3 class="fw-bold mb-1">Daftar</h3>
                <small style="color: #9cb5a8;">CaterinApp - Buat akun baru</small>
            </div>

            <?php if ($error != ""): ?>
                <div class="alert alert-danger py-2"><?= aman($error); ?></div>
            <?php endif; ?>

            <form method="post" action="">
                <div class="mb-3">
                    <input type="text" name="nama" class="form-control" placeholder="Nama Lengkap" value="<?= aman($nama); ?>" required>
                </div>

                <div class="mb-3">
                    <input type="email" name="email" class="form-control" placeholder="Email" value="<?= aman($email); ?>" required>
                </div>

                <div class="input-group mb-3">
                    <input type="password" name="password" id="password" class="form-control" placeholder="Password (min. 6 karakter)" required>
                    <span class="input-group-text small" id="tombolLihat1" onclick="toggleInput('password', 'tombolLihat1')">Lihat</span>
                </div>

                <div class="input-group mb-4">
                    <input type="password" name="konfirmasi" id="konfirmasi" class="form-control" placeholder="Ulangi Password" required>
                    <span class="input-group-text small" id="tombolLihat2" onclick="toggleInput('konfirmasi', 'tombolLihat2')">Lihat</span>
                </div>

                <div class="d-grid mb-3">
                    <button type="submit" class="btn btn-login-glow py-2">DAFTAR</button>
                </div>
            </form>

            <div class="text-center small">
                <p class="mb-1" style="color: #9cb5a8;">
                    Sudah punya akun? <a href="login.php" class="link-caterin">Masuk</a>
                </p>
                <p class="mb-0">
                    <a href="../index.php" class="link-caterin">Kembali ke Beranda</a>
                </p>
            </div>
        </div>
    </main>

    <script>
        function toggleInput(idInput, idTombol) {
            var input = document.getElementById(idInput);
            var tombol = document.getElementById(idTombol);
            if (input.type == "password") {
                input.type = "text";
                tombol.textContent = "Tutup";
            } else {
                input.type = "password";
                tombol.textContent = "Lihat";
            }
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/adminlte.min.js"></script>
</body>
</html>

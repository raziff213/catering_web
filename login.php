<?php
require_once '../config/fungsi.php';

if (sudahLogin()) {
    if ($_SESSION['user']['role'] == 'admin') {
        header("Location: ../admin/index.php");
    } else {
        header("Location: ../index.php");
    }
    exit;
}


$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if ($email == "" || $password == "") {
        $error = "Email dan password wajib diisi.";
    } else {
        $stmt = mysqli_prepare($koneksi, "SELECT * FROM users WHERE email = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $hasil = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($hasil);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user'] = [
                'id_user' => $user['id_user'],
                'nama'    => $user['nama'],
                'email'   => $user['email'],
                'role'    => $user['role']
            ];

            if ($user['role'] == 'admin') {
                header("Location: ../admin/index.php");
                exit;
            }

            header("Location: ../index.php");
            exit;
        } else {
            $error = "Email atau password salah.";
        }
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Caterin</title>
    <link rel="stylesheet" href="../assets/css/adminlte.min.css">
    <style>
        body.login-page {
            background-color: #102019;
            min-height: 100vh;
        }
        .login-glow-box {
            position: relative;
            width: 380px;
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
<body class="login-page">
    <main class="login-glow-box">
        <div class="login-glow-inner">
            <div class="text-center mb-4">
                <h3 class="fw-bold mb-1">Login</h3>
                <small class="text-secondary" style="color: #9cb5a8 !important;">CaterinApp - Masuk ke akun</small>
            </div>

            <?php if (isset($_GET['status']) && $_GET['status'] == 'daftar'): ?>
                <div class="alert alert-success py-2">Pendaftaran berhasil, silakan login.</div>
            <?php endif; ?>

            <?php if ($error != ""): ?>
                <div class="alert alert-danger py-2"><?= aman($error); ?></div>
            <?php endif; ?>

            <form method="post" action="">
                <div class="mb-3">
                    <input type="email" name="email" class="form-control" placeholder="Email" required>
                </div>

                <div class="input-group mb-4">
                    <input type="password" name="password" id="password" class="form-control" placeholder="Password" required>
                    <span class="input-group-text small" id="tombolLihat" onclick="togglePassword()">Lihat</span>
                </div>

                <div class="d-grid mb-3">
                    <button type="submit" class="btn btn-login-glow py-2">LOGIN</button>
                </div>
            </form>

            <div class="text-center small">
                <p class="mb-1" style="color: #9cb5a8;">
                    Belum punya akun? <a href="register.php" class="link-caterin">Daftar</a>
                </p>
                <p class="mb-0">
                    <a href="../index.php" class="link-caterin">Kembali ke Beranda</a>
                </p>
            </div>
        </div>
    </main>

    <script>
        function togglePassword() {
            var input = document.getElementById("password");
            var tombol = document.getElementById("tombolLihat");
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

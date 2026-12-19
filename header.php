
<?php
require_once __DIR__ . '/../config/fungsi.php';

if (!isset($judul)) {
    $judul = 'Caterin';
}
if (!isset($homePrefix)) {
    $homePrefix = '';
}
if (!isset($assetPrefix)) {
    $assetPrefix = '';
}

$halamanSekarang = basename($_SERVER['PHP_SELF']);
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= aman($judul); ?> - Caterin</title>

    <link rel="stylesheet" href="<?= $assetPrefix; ?>assets/css/adminlte.min.css">

    <style>
        body {
            background-color: #eef5f1;
            color: #24332c;
            line-height: 1.6;
            margin: 0;
        }

        .navbar-caterin {
            background-color: #2d6a4f;
            padding-top: 10px;
            padding-bottom: 10px;
        }

        .navbar-caterin .navbar-brand {
            color: #ffffff;
            font-size: 1.25rem;
            letter-spacing: 0.3px;
        }

        .navbar-caterin .nav-link {
            color: rgba(255, 255, 255, 0.88);
            padding: 8px 14px;
            border-radius: 8px;
        }

        .navbar-caterin .nav-link:hover,
        .navbar-caterin .nav-link.active {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.14);
        }

        .hero-box {
            background: linear-gradient(135deg, #e2f1e9 0%, #f5faf7 100%);
            border: 1px solid #cfe3d8;
            border-radius: 14px;
        }

        .card-caterin {
            background-color: #ffffff;
            border: 1px solid #dce9e2;
            border-radius: 12px;
        }

        .btn-caterin {
            background-color: #2d6a4f;
            border-color: #2d6a4f;
            color: #ffffff;
            border-radius: 8px;
        }

        .btn-caterin:hover {
            background-color: #23553f;
            border-color: #23553f;
            color: #ffffff;
        }

        .text-caterin {
            color: #2d6a4f;
        }

        .badge-soft {
            background-color: #e6f4ec;
            color: #2d6a4f;
            border: 1px solid #cce6d7;
        }

        .app-main {
            padding-top: 8px !important;
            padding-bottom: 24px;
        }
    </style>
</head>

<body>
<div class="app-wrapper">

    <nav class="app-header navbar navbar-expand-lg navbar-caterin shadow-sm">
        <div class="container">

            <a class="navbar-brand fw-bold me-4" href="<?= $homePrefix; ?>index.php">
                <b>Caterin</b>App
            </a>

            <button class="navbar-toggler border-light"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#menuUtama">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menuUtama">

                <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-1">

                    <li class="nav-item">
                        <a class="nav-link <?= $halamanSekarang == 'index.php' ? 'active' : ''; ?>"
                           href="<?= $homePrefix; ?>index.php">
                            Beranda
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?= $halamanSekarang == 'katalog.php' ? 'active' : ''; ?>"
                           href="<?= $homePrefix; ?>katalog.php">
                            Paket Catering
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?= $halamanSekarang == 'rekomendasi.php' ? 'active' : ''; ?>"
                           href="<?= $homePrefix; ?>rekomendasi.php">
                            Cari Rekomendasi
                        </a>
                    </li>

                    <?php if (sudahLogin() && $_SESSION['user']['role'] == 'user'): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= $halamanSekarang == 'pesanan_saya.php' ? 'active' : ''; ?>"
                               href="<?= $homePrefix; ?>pesanan_saya.php">
                                Pesanan Saya
                            </a>
                        </li>
                    <?php endif; ?>

                </ul>

                <ul class="navbar-nav ms-auto align-items-lg-center gap-2">

                    <?php if (sudahLogin()): ?>

                        <li class="nav-item">
                            <span class="nav-link mb-0">
                                <?= aman($_SESSION['user']['nama']); ?>
                            </span>
                        </li>

                        <li class="nav-item">
                            <a class="btn btn-outline-light btn-sm px-3"
                               href="<?= $homePrefix; ?>auth/logout.php"
                               onclick="return confirm('Yakin ingin keluar?')">
                                Keluar
                            </a>
                        </li>

                    <?php else: ?>

                        <li class="nav-item">
                            <a class="btn btn-outline-light btn-sm px-3"
                               href="<?= $homePrefix; ?>auth/login.php">
                                Masuk
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="btn btn-light btn-sm px-3 text-caterin fw-semibold"
                               href="<?= $homePrefix; ?>auth/register.php">
                                Daftar
                            </a>
                        </li>

                    <?php endif; ?>

                </ul>
            </div>
        </div>
    </nav>

    <main class="app-main">

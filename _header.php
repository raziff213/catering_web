
<?php
require_once __DIR__ . '/../config/fungsi.php';

wajibAdmin();

$namaAdmin = $_SESSION['user']['nama'];
$halaman = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Panel - Caterin</title>

    <!-- CSS AdminLTE -->
    <link rel="stylesheet" href="../assets/css/adminlte.min.css">
</head>

<body class="layout-fixed sidebar-expand-lg sidebar-open bg-body-tertiary">

<div class="app-wrapper">

    <!-- NAVBAR -->
    <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">

            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                        Menu
                    </a>
                </li>

                <li class="nav-item d-none d-md-block">
                    <span class="nav-link fw-semibold">
                        Dashboard Admin
                    </span>
                </li>
            </ul>

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <span class="nav-link">
                        <?= aman($namaAdmin); ?>
                    </span>
                </li>

                <li class="nav-item">
                    <a href="../auth/logout.php"
                       class="nav-link text-danger"
                       onclick="return confirm('Yakin ingin keluar?')">
                        Keluar
                    </a>
                </li>

            </ul>
        </div>
    </nav>

    <!-- SIDEBAR -->
    <aside class="app-sidebar bg-dark shadow" data-bs-theme="dark">

        <div class="sidebar-brand">
            <a href="index.php" class="brand-link">
                <span class="brand-text fw-light">
                    <b>CATERIN</b> ADMIN
                </span>
            </a>
        </div>

        <div class="sidebar-wrapper">
            <nav class="mt-2">

                <ul class="nav sidebar-menu flex-column"
                    data-lte-toggle="treeview"
                    role="menu">

                    <li class="nav-item">
                        <a href="index.php"
                           class="nav-link <?= $halaman == 'index.php' ? 'active' : ''; ?>">
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="paket.php"
                           class="nav-link <?= $halaman == 'paket.php' ? 'active' : ''; ?>">
                            <p>Data Paket Catering</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="pesanan.php"
                           class="nav-link <?= $halaman == 'pesanan.php' ? 'active' : ''; ?>">
                            <p>Data Pesanan</p>
                        </a>
                    </li>

                    <li class="nav-header">LAINNYA</li>

                    <li class="nav-item">
                        <a href="../index.php" class="nav-link">
                            <p>Lihat Website</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="../auth/logout.php"
                           class="nav-link text-danger"
                           onclick="return confirm('Yakin ingin keluar?')">
                            <p>Logout</p>
                        </a>
                    </li>

                </ul>
            </nav>
        </div>

    </aside>

    <!-- KONTEN UTAMA -->
    <main class="app-main">

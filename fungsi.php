<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/koneksi.php';

function rupiah($angka) {
    return "Rp " . number_format($angka, 0, ",", ".");
}

function sudahLogin() {
    return isset($_SESSION['user']);
}

function wajibLogin() {
    if (!sudahLogin()) {
        header("Location: ../auth/login.php");
        exit;
    }
}

function wajibAdmin() {
    wajibLogin();
    if ($_SESSION['user']['role'] != 'admin') {
        header("Location: ../index.php");
        exit;
    }
}

function aman($teks) {
    if ($teks === null) {
        return '';
    }
    return htmlspecialchars($teks, ENT_QUOTES, 'UTF-8');
}
?>

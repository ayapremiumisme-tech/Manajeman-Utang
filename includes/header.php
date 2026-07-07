<?php
require_once __DIR__ . '/auth.php';
$current = basename($_SERVER['PHP_SELF']);
$current_dir = basename(dirname($_SERVER['PHP_SELF']));
function isActive($page) {
    global $current, $current_dir;
    if (strpos($page, '/') !== false) {
        $parts = explode('/', $page);
        return $current_dir === $parts[0] && $current === $parts[1];
    }
    return $current === $page;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="theme-color" content="#0a0e1a">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="Utangku">
    <meta name="mobile-web-app-capable" content="yes">
    <link rel="manifest" href="/Manajeman-Utang/manifest.json">
    <link rel="apple-touch-icon" href="/Manajeman-Utang/assets/icons/icon-192.png">
    <title>Aplikasi Manajemen Utang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="/Manajeman-Utang/assets/css/style.css">
</head>
<body>

<!-- ─── TOP NAVBAR (Desktop) ─── -->
<nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
        <a class="navbar-brand" href="/Manajeman-Utang/dashboard.php">
            <i class="bi bi-wallet2"></i> Manajemen Utang
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <i class="bi bi-list text-white"></i>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link <?= isActive('dashboard.php') ? 'active' : '' ?>" href="/Manajeman-Utang/dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= isActive('data_utang/index.php') ? 'active' : '' ?>" href="/Manajeman-Utang/data_utang/index.php"><i class="bi bi-table"></i> Data Utang</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= isActive('pembayaran/riwayat.php') ? 'active' : '' ?>" href="/Manajeman-Utang/pembayaran/riwayat.php"><i class="bi bi-cash-coin"></i> Pembayaran</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link <?= $current_dir === 'laporan' ? 'active' : '' ?>" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-file-earmark-bar-graph"></i> Laporan <i class="bi bi-chevron-down" style="font-size:0.6rem;"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-dark">
                        <li><a class="dropdown-item <?= $current === 'pdf.php' ? 'active' : '' ?>" href="/Manajeman-Utang/laporan/pdf.php"><i class="bi bi-filetype-pdf"></i> Export PDF</a></li>
                        <li><a class="dropdown-item <?= $current === 'excel.php' ? 'active' : '' ?>" href="/Manajeman-Utang/laporan/excel.php"><i class="bi bi-file-earmark-excel"></i> Export Excel</a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= isActive('tentang.php') ? 'active' : '' ?>" href="/Manajeman-Utang/tentang.php"><i class="bi bi-info-circle"></i> Tentang</a>
                </li>
                <li class="nav-item dropdown ms-2">
                    <a class="nav-link" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle"></i> <?= htmlspecialchars($_SESSION['username']) ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark">
                        <li><a class="dropdown-item" href="/Manajeman-Utang/auth/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>


<div class="container-fluid mt-3">

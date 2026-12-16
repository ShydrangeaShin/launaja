<?php
$page_title = $page_title ?? 'Launaja';
$uri = $_SERVER['PHP_SELF'];
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($page_title) ?> - Launaja</title>
    <link href="/launaja/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="/launaja/asset/css/app.css" rel="stylesheet">
</head>
<body>
<a href="#konten-utama" class="visually-hidden-focusable p-2 bg-white border">Langsung ke konten</a>

<nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top app-navbar">
    <div class="container">
        <a class="navbar-brand" href="/launaja/index.php">Launaja</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navUtama" aria-controls="navUtama" aria-expanded="false" aria-label="Buka menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navUtama">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-lg-2">
                <li class="nav-item">
                    <a class="nav-link <?= basename($uri) === 'index.php' && dirname($uri) === '/launaja' ? 'active' : '' ?>" href="/launaja/index.php">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= str_contains($uri, '/transaksi/') ? 'active' : '' ?>" href="/launaja/transaksi/index.php">Transaksi</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= str_contains($uri, '/pelanggan/') ? 'active' : '' ?>" href="/launaja/pelanggan/index.php">Pelanggan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= str_contains($uri, '/jenis_cucian/') ? 'active' : '' ?>" href="/launaja/jenis_cucian/index.php">Jenis cucian</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= str_contains($uri, '/user/') ? 'active' : '' ?>" href="/launaja/user/index.php">Petugas</a>
                </li>
            </ul>
            <div class="d-flex align-items-center gap-3">
                <span class="text-secondary small">Petugas: <strong class="text-dark"><?= htmlspecialchars($_SESSION['nama']) ?></strong></span>
                <a href="/launaja/logout.php" class="btn btn-outline-danger btn-sm">Keluar</a>
            </div>
        </div>
    </div>
</nav>

<main id="konten-utama" class="container py-4">
<?php
require_once 'config/koneksi.php';

$no_hp = trim($_GET['no_hp'] ?? '');
$hasil = [];
$sudah_cari = false;

if ($no_hp !== '') {
    $sudah_cari = true;
    $stmt = mysqli_prepare($conn, "
        SELECT t.id_transaksi, t.tgl_masuk, t.berat_kg, t.total_harga, t.status,
               p.nama AS nama_pelanggan, j.nama_jenis
        FROM transaksi t
        INNER JOIN pelanggan p ON t.id_pelanggan = p.id_pelanggan
        INNER JOIN jenis_cucian j ON t.id_jenis = j.id_jenis
        WHERE p.no_hp = ?
        ORDER BY t.id_transaksi DESC
    ");
    mysqli_stmt_bind_param($stmt, "s", $no_hp);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    while ($row = mysqli_fetch_assoc($res)) {
        $hasil[] = $row;
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lacak cucian - Launaja</title>
    <link href="/launaja/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="/launaja/asset/css/app.css" rel="stylesheet">
</head>
<body>

<nav class="navbar bg-white border-bottom">
    <div class="container">
        <a class="navbar-brand" href="/launaja/track.php">Launaja</a>
        <a href="/launaja/login.php" class="btn btn-outline-secondary btn-sm">Login petugas</a>
    </div>
</nav>

<main class="container tracking-page py-5">
    <div class="mb-4">
        <h1 class="h3 fw-bold mb-1">Lacak status cucian</h1>
        <p class="text-secondary mb-0">Masukkan nomor HP atau WhatsApp yang didaftarkan saat menyerahkan cucian.</p>
    </div>

    <div class="card tracking-form mb-4">
        <div class="card-body p-4">
            <form method="get" class="row g-2">
                <div class="col-sm-9">
                    <label for="no_hp" class="visually-hidden">Nomor HP / WhatsApp</label>
                    <input type="text" id="no_hp" name="no_hp" class="form-control"
                           placeholder="Contoh: 081266778899"
                           value="<?= htmlspecialchars($no_hp) ?>" required autofocus>
                </div>
                <div class="col-sm-3 d-grid">
                    <button type="submit" class="btn btn-primary">Cek status</button>
                </div>
            </form>
        </div>
    </div>

    <?php if ($sudah_cari): ?>
        <?php if (empty($hasil)): ?>
            <div class="alert alert-warning">
                Data cucian untuk nomor <strong><?= htmlspecialchars($no_hp) ?></strong> tidak ditemukan. Periksa kembali nomor HP Anda.
            </div>
        <?php else: ?>
            <div class="card">
                <div class="card-header bg-white py-3">
                    <span class="text-secondary small">Riwayat cucian atas nama:</span>
                    <div class="fw-bold"><?= htmlspecialchars($hasil[0]['nama_pelanggan']) ?></div>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Tanggal masuk</th>
                                <th>Layanan</th>
                                <th class="text-end">Berat</th>
                                <th class="text-end">Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($hasil as $row):
                            $badge = match ($row['status']) {
                                'Proses' => 'badge-proses',
                                'Selesai' => 'badge-selesai',
                                default => 'badge-diambil',
                            };
                        ?>
                            <tr>
                                <td class="angka"><?= htmlspecialchars($row['tgl_masuk']) ?></td>
                                <td class="fw-medium"><?= htmlspecialchars($row['nama_jenis']) ?></td>
                                <td class="text-end angka"><?= number_format($row['berat_kg'], 2, ',', '.') ?> kg</td>
                                <td class="text-end angka">Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
                                <td><span class="badge <?= $badge ?>"><?= htmlspecialchars($row['status']) ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</main>

<footer class="bg-white border-top py-3 mt-auto">
    <div class="container text-secondary small text-center">
        Launaja - Laundry Aja!
    </div>
</footer>

</body>
</html>
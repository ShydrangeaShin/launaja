<?php
require_once 'config/cek_login.php';
require_once 'config/koneksi.php';

$jml_proses = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM transaksi WHERE status = 'Proses'"))[0];
$jml_selesai = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM transaksi WHERE status = 'Selesai'"))[0];
$jml_pelanggan = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM pelanggan"))[0];
$total_masuk = mysqli_fetch_row(mysqli_query($conn, "SELECT COALESCE(SUM(total_harga), 0) FROM transaksi"))[0];

$antrean = mysqli_query($conn, "SELECT t.id_transaksi, t.tgl_masuk, t.berat_kg, t.total_harga, t.status,
    p.nama AS nama_pelanggan, j.nama_jenis
    FROM transaksi t
    INNER JOIN pelanggan p ON t.id_pelanggan = p.id_pelanggan
    INNER JOIN jenis_cucian j ON t.id_jenis = j.id_jenis
    WHERE t.status != 'Diambil'
    ORDER BY t.id_transaksi DESC
    LIMIT 8");

$page_title = 'Dashboard';
require_once 'includes/header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Ringkasan Operasional</h1>
        <p class="text-secondary mb-0">Pantau antrean cucian aktif dan catat pesanan baru.</p>
    </div>
    <a href="/launaja/transaksi/tambah.php" class="btn btn-primary">Catat Transaksi</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="text-secondary small mb-1">Sedang Diproses</div>
                <div class="h3 fw-bold angka mb-0"><?= $jml_proses ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="text-secondary small mb-1">Siap Diambil</div>
                <div class="h3 fw-bold angka mb-0"><?= $jml_selesai ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="text-secondary small mb-1">Total Pelanggan</div>
                <div class="h3 fw-bold angka mb-0"><?= $jml_pelanggan ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="text-secondary small mb-1">Total Pemasukan</div>
                <div class="h3 fw-bold angka mb-0">Rp <?= number_format($total_masuk, 0, ',', '.') ?></div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h2 class="h6 fw-bold mb-0">Cucian Aktif (Belum Diambil)</h2>
        <a href="/launaja/transaksi/index.php" class="btn btn-outline-secondary btn-sm">Lihat Semua</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Pelanggan</th>
                    <th>Layanan</th>
                    <th class="text-end">Berat</th>
                    <th class="text-end">Total</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (mysqli_num_rows($antrean) === 0): ?>
                <tr><td colspan="7" class="text-center text-secondary py-4">Tidak ada antrean cucian aktif.</td></tr>
            <?php else: ?>
                <?php while ($row = mysqli_fetch_assoc($antrean)): ?>
                <tr>
                    <td class="angka"><?= htmlspecialchars($row['tgl_masuk']) ?></td>
                    <td class="fw-medium"><?= htmlspecialchars($row['nama_pelanggan']) ?></td>
                    <td><?= htmlspecialchars($row['nama_jenis']) ?></td>
                    <td class="text-end angka"><?= number_format($row['berat_kg'], 2, ',', '.') ?> kg</td>
                    <td class="text-end angka">Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
                    <td>
                        <span class="badge <?= $row['status'] === 'Proses' ? 'badge-proses' : 'badge-selesai' ?>">
                            <?= htmlspecialchars($row['status']) ?>
                        </span>
                    </td>
                    <td class="text-end">
                        <a href="/launaja/transaksi/edit.php?id=<?= $row['id_transaksi'] ?>" class="btn btn-outline-primary btn-sm">Perbarui Status</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
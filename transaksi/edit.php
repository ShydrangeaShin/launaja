<?php
require_once '../config/cek_login.php';
require_once '../config/koneksi.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit;
}
$id = (int) $_GET['id'];

$stmt = mysqli_prepare($conn, "
    SELECT t.*, p.nama AS nama_pelanggan, j.nama_jenis, j.harga_per_kg
    FROM transaksi t
    INNER JOIN pelanggan p ON t.id_pelanggan = p.id_pelanggan
    INNER JOIN jenis_cucian j ON t.id_jenis = j.id_jenis
    WHERE t.id_transaksi = ?
");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$row) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $berat_kg = (float) $_POST['berat_kg'];
    $status = $_POST['status'];
    $total_harga = (int) round($berat_kg * (int) $row['harga_per_kg']);

    $upd = mysqli_prepare($conn, "UPDATE transaksi SET berat_kg = ?, total_harga = ?, status = ? WHERE id_transaksi = ?");
    mysqli_stmt_bind_param($upd, "disi", $berat_kg, $total_harga, $status, $id);
    mysqli_stmt_execute($upd);

    header("Location: index.php?pesan=ubah");
    exit;
}

$page_title = 'Perbarui Status Transaksi';
require_once '../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <h1 class="h3 fw-bold mb-3">Perbarui Status Transaksi</h1>
        <div class="card">
            <div class="card-body p-4">
                <div class="mb-3 p-3 bg-light rounded border">
                    <div class="small text-secondary">Pelanggan & Layanan</div>
                    <div class="fw-bold"><?= htmlspecialchars($row['nama_pelanggan']) ?></div>
                    <div class="small"><?= htmlspecialchars($row['nama_jenis']) ?> (Rp <?= number_format($row['harga_per_kg'], 0, ',', '.') ?>/kg)</div>
                </div>

                <form method="post">
                    <div class="mb-3">
                        <label for="berat_kg" class="form-label">Berat Cucian (Kg)</label>
                        <input type="number" id="berat_kg" name="berat_kg" step="0.1" min="0.1" class="form-control" value="<?= $row['berat_kg'] ?>" required>
                    </div>
                    <div class="mb-4">
                        <label for="status" class="form-label">Status Cucian</label>
                        <select id="status" name="status" class="form-select" required>
                            <?php foreach (['Proses', 'Selesai', 'Diambil'] as $st): ?>
                                <option value="<?= $st ?>" <?= $row['status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        <a href="index.php" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
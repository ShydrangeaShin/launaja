<?php
require_once '../config/cek_login.php';
require_once '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_user = (int) $_SESSION['id_user'];
    $id_pelanggan = (int) $_POST['id_pelanggan'];
    $id_jenis = (int) $_POST['id_jenis'];
    $tgl_masuk = $_POST['tgl_masuk'];
    $berat_kg = (float) $_POST['berat_kg'];

    $stmt_harga = mysqli_prepare($conn, "SELECT harga_per_kg FROM jenis_cucian WHERE id_jenis = ?");
    mysqli_stmt_bind_param($stmt_harga, "i", $id_jenis);
    mysqli_stmt_execute($stmt_harga);
    $jenis = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt_harga));

    $total_harga = (int) round($berat_kg * (int) $jenis['harga_per_kg']);

    $stmt = mysqli_prepare($conn, "INSERT INTO transaksi (id_user, id_pelanggan, id_jenis, tgl_masuk, berat_kg, total_harga, status) VALUES (?, ?, ?, ?, ?, ?, 'Proses')");
    mysqli_stmt_bind_param($stmt, "iiisdi", $id_user, $id_pelanggan, $id_jenis, $tgl_masuk, $berat_kg, $total_harga);
    mysqli_stmt_execute($stmt);

    header("Location: index.php?pesan=simpan");
    exit;
}

$pelanggan_list = mysqli_query($conn, "SELECT id_pelanggan, nama, no_hp FROM pelanggan ORDER BY nama ASC");
$jenis_list = mysqli_query($conn, "SELECT id_jenis, nama_jenis, harga_per_kg FROM jenis_cucian ORDER BY nama_jenis ASC");

$page_title = 'Catat Transaksi';
require_once '../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <h1 class="h3 fw-bold mb-3">Catat Transaksi Baru</h1>
        <div class="card">
            <div class="card-body p-4">
                <form method="post">
                    <div class="mb-3">
                        <label for="id_pelanggan" class="form-label">Pelanggan</label>
                        <select id="id_pelanggan" name="id_pelanggan" class="form-select" required>
                            <option value="">-- Pilih Pelanggan --</option>
                            <?php while ($p = mysqli_fetch_assoc($pelanggan_list)): ?>
                                <option value="<?= $p['id_pelanggan'] ?>"><?= htmlspecialchars($p['nama']) ?> (<?= htmlspecialchars($p['no_hp']) ?>)</option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="id_jenis" class="form-label">Jenis Cucian</label>
                        <select id="id_jenis" name="id_jenis" class="form-select" required>
                            <option value="">-- Pilih Layanan --</option>
                            <?php while ($j = mysqli_fetch_assoc($jenis_list)): ?>
                                <option value="<?= $j['id_jenis'] ?>"><?= htmlspecialchars($j['nama_jenis']) ?> - Rp <?= number_format($j['harga_per_kg'], 0, ',', '.') ?>/kg</option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="row g-3 mb-4">
                        <div class="col-sm-6">
                            <label for="tgl_masuk" class="form-label">Tanggal Masuk</label>
                            <input type="date" id="tgl_masuk" name="tgl_masuk" class="form-control" value="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="col-sm-6">
                            <label for="berat_kg" class="form-label">Berat Cucian (Kg)</label>
                            <input type="number" id="berat_kg" name="berat_kg" step="0.1" min="0.1" class="form-control" placeholder="Contoh: 2.5" required>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Simpan Transaksi</button>
                        <a href="index.php" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
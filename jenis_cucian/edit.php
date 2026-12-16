<?php
require_once '../config/cek_login.php';
require_once '../config/koneksi.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit;
}
$id = (int) $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_jenis = trim($_POST['nama_jenis']);
    $harga_per_kg = (int) $_POST['harga_per_kg'];

    $stmt = mysqli_prepare($conn, "UPDATE jenis_cucian SET nama_jenis = ?, harga_per_kg = ? WHERE id_jenis = ?");
    mysqli_stmt_bind_param($stmt, "sii", $nama_jenis, $harga_per_kg, $id);
    mysqli_stmt_execute($stmt);

    header("Location: index.php?pesan=ubah");
    exit;
}

$stmt = mysqli_prepare($conn, "SELECT * FROM jenis_cucian WHERE id_jenis = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$row) {
    header("Location: index.php");
    exit;
}

$page_title = 'Ubah Layanan';
require_once '../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <h1 class="h3 fw-bold mb-3">Ubah jenis cucian</h1>
        <div class="card">
            <div class="card-body p-4">
                <form method="post">
                    <div class="mb-3">
                        <label for="nama_jenis" class="form-label">Nama layanan</label>
                        <input type="text" id="nama_jenis" name="nama_jenis" class="form-control" value="<?= htmlspecialchars($row['nama_jenis']) ?>" required>
                    </div>
                    <div class="mb-4">
                        <label for="harga_per_kg" class="form-label">Harga per kg (Rp)</label>
                        <input type="number" id="harga_per_kg" name="harga_per_kg" min="500" step="500" class="form-control" value="<?= (int) $row['harga_per_kg'] ?>" required>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Perbarui layanan</button>
                        <a href="index.php" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
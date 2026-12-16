<?php
require_once '../config/cek_login.php';
require_once '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_jenis = trim($_POST['nama_jenis']);
    $harga_per_kg = (int) $_POST['harga_per_kg'];

    $stmt = mysqli_prepare($conn, "INSERT INTO jenis_cucian (nama_jenis, harga_per_kg) VALUES (?, ?)");
    mysqli_stmt_bind_param($stmt, "si", $nama_jenis, $harga_per_kg);
    mysqli_stmt_execute($stmt);

    header("Location: index.php?pesan=simpan");
    exit;
}

$page_title = 'Tambah Layanan';
require_once '../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <h1 class="h3 fw-bold mb-3">Tambah jenis cucian</h1>
        <div class="card">
            <div class="card-body p-4">
                <form method="post">
                    <div class="mb-3">
                        <label for="nama_jenis" class="form-label">Nama layanan</label>
                        <input type="text" id="nama_jenis" name="nama_jenis" class="form-control" placeholder="Contoh: Cuci ekspres 1 hari" required>
                    </div>
                    <div class="mb-4">
                        <label for="harga_per_kg" class="form-label">Harga per kg (Rp)</label>
                        <input type="number" id="harga_per_kg" name="harga_per_kg" min="500" step="500" class="form-control" required>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Simpan layanan</button>
                        <a href="index.php" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
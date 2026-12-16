<?php
require_once '../config/cek_login.php';
require_once '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama']);
    $no_hp = trim($_POST['no_hp']);
    $alamat = trim($_POST['alamat']);

    $stmt = mysqli_prepare($conn, "INSERT INTO pelanggan (nama, no_hp, alamat) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sss", $nama, $no_hp, $alamat);
    mysqli_stmt_execute($stmt);

    header("Location: index.php?pesan=simpan");
    exit;
}

$page_title = 'Tambah Pelanggan';
require_once '../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <h1 class="h3 fw-bold mb-3">Tambah pelanggan</h1>
        <div class="card">
            <div class="card-body p-4">
                <form method="post">
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama lengkap</label>
                        <input type="text" id="nama" name="nama" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="no_hp" class="form-label">Nomor HP / WhatsApp</label>
                        <input type="text" id="no_hp" name="no_hp" class="form-control" placeholder="Contoh: 081234567890" required>
                    </div>
                    <div class="mb-4">
                        <label for="alamat" class="form-label">Alamat</label>
                        <textarea id="alamat" name="alamat" rows="3" class="form-control" required></textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Simpan pelanggan</button>
                        <a href="index.php" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
<?php
require_once '../config/cek_login.php';
require_once '../config/koneksi.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit;
}
$id = (int) $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama']);
    $no_hp = trim($_POST['no_hp']);
    $alamat = trim($_POST['alamat']);

    $stmt = mysqli_prepare($conn, "UPDATE pelanggan SET nama = ?, no_hp = ?, alamat = ? WHERE id_pelanggan = ?");
    mysqli_stmt_bind_param($stmt, "sssi", $nama, $no_hp, $alamat, $id);
    mysqli_stmt_execute($stmt);

    header("Location: index.php?pesan=ubah");
    exit;
}

$stmt = mysqli_prepare($conn, "SELECT * FROM pelanggan WHERE id_pelanggan = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$row) {
    header("Location: index.php");
    exit;
}

$page_title = 'Ubah Pelanggan';
require_once '../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <h1 class="h3 fw-bold mb-3">Ubah data pelanggan</h1>
        <div class="card">
            <div class="card-body p-4">
                <form method="post">
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama lengkap</label>
                        <input type="text" id="nama" name="nama" class="form-control" value="<?= htmlspecialchars($row['nama']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="no_hp" class="form-label">Nomor HP / WhatsApp</label>
                        <input type="text" id="no_hp" name="no_hp" class="form-control" value="<?= htmlspecialchars($row['no_hp']) ?>" required>
                    </div>
                    <div class="mb-4">
                        <label for="alamat" class="form-label">Alamat</label>
                        <textarea id="alamat" name="alamat" rows="3" class="form-control" required><?= htmlspecialchars($row['alamat']) ?></textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Perbarui data</button>
                        <a href="index.php" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
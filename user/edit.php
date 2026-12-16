<?php
require_once '../config/cek_login.php';
require_once '../config/koneksi.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit;
}
$id = (int) $_GET['id'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama']);
    $username = trim($_POST['username']);
    $password_baru = $_POST['password'] ?? '';

    try {
        if ($password_baru !== '') {
            $hash = password_hash($password_baru, PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($conn, "UPDATE users SET nama = ?, username = ?, password = ? WHERE id_user = ?");
            mysqli_stmt_bind_param($stmt, "sssi", $nama, $username, $hash, $id);
        } else {
            $stmt = mysqli_prepare($conn, "UPDATE users SET nama = ?, username = ? WHERE id_user = ?");
            mysqli_stmt_bind_param($stmt, "ssi", $nama, $username, $id);
        }
        mysqli_stmt_execute($stmt);

        if ($id === (int) $_SESSION['id_user']) {
            $_SESSION['nama'] = $nama;
        }
        header("Location: index.php?pesan=ubah");
        exit;
    } catch (mysqli_sql_exception $e) {
        $error = "Username sudah dipakai akun lain.";
    }
}

$stmt = mysqli_prepare($conn, "SELECT id_user, nama, username FROM users WHERE id_user = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$row) {
    header("Location: index.php");
    exit;
}

$page_title = 'Ubah Petugas';
require_once '../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <h1 class="h3 fw-bold mb-3">Ubah akun petugas</h1>
        <div class="card">
            <div class="card-body p-4">
                <?php if ($error): ?>
                    <div class="alert alert-danger py-2"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>
                <form method="post">
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama petugas</label>
                        <input type="text" id="nama" name="nama" class="form-control" value="<?= htmlspecialchars($row['nama']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" id="username" name="username" class="form-control" value="<?= htmlspecialchars($row['username']) ?>" required>
                    </div>
                    <div class="mb-4">
                        <label for="password" class="form-label">Password baru <span class="text-secondary fw-normal">(kosongkan jika tidak diganti)</span></label>
                        <input type="password" id="password" name="password" class="form-control">
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Perbarui petugas</button>
                        <a href="index.php" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
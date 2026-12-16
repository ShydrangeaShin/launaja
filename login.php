<?php
session_start();
require_once 'config/koneksi.php';

if (isset($_SESSION['id_user'])) {
    header("Location: /launaja/index.php");
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = mysqli_prepare($conn, "SELECT id_user, nama, password FROM users WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['id_user'] = $user['id_user'];
        $_SESSION['nama'] = $user['nama'];
        header("Location: /launaja/index.php");
        exit;
    }
    $error = "Username atau password tidak sesuai.";
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - Launaja</title>
    <link href="/launaja/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="/launaja/asset/css/app.css" rel="stylesheet">
</head>
<body class="justify-content-center align-items-center p-3">

<div class="card login-card w-100">
    <div class="card-body p-4">
        <h1 class="h4 fw-bold text-primary mb-1">Launaja</h1>
        <p class="text-secondary small mb-4">Masuk sebagai petugas untuk mengelola cucian dan transaksi.</p>

        <?php if ($error): ?>
            <div class="alert alert-danger py-2 small"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="post">
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" id="username" name="username" class="form-control" required autofocus>
            </div>
            <div class="mb-4">
                <label for="password" class="form-label">Password</label>
                <input type="password" id="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Masuk ke sistem</button>
        </form>
        <hr class="my-3">
        <div class="text-center">
            <a href="/launaja/track.php" class="text-decoration-none small">
                Pelanggan? Cek status cucian di sini
            </a>
        </div>
    </div>
</div>

</body>
</html>
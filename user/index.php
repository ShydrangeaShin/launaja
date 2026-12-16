<?php
require_once '../config/cek_login.php';
require_once '../config/koneksi.php';

if (isset($_GET['hapus']) && is_numeric($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    if ($id === (int) $_SESSION['id_user']) {
        header("Location: index.php?pesan=gagal_diri");
        exit;
    }
    try {
        $stmt = mysqli_prepare($conn, "DELETE FROM users WHERE id_user = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        header("Location: index.php?pesan=hapus");
        exit;
    } catch (mysqli_sql_exception $e) {
        header("Location: index.php?pesan=gagal_relasi");
        exit;
    }
}

$data = mysqli_query($conn, "SELECT id_user, nama, username FROM users ORDER BY id_user ASC");
$pesan = $_GET['pesan'] ?? '';

$page_title = 'Data Petugas';
require_once '../includes/header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Data petugas</h1>
        <p class="text-secondary mb-0">Akun admin/petugas yang berhak mencatat dan memperbarui transaksi.</p>
    </div>
    <a href="tambah.php" class="btn btn-primary">Tambah petugas</a>
</div>

<?php if ($pesan === 'simpan'): ?>
    <div class="alert alert-success py-2">Akun petugas berhasil ditambahkan.</div>
<?php elseif ($pesan === 'ubah'): ?>
    <div class="alert alert-success py-2">Akun petugas berhasil diperbarui.</div>
<?php elseif ($pesan === 'hapus'): ?>
    <div class="alert alert-success py-2">Akun petugas berhasil dihapus.</div>
<?php elseif ($pesan === 'gagal_diri'): ?>
    <div class="alert alert-warning py-2">Anda tidak dapat menghapus akun yang sedang digunakan login.</div>
<?php elseif ($pesan === 'gagal_relasi'): ?>
    <div class="alert alert-warning py-2">Petugas tidak dapat dihapus karena tercatat menangani transaksi.</div>
<?php endif; ?>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th style="width: 60px;">No</th>
                    <th>Nama petugas</th>
                    <th>Username</th>
                    <th class="text-end" style="width: 170px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php $no = 1; while ($row = mysqli_fetch_assoc($data)): ?>
                <tr>
                    <td class="angka"><?= $no++ ?></td>
                    <td class="fw-medium"><?= htmlspecialchars($row['nama']) ?></td>
                    <td><?= htmlspecialchars($row['username']) ?></td>
                    <td class="text-end">
                        <a href="edit.php?id=<?= $row['id_user'] ?>" class="btn btn-outline-secondary btn-sm">Ubah</a>
                        <?php if ((int) $row['id_user'] !== (int) $_SESSION['id_user']): ?>
                            <div class="dropdown d-inline-block">
                                <button class="btn btn-outline-danger btn-sm" type="button" data-bs-toggle="dropdown" aria-expanded="false">Hapus</button>
                                <div class="dropdown-menu dropdown-menu-end p-2">
                                    <p class="small text-secondary px-2 mb-2">Yakin ingin menghapus petugas ini?</p>
                                    <a href="index.php?hapus=<?= $row['id_user'] ?>" class="dropdown-item text-danger rounded-1">Ya, hapus petugas</a>
                                </div>
                            </div>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
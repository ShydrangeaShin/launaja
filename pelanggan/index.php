<?php
require_once '../config/cek_login.php';
require_once '../config/koneksi.php';

if (isset($_GET['hapus']) && is_numeric($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    try {
        $stmt = mysqli_prepare($conn, "DELETE FROM pelanggan WHERE id_pelanggan = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        header("Location: index.php?pesan=hapus");
        exit;
    } catch (mysqli_sql_exception $e) {
        header("Location: index.php?pesan=gagal_relasi");
        exit;
    }
}

$data = mysqli_query($conn, "SELECT * FROM pelanggan ORDER BY id_pelanggan DESC");
$pesan = $_GET['pesan'] ?? '';

$page_title = 'Data Pelanggan';
require_once '../includes/header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Data pelanggan</h1>
        <p class="text-secondary mb-0">Kelola daftar pelanggan yang menggunakan jasa laundry.</p>
    </div>
    <a href="tambah.php" class="btn btn-primary">Tambah pelanggan</a>
</div>

<?php if ($pesan === 'simpan'): ?>
    <div class="alert alert-success py-2">Data pelanggan berhasil disimpan.</div>
<?php elseif ($pesan === 'ubah'): ?>
    <div class="alert alert-success py-2">Data pelanggan berhasil diperbarui.</div>
<?php elseif ($pesan === 'hapus'): ?>
    <div class="alert alert-success py-2">Data pelanggan berhasil dihapus.</div>
<?php elseif ($pesan === 'gagal_relasi'): ?>
    <div class="alert alert-warning py-2">Pelanggan tidak dapat dihapus karena masih memiliki riwayat transaksi.</div>
<?php endif; ?>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th style="width: 60px;">No</th>
                    <th>Nama pelanggan</th>
                    <th>Nomor HP / WA</th>
                    <th>Alamat</th>
                    <th class="text-end" style="width: 170px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (mysqli_num_rows($data) === 0): ?>
                <tr><td colspan="5" class="text-center text-secondary py-4">Belum ada data pelanggan.</td></tr>
            <?php else: ?>
                <?php $no = 1; while ($row = mysqli_fetch_assoc($data)): ?>
                <tr>
                    <td class="angka"><?= $no++ ?></td>
                    <td class="fw-medium"><?= htmlspecialchars($row['nama']) ?></td>
                    <td class="angka"><?= htmlspecialchars($row['no_hp']) ?></td>
                    <td><?= htmlspecialchars($row['alamat']) ?></td>
                    <td class="text-end">
                        <a href="edit.php?id=<?= $row['id_pelanggan'] ?>" class="btn btn-outline-secondary btn-sm">Ubah</a>
                        <div class="dropdown d-inline-block">
                            <button class="btn btn-outline-danger btn-sm" type="button" data-bs-toggle="dropdown" aria-expanded="false">Hapus</button>
                            <div class="dropdown-menu dropdown-menu-end p-2">
                                <p class="small text-secondary px-2 mb-2">Yakin ingin menghapus pelanggan ini?</p>
                                <a href="index.php?hapus=<?= $row['id_pelanggan'] ?>" class="dropdown-item text-danger rounded-1">Ya, hapus pelanggan</a>
                            </div>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
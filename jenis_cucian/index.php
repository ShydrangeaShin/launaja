<?php
require_once '../config/cek_login.php';
require_once '../config/koneksi.php';

if (isset($_GET['hapus']) && is_numeric($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    try {
        $stmt = mysqli_prepare($conn, "DELETE FROM jenis_cucian WHERE id_jenis = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        header("Location: index.php?pesan=hapus");
        exit;
    } catch (mysqli_sql_exception $e) {
        header("Location: index.php?pesan=gagal_relasi");
        exit;
    }
}

$data = mysqli_query($conn, "SELECT * FROM jenis_cucian ORDER BY id_jenis ASC");
$pesan = $_GET['pesan'] ?? '';

$page_title = 'Jenis Cucian';
require_once '../includes/header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Jenis cucian</h1>
        <p class="text-secondary mb-0">Daftar paket layanan laundry dan tarif per kilogram.</p>
    </div>
    <a href="tambah.php" class="btn btn-primary">Tambah layanan</a>
</div>

<?php if ($pesan === 'simpan'): ?>
    <div class="alert alert-success py-2">Layanan cucian berhasil disimpan.</div>
<?php elseif ($pesan === 'ubah'): ?>
    <div class="alert alert-success py-2">Layanan cucian berhasil diperbarui.</div>
<?php elseif ($pesan === 'hapus'): ?>
    <div class="alert alert-success py-2">Layanan cucian berhasil dihapus.</div>
<?php elseif ($pesan === 'gagal_relasi'): ?>
    <div class="alert alert-warning py-2">Layanan tidak dapat dihapus karena sudah dipakai pada data transaksi.</div>
<?php endif; ?>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th style="width: 60px;">No</th>
                    <th>Nama layanan</th>
                    <th class="text-end">Harga per kg</th>
                    <th class="text-end" style="width: 170px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (mysqli_num_rows($data) === 0): ?>
                <tr><td colspan="4" class="text-center text-secondary py-4">Belum ada layanan cucian.</td></tr>
            <?php else: ?>
                <?php $no = 1; while ($row = mysqli_fetch_assoc($data)): ?>
                <tr>
                    <td class="angka"><?= $no++ ?></td>
                    <td class="fw-medium"><?= htmlspecialchars($row['nama_jenis']) ?></td>
                    <td class="text-end angka">Rp <?= number_format($row['harga_per_kg'], 0, ',', '.') ?></td>
                    <td class="text-end">
                        <a href="edit.php?id=<?= $row['id_jenis'] ?>" class="btn btn-outline-secondary btn-sm">Ubah</a>
                        <div class="dropdown d-inline-block">
                            <button class="btn btn-outline-danger btn-sm" type="button" data-bs-toggle="dropdown" aria-expanded="false">Hapus</button>
                            <div class="dropdown-menu dropdown-menu-end p-2">
                                <p class="small text-secondary px-2 mb-2">Yakin ingin menghapus layanan ini?</p>
                                <a href="index.php?hapus=<?= $row['id_jenis'] ?>" class="dropdown-item text-danger rounded-1">Ya, hapus layanan</a>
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
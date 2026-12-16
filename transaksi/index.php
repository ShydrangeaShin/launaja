<?php
require_once '../config/cek_login.php';
require_once '../config/koneksi.php';

if (isset($_GET['hapus']) && is_numeric($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    $stmt = mysqli_prepare($conn, "DELETE FROM transaksi WHERE id_transaksi = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    header("Location: index.php?pesan=hapus");
    exit;
}

$data = mysqli_query($conn, "
    SELECT t.id_transaksi, t.tgl_masuk, t.berat_kg, t.total_harga, t.status,
           p.nama AS nama_pelanggan, p.no_hp,
           j.nama_jenis,
           u.nama AS nama_petugas
    FROM transaksi t
    INNER JOIN pelanggan p ON t.id_pelanggan = p.id_pelanggan
    INNER JOIN jenis_cucian j ON t.id_jenis = j.id_jenis
    INNER JOIN users u ON t.id_user = u.id_user
    ORDER BY t.id_transaksi DESC
");
$pesan = $_GET['pesan'] ?? '';

$page_title = 'Data Transaksi';
require_once '../includes/header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Transaksi cucian</h1>
        <p class="text-secondary mb-0">Catatan penerimaan cucian, status pengerjaan, dan petugas penanggung jawab.</p>
    </div>
    <a href="tambah.php" class="btn btn-primary">Catat transaksi</a>
</div>

<?php if ($pesan === 'simpan'): ?>
    <div class="alert alert-success py-2">Transaksi baru berhasil dicatat.</div>
<?php elseif ($pesan === 'ubah'): ?>
    <div class="alert alert-success py-2">Status dan detail transaksi berhasil diperbarui.</div>
<?php elseif ($pesan === 'hapus'): ?>
    <div class="alert alert-success py-2">Data transaksi berhasil dihapus.</div>
<?php endif; ?>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal masuk</th>
                    <th>Pelanggan</th>
                    <th>Jenis cucian</th>
                    <th class="text-end">Berat</th>
                    <th class="text-end">Total</th>
                    <th>Status</th>
                    <th>Petugas</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (mysqli_num_rows($data) === 0): ?>
                <tr><td colspan="9" class="text-center text-secondary py-4">Belum ada data transaksi.</td></tr>
            <?php else: ?>
                <?php $no = 1; while ($row = mysqli_fetch_assoc($data)):
                    $badge = match ($row['status']) {
                        'Proses' => 'badge-proses',
                        'Selesai' => 'badge-selesai',
                        default => 'badge-diambil',
                    };
                    $wa_hp = preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $row['no_hp']));
                    $wa_text = rawurlencode("Halo {$row['nama_pelanggan']}, cucian ({$row['nama_jenis']}, {$row['berat_kg']} kg) statusnya saat ini: {$row['status']}. Total: Rp " . number_format($row['total_harga'], 0, ',', '.'));
                ?>
                <tr>
                    <td class="angka"><?= $no++ ?></td>
                    <td class="angka"><?= htmlspecialchars($row['tgl_masuk']) ?></td>
                    <td class="fw-medium"><?= htmlspecialchars($row['nama_pelanggan']) ?></td>
                    <td><?= htmlspecialchars($row['nama_jenis']) ?></td>
                    <td class="text-end angka"><?= number_format($row['berat_kg'], 2, ',', '.') ?> kg</td>
                    <td class="text-end angka fw-medium">Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
                    <td><span class="badge <?= $badge ?>"><?= htmlspecialchars($row['status']) ?></span></td>
                    <td class="text-secondary small"><?= htmlspecialchars($row['nama_petugas']) ?></td>
                    <td class="text-end text-nowrap">
                        <a href="edit.php?id=<?= $row['id_transaksi'] ?>" class="btn btn-outline-primary btn-sm">Perbarui status</a>
                        <a href="https://wa.me/<?= $wa_hp ?>?text=<?= $wa_text ?>" target="_blank" rel="noopener" class="btn btn-outline-success btn-sm">Kabari WA</a>
                        <div class="dropdown d-inline-block">
                            <button class="btn btn-outline-danger btn-sm" type="button" data-bs-toggle="dropdown" aria-expanded="false">Hapus</button>
                            <div class="dropdown-menu dropdown-menu-end p-2">
                                <p class="small text-secondary px-2 mb-2">Yakin ingin menghapus transaksi ini?</p>
                                <a href="index.php?hapus=<?= $row['id_transaksi'] ?>" class="dropdown-item text-danger rounded-1">Ya, hapus transaksi</a>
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
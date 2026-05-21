<?php
require_once '../../includes/auth_helper.php';
require_admin();

require_once '../../config/database.php';

$stmt = $pdo->query("
    SELECT
        l.*,
        p.nama_produk
    FROM t_log_stok l
    JOIN m_produk p ON l.id_produk = p.id_produk
    ORDER BY l.waktu_log DESC
");

$logs = $stmt->fetchAll();

include '../../includes/header.php';
?>

<div class="page-action-header">
    <div>
        <h1>Laporan Mutasi Stok</h1>
        <p>Riwayat stok masuk dan keluar</p>
    </div>

    <a href="penjualan.php" class="btn-outline">
        <i class="fa-solid fa-arrow-left"></i>
        Kembali
    </a>
</div>

<div class="table-card product-table">
    <table id="dataTable">
        <thead>
            <tr>
                <th>Produk</th>
                <th>Jumlah</th>
                <th>Tipe</th>
                <th>Keterangan</th>
                <th>Waktu Log</th>
            </tr>
        </thead>

        <tbody>
            <?php if (count($logs) === 0): ?>
                <tr>
                    <td colspan="5" class="empty-state">Belum ada mutasi stok.</td>
                </tr>
            <?php endif; ?>

            <?php foreach ($logs as $log): ?>
                <tr>
                    <td><?= e($log['nama_produk']); ?></td>
                    <td><?= (int) $log['jumlah']; ?></td>
                    <td>
                        <span class="badge <?= $log['tipe'] === 'Masuk' ? 'badge-success' : 'badge-danger'; ?>">
                            <?= e($log['tipe']); ?>
                        </span>
                    </td>
                    <td><?= e($log['keterangan']); ?></td>
                    <td><?= e($log['waktu_log']); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include '../../includes/footer.php'; ?>

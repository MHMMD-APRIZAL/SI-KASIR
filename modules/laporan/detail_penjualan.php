<?php
require_once '../../includes/auth_helper.php';
require_admin();

require_once '../../config/database.php';

$stmt = $pdo->query("
    SELECT
        t.nomor_nota,
        t.tgl_transaksi,
        p.nama_produk,
        d.qty,
        d.subtotal
    FROM t_penjualan_detail d
    JOIN t_penjualan t ON d.id_penjualan = t.id_penjualan
    JOIN m_produk p ON d.id_produk = p.id_produk
    ORDER BY t.tgl_transaksi DESC
");

$details = $stmt->fetchAll();

include '../../includes/header.php';
?>

<div class="page-action-header">
    <div>
        <h1>Detail Laporan Penjualan</h1>
        <p>Daftar produk yang terjual pada setiap nota</p>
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
                <th>No. Nota</th>
                <th>Tanggal</th>
                <th>Produk</th>
                <th>Qty</th>
                <th>Subtotal</th>
            </tr>
        </thead>

        <tbody>
            <?php if (count($details) === 0): ?>
                <tr>
                    <td colspan="5" class="empty-state">Belum ada detail penjualan.</td>
                </tr>
            <?php endif; ?>

            <?php foreach ($details as $row): ?>
                <tr>
                    <td><strong><?= e($row['nomor_nota']); ?></strong></td>
                    <td><?= e($row['tgl_transaksi']); ?></td>
                    <td><?= e($row['nama_produk']); ?></td>
                    <td><?= (int) $row['qty']; ?></td>
                    <td><?= rupiah($row['subtotal']); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include '../../includes/footer.php'; ?>

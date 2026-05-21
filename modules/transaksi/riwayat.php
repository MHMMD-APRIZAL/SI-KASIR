<?php
require_once '../../includes/auth_helper.php';
require_kasir();

require_once '../../config/database.php';

$where = '';
$params = [];

if (!empty($_GET['tanggal'])) {
    $where = 'WHERE DATE(t.tgl_transaksi) = ?';
    $params[] = $_GET['tanggal'];
}

$sql = "
    SELECT
        t.*,
        u.username,
        COALESCE(SUM(d.qty), 0) AS jumlah_item
    FROM t_penjualan t
    LEFT JOIN m_user u ON t.id_user = u.id_user
    LEFT JOIN t_penjualan_detail d ON t.id_penjualan = d.id_penjualan
    $where
    GROUP BY t.id_penjualan
    ORDER BY t.tgl_transaksi DESC
";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

$todayCount = (int) $pdo->query("
    SELECT COUNT(*)
    FROM t_penjualan
    WHERE DATE(tgl_transaksi) = CURDATE()
")->fetchColumn();

$todayTotal = (float) $pdo->query("
    SELECT COALESCE(SUM(total_bayar), 0)
    FROM t_penjualan
    WHERE DATE(tgl_transaksi) = CURDATE()
")->fetchColumn();

include '../../includes/header.php';
?>

<div class="page-heading">
    <h1>Riwayat Transaksi</h1>
    <p>Lihat riwayat transaksi yang telah dilakukan</p>
</div>

<div class="product-stats riwayat-stats">
    <div class="card mini-stat-card">
        <div class="mini-circle blue-light">
            <i class="fa-solid fa-receipt"></i>
        </div>

        <div>
            <p>Transaksi Hari Ini</p>
            <h2><?= $todayCount; ?></h2>
        </div>
    </div>

    <div class="card mini-stat-card">
        <div class="mini-circle orange-light">
            <i class="fa-regular fa-file-lines"></i>
        </div>

        <div>
            <p>Total Hari Ini</p>
            <h2><?= rupiah($todayTotal); ?></h2>
        </div>
    </div>
</div>

<form class="card search-filter-card" method="GET">
    <div class="search-field">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="text" id="tableSearch" placeholder="Cari nomor transaksi...">
    </div>

    <div class="date-box">
        <i class="fa-regular fa-calendar"></i>
        <input
            type="date"
            name="tanggal"
            value="<?= e($_GET['tanggal'] ?? ''); ?>"
            onchange="this.form.submit()"
        >
    </div>
</form>

<div class="table-card product-table">
    <table id="dataTable">
        <thead>
            <tr>
                <th>No. Transaksi</th>
                <th>Tanggal</th>
                <th>Jumlah Item</th>
                <th>Total</th>
                <th>Kasir</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            <?php if (count($rows) === 0): ?>
                <tr>
                    <td colspan="6" class="empty-state">Belum ada transaksi.</td>
                </tr>
            <?php endif; ?>

            <?php foreach ($rows as $row): ?>
                <tr>
                    <td><strong><?= e($row['nomor_nota']); ?></strong></td>
                    <td><?= e($row['tgl_transaksi']); ?></td>
                    <td><?= (int) $row['jumlah_item']; ?> item</td>
                    <td><strong><?= rupiah($row['total_bayar']); ?></strong></td>
                    <td><?= e($row['username'] ?? '-'); ?></td>

                    <td>
                        <a
                            href="nota.php?id=<?= (int) $row['id_penjualan']; ?>"
                            class="table-link"
                        >
                            <i class="fa-regular fa-eye"></i>
                            Lihat Nota
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include '../../includes/footer.php'; ?>

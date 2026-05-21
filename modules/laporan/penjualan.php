<?php
require_once '../../includes/auth_helper.php';
require_admin();

require_once '../../config/database.php';

$totalPenjualan = (float) $pdo->query("
    SELECT COALESCE(SUM(total_bayar), 0)
    FROM t_penjualan
")->fetchColumn();

$totalTransaksi = (int) $pdo->query("
    SELECT COUNT(*)
    FROM t_penjualan
")->fetchColumn();

$rataTransaksi = $totalTransaksi > 0
    ? $totalPenjualan / $totalTransaksi
    : 0;

$produkTerjual = (int) $pdo->query("
    SELECT COALESCE(SUM(qty), 0)
    FROM t_penjualan_detail
")->fetchColumn();

$stmtBestSeller = $pdo->query("
    SELECT
        p.nama_produk,
        SUM(d.qty) AS qty,
        SUM(d.subtotal) AS total
    FROM t_penjualan_detail d
    JOIN m_produk p ON d.id_produk = p.id_produk
    GROUP BY d.id_produk
    ORDER BY qty DESC
    LIMIT 5
");

$produkBestSeller = $stmtBestSeller->fetchAll();

$stmtLogStok = $pdo->query("
    SELECT
        l.*,
        p.nama_produk
    FROM t_log_stok l
    JOIN m_produk p ON l.id_produk = p.id_produk
    ORDER BY l.waktu_log DESC
    LIMIT 8
");

$logStok = $stmtLogStok->fetchAll();

include '../../includes/header.php';
?>

<div class="page-action-header">
    <div>
        <h1>Laporan Penjualan</h1>
        <p>Analisis dan statistik penjualan toko</p>
    </div>

    <div class="header-actions">
        <a href="detail_penjualan.php" class="btn-outline">
            <i class="fa-regular fa-file-lines"></i>
            Detail Penjualan
        </a>

        <a href="mutasi_stok.php" class="btn-outline">
            <i class="fa-solid fa-cube"></i>
            Mutasi Stok
        </a>
    </div>
</div>

<div class="stats-grid">
    <div class="card stat-card">
        <div>
            <p>Total Penjualan</p>
            <h2><?= rupiah($totalPenjualan); ?></h2>
        </div>
        <div class="stat-icon blue">
            <i class="fa-solid fa-rupiah-sign"></i>
        </div>
    </div>

    <div class="card stat-card">
        <div>
            <p>Total Transaksi</p>
            <h2><?= $totalTransaksi; ?></h2>
        </div>
        <div class="stat-icon orange">
            <i class="fa-solid fa-cart-shopping"></i>
        </div>
    </div>

    <div class="card stat-card">
        <div>
            <p>Rata-rata Transaksi</p>
            <h2><?= rupiah($rataTransaksi); ?></h2>
        </div>
        <div class="stat-icon green">
            <i class="fa-solid fa-arrow-trend-up"></i>
        </div>
    </div>

    <div class="card stat-card">
        <div>
            <p>Produk Terjual</p>
            <h2><?= $produkTerjual; ?></h2>
        </div>
        <div class="stat-icon purple">
            <i class="fa-solid fa-cube"></i>
        </div>
    </div>
</div>

<div class="report-grid">
    <div class="card">
        <h2>
            <i class="fa-solid fa-arrow-trend-up"></i>
            Produk Best Seller
        </h2>

        <p class="muted-text">5 produk terlaris</p>

        <div class="best-seller-list">
            <?php if (count($produkBestSeller) === 0): ?>
                <div class="empty-state">Belum ada data penjualan.</div>
            <?php endif; ?>

            <?php $nomor = 1; ?>
            <?php foreach ($produkBestSeller as $produk): ?>
                <?php
                $rankClass = match ($nomor) {
                    1 => 'gold',
                    2 => 'silver',
                    3 => 'bronze',
                    default => 'normal-rank'
                };
                ?>

                <div class="seller-item">
                    <div class="rank <?= $rankClass; ?>">
                        <?= $nomor++; ?>
                    </div>

                    <div>
                        <strong><?= e($produk['nama_produk']); ?></strong>
                        <p><?= (int) $produk['qty']; ?> terjual</p>
                    </div>

                    <span><?= rupiah($produk['total']); ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="card">
        <h2>
            <i class="fa-solid fa-cube"></i>
            Mutasi Stok Terbaru
        </h2>

        <p class="muted-text">Pergerakan stok</p>

        <div class="stock-mutation-list">
            <?php if (count($logStok) === 0): ?>
                <div class="empty-state">Belum ada mutasi stok.</div>
            <?php endif; ?>

            <?php foreach ($logStok as $log): ?>
                <?php
                $isMasuk = $log['tipe'] === 'Masuk';
                $stockClass = $isMasuk ? 'in' : 'out';
                $badgeClass = $isMasuk ? 'badge-success' : 'badge-danger';
                $symbol = $isMasuk ? '+' : '-';
                ?>

                <div class="mutation-item">
                    <div class="stock-number <?= $stockClass; ?>">
                        <?= $symbol . (int) $log['jumlah']; ?>
                    </div>

                    <div>
                        <strong><?= e($log['nama_produk']); ?></strong>
                        <p><?= e($log['keterangan']); ?></p>
                    </div>

                    <div class="mutation-right">
                        <span class="badge <?= $badgeClass; ?>">
                            <?= e($log['tipe']); ?>
                        </span>

                        <small><?= e($log['waktu_log']); ?></small>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>

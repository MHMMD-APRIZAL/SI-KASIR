<?php
require_once '../includes/auth_helper.php';
require_admin();

require_once '../config/database.php';

$totalProduk = (int) $pdo->query("SELECT COUNT(*) FROM m_produk")->fetchColumn();

$transaksiHariIni = (int) $pdo->query("
    SELECT COUNT(*)
    FROM t_penjualan
    WHERE DATE(tgl_transaksi) = CURDATE()
")->fetchColumn();

$pendapatanHariIni = (float) $pdo->query("
    SELECT COALESCE(SUM(total_bayar), 0)
    FROM t_penjualan
    WHERE DATE(tgl_transaksi) = CURDATE()
")->fetchColumn();

$stokKritis = (int) $pdo->query("
    SELECT COUNT(*)
    FROM m_produk
    WHERE stok <= 5
")->fetchColumn();

$stmtProdukKritis = $pdo->query("
    SELECT *
    FROM m_produk
    WHERE stok <= 5
    ORDER BY stok ASC
    LIMIT 5
");

$produkKritis = $stmtProdukKritis->fetchAll();

include '../includes/header.php';
?>

<div class="page-heading">
    <h1>Selamat Datang, Admin!</h1>
    <p>Berikut ringkasan aktivitas toko hari ini</p>
</div>

<div class="stats-grid">
    <div class="card stat-card">
        <div>
            <p>Total Produk</p>
            <h2><?= $totalProduk; ?></h2>
        </div>
        <div class="stat-icon blue">
            <i class="fa-solid fa-cube"></i>
        </div>
    </div>

    <div class="card stat-card">
        <div>
            <p>Transaksi Hari Ini</p>
            <h2><?= $transaksiHariIni; ?></h2>
        </div>
        <div class="stat-icon orange">
            <i class="fa-solid fa-cart-shopping"></i>
        </div>
    </div>

    <div class="card stat-card">
        <div>
            <p>Pendapatan Hari Ini</p>
            <h2><?= rupiah($pendapatanHariIni); ?></h2>
        </div>
        <div class="stat-icon green">
            <i class="fa-solid fa-rupiah-sign"></i>
        </div>
    </div>

    <div class="card stat-card">
        <div>
            <p>Stok Kritis</p>
            <h2><?= $stokKritis; ?></h2>
        </div>
        <div class="stat-icon red">
            <i class="fa-solid fa-triangle-exclamation"></i>
        </div>
    </div>
</div>

<div class="table-card">
    <div class="table-header">
        <div>
            <h2>
                <i class="fa-solid fa-triangle-exclamation text-red"></i>
                Produk Stok Kritis
            </h2>
            <p>Produk yang perlu segera di-restock</p>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Produk</th>
                <th>Stok Saat Ini</th>
                <th>Harga</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            <?php if (count($produkKritis) === 0): ?>
                <tr>
                    <td colspan="4" class="empty-state">Tidak ada produk stok kritis.</td>
                </tr>
            <?php endif; ?>

            <?php foreach ($produkKritis as $produk): ?>
                <tr>
                    <td><?= e($produk['nama_produk']); ?></td>
                    <td class="danger-text"><?= (int) $produk['stok']; ?></td>
                    <td><?= rupiah($produk['harga_jual']); ?></td>
                    <td><span class="badge badge-danger">Kritis</span></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>

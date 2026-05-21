<?php
require_once '../../includes/auth_helper.php';
require_admin();

require_once '../../config/database.php';

$idProduk = (int) ($_GET['id'] ?? 0);

$stmt = $pdo->prepare("
    SELECT *
    FROM m_produk
    WHERE id_produk = ?
");

$stmt->execute([$idProduk]);
$produk = $stmt->fetch();

include '../../includes/header.php';
?>

<div class="page-action-header">
    <div>
        <h1>Detail Produk</h1>
        <p>Informasi detail produk</p>
    </div>

    <a href="index.php" class="btn-outline">
        <i class="fa-solid fa-arrow-left"></i>
        Kembali
    </a>
</div>

<div class="card">
    <?php if (!$produk): ?>
        <div class="empty-state">Produk tidak ditemukan.</div>
    <?php else: ?>
        <h2><?= e($produk['nama_produk']); ?></h2>
        <p class="muted-text">
            ID Produk: PRD<?= str_pad((int) $produk['id_produk'], 3, '0', STR_PAD_LEFT); ?>
        </p>

        <div class="summary-row">
            <span>Harga Jual</span>
            <strong><?= rupiah($produk['harga_jual']); ?></strong>
        </div>

        <div class="summary-row">
            <span>Stok</span>
            <strong><?= (int) $produk['stok']; ?></strong>
        </div>
    <?php endif; ?>
</div>

<?php include '../../includes/footer.php'; ?>

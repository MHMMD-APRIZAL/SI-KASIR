<?php
require_once '../../includes/auth_helper.php';
require_kasir_or_admin();

require_once '../../config/database.php';

$idPenjualan = (int) ($_GET['id'] ?? 0);
$bayar = isset($_GET['bayar']) ? (float) $_GET['bayar'] : 0;

$stmt = $pdo->prepare("
    SELECT
        t.*,
        u.username
    FROM t_penjualan t
    LEFT JOIN m_user u ON t.id_user = u.id_user
    WHERE t.id_penjualan = ?
");

$stmt->execute([$idPenjualan]);
$transaksi = $stmt->fetch();

if (!$transaksi) {
    die('Transaksi tidak ditemukan.');
}

$detailStmt = $pdo->prepare("
    SELECT
        d.*,
        p.nama_produk,
        p.harga_jual
    FROM t_penjualan_detail d
    JOIN m_produk p ON d.id_produk = p.id_produk
    WHERE d.id_penjualan = ?
");

$detailStmt->execute([$idPenjualan]);
$items = $detailStmt->fetchAll();

if ($bayar <= 0) {
    $bayar = (float) $transaksi['total_bayar'];
}

$kembalian = $bayar - (float) $transaksi['total_bayar'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota SI-KASIR</title>

    <link rel="stylesheet" href="<?= asset_url('css/style.css'); ?>">
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
    >
</head>

<body class="nota-body">
    <div class="nota-actions no-print">
        <a href="index.php" class="btn-outline-link">
            <i class="fa-solid fa-arrow-left"></i>
            Kembali
        </a>

        <button onclick="window.print()" class="btn-outline-link">
            <i class="fa-solid fa-print"></i>
            Cetak
        </button>
    </div>

    <div class="nota-paper">
        <div class="nota-header">
            <h1>SI-<span>KASIR</span></h1>
            <p>Toko Swalayan Maju Jaya</p>
            <small>Jl. Cileungsi No. 12, Bogor</small>
            <small>Telp: 085320445840</small>
        </div>

        <div class="nota-info">
            <div>
                <span>No. Nota:</span>
                <strong><?= e($transaksi['nomor_nota']); ?></strong>
            </div>

            <div>
                <span>Tanggal:</span>
                <strong><?= e(date('d-m-Y', strtotime($transaksi['tgl_transaksi']))); ?></strong>
            </div>

            <div>
                <span>Waktu:</span>
                <strong><?= e(date('H:i', strtotime($transaksi['tgl_transaksi']))); ?></strong>
            </div>

            <div>
                <span>Kasir:</span>
                <strong><?= e($transaksi['username'] ?? '-'); ?></strong>
            </div>
        </div>

        <div class="nota-items">
            <table>
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Qty</th>
                        <th>Harga</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td><?= e($item['nama_produk']); ?></td>
                            <td><?= (int) $item['qty']; ?></td>
                            <td><?= rupiah($item['harga_jual']); ?></td>
                            <td><?= rupiah($item['subtotal']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="nota-total">
            <div>
                <span>Total</span>
                <strong><?= rupiah($transaksi['total_bayar']); ?></strong>
            </div>

            <div>
                <span>Bayar</span>
                <strong><?= rupiah($bayar); ?></strong>
            </div>

            <div class="grand">
                <span>Kembalian</span>
                <strong><?= rupiah($kembalian); ?></strong>
            </div>
        </div>

        <div class="nota-footer">
            <p>Terima kasih telah berbelanja</p>
            <small>Barang yang sudah dibeli tidak dapat dikembalikan</small>
        </div>
    </div>
</body>
</html>

<?php
session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth_helper.php';

require_kasir();

function back_transaksi()
{
    header('Location: ../modules/transaksi/index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    back_transaksi();
}

$cartJson = $_POST['cart_json'] ?? '[]';
$bayar = (float) ($_POST['bayar'] ?? 0);
$cart = json_decode($cartJson, true);

if (!is_array($cart) || count($cart) === 0) {
    $_SESSION['error'] = 'Keranjang masih kosong.';
    back_transaksi();
}

try {
    $pdo->beginTransaction();

    $total = 0;
    $items = [];

    /* cek stok terbaru supaya transaksi aman */
    foreach ($cart as $item) {
        $idProduk = (int) ($item['id_produk'] ?? 0);
        $qty = (int) ($item['qty'] ?? 0);

        if ($idProduk <= 0 || $qty <= 0) {
            throw new Exception('Item transaksi tidak valid.');
        }

        $stmtProduk = $pdo->prepare("
            SELECT id_produk, nama_produk, harga_jual, stok
            FROM m_produk
            WHERE id_produk = ?
            FOR UPDATE
        ");

        $stmtProduk->execute([$idProduk]);
        $produk = $stmtProduk->fetch();

        if (!$produk) {
            throw new Exception('Produk tidak ditemukan.');
        }

        if ((int) $produk['stok'] < $qty) {
            throw new Exception(
                'Stok ' . $produk['nama_produk'] . ' tidak mencukupi untuk transaksi ini.'
            );
        }

        $hargaJual = (float) $produk['harga_jual'];
        $subtotal = $hargaJual * $qty;

        $total += $subtotal;

        $items[] = [
            'id_produk' => $idProduk,
            'nama_produk' => $produk['nama_produk'],
            'qty' => $qty,
            'harga_jual' => $hargaJual,
            'subtotal' => $subtotal,
        ];
    }

    if ($bayar < $total) {
        throw new Exception('Uang bayar kurang dari total tagihan.');
    }

    $nomorNota = 'PJN-' . date('YmdHis');
    $idUser = (int) $_SESSION['id_user'];

    /* validasi double submit / duplicate nota */
    $stmtCekNota = $pdo->prepare("
        SELECT id_penjualan
        FROM t_penjualan
        WHERE nomor_nota = ?
        LIMIT 1
    ");

    $stmtCekNota->execute([$nomorNota]);

    if ($stmtCekNota->fetch()) {
        throw new Exception('Transaksi sudah diproses sebelumnya (Duplicate Nota).');
    }

    $stmtPenjualan = $pdo->prepare("
        INSERT INTO t_penjualan (nomor_nota, tgl_transaksi, total_bayar, id_user)
        VALUES (?, NOW(), ?, ?)
    ");

    $stmtPenjualan->execute([
        $nomorNota,
        $total,
        $idUser
    ]);

    $idPenjualan = (int) $pdo->lastInsertId();

    foreach ($items as $item) {
        $stmtDetail = $pdo->prepare("
            INSERT INTO t_penjualan_detail (id_penjualan, id_produk, qty, subtotal)
            VALUES (?, ?, ?, ?)
        ");

        $stmtDetail->execute([
            $idPenjualan,
            $item['id_produk'],
            $item['qty'],
            $item['subtotal']
        ]);

        $stmtUpdateStok = $pdo->prepare("
            UPDATE m_produk
            SET stok = stok - ?
            WHERE id_produk = ?
        ");

        $stmtUpdateStok->execute([
            $item['qty'],
            $item['id_produk']
        ]);

        $stmtLog = $pdo->prepare("
            INSERT INTO t_log_stok (id_produk, jumlah, tipe, keterangan)
            VALUES (?, ?, ?, ?)
        ");

        $stmtLog->execute([
            $item['id_produk'],
            $item['qty'],
            'Keluar',
            'Penjualan Nota ' . $nomorNota
        ]);
    }

    $pdo->commit();

    $_SESSION['success'] = 'Transaksi berhasil disimpan.';

    header(
        'Location: ../modules/transaksi/nota.php?id='
        . $idPenjualan
        . '&bayar='
        . urlencode((string) $bayar)
    );
    exit;
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    $_SESSION['error'] = $e->getMessage();
    back_transaksi();
}
?>
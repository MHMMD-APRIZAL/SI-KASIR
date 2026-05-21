<?php
session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth_helper.php';

require_admin();

$action = $_POST['action'] ?? '';

function back_produk()
{
    header('Location: ../modules/produk/index.php');
    exit;
}

try {
    if ($action === 'create') {
        $namaProduk = trim($_POST['nama_produk'] ?? '');
        $hargaJual = (float) ($_POST['harga_jual'] ?? 0);
        $stok = (int) ($_POST['stok'] ?? 0);

        if ($namaProduk === '' || $hargaJual <= 0 || $stok < 0) {
            throw new Exception('Data produk belum valid.');
        }

        $stmt = $pdo->prepare("
            INSERT INTO m_produk (nama_produk, harga_jual, stok)
            VALUES (?, ?, ?)
        ");

        $stmt->execute([$namaProduk, $hargaJual, $stok]);
        $idProduk = (int) $pdo->lastInsertId();

        /* stok awal dicatat ke log stok */
        if ($stok > 0) {
            $stmtLog = $pdo->prepare("
                INSERT INTO t_log_stok (id_produk, jumlah, tipe, keterangan)
                VALUES (?, ?, ?, ?)
            ");

            $stmtLog->execute([
                $idProduk,
                $stok,
                'Masuk',
                'Stok awal produk'
            ]);
        }

        $_SESSION['success'] = 'Produk berhasil ditambahkan.';
        back_produk();
    }

    if ($action === 'update') {
        $idProduk = (int) ($_POST['id_produk'] ?? 0);
        $namaProduk = trim($_POST['nama_produk'] ?? '');
        $hargaJual = (float) ($_POST['harga_jual'] ?? 0);
        $stokBaru = (int) ($_POST['stok'] ?? 0);

        if ($idProduk <= 0 || $namaProduk === '' || $hargaJual <= 0 || $stokBaru < 0) {
            throw new Exception('Data produk belum valid.');
        }

        $stmtOld = $pdo->prepare("
            SELECT stok
            FROM m_produk
            WHERE id_produk = ?
        ");

        $stmtOld->execute([$idProduk]);
        $oldData = $stmtOld->fetch();

        if (!$oldData) {
            throw new Exception('Produk tidak ditemukan.');
        }

        $stokLama = (int) $oldData['stok'];

        $stmt = $pdo->prepare("
            UPDATE m_produk
            SET nama_produk = ?, harga_jual = ?, stok = ?
            WHERE id_produk = ?
        ");

        $stmt->execute([
            $namaProduk,
            $hargaJual,
            $stokBaru,
            $idProduk
        ]);

        $selisihStok = $stokBaru - $stokLama;

        /* perubahan stok manual wajib masuk log stok */
        if ($selisihStok !== 0) {
            $tipe = $selisihStok > 0 ? 'Masuk' : 'Keluar';
            $jumlah = abs($selisihStok);

            $stmtLog = $pdo->prepare("
                INSERT INTO t_log_stok (id_produk, jumlah, tipe, keterangan)
                VALUES (?, ?, ?, ?)
            ");

            $stmtLog->execute([
                $idProduk,
                $jumlah,
                $tipe,
                'Penyesuaian stok produk'
            ]);
        }

        $_SESSION['success'] = 'Produk berhasil diperbarui.';
        back_produk();
    }

    if ($action === 'delete') {
        $idProduk = (int) ($_POST['id_produk'] ?? 0);

        if ($idProduk <= 0) {
            throw new Exception('Produk tidak valid.');
        }

        $stmtCheck = $pdo->prepare("
            SELECT COUNT(*)
            FROM t_penjualan_detail
            WHERE id_produk = ?
        ");

        $stmtCheck->execute([$idProduk]);
        $dipakai = (int) $stmtCheck->fetchColumn();

        if ($dipakai > 0) {
            throw new Exception('Produk tidak boleh dihapus karena sudah ada di transaksi.');
        }

        $stmtLog = $pdo->prepare("
            DELETE FROM t_log_stok
            WHERE id_produk = ?
        ");
        $stmtLog->execute([$idProduk]);

        $stmt = $pdo->prepare("
            DELETE FROM m_produk
            WHERE id_produk = ?
        ");

        $stmt->execute([$idProduk]);

        $_SESSION['success'] = 'Produk berhasil dihapus.';
        back_produk();
    }

    throw new Exception('Aksi produk tidak dikenal.');
} catch (Throwable $e) {
    $_SESSION['error'] = $e->getMessage();
    back_produk();
}
?>

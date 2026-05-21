<?php
require_once '../../includes/auth_helper.php';
require_admin();

require_once '../../config/database.php';

$stmtProduk = $pdo->query("
    SELECT *
    FROM m_produk
    ORDER BY id_produk DESC
");

$produk = $stmtProduk->fetchAll();

$totalProduk = (int) $pdo->query("SELECT COUNT(*) FROM m_produk")->fetchColumn();

$stokKritis = (int) $pdo->query("
    SELECT COUNT(*)
    FROM m_produk
    WHERE stok <= 5
")->fetchColumn();

$stokAman = (int) $pdo->query("
    SELECT COUNT(*)
    FROM m_produk
    WHERE stok > 5
")->fetchColumn();

include '../../includes/header.php';
?>

<div class="page-action-header">
    <div>
        <h1>Manajemen Produk</h1>
        <p>Kelola data produk dan stok toko</p>
    </div>

    <button class="btn-primary-only" onclick="openModal('modalProduk')">
        <i class="fa-solid fa-plus"></i>
        Tambah Produk
    </button>
</div>

<div class="product-stats">
    <div class="card mini-stat-card">
        <div class="mini-circle blue-light">
            <i class="fa-solid fa-cube"></i>
        </div>
        <div>
            <p>Total Produk</p>
            <h2><?= $totalProduk; ?></h2>
        </div>
    </div>

    <div class="card mini-stat-card">
        <div class="mini-circle red-light">
            <i class="fa-solid fa-triangle-exclamation"></i>
        </div>
        <div>
            <p>Stok Kritis</p>
            <h2 class="danger-text"><?= $stokKritis; ?></h2>
        </div>
    </div>

    <div class="card mini-stat-card">
        <div class="mini-circle green-light">
            <i class="fa-solid fa-circle-check"></i>
        </div>
        <div>
            <p>Stok Aman</p>
            <h2 class="success-text"><?= $stokAman; ?></h2>
        </div>
    </div>
</div>

<div class="card search-filter-card">
    <div class="search-field">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="text" id="tableSearch" placeholder="Cari produk berdasarkan nama...">
    </div>
</div>

<div class="table-card product-table">
    <table id="dataTable">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            <?php if (count($produk) === 0): ?>
                <tr>
                    <td colspan="6" class="empty-state">Belum ada produk.</td>
                </tr>
            <?php endif; ?>

            <?php foreach ($produk as $item): ?>
                <?php
                $idProduk = (int) $item['id_produk'];
                $stok = (int) $item['stok'];
                $isKritis = $stok <= 5;
                ?>

                <tr>
                    <td>PRD<?= str_pad($idProduk, 3, '0', STR_PAD_LEFT); ?></td>
                    <td><strong><?= e($item['nama_produk']); ?></strong></td>
                    <td><strong><?= rupiah($item['harga_jual']); ?></strong></td>

                    <td>
                        <span class="<?= $isKritis ? 'danger-text' : ''; ?>">
                            <?= $stok; ?>
                        </span>
                    </td>

                    <td>
                        <?php if ($isKritis): ?>
                            <span class="badge badge-danger">Kritis</span>
                        <?php else: ?>
                            <span class="badge badge-success">Aman</span>
                        <?php endif; ?>
                    </td>

                    <td>
                        <button
                            class="table-icon"
                            onclick='openEditProduk(<?= json_encode($item, JSON_HEX_APOS | JSON_HEX_QUOT); ?>)'
                        >
                            <i class="fa-solid fa-pen"></i>
                        </button>

                        <a href="detail.php?id=<?= $idProduk; ?>" class="table-icon">
                            <i class="fa-regular fa-eye"></i>
                        </a>

                        <form
                            action="../../process/produk_process.php"
                            method="POST"
                            class="inline-form"
                            onsubmit="return confirm('Hapus produk ini?')"
                        >
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id_produk" value="<?= $idProduk; ?>">

                            <button class="table-icon" type="submit">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="modal" id="modalProduk">
    <div class="modal-box">
        <div class="modal-head">
            <h2 id="modalProdukTitle">Tambah Produk Baru</h2>

            <button onclick="closeModal('modalProduk')">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form class="modal-form" action="../../process/produk_process.php" method="POST">
            <input type="hidden" name="action" id="produkAction" value="create">
            <input type="hidden" name="id_produk" id="idProduk">

            <div class="form-control">
                <label>Nama Produk</label>
                <input type="text" name="nama_produk" id="namaProduk" required>
            </div>

            <div class="form-control">
                <label>Harga Jual</label>
                <input type="number" name="harga_jual" id="hargaProduk" min="1" required>
            </div>

            <div class="form-control">
                <label>Stok</label>
                <input type="number" name="stok" id="stokProduk" min="0" required>
            </div>

            <div class="modal-actions">
                <button type="button" class="btn-cancel" onclick="closeModal('modalProduk')">Batal</button>
                <button class="btn-submit" type="submit">Simpan</button>
            </div>
        </form>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>

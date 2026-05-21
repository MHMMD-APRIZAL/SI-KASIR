<?php
require_once '../../includes/auth_helper.php';
require_kasir();

require_once '../../config/database.php';

$stmtProduk = $pdo->query("
    SELECT *
    FROM m_produk
    WHERE stok > 0
    ORDER BY nama_produk ASC
");

$produk = $stmtProduk->fetchAll();

include '../../includes/header.php';
?>

<div class="page-heading">
    <h1>Transaksi Kasir</h1>
    <p>Pilih produk dan proses pembayaran pelanggan</p>
</div>

<form action="../../process/transaksi_process.php" method="POST" id="transactionForm">
    <input type="hidden" name="cart_json" id="cartJson">
    <input type="hidden" name="bayar" id="bayarHidden">

    <div class="kasir-layout">
        <div class="product-section">
            <div class="card kasir-search-card">
                <div class="search-field large">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" id="productSearch" placeholder="Cari produk atau scan barcode...">
                </div>
            </div>

            <div class="card product-grid-card">
                <div class="product-grid" id="productGrid">
                    <?php if (count($produk) === 0): ?>
                        <div class="empty-state full">Belum ada produk tersedia.</div>
                    <?php endif; ?>

                    <?php foreach ($produk as $item): ?>
                        <?php
                        $idProduk = (int) $item['id_produk'];
                        $namaProduk = e($item['nama_produk']);
                        $hargaJual = (float) $item['harga_jual'];
                        $stok = (int) $item['stok'];
                        ?>

                        <button
                            type="button"
                            class="product-card"
                            data-id="<?= $idProduk; ?>"
                            data-name="<?= $namaProduk; ?>"
                            data-price="<?= $hargaJual; ?>"
                            data-stock="<?= $stok; ?>"
                        >
                            <span class="stock-badge success"><?= $stok; ?></span>

                            <div class="product-icon">
                                <i class="fa-solid fa-cube"></i>
                            </div>

                            <h4><?= $namaProduk; ?></h4>
                            <strong><?= rupiah($hargaJual); ?></strong>

                            <div class="cart-count" style="display: none;">0</div>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="cart-section">
            <div class="card cart-card">
                <div class="cart-header">
                    <h2>
                        <i class="fa-solid fa-cart-shopping"></i>
                        Keranjang
                    </h2>

                    <span id="cartCount">0 item</span>
                </div>

                <div class="cart-items" id="cartItems">
                    <div class="empty-cart">Keranjang masih kosong.</div>
                </div>

                <div class="cart-summary">
                    <div class="summary-row total">
                        <span>Total</span>
                        <strong id="cartTotal">Rp 0</strong>
                    </div>

                    <div class="payment-box">
                        <label>Uang Bayar</label>

                        <div class="payment-input">
                            <i class="fa-solid fa-rupiah-sign"></i>
                            <input type="number" id="paymentAmount" placeholder="0" min="0">
                        </div>
                    </div>

                    <div class="quick-payment">
                        <button type="button" data-pay="50000">Rp 50.000</button>
                        <button type="button" data-pay="100000">Rp 100.000</button>
                        <button type="button" data-pay="150000">Rp 150.000</button>
                        <button type="button" data-pay="200000">Rp 200.000</button>
                    </div>

                    <div class="change-box">
                        <span>Kembalian</span>
                        <strong id="changeAmount">Rp 0</strong>
                    </div>

                    <button type="submit" class="complete-btn">
                        <i class="fa-solid fa-circle-check"></i>
                        Selesaikan Transaksi
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

<?php include '../../includes/footer.php'; ?>

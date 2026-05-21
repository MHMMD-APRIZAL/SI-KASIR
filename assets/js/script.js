function openModal(id) {
    const modal = document.getElementById(id);
    if (modal) modal.classList.add('show');
}

function closeModal(id) {
    const modal = document.getElementById(id);
    if (modal) modal.classList.remove('show');
}

function togglePassword() {
    const input = document.getElementById('passwordInput');
    if (input) input.type = input.type === 'password' ? 'text' : 'password';
}

function toggleInputPassword(id) {
    const input = document.getElementById(id);
    if (input) input.type = input.type === 'password' ? 'text' : 'password';
}

function openEditProduk(data) {
    document.getElementById('modalProdukTitle').textContent = 'Edit Produk';
    document.getElementById('produkAction').value = 'update';
    document.getElementById('idProduk').value = data.id_produk;
    document.getElementById('namaProduk').value = data.nama_produk;
    document.getElementById('hargaProduk').value = parseInt(data.harga_jual);
    document.getElementById('stokProduk').value = data.stok;
    openModal('modalProduk');
}

function openEditUser(data) {
    document.getElementById('modalUserTitle').textContent = 'Edit User';
    document.getElementById('userAction').value = 'update';
    document.getElementById('idUser').value = data.id_user;
    document.getElementById('usernameUser').value = data.username;
    document.getElementById('roleUser').value = data.role;
    const passBox = document.getElementById('passwordCreateBox');
    if (passBox) passBox.style.display = 'none';
    openModal('modalUser');
}

function openPasswordUser(id) {
    document.getElementById('passIdUser').value = id;
    openModal('modalPassword');
}

function formatRupiah(value) {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(value);
}

const tableSearch = document.getElementById('tableSearch');
if (tableSearch) {
    tableSearch.addEventListener('input', function () {
        const keyword = this.value.toLowerCase();
        document.querySelectorAll('#dataTable tbody tr').forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(keyword) ? '' : 'none';
        });
    });
}

const productSearch = document.getElementById('productSearch');
if (productSearch) {
    productSearch.addEventListener('input', function () {
        const keyword = this.value.toLowerCase();
        document.querySelectorAll('.product-card').forEach(card => {
            card.style.display = card.dataset.name.toLowerCase().includes(keyword) ? '' : 'none';
        });
    });
}

const cart = [];
const productCards = document.querySelectorAll('.product-card[data-id]');
const cartItems = document.getElementById('cartItems');
const cartCount = document.getElementById('cartCount');
const cartTotal = document.getElementById('cartTotal');
const paymentAmount = document.getElementById('paymentAmount');
const changeAmount = document.getElementById('changeAmount');
const transactionForm = document.getElementById('transactionForm');

productCards.forEach(card => {
    card.addEventListener('click', () => {
        const item = {
            id_produk: parseInt(card.dataset.id),
            nama_produk: card.dataset.name,
            harga_jual: parseFloat(card.dataset.price),
            stok: parseInt(card.dataset.stock),
            qty: 1
        };
        const existing = cart.find(i => i.id_produk === item.id_produk);
        if (existing) {
            if (existing.qty >= existing.stok) return alert('Qty melebihi stok!');
            existing.qty++;
        } else {
            cart.push(item);
        }
        renderCart();
    });
});

function renderCart() {
    if (!cartItems) return;
    if (cart.length === 0) {
        cartItems.innerHTML = '<div class="empty-cart">Keranjang masih kosong.</div>';
    } else {
        cartItems.innerHTML = cart.map(item => `
            <div class="cart-item">
                <div><strong>${item.nama_produk}</strong><p>${formatRupiah(item.harga_jual)}</p></div>
                <div class="qty-control">
                    <button type="button" onclick="changeQty(${item.id_produk}, -1)"><i class="fa-solid fa-minus"></i></button>
                    <span>${item.qty}</span>
                    <button type="button" onclick="changeQty(${item.id_produk}, 1)"><i class="fa-solid fa-plus"></i></button>
                </div>
                <strong>${formatRupiah(item.harga_jual * item.qty)}</strong>
                <button type="button" class="remove-btn" onclick="removeCart(${item.id_produk})"><i class="fa-solid fa-trash"></i></button>
            </div>
        `).join('');
    }

    productCards.forEach(card => {
        const inCart = cart.find(i => i.id_produk === parseInt(card.dataset.id));
        const badge = card.querySelector('.cart-count');
        if (badge) {
            badge.style.display = inCart ? 'grid' : 'none';
            badge.textContent = inCart ? inCart.qty : '0';
        }
        card.classList.toggle('active', !!inCart);
    });

    const total = cart.reduce((sum, item) => sum + item.harga_jual * item.qty, 0);
    cartCount.textContent = `${cart.length} item`;
    cartTotal.textContent = formatRupiah(total);
    updateChange();
}

function changeQty(id, delta) {
    const item = cart.find(i => i.id_produk === id);
    if (!item) return;
    item.qty += delta;
    if (item.qty <= 0) removeCart(id);
    if (item.qty > item.stok) {
        item.qty = item.stok;
        alert('Qty melebihi stok!');
    }
    renderCart();
}

function removeCart(id) {
    const index = cart.findIndex(i => i.id_produk === id);
    if (index >= 0) cart.splice(index, 1);
    renderCart();
}

function updateChange() {
    if (!paymentAmount || !changeAmount) return;
    const total = cart.reduce((sum, item) => sum + item.harga_jual * item.qty, 0);
    const bayar = parseFloat(paymentAmount.value || 0);
    changeAmount.textContent = formatRupiah(Math.max(0, bayar - total));
}

if (paymentAmount) paymentAmount.addEventListener('input', updateChange);
document.querySelectorAll('.quick-payment button[data-pay]').forEach(btn => {
    btn.addEventListener('click', () => {
        paymentAmount.value = btn.dataset.pay;
        updateChange();
    });
});

if (transactionForm) {
    transactionForm.addEventListener('submit', function (e) {
        const total = cart.reduce((sum, item) => sum + item.harga_jual * item.qty, 0);
        const bayar = parseFloat(paymentAmount.value || 0);
        if (cart.length === 0) { e.preventDefault(); alert('Keranjang masih kosong!'); return; }
        if (bayar < total) { e.preventDefault(); alert('Uang bayar tidak cukup!'); return; }
        document.getElementById('cartJson').value = JSON.stringify(cart.map(i => ({ id_produk: i.id_produk, qty: i.qty })));
        document.getElementById('bayarHidden').value = bayar;
    });
}

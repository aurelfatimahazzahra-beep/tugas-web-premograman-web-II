<?= $this->extend('layout/app') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4"><div><p class="text-uppercase small fw-bold text-muted mb-1">Point of Sale</p><h1 class="page-title h3 mb-1">Kasir Truffle Belly</h1><p class="text-muted mb-0">Pilih menu, lengkapi pesanan, lalu proses pembayaran.</p></div><div class="text-end"><span class="badge badge-tb px-3 py-2"><i class="fa-solid fa-user me-1"></i><?= esc(session()->get('nama')) ?></span><div class="small text-muted mt-1"><?= date('d F Y') ?> · WIT</div></div></div>
<div class="row g-4 align-items-start">
    <section class="col-xl-8">
        <div class="d-flex flex-wrap gap-2 align-items-center mb-3"><div class="input-group flex-grow-1" style="min-width:220px;max-width:420px"><span class="input-group-text bg-white border-end-0"><i class="fa-solid fa-magnifying-glass text-muted"></i></span><input type="search" id="searchProduct" class="form-control border-start-0" placeholder="Cari nama menu..."></div><div class="d-flex flex-wrap gap-2" id="categoryFilters"><button class="btn btn-sm btn-tb category-filter active" data-category="all">Semua</button><?php foreach ($categories as $category): ?><button class="btn btn-sm btn-outline-secondary category-filter" data-category="<?= $category['id_kategori'] ?>"><?= esc($category['nama_kategori']) ?></button><?php endforeach; ?></div></div>
        <div class="row row-cols-2 row-cols-md-3 row-cols-xxl-4 g-3" id="productGrid">
            <?php foreach ($products as $product): ?>
            <div class="col product-entry" data-name="<?= esc(mb_strtolower($product['nama_produk'])) ?>" data-category="<?= $product['id_kategori'] ?>">
                <button type="button" class="card product-tile w-100 text-start border-0" data-product-id="<?= $product['id_produk'] ?>" data-product-name="<?= esc($product['nama_produk']) ?>" data-product-price="<?= (int)$product['harga'] ?>" data-product-stock="<?= $product['stok'] === null ? '' : (int)$product['stok'] ?>" <?= (int)$product['is_active']!==1?'disabled':'' ?>>
                    <div class="card-body p-3">
                        <?php if (!empty($product['gambar'])): ?><img src="<?= base_url('uploads/menus/' . $product['gambar']) ?>" alt="<?= esc($product['nama_produk']) ?>" class="w-100 rounded-3 mb-2" style="height:104px;object-fit:cover"><?php else: ?><div class="product-icon mb-2"><i class="fa-solid fa-bowl-food"></i></div><?php endif; ?>
                        <div class="small text-muted mb-1"><?= esc($product['nama_kategori'] ?? 'Menu') ?></div><div class="fw-bold text-tb mb-2" style="min-height:42px"><?= esc($product['nama_produk']) ?></div>
                        <div class="d-flex justify-content-between align-items-center gap-2"><span class="fw-bold">Rp <?= number_format((float)$product['harga'],0,',','.') ?></span><span class="small text-muted"><?= $product['stok']===null?'':('Stok '.$product['stok']) ?></span></div>
                    </div>
                </button>
            </div>
            <?php endforeach; ?>
        </div>
        <?php if (empty($products)): ?><div class="card"><div class="card-body text-center py-5"><i class="fa-solid fa-bowl-food fs-1 text-muted mb-3"></i><h5>Belum ada menu aktif</h5><p class="text-muted mb-0">Admin dapat menambahkan menu melalui menu Master Data.</p></div></div><?php endif; ?>
        <div class="text-center small text-muted mt-3" id="emptySearch" hidden>Menu tidak ditemukan.</div>
    </section>
    <aside class="col-xl-4">
        <div class="card sticky-cart"><div class="card-header px-4 py-3 d-flex align-items-center justify-content-between"><h5 class="fw-bold mb-0 text-tb"><i class="fa-solid fa-basket-shopping me-2"></i>Pesanan</h5><button type="button" class="btn btn-sm btn-outline-danger" id="clearCart">Kosongkan</button></div>
            <div class="card-body p-4">
                <div id="cartItems" class="mb-3" style="max-height:300px;overflow:auto"><div class="text-center text-muted py-4"><i class="fa-solid fa-cart-shopping fs-2 mb-2 d-block"></i>Keranjang masih kosong</div></div>
                <div class="border-top pt-3">
                    <div class="d-flex justify-content-between mb-2"><span class="text-muted">Jumlah item</span><strong id="totalQty">0</strong></div>
                    <div class="d-flex justify-content-between mb-2"><span class="text-muted">Subtotal</span><strong id="subtotalText">Rp 0</strong></div>
                    <div class="mb-3"><label for="promoSelect" class="form-label small fw-semibold">Promo</label><select class="form-select form-select-sm" id="promoSelect"><option value="">Tanpa promo</option><?php foreach ($promos as $promo): ?><option value="<?= $promo['id_promo'] ?>" data-kind="<?= esc($promo['jenis_diskon']) ?>" data-value="<?= esc($promo['nilai_diskon']) ?>" data-min="<?= esc($promo['minimal_pembelian']) ?>"><?= esc($promo['nama_promo']) ?></option><?php endforeach; ?></select><div class="form-text" id="promoHint"></div></div>
                    <div class="d-flex justify-content-between mb-2 text-success"><span>Diskon</span><strong id="discountText">- Rp 0</strong></div>
                    <div class="d-flex justify-content-between align-items-center fs-5 border-top pt-3 mb-3"><strong>Total</strong><strong class="text-tb" id="grandTotal">Rp 0</strong></div>
                </div>
                <div class="row g-2 mb-3"><div class="col-6"><label class="form-label small fw-semibold">Jenis Pesanan</label><select class="form-select form-select-sm" id="orderType"><option>Dine In</option><option>Take Away</option></select></div><div class="col-6"><label class="form-label small fw-semibold">Pembayaran</label><select class="form-select form-select-sm" id="paymentMethod"><option value="">Pilih metode</option><?php foreach ($methods as $method): ?><option value="<?= $method['id_metode_pembayaran'] ?>" data-cash="<?= (int)$method['is_cash'] ?>"><?= esc($method['nama_metode']) ?></option><?php endforeach; ?></select></div></div>
                <div class="mb-3" id="cashWrap"><label class="form-label small fw-semibold" for="paidAmount">Uang diterima (Rp)</label><input type="number" min="0" step="1" class="form-control" id="paidAmount" placeholder="Masukkan uang diterima"><div class="d-flex justify-content-between small mt-2"><span class="text-muted">Kembalian</span><strong id="changeText">Rp 0</strong></div></div>
                <div class="mb-3"><label class="form-label small fw-semibold" for="orderNote">Catatan pesanan (opsional)</label><input class="form-control form-control-sm" id="orderNote" maxlength="255" placeholder="Contoh: tidak pedas"></div>
                <button type="button" class="btn btn-tb w-100 py-2" id="checkoutButton"><i class="fa-solid fa-check me-2"></i>Proses Pembayaran</button>
                <div class="small text-muted text-center mt-2">Pastikan pesanan dan pembayaran sudah benar.</div>
            </div>
        </div>
    </aside>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
(() => {
    const cart = new Map();
    const money = value => 'Rp ' + Number(value || 0).toLocaleString('id-ID');
    const escHtml = value => String(value).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[c]));
    const productGrid = document.getElementById('productGrid');
    const cartItems = document.getElementById('cartItems');
    const promoSelect = document.getElementById('promoSelect');
    const paymentMethod = document.getElementById('paymentMethod');
    const cashWrap = document.getElementById('cashWrap');
    const paidAmount = document.getElementById('paidAmount');
    const checkoutButton = document.getElementById('checkoutButton');
    let subtotal = 0, discount = 0, total = 0;

    function renderCart() {
        const rows = Array.from(cart.values());
        if (!rows.length) cartItems.innerHTML = '<div class="text-center text-muted py-4"><i class="fa-solid fa-cart-shopping fs-2 mb-2 d-block"></i>Keranjang masih kosong</div>';
        else cartItems.innerHTML = rows.map(item => `<div class="d-flex justify-content-between gap-2 align-items-center py-2 border-bottom"><div class="flex-grow-1"><div class="fw-semibold small">${escHtml(item.name)}</div><div class="text-muted small">${money(item.price)} × ${item.qty}</div><div class="d-flex align-items-center gap-2 mt-1"><button class="btn btn-sm btn-outline-secondary py-0 px-2" data-action="minus" data-id="${item.id}">−</button><span class="small fw-bold">${item.qty}</span><button class="btn btn-sm btn-outline-secondary py-0 px-2" data-action="plus" data-id="${item.id}">+</button><button class="btn btn-sm btn-link text-danger p-0 ms-1" data-action="remove" data-id="${item.id}">Hapus</button></div></div><div class="fw-bold small text-nowrap">${money(item.price * item.qty)}</div></div>`).join('');
        const qty = rows.reduce((sum, item) => sum + item.qty, 0);
        subtotal = rows.reduce((sum, item) => sum + (item.price * item.qty), 0);
        document.getElementById('totalQty').textContent = qty;
        document.getElementById('subtotalText').textContent = money(subtotal);
        const selected = promoSelect.selectedOptions[0];
        discount = 0;
        const hint = document.getElementById('promoHint');
        if (selected && selected.value) {
            const kind = selected.dataset.kind;
            const value = Number(selected.dataset.value || 0);
            const minimum = Number(selected.dataset.min || 0);
            if (subtotal < minimum) hint.textContent = 'Minimum pembelian ' + money(minimum) + ' belum terpenuhi.';
            else {
                discount = kind === 'persen' ? Math.round(subtotal * value / 100) : value;
                discount = Math.min(discount, subtotal);
                hint.textContent = kind === 'persen' ? 'Diskon ' + value + '%' : 'Potongan ' + money(value);
            }
        } else hint.textContent = '';
        total = Math.max(0, subtotal - discount);
        document.getElementById('discountText').textContent = '- ' + money(discount);
        document.getElementById('grandTotal').textContent = money(total);
        updateChange();
    }

    function updateChange() {
        const method = paymentMethod.selectedOptions[0];
        const isCash = method && method.value && method.dataset.cash === '1';
        cashWrap.hidden = !isCash;
        if (!isCash) { document.getElementById('changeText').textContent = money(0); return; }
        const change = Number(paidAmount.value || 0) - total;
        document.getElementById('changeText').textContent = change >= 0 ? money(change) : 'Kurang ' + money(Math.abs(change));
        document.getElementById('changeText').className = change >= 0 ? 'text-success' : 'text-danger';
    }

    productGrid.addEventListener('click', event => {
        const button = event.target.closest('[data-product-id]');
        if (!button || button.disabled) return;
        const id = Number(button.dataset.productId), stock = button.dataset.productStock === '' ? null : Number(button.dataset.productStock);
        const item = cart.get(id) || {id, name:button.dataset.productName, price:Number(button.dataset.productPrice), qty:0, stock};
        if (item.stock !== null && item.qty >= item.stock) { alert('Stok menu tidak mencukupi.'); return; }
        item.qty += 1; cart.set(id, item); renderCart();
    });

    cartItems.addEventListener('click', event => {
        const button = event.target.closest('[data-action]'); if (!button) return;
        const id = Number(button.dataset.id), item = cart.get(id); if (!item) return;
        if (button.dataset.action === 'plus') { if (item.stock !== null && item.qty >= item.stock) { alert('Stok menu tidak mencukupi.'); return; } item.qty += 1; }
        if (button.dataset.action === 'minus') item.qty -= 1;
        if (button.dataset.action === 'remove' || item.qty <= 0) cart.delete(id); else cart.set(id, item);
        renderCart();
    });

    document.getElementById('searchProduct').addEventListener('input', filterProducts);
    document.querySelectorAll('.category-filter').forEach(button => button.addEventListener('click', () => {
        document.querySelectorAll('.category-filter').forEach(item => { item.classList.remove('btn-tb','active'); item.classList.add('btn-outline-secondary'); });
        button.classList.remove('btn-outline-secondary'); button.classList.add('btn-tb','active'); filterProducts();
    }));
    function filterProducts() {
        const keyword = document.getElementById('searchProduct').value.trim().toLocaleLowerCase('id-ID');
        const active = document.querySelector('.category-filter.active')?.dataset.category || 'all';
        let shown = 0;
        document.querySelectorAll('.product-entry').forEach(card => {
            const matched = card.dataset.name.includes(keyword) && (active === 'all' || card.dataset.category === active);
            card.hidden = !matched; if (matched) shown++;
        });
        document.getElementById('emptySearch').hidden = shown > 0;
    }
    document.getElementById('clearCart').addEventListener('click', () => { if (cart.size && confirm('Kosongkan seluruh pesanan?')) { cart.clear(); paidAmount.value=''; renderCart(); } });
    promoSelect.addEventListener('change', renderCart);
    paymentMethod.addEventListener('change', updateChange);
    paidAmount.addEventListener('input', updateChange);

    checkoutButton.addEventListener('click', async () => {
        if (!cart.size) { alert('Keranjang masih kosong.'); return; }
        if (!paymentMethod.value) { alert('Pilih metode pembayaran.'); return; }
        const isCash = paymentMethod.selectedOptions[0].dataset.cash === '1';
        if (isCash && Number(paidAmount.value || 0) < total) { alert('Uang diterima masih kurang dari total pembayaran.'); paidAmount.focus(); return; }
        checkoutButton.disabled = true; checkoutButton.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan transaksi...';
        try {
            const response = await fetch('<?= site_url('pos/checkout') ?>', {
                method:'POST', headers:{'Content-Type':'application/json','X-Requested-With':'XMLHttpRequest','X-CSRF-TOKEN':'<?= csrf_hash() ?>'},
                body:JSON.stringify({items:Array.from(cart.values()).map(item=>({id:item.id,qty:item.qty})),payment_method_id:Number(paymentMethod.value),promo_id:promoSelect.value ? Number(promoSelect.value) : null,order_type:document.getElementById('orderType').value,paid_amount:Number(paidAmount.value || 0),note:document.getElementById('orderNote').value})
            });
            const data = await response.json();
            if (!response.ok || data.status !== 'success') throw new Error(data.message || 'Transaksi gagal diproses.');
            alert('Transaksi berhasil. Nomor struk: ' + data.invoice);
            window.location.href = data.receipt_url;
        } catch (error) {
            alert(error.message || 'Terjadi kesalahan saat memproses transaksi.');
            checkoutButton.disabled = false; checkoutButton.innerHTML = '<i class="fa-solid fa-check me-2"></i>Proses Pembayaran';
        }
    });
    renderCart(); updateChange();
})();
</script>
<?= $this->endSection() ?>

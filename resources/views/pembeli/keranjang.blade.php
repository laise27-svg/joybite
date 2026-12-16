<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JoyBite - Keranjang</title>

    <link rel="stylesheet" href="{{ asset('css/joybite-theme.css') }}">
<style>
        .page-cart * { box-sizing: border-box; }
        .page-cart {
            margin: 0;
            background: var(--joy-canvas);
            color: var(--joy-text);
        }

        .search-bar {
            background: var(--joy-soft);
            border: 1px solid var(--joy-border);
            border-radius: 20px;
            padding: 8px 18px;
            display: flex;
            align-items: center;
            gap: 10px;
            width: 280px;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .search-bar:focus-within {
            border-color: var(--joy-amber);
            background: var(--joy-white);
            box-shadow: var(--joy-focus-ring);
        }
        .search-bar input { border: none; background: transparent; outline: none; width: 100%; font: inherit; font-size: 14px; color: var(--joy-text); }

        .container {
            display: flex;
            padding: 35px 5%;
            gap: 35px;
            max-width: 1350px;
            margin: 0 auto;
            align-items: flex-start;
        }

        .main-content { flex: 2; min-width: 0; }
        .back-link {
            text-decoration: none;
            color: var(--joy-muted);
            font-size: 14px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 14px;
            transition: color 0.2s;
        }
        .back-link:hover { color: var(--joy-amber); }
        h2 { margin: 0 0 24px 0; font-size: 26px; letter-spacing: -0.02em; }

        .cart-item {
            display: flex;
            align-items: center;
            gap: 22px;
            padding: 20px 24px;
            background: var(--joy-white);
            border: 1px solid var(--joy-border);
            border-radius: 20px;
            box-shadow: var(--joy-shadow);
            margin-bottom: 18px;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }
        .cart-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 26px rgba(180, 140, 20, 0.12);
        }

        .item-img {
            width: 105px;
            height: 105px;
            border-radius: 16px;
            background: var(--joy-soft);
            object-fit: cover;
            flex-shrink: 0;
        }

        .item-info { flex: 1; min-width: 0; }
        .item-info h4 { margin: 0 0 6px 0; font-size: 19px; }
        .item-info p { color: var(--joy-muted); font-size: 13px; margin: 0 0 14px 0; }

        .btn-hapus {
            color: var(--joy-danger);
            background: var(--joy-danger-soft);
            cursor: pointer;
            font: inherit;
            font-size: 13px;
            border: none;
            padding: 6px 12px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-weight: 600;
            transition: background 0.2s;
        }
        .btn-hapus:hover { background: #F9DCD8; }

        .item-price-qty {
            text-align: right;
            min-width: 145px;
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 14px;
        }
        .price { font-weight: 700; font-size: 19px; color: var(--joy-amber); font-variant-numeric: tabular-nums; }

        .qty-control {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            border: 1px solid var(--joy-border);
            border-radius: 25px;
            padding: 5px 10px;
            background: var(--joy-soft);
        }
        .qty-btn {
            cursor: pointer;
            border: none;
            background: var(--joy-white);
            width: 28px;
            height: 28px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0;
            color: var(--joy-text);
            box-shadow: 0 2px 5px rgba(180, 140, 20, 0.14);
            transition: background 0.2s, color 0.2s;
        }
        .qty-btn:hover { background: var(--joy-yellow); color: var(--joy-text); }
        .qty-val { font-weight: 700; min-width: 22px; text-align: center; font-size: 15px; font-variant-numeric: tabular-nums; }

        .state-card {
            background: var(--joy-white);
            border: 1px solid var(--joy-border);
            border-radius: 20px;
            padding: 50px 20px;
            text-align: center;
            box-shadow: var(--joy-shadow);
            color: var(--joy-muted);
        }
        .state-card h3 { color: var(--joy-text); margin: 10px 0 8px 0; }
        .btn-shop {
            display: inline-block;
            margin-top: 14px;
            background: var(--joy-yellow);
            color: var(--joy-text);
            text-decoration: none;
            padding: 11px 24px;
            border-radius: 25px;
            font-weight: 700;
            font-size: 14px;
            box-shadow: var(--joy-shadow-button);
        }
        .btn-shop:hover { background: var(--joy-yellow-hover); }

        .sidebar {
            flex: 1;
            background: var(--joy-white);
            border: 1px solid var(--joy-border);
            padding: 28px;
            border-radius: 20px;
            position: sticky;
            top: 90px;
            box-shadow: var(--joy-shadow);
        }
        .sidebar h3 { margin-top: 0; margin-bottom: 22px; font-size: 20px; }
        .summary-row { display: flex; justify-content: space-between; margin-bottom: 14px; font-size: 15px; color: var(--joy-muted); }
        .summary-row span:last-child { font-weight: 600; color: var(--joy-text); font-variant-numeric: tabular-nums; }
        .total-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 20px;
            padding-top: 18px;
            border-top: 1px dashed var(--joy-border);
            font-weight: 700;
            font-size: 20px;
            color: var(--joy-text);
        }
        .total-row span:last-child { color: var(--joy-amber); font-size: 22px; font-variant-numeric: tabular-nums; }

        .btn-checkout {
            width: 100%;
            background: var(--joy-yellow);
            color: var(--joy-text);
            border: none;
            padding: 16px;
            border-radius: 15px;
            font: inherit;
            font-weight: 800;
            font-size: 16px;
            cursor: pointer;
            margin-top: 24px;
            transition: background 0.25s ease, transform 0.25s ease;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            box-shadow: var(--joy-shadow-button);
        }
        .btn-checkout:hover {
            background: var(--joy-yellow-hover);
            transform: translateY(-2px);
        }
        .btn-checkout:active { transform: translateY(0); }

        .material-symbols-outlined { font-size: 20px; vertical-align: middle; }

        .modal {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(35, 31, 32, 0.45);
            z-index: 200;
            overflow-y: auto;
            padding: 40px 16px;
        }
        .modal.open { display: block; }
        .modal-content {
            background: var(--joy-white);
            border: 1px solid var(--joy-border);
            max-width: 560px;
            margin: 0 auto;
            border-radius: 18px;
            padding: 26px;
        }
        .modal-content h3 { margin: 0 0 18px; }
        .modal-section { margin-bottom: 20px; }
        .modal-section h4 {
            margin: 0 0 10px;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--joy-muted);
        }
        .address-option {
            display: flex;
            gap: 10px;
            align-items: flex-start;
            padding: 12px;
            border: 1px solid var(--joy-border);
            border-radius: 12px;
            margin-bottom: 10px;
            cursor: pointer;
            transition: border-color 0.2s, background 0.2s;
        }
        .address-option:hover { background: var(--joy-soft); }
        .address-option:has(input:checked) { border-color: var(--joy-yellow); background: var(--joy-soft); }
        .address-option input { margin-top: 4px; accent-color: var(--joy-amber); }
        .address-option strong { display: block; font-size: 14px; }
        .address-option small { color: var(--joy-muted); line-height: 1.5; }
        .checkout-promo-group {
            padding: 12px;
            border: 1px solid var(--joy-border);
            border-radius: 12px;
            margin-bottom: 10px;
        }
        .checkout-promo-group strong { display: block; margin-bottom: 8px; }
        .checkout-promo-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid var(--joy-border);
            border-radius: 9px;
            background: var(--joy-white);
            color: var(--joy-text);
            font: inherit;
        }
        .checkout-promo-group small { display: block; margin-top: 7px; color: var(--joy-muted); }
        .form-grid { display: grid; gap: 10px; }
        .form-grid input,
        .form-grid textarea,
        .form-grid select {
            width: 100%;
            padding: 11px 13px;
            border: 1px solid var(--joy-border);
            border-radius: 10px;
            background: var(--joy-white);
            color: var(--joy-text);
            font: inherit;
            outline: none;
        }
        .form-grid input:focus,
        .form-grid textarea:focus,
        .form-grid select:focus {
            border-color: var(--joy-amber);
            box-shadow: var(--joy-focus-ring);
        }
        .inline-check { display: flex; gap: 8px; align-items: center; font-size: 13px; color: var(--joy-muted); }
        .inline-check input { accent-color: var(--joy-amber); }
        .modal-actions {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-top: 22px;
        }
        .btn-ghost {
            background: var(--joy-soft);
            color: var(--joy-amber);
            border: 1px solid var(--joy-border);
            padding: 12px 20px;
            border-radius: 12px;
            font: inherit;
            font-weight: 600;
            cursor: pointer;
        }
        .btn-ghost:hover { background: var(--joy-border); }
        .btn-primary {
            background: var(--joy-yellow);
            color: var(--joy-text);
            border: none;
            padding: 12px 20px;
            border-radius: 12px;
            font: inherit;
            font-weight: 800;
            cursor: pointer;
        }
        .btn-primary:hover { background: var(--joy-yellow-hover); }
        .btn-primary:disabled { opacity: 0.6; cursor: wait; }
        .muted-note { margin: 0; font-size: 13px; color: var(--joy-muted); }
        .error-note { margin: 0; font-size: 13px; color: var(--joy-danger); }
        .link-toggle {
            background: none;
            border: none;
            color: var(--joy-amber);
            font: inherit;
            font-weight: 700;
            cursor: pointer;
            padding: 0;
            font-size: 13px;
            text-decoration: underline;
        }

        @media (max-width: 992px) {
            .container { flex-direction: column; }
            .sidebar { width: 100%; position: static; }
            .search-bar { width: 200px; }
        }

        @media (max-width: 640px) {
            .search-bar { display: none; }
            .cart-item { flex-wrap: wrap; gap: 16px; padding: 16px; }
            .item-img { width: 80px; height: 80px; }
            .item-price-qty { align-items: flex-start; text-align: left; min-width: 0; width: 100%; flex-direction: row; justify-content: space-between; }
            .modal { padding: 20px 12px; }
            .modal-content { padding: 20px; }
            .modal-actions { flex-direction: column-reverse; }
            .btn-ghost, .btn-primary { width: 100%; }
        }
    </style>
</style>
</head>
<body class="page-cart">

@include('pembeli.partials.header', ['activePage' => 'cart', 'showCartBadge' => true])

<div class="container">
    <div class="main-content">
        <a href="{{ url('/pembeli/menu.php') }}" class="back-link">
            <span class="material-symbols-outlined" style="font-size: 18px;">arrow_back</span> Kembali ke Menu
        </a>
        <h2 id="cart-title">Tas Belanja Anda (0)</h2>

        <div id="cart-items-container">
            <div class="state-card">
                <p id="loading-msg" class="muted-note" style="margin: 0;">Memuat keranjang...</p>
            </div>
        </div>
    </div>

    <div class="sidebar">
        <h3>Ringkasan Pesanan</h3>
        <div class="summary-row">
            <span>Subtotal</span>
            <span id="subtotal">Rp 0</span>
        </div>
        <div class="summary-row">
            <span>Status</span>
            <span>Dihitung per toko saat checkout</span>
        </div>

        <div class="total-row">
            <span>Total Akhir</span>
            <span id="grand-total">Rp 0</span>
        </div>

        <button class="btn-checkout" onclick="openCheckout()">
            Lanjut ke Pembayaran
            <span class="material-symbols-outlined">payments</span>
        </button>
    </div>
</div>

<div class="modal" id="checkoutModal">
    <div class="modal-content">
        <h3>Checkout</h3>

        <div class="modal-section">
            <h4>Alamat Pengiriman</h4>
            <div id="address-list"><p class="muted-note">Memuat alamat...</p></div>
            <button type="button" class="link-toggle" onclick="toggleAddressForm()">+ Tambah alamat baru</button>

            <div id="address-form" class="form-grid" style="display:none;margin-top:14px;">
                <input type="text" id="alamat-label" placeholder="Label (Rumah / Kantor / Hadiah)" maxlength="50">
                <input type="text" id="alamat-nama" placeholder="Nama penerima" maxlength="255">
                <input type="text" id="alamat-hp" placeholder="No. HP penerima" maxlength="20">
                <textarea id="alamat-lengkap" rows="3" placeholder="Alamat lengkap"></textarea>
                <label class="inline-check">
                    <input type="checkbox" id="alamat-utama"> Jadikan alamat utama
                </label>
                <button type="button" class="btn-primary" onclick="saveAddress()">Simpan Alamat</button>
            </div>
        </div>

        <div class="modal-section">
            <h4>Promo toko (opsional)</h4>
            <div id="checkout-promos"><p class="muted-note">Memuat promo...</p></div>
        </div>

        <div class="modal-section">
            <h4>Catatan untuk Penjual</h4>
            <div class="form-grid">
                <textarea id="checkout-catatan" rows="2" placeholder="Contoh: tolong dikemas rapi"></textarea>
            </div>
        </div>

        <div class="modal-actions">
            <button type="button" class="btn-ghost" onclick="closeCheckout()">Batal</button>
            <button type="button" class="btn-primary" id="btn-confirm-checkout" onclick="confirmCheckout()">Buat Pesanan</button>
        </div>
    </div>
</div>

<script>
    if (localStorage.getItem("isLoggedIn") !== "true") {
        window.location.href = "{{ url('/login.html') }}";
    }

    const idPembeli = parseInt(localStorage.getItem("id_pembeli") || "0", 10);

    if (!idPembeli) {
        alert("Sesi pembeli tidak ditemukan. Silakan login ulang.");
        localStorage.clear();
        window.location.href = "{{ url('/login.html') }}";
    }

    function logout() {
        if (confirm("Apakah kamu yakin ingin keluar?")) {
            localStorage.clear();
            window.location.href = "{{ url('/login.html') }}";
        }
    }

    const API_URL = "{{ url('/pembeli/cart_api.php?api_key=joybite123') }}";
    const ALAMAT_API = "{{ url('/pembeli/alamat_api.php?api_key=joybite123') }}";
    const PROMO_API = "{{ url('/pembeli/promo_api.php?api_key=joybite123') }}";
    const CHECKOUT_API = "{{ url('/pembeli/checkout_api.php?api_key=joybite123') }}";
    const FALLBACK_IMAGE = "{{ asset('images/strawberrycheesecake.jpg') }}";

    let selectedAddressId = null;
    let selectedPromos = {};

    function formatRupiah(value) {
        return `Rp ${Number(value || 0).toLocaleString('id-ID')}`;
    }

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, character => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        })[character]);
    }

    async function loadCart() {
        try {
            const response = await fetch(`${API_URL}&id_pembeli=${idPembeli}`);
            if (!response.ok) throw new Error("Gagal mengambil data");
            const items = await response.json();
            renderCart(items);
        } catch (err) {
            document.getElementById('cart-items-container').innerHTML = `
                <div class="state-card">
                    <p class="error-note" style="margin:0;">Error: ${err.message}</p>
                </div>`;
        }
    }

    function renderCart(items) {
        const container = document.getElementById('cart-items-container');
        const title = document.getElementById('cart-title');
        const badge = document.getElementById('header-cart-badge');
        let html = '';
        let subtotal = 0;
        let totalQty = 0;

        if (items.length === 0) {
            container.innerHTML = `
                <div class="state-card">
                    <span class="material-symbols-outlined" style="font-size: 48px; color: var(--joy-amber);">shopping_basket</span>
                    <h3>Keranjang belanjamu masih kosong</h3>
                    <p style="margin: 0;">Yuk pilih dessert favoritmu dulu di halaman menu!</p>
                    <a href="{{ url('/pembeli/menu.php') }}" class="btn-shop">Ayo Belanja</a>
                </div>`;
            title.innerText = "Tas Belanja Anda (0)";
            badge.style.display = "none";
            updateSummary(0);
            return;
        }

        items.forEach(item => {
            const qty = parseInt(item.jumlah);
            const price = parseInt(item.harga);
            const itemSubtotal = price * qty;
            subtotal += itemSubtotal;
            totalQty += qty;

            const imgSrc = item.gambar_url || FALLBACK_IMAGE;

            html += `
            <div class="cart-item">
                <img src="${escapeHtml(imgSrc)}" class="item-img" alt="${escapeHtml(item.nama_produk)}" loading="lazy">
                <div class="item-info">
                    <h4>${item.nama_produk}</h4>
                    <p>${item.nama_toko || 'Toko JoyBite'} • Subtotal: ${formatRupiah(itemSubtotal)}</p>
                    <button class="btn-hapus" onclick="deleteItem(${item.id})">
                        <span class="material-symbols-outlined" style="font-size: 16px;">delete</span> Hapus
                    </button>
                </div>
                <div class="item-price-qty">
                    <span class="price">${formatRupiah(price)}</span>
                    <div class="qty-control">
                        <button class="qty-btn" onclick="updateQty(${item.id}, ${qty - 1})">
                            <span class="material-symbols-outlined" style="font-size: 16px;">remove</span>
                        </button>
                        <span class="qty-val">${qty}</span>
                        <button class="qty-btn" onclick="updateQty(${item.id}, ${qty + 1})">
                            <span class="material-symbols-outlined" style="font-size: 16px;">add</span>
                        </button>
                    </div>
                </div>
            </div>
            `;
        });

        container.innerHTML = html;
        title.innerText = `Tas Belanja Anda (${items.length})`;
        badge.innerText = totalQty;
        badge.style.display = totalQty > 0 ? "flex" : "none";
        updateSummary(subtotal);
    }

    function updateSummary(subtotal) {
        document.getElementById('subtotal').innerText = formatRupiah(subtotal);
        document.getElementById('grand-total').innerText = formatRupiah(subtotal);
    }

    async function updateQty(id, newQty) {
        if (newQty < 1) return deleteItem(id);
        await fetch(API_URL, {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id: id, jumlah: newQty })
        });
        loadCart();
    }

    async function deleteItem(id) {
        if (confirm('Hapus item?')) {
            await fetch(`${API_URL}&id=${id}`, { method: 'DELETE' });
            loadCart();
        }
    }

    async function openCheckout() {
        const totalText = document.getElementById('grand-total').innerText;
        const total = parseInt(totalText.replace(/[^0-9]/g, ''), 10);
        if (!total) {
            alert("Keranjang Anda masih kosong!");
            return;
        }

        document.getElementById('checkoutModal').classList.add('open');
        await Promise.all([loadAddresses(), loadAvailablePromos()]);
    }

    function closeCheckout() {
        document.getElementById('checkoutModal').classList.remove('open');
    }

    async function loadAddresses() {
        const container = document.getElementById('address-list');
        try {
            const response = await fetch(`${ALAMAT_API}&id_pembeli=${idPembeli}`);
            const addresses = await response.json();

            if (!addresses.length) {
                container.innerHTML = '<p class="error-note">Belum ada alamat. Tambahkan alamat pertama Anda.</p>';
                toggleAddressForm(true);
                return;
            }

            async function loadAvailablePromos() {
                const container = document.getElementById('checkout-promos');

                try {
                    const response = await fetch(`${PROMO_API}&id_pembeli=${idPembeli}`);
                    const groups = await response.json();

                    if (!response.ok) {
                        throw new Error(groups.message || 'Gagal memuat promo.');
                    }

                    if (!groups.length) {
                        container.innerHTML = '<p class="muted-note">Tidak ada promo tersedia untuk produk di keranjang.</p>';
                        selectedPromos = {};
                        return;
                    }

                    container.innerHTML = groups.map(group => {
                        const promos = group.promos || [];
                        const selectedPromoId = selectedPromos[group.id_penjual];

                        if (selectedPromoId && !promos.some(promo => Number(promo.id_promo) === Number(selectedPromoId))) {
                            delete selectedPromos[group.id_penjual];
                        }

                        const options = promos.map(promo => `
                            <option value="${Number(promo.id_promo)}">
                                ${escapeHtml(promo.kode)} — ${Number(promo.diskon)}% untuk ${escapeHtml(promo.nama_produk)}
                                (hemat ${formatRupiah(promo.perkiraan_potongan)})
                            </option>
                        `).join('');

                        return `
                            <div class="checkout-promo-group">
                                <strong>${escapeHtml(group.nama_toko)}</strong>
                                <select class="checkout-promo-select" data-seller-id="${Number(group.id_penjual)}">
                                    <option value="">Tanpa promo</option>
                                    ${options}
                                </select>
                                ${promos.length ? '<small>Promo hanya berlaku untuk produk yang tercantum.</small>' : '<small>Belum ada promo yang cocok untuk produk di toko ini.</small>'}
                            </div>
                        `;
                    }).join('');

                    container.querySelectorAll('.checkout-promo-select').forEach(select => {
                        select.value = selectedPromos[select.dataset.sellerId] || '';
                        select.addEventListener('change', () => {
                            if (select.value) {
                                selectedPromos[select.dataset.sellerId] = Number(select.value);
                            } else {
                                delete selectedPromos[select.dataset.sellerId];
                            }
                        });
                    });
                } catch (err) {
                    container.innerHTML = `<p class="error-note">${escapeHtml(err.message)}</p>`;
                }
            }

            selectedAddressId = addresses.find(address => address.is_utama)?.id_alamat || addresses[0].id_alamat;
            container.innerHTML = addresses.map(address => `
                <label class="address-option">
                    <input type="radio" name="id_alamat" value="${address.id_alamat}" ${address.id_alamat === selectedAddressId ? 'checked' : ''} onchange="selectedAddressId = ${address.id_alamat}">
                    <span>
                        <strong>${address.label_alamat}${address.is_utama ? ' • Utama' : ''}</strong>
                        <small>${address.nama_penerima} (${address.no_hp_penerima})<br>${address.alamat_lengkap}</small>
                    </span>
                </label>
            `).join('');
        } catch (err) {
            container.innerHTML = '<p class="error-note">Gagal memuat alamat.</p>';
        }
    }

    function toggleAddressForm(forceOpen = false) {
        const form = document.getElementById('address-form');
        form.style.display = forceOpen || form.style.display === 'none' ? 'grid' : 'none';
    }

    async function saveAddress() {
        const payload = {
            id_pembeli: idPembeli,
            label_alamat: document.getElementById('alamat-label').value.trim(),
            nama_penerima: document.getElementById('alamat-nama').value.trim(),
            no_hp_penerima: document.getElementById('alamat-hp').value.trim(),
            alamat_lengkap: document.getElementById('alamat-lengkap').value.trim(),
            is_utama: document.getElementById('alamat-utama').checked
        };

        if (!payload.label_alamat || !payload.nama_penerima || !payload.no_hp_penerima || !payload.alamat_lengkap) {
            alert("Lengkapi semua data alamat terlebih dahulu.");
            return;
        }

        const response = await fetch(ALAMAT_API, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });
        const result = await response.json();

        if (!response.ok) {
            alert(result.message || "Gagal menyimpan alamat");
            return;
        }

        selectedAddressId = result.data.id_alamat;
        ['alamat-label', 'alamat-nama', 'alamat-hp', 'alamat-lengkap'].forEach(id => document.getElementById(id).value = '');
        document.getElementById('alamat-utama').checked = false;
        toggleAddressForm();
        await loadAddresses();
    }

    async function confirmCheckout() {
        if (!selectedAddressId) {
            alert("Pilih alamat pengiriman terlebih dahulu.");
            return;
        }

        const button = document.getElementById('btn-confirm-checkout');
        button.disabled = true;

        try {
            const response = await fetch(CHECKOUT_API, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    id_pembeli: idPembeli,
                    id_alamat: selectedAddressId,
                    catatan: document.getElementById('checkout-catatan').value.trim(),
                    promos: selectedPromos
                })
            });
            const result = await response.json();

            if (!response.ok || result.status !== 'success') {
                alert(result.message || "Checkout gagal");
                return;
            }

            alert("Pesanan berhasil dibuat dan diteruskan ke penjual.");
            window.location.href = "{{ url('/pembeli/pesanan.php') }}";
        } catch (err) {
            alert("Terjadi kesalahan sistem saat checkout.");
        } finally {
            button.disabled = false;
        }
    }

    loadCart();
</script>
</body>
</html>

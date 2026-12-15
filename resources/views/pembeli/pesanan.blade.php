<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Saya - JoyBite</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <link rel="stylesheet" href="{{ asset('css/joybite-theme.css') }}">
    <style>
        .page-orders * { box-sizing: border-box; }
        .page-orders {
            margin: 0;
            padding: 28px 5% 60px;
        }
        .page-orders a { color: inherit; }
        .page-orders header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 26px;
        }
        .brand { font-weight: 800; font-size: 22px; color: var(--joy-amber); text-decoration: none; font-family: var(--joy-font-display); }
        .header-links { display: flex; gap: 18px; align-items: center; font-size: 13px; font-weight: 600; }
        .header-links a { text-decoration: none; }
        .header-links a:hover { color: var(--joy-amber); }
        h1 { font-size: 24px; margin: 0 0 18px; }
        .state-card {
            background: var(--joy-white);
            border: 1px solid var(--joy-border);
            border-radius: 18px;
            padding: 40px 20px;
            text-align: center;
            color: var(--joy-muted);
        }
        .order-card {
            background: var(--joy-white);
            border: 1px solid var(--joy-border);
            border-radius: 18px;
            padding: 20px 22px;
            margin-bottom: 16px;
            box-shadow: var(--joy-shadow);
        }
        .order-head {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
            flex-wrap: wrap;
            padding-bottom: 14px;
            border-bottom: 1px dashed var(--joy-border);
        }
        .order-head h2 { margin: 0 0 4px; font-size: 16px; }
        .order-meta { color: var(--joy-muted); font-size: 12px; line-height: 1.6; }
        .badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.02em;
            background: var(--joy-warning-soft);
            color: var(--joy-warning);
        }
        .badge.selesai { background: var(--joy-success-soft); color: var(--joy-success); }
        .badge.ditolak { background: var(--joy-danger-soft); color: var(--joy-danger); }
        .badge.dikirim,
        .badge.diproses { background: var(--joy-info-soft); color: var(--joy-info); }
        .rejection {
            margin-top: 14px;
            background: var(--joy-danger-soft);
            color: var(--joy-danger);
            border: 1px solid #F5C6C0;
            border-radius: 12px;
            padding: 12px 14px;
            font-size: 13px;
        }
        .items { margin-top: 14px; display: grid; gap: 10px; }
        .item {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            font-size: 13px;
        }
        .item small { display: block; color: var(--joy-muted); margin-top: 3px; }
        .summary {
            margin-top: 16px;
            padding-top: 14px;
            border-top: 1px dashed var(--joy-border);
            display: flex;
            justify-content: space-between;
            font-weight: 700;
        }
        .summary strong { color: var(--joy-amber); font-size: 16px; font-variant-numeric: tabular-nums; }
        .item strong { font-variant-numeric: tabular-nums; }
        .address { margin-top: 12px; font-size: 12px; color: var(--joy-muted); line-height: 1.6; }
    </style>
</head>
<body class="page-orders">
<header>
    <a class="brand" href="{{ url('/pembeli/menu.php') }}">JoyBite</a>
    <nav class="header-links">
        <a href="{{ url('/pembeli/menu.php') }}">Menu</a>
        <a href="{{ url('/pembeli/ulasan.html') }}">Ulasan</a>
        <a href="{{ url('/pembeli/Keranjang.php') }}">Keranjang</a>
        <a href="#" onclick="logout()">Keluar</a>
    </nav>
</header>

<h1>Pesanan Saya</h1>
<div id="order-container">
    <div class="state-card">Memuat pesanan...</div>
</div>

<script>
    if (localStorage.getItem("isLoggedIn") !== "true") {
        window.location.href = "{{ url('/login.html') }}";
    }

    const idPembeli = parseInt(localStorage.getItem("id_pembeli") || "0", 10);
    const API_URL = "{{ url('/pembeli/pesanan_api.php?api_key=joybite123') }}";

    function logout() {
        localStorage.clear();
        window.location.href = "{{ url('/login.html') }}";
    }

    function rupiah(value) {
        return `Rp ${Number(value || 0).toLocaleString('id-ID')}`;
    }

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, character => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
        })[character]);
    }

    async function loadOrders() {
        const container = document.getElementById('order-container');

        try {
            const response = await fetch(`${API_URL}&id_pembeli=${idPembeli}`);
            const hasil = await response.json();
            const orders = hasil.data || [];

            if (!orders.length) {
                container.innerHTML = '<div class="state-card">Belum ada pesanan. Yuk mulai belanja!</div>';
                return;
            }

            container.innerHTML = orders.map(order => {
                const items = (order.items || []).map(item => `
                    <div class="item">
                        <div>
                            ${escapeHtml(item.nama_produk || 'Produk')}
                            <small>${item.jumlah} x ${rupiah(item.harga_saat_transaksi)}</small>
                        </div>
                        <strong>${rupiah(item.subtotal)}</strong>
                    </div>
                `).join('');

                const address = order.alamat ? `
                    <div class="address">
                        ${escapeHtml(order.alamat.label_alamat)} untuk ${escapeHtml(order.alamat.nama_penerima)} (${escapeHtml(order.alamat.no_hp_penerima)})<br>
                        ${escapeHtml(order.alamat.alamat_lengkap)}
                    </div>` : '';

                const rejection = order.status === 'ditolak' && order.alasan_penolakan ? `
                    <div class="rejection"><strong>Alasan penolakan:</strong> ${escapeHtml(order.alasan_penolakan)}</div>` : '';

                return `
                    <article class="order-card">
                        <div class="order-head">
                            <div>
                                <h2>Pesanan #${order.id_pesanan} • ${escapeHtml(order.nama_toko || 'Toko')}</h2>
                                <div class="order-meta">${escapeHtml(order.tanggal || '')}${order.catatan ? ' • Catatan: ' + escapeHtml(order.catatan) : ''}</div>
                            </div>
                            <span class="badge ${escapeHtml(order.status)}">${escapeHtml(order.status)}</span>
                        </div>
                        ${rejection}
                        <div class="items">${items}</div>
                        ${address}
                        <div class="summary">
                            <span>Total</span>
                            <strong>${rupiah(order.total_harga)}</strong>
                        </div>
                    </article>
                `;
            }).join('');
        } catch (err) {
            container.innerHTML = '<div class="state-card">Gagal memuat pesanan.</div>';
        }
    }

    loadOrders();
</script>
</body>
</html>

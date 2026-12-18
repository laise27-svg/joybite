<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JoyBite Penjual</title>
        <link rel="stylesheet" href="{{ asset('css/joybite-theme.css') }}">
<style>
        .page-seller * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        .page-seller {
            padding: 2rem 1.25rem 4rem;
        }

        .container {
            max-width: 1080px;
            margin: 0 auto;
        }

        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
        }

        .header-top h2 {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--joy-text);
            margin: 0;
            letter-spacing: -0.02em;
        }

        .product-count {
            color: var(--joy-muted);
            font-size: 0.9rem;
        }

        .card {
            background: var(--joy-white);
            border-radius: 18px;
            box-shadow: var(--joy-shadow);
            padding: 2rem;
            margin-bottom: 2.5rem;
            border: 1px solid var(--joy-border);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            min-width: 720px;
        }

        th {
            padding: 0.75rem 1rem !important;
            border-bottom: 1px solid var(--joy-border);
            color: var(--joy-muted);
            font-weight: 700;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            vertical-align: middle !important;
        }

        td {
            padding: 1rem !important;
            border-bottom: 1px solid var(--joy-border);
            vertical-align: middle !important;
            color: var(--joy-text);
            font-size: 0.95rem;
        }

        /* Jarak antara header tabel dan baris pertama */
        body.page-seller thead th { padding-bottom: 1rem !important; }
        body.page-seller tbody tr:first-child td { padding-top: 1.25rem !important; }

        tr:last-child td { border-bottom: none; }

        .product-cell {
            display: flex;
            align-items: center;
            gap: 1rem !important;
        }

        .product-cell strong { display: block; margin-bottom: 0.25rem; }
        .product-cell .js-small { line-height: 1.5; }

        .product-thumb {
            position: relative;
            width: 56px;
            height: 56px;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid var(--joy-border);
            background: var(--joy-soft);
            flex-shrink: 0;
        }

        .product-thumb img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .product-thumb-fallback {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--joy-muted);
            font-size: 0.6rem;
            text-align: center;
            padding: 2px;
        }

        .action-links {
            font-weight: 700;
            font-size: 0.9rem;
            white-space: nowrap;
        }

        .link-edit {
            color: var(--joy-info);
            text-decoration: none;
            cursor: pointer;
            margin-right: 10px;
        }

        .link-delete {
            color: var(--joy-danger);
            text-decoration: none;
            cursor: pointer;
        }

        .link-edit:hover,
        .link-delete:hover { text-decoration: underline; }

        .section-title {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--joy-text);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            letter-spacing: -0.02em;
        }

        .form-container {
            background: var(--joy-white);
            border-radius: 18px;
            padding: 2rem;
            border: 1px solid var(--joy-border);
            box-shadow: var(--joy-shadow);
        }

        .form-container .form-group {
            margin-bottom: 1.25rem;
        }

        .form-container label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            font-size: 0.85rem;
            color: var(--joy-text);
        }

        .page-seller input,
        .page-seller select,
        .page-seller textarea {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid var(--joy-border);
            border-radius: 10px;
            outline: none;
            font-size: 0.9rem;
            line-height: 1.4;
            font-family: inherit;
            background: var(--joy-white);
            color: var(--joy-text);
        }

        /* Tinggi seragam 46px untuk input/select di formulir produk */
        .form-container input[type="text"],
        .form-container input[type="number"],
        .form-container select,
        .form-container input[type="file"] {
            height: 46px;
            box-sizing: border-box;
            border-radius: 10px;
            padding: 0 0.75rem;
        }

        .form-container input:focus,
        .form-container select:focus,
        .form-container textarea:focus {
            outline: none;
            border-color: #eab308;
            box-shadow: 0 0 0 3px rgba(234, 179, 8, 0.15);
        }

        /* Styling tombol pilih file */
        .form-container input[type="file"] {
            padding: 0.35rem 0.5rem;
            display: flex;
            align-items: center;
            cursor: pointer;
        }

        .form-container input[type="file"]::file-selector-button {
            margin-right: 0.75rem;
            padding: 0.4rem 1rem;
            border: none;
            border-radius: 8px;
            background: var(--joy-yellow);
            color: var(--joy-text);
            font: inherit;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.2s ease;
        }

        .form-container input[type="file"]::file-selector-button:hover {
            background: var(--joy-yellow-hover);
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.25rem;
        }

        /* Spasi baris diatur grid, bukan margin tiap field */
        .form-grid .form-group {
            margin-bottom: 0;
        }

        .form-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            margin-top: 1.5rem;
            flex-wrap: wrap;
        }

        .form-footer #hintValidasi {
            margin: 0;
            flex: 1 1 240px;
        }

        .form-footer .button-group {
            margin-top: 0;
        }

        .button-group {
            display: flex;
            justify-content: flex-end;
            gap: 0.75rem;
            margin-top: 1rem;
            flex-wrap: wrap;
        }

        .btn-cancel {
            background: var(--joy-soft);
            color: var(--joy-amber);
            border: 1px solid var(--joy-border);
            padding: 0.75rem 1.5rem;
            border-radius: 999px;
            font: inherit;
            font-weight: 700;
            cursor: pointer;
            display: none;
        }

        .btn-cancel:hover {
            background: var(--joy-border);
        }

        .btn-save {
            background: var(--joy-yellow);
            color: var(--joy-text);
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 999px;
            font: inherit;
            font-weight: 800;
            cursor: pointer;
            box-shadow: var(--joy-shadow-button);
            transition: background 0.2s ease;
        }

        .btn-save:hover {
            background: var(--joy-yellow-hover);
        }

        .btn-ghost {
            background: var(--joy-white);
            color: var(--joy-text);
            border: 1px solid var(--joy-border);
            padding: 0.5rem 0.9rem;
            border-radius: 999px;
            font: inherit;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            font-size: 0.85rem;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
        }

        .btn-ghost:hover { background: var(--joy-soft); }

        .logout-btn {
            background: var(--joy-danger-soft);
            color: var(--joy-danger);
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 999px;
            font: inherit;
            font-weight: 700;
            cursor: pointer;
        }

        .logout-btn:hover {
            background: #F9DCD8;
        }

        .top-actions {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            flex-wrap: wrap;
        }

        .clearfix::after {
            content: "";
            clear: both;
            display: table;
        }

        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 0.7rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            background: var(--joy-soft);
            color: var(--joy-muted);
        }

        .badge.pending { background: var(--joy-warning-soft); color: var(--joy-warning); }
        .badge.disetujui { background: var(--joy-success-soft); color: var(--joy-success); }
        .badge.revisi { background: var(--joy-info-soft); color: var(--joy-info); }
        .badge.ditolak { background: var(--joy-danger-soft); color: var(--joy-danger); }
        .badge.selesai { background: var(--joy-success-soft); color: var(--joy-success); }
        .badge.diproses,
        .badge.dikirim { background: var(--joy-info-soft); color: var(--joy-info); }

        .note {
            margin-top: 0.35rem;
            font-size: 0.8rem;
            color: var(--joy-warning);
            background: var(--joy-warning-soft);
            border-radius: 8px;
            padding: 0.4rem 0.55rem;
            display: inline-block;
        }

        .order-detail {
            font-size: 0.85rem;
            line-height: 1.6;
            color: var(--joy-muted);
        }

        .order-detail strong { color: var(--joy-text); }

        .order-detail .order-items {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            margin-top: 0.5rem;
        }

        .order-detail .order-meta {
            margin-top: 0.5rem;
            line-height: 1.5;
        }

        .order-actions {
            display: grid;
            gap: 0.5rem !important;
            min-width: 200px;
            max-width: 240px;
        }

        .order-actions .badge { justify-self: start; }

        .order-actions select,
        .order-actions input,
        .order-actions .btn-mini {
            width: 100%;
            max-width: 240px;
        }

        .order-actions select,
        .order-actions input {
            padding: 0.5rem;
            font-size: 0.85rem;
        }

        .btn-mini {
            background: var(--joy-yellow);
            color: var(--joy-text);
            border: none;
            border-radius: 999px;
            padding: 0.5rem 0.9rem;
            font: inherit;
            font-weight: 800;
            cursor: pointer;
            font-size: 0.8rem;
        }

        .btn-mini:hover { background: var(--joy-yellow-hover); }

        .notification-panel {
            display: none;
            border: 1px solid var(--joy-border);
            border-radius: 16px;
            padding: 1rem;
            background: var(--joy-white);
            margin-bottom: 1.5rem;
            box-shadow: var(--joy-shadow);
        }

        .notification-panel.open { display: block; }

        .notification-item {
            padding: 0.75rem 0;
            border-bottom: 1px dashed var(--joy-border);
            font-size: 0.9rem;
        }

        .notification-item:last-child { border-bottom: none; }

        .notification-item.unread strong { color: var(--joy-amber); }

        .bell-btn {
            position: relative;
            background: var(--joy-white);
            border: 1px solid var(--joy-border);
            border-radius: 999px;
            padding: 0.5rem 0.9rem;
            font: inherit;
            cursor: pointer;
            font-weight: 600;
            color: var(--joy-text);
        }

        .bell-btn:hover { background: var(--joy-soft); }

        .bell-count {
            background: var(--joy-danger);
            color: var(--joy-white);
            border-radius: 999px;
            font-size: 0.7rem;
            padding: 1px 6px;
            margin-left: 4px;
        }

        .status-text { font-weight: 600; }

        .empty-note { color: var(--joy-muted); }

        .js-muted { color: var(--joy-muted); font-size: 0.85rem; }
        .js-small { font-size: 0.8rem; }
        .js-danger { color: var(--joy-danger); }

        @media (max-width: 720px) {
            .page-seller { padding: 1rem; }
            .form-grid { grid-template-columns: 1fr; }
            .form-container { padding: 1.25rem; }
            .card { padding: 1.25rem; }
            th,
            td { padding-left: 0.75rem !important; padding-right: 0.75rem !important; }
        }
    </style>
</style>
</head>

<body class="page-seller">

    <div class="container">
        <div class="header-top">
            <a href="{{ url('/penjual/index.html') }}" class="seller-brand">
                <span class="material-symbols-outlined">bakery_dining</span>
                JoyBite
            </a>
            <div class="top-actions">
                <button type="button" class="bell-btn" onclick="toggleNotifications()">
                    Notifikasi <span class="bell-count" id="notif-count">0</span>
                </button>
                <a href="#" class="btn-ghost" id="preview-link">Lihat Toko (Preview)</a>
                <button class="logout-btn" onclick="logout()">Keluar / Logout</button>
            </div>
        </div>

        <div class="notification-panel" id="notification-panel">
            <div class="header-top" style="margin-bottom:0.5rem;">
                <h2 style="font-size:1.1rem;">Notifikasi Validasi Admin</h2>
                <button type="button" class="btn-ghost" onclick="markNotificationsRead()">Tandai dibaca</button>
            </div>
            <div id="notification-list"></div>
        </div>

        <div class="header-top">
            <h2>Produk yang Terdaftar</h2>
            <span class="product-count" id="productCount">Menampilkan 0 produk</span>
        </div>

        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status Validasi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="tabelDessert">
                    <!-- Data will be loaded here -->
                </tbody>
            </table>
        </div>

        <div class="header-top">
            <h2>Daftar Pesanan Pembeli</h2>
        </div>
        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>ID Pesanan</th>
                        <th>Pembeli & Rincian Item</th>
                        <th>Total</th>
                        <th>Status & Aksi</th>
                    </tr>
                </thead>
                <tbody id="tabelPesanan">
                    <!-- Data pesanan will be loaded here -->
                </tbody>
            </table>
        </div>

        <div class="section-title">
            <span id="formTitleText">Formulir tambah / ubah produk</span>
        </div>

        <div class="form-container">
            <form id="formTambah">
                <input type="hidden" id="edit_id">

                <div class="form-group">
                    <label>Nama Produk</label>
                    <input type="text" id="nama" placeholder="Contoh : Cromboloni" required>
                </div>

                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea id="deskripsi" rows="3" placeholder="Ceritakan bahan dan rasa produk" required></textarea>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label>Kategori</label>
                        <select id="kategori" required>
                            <option value="">-- Pilih Kategori --</option>
                            <option value="Kue">Kue</option>
                            <option value="Donat">Donat</option>
                            <option value="Roti">Roti</option>
                            <option value="Pastry">Pastry</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Harga Jual</label>
                        <input type="number" id="harga" min="1000" placeholder="25000" required>
                    </div>
                    <div class="form-group">
                        <label>Jumlah Stok</label>
                        <input type="number" id="stok" min="0" placeholder="40" required>
                    </div>
                    <div class="form-group">
                        <label>Gambar Produk (jpg/png/webp, maks 2MB)</label>
                        <input type="file" id="gambar" accept="image/png,image/jpeg,image/webp">
                    </div>
                </div>

                <div class="form-footer">
                    <p id="hintValidasi" class="js-muted">
                        Produk baru akan berstatus <strong>pending</strong> sampai disetujui admin.
                    </p>

                    <div class="button-group">
                        <button type="button" class="btn-cancel" id="btnCancel" onclick="batalEdit()">Batalkan Pengisian</button>
                        <button type="submit" class="btn-save" id="btnSubmit">Simpan Produk</button>
                    </div>
                </div>
            </form>
        </div>

    </div>

    <script>
        if (localStorage.getItem("isLoggedIn") !== "true" || localStorage.getItem("role") !== "penjual") {
            window.location.href = "{{ url('/login.html') }}";
        }

        const idPenjual = parseInt(localStorage.getItem("id_penjual") || "0", 10);
        const idUser = parseInt(localStorage.getItem("id_user") || "0", 10);
        const namaToko = localStorage.getItem("nama_toko") || "Toko Saya";

        document.getElementById('preview-link').href = "{{ url('/toko') }}/" + idPenjual;

        function logout() {
            localStorage.clear();
            window.location.href = "{{ url('/login.html') }}";
        }

        const baseURL = "{{ url('/penjual') }}";
        const notifURL = `${baseURL}/notifikasi_api.php?api_key=joybite123`;
        const produkMap = {};

        function editDessertById(id) {
            if (produkMap[id]) {
                editDessert(produkMap[id]);
            }
        }

        function rupiah(value) {
            return `Rp ${Number(value || 0).toLocaleString('id-ID')}`;
        }

        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, character => ({
                '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
            })[character]);
        }

        function muatDataDessert() {
            fetch(`${baseURL}/dessert_api.php?api_key=joybite123&id_penjual=${idPenjual}`, { cache: 'no-store' })
                .then(response => response.json())
                .then(hasil => {
                    const tabel = document.getElementById('tabelDessert');
                    const countText = document.getElementById('productCount');
                    tabel.innerHTML = '';

                    if (hasil.status === "success" && hasil.data.length > 0) {
                        countText.innerText = `Menampilkan ${hasil.data.length} produk`;
                        hasil.data.forEach(item => {
                            produkMap[item.id_produk] = item;
                            const catatan = item.catatan_admin
                                ? `<div class="note">Catatan admin: ${escapeHtml(item.catatan_admin)}</div>`
                                : '';
                            const foto = item.gambar_url
                                ? `<img src="${escapeHtml(item.gambar_url)}" alt="Foto ${escapeHtml(item.nama_produk)}" loading="lazy" onerror="this.remove()">`
                                : '';
                            tabel.innerHTML += `
                            <tr>
                                <td>
                                    <div class="product-cell">
                                        <div class="product-thumb">
                                            <span class="product-thumb-fallback">No foto</span>
                                            ${foto}
                                        </div>
                                        <div>
                                            <strong>${escapeHtml(item.nama_produk)}</strong>
                                            <div class="js-muted js-small">${escapeHtml(item.deskripsi || '')}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>${escapeHtml(item.kategori)}</td>
                                <td>${rupiah(item.harga)}</td>
                                <td>${item.stok}</td>
                                <td><span class="badge ${item.status_validasi}">${item.status_validasi}</span>${catatan}</td>
                                <td class="action-links">
                                    <span class="link-edit" onclick="editDessertById(${item.id_produk})">[Edit]</span>
                                    <span class="link-delete" onclick="hapusDessert(${item.id_produk})">[Hapus]</span>
                                </td>
                            </tr>
                        `;
                        });
                    } else {
                        countText.innerText = 'Menampilkan 0 produk';
                        tabel.innerHTML = `<tr><td colspan="6" class="js-danger" style="text-align: center;">${hasil.message || 'Belum ada produk'}</td></tr>`;
                    }
                })
                .catch(error => console.error('Error:', error));
        }

        function hapusDessert(id) {
            if (confirm("Hapus produk ini?")) {
                fetch(`${baseURL}/dessert_api.php?id_produk=${id}&id_penjual=${idPenjual}&api_key=joybite123`, { method: 'DELETE' })
                    .then(response => response.json())
                    .then(hasil => {
                        alert(hasil.message);
                        muatDataDessert();
                    })
                    .catch(error => console.error('Error:', error));
            }
        }

        function muatDataPesanan() {
            fetch(`${baseURL}/pesanan_api.php?api_key=joybite123&id_penjual=${idPenjual}`)
                .then(response => response.json())
                .then(hasil => {
                    const tabel = document.getElementById('tabelPesanan');
                    tabel.innerHTML = '';

                    if (hasil.status === "success" && hasil.data.length > 0) {
                        hasil.data.forEach(item => {
                            const details = (item.items || []).map(detail => `
                                <div>${escapeHtml(detail.nama_produk || 'Produk')} • ${detail.jumlah} x ${rupiah(detail.harga_satuan)} = <strong>${rupiah(detail.subtotal)}</strong></div>
                            `).join('');

                            const alamat = item.alamat
                                ? `<div class="order-meta">Kirim ke ${escapeHtml(item.alamat.nama_penerima)} (${escapeHtml(item.alamat.no_hp_penerima)}) — ${escapeHtml(item.alamat.alamat_lengkap)}</div>`
                                : '';

                            const catatan = item.catatan
                                ? `<div class="order-meta">Catatan pembeli: ${escapeHtml(item.catatan)}</div>`
                                : '';

                            const promo = item.kode_promo
                                ? `<div class="order-meta">Promo ${escapeHtml(item.kode_promo)} • Potongan ${rupiah(item.diskon_promo)}</div>`
                                : '';

                            const alasan = item.status === 'ditolak' && item.alasan_penolakan
                                ? `<div class="note">Alasan: ${escapeHtml(item.alasan_penolakan)}</div>`
                                : '';

                            tabel.innerHTML += `
                            <tr>
                                <td>#${item.id_pesanan}<div class="js-muted js-small">${escapeHtml(item.tanggal || '')}</div></td>
                                <td class="order-detail">
                                    <strong>${escapeHtml(item.nama_pembeli)}</strong>
                                    <div class="order-items">${details}</div>
                                    ${promo}${alamat}${catatan}
                                </td>
                                <td><strong>${rupiah(item.total_harga)}</strong></td>
                                <td>
                                    <div class="order-actions">
                                        <span class="badge ${item.status}">${item.status}</span>
                                        ${alasan}
                                        <select id="status-${item.id_pesanan}" onchange="toggleAlasan(${item.id_pesanan})">
                                            <option value="pending" ${item.status === 'pending' ? 'selected' : ''}>pending</option>
                                            <option value="diproses" ${item.status === 'diproses' ? 'selected' : ''}>diproses</option>
                                            <option value="dikirim" ${item.status === 'dikirim' ? 'selected' : ''}>dikirim</option>
                                            <option value="selesai" ${item.status === 'selesai' ? 'selected' : ''}>selesai</option>
                                            <option value="ditolak" ${item.status === 'ditolak' ? 'selected' : ''}>ditolak</option>
                                        </select>
                                        <input type="text" id="alasan-${item.id_pesanan}" placeholder="Alasan penolakan (wajib jika ditolak)"
                                            value="${escapeHtml(item.alasan_penolakan || '')}"
                                            style="display:${item.status === 'ditolak' ? 'block' : 'none'};">
                                        <button type="button" class="btn-mini" onclick="simpanStatus(${item.id_pesanan})">Simpan Status</button>
                                    </div>
                                </td>
                            </tr>
                        `;
                        });
                    } else {
                        tabel.innerHTML = `<tr><td colspan="4" style="text-align: center;">Belum ada pesanan</td></tr>`;
                    }
                })
                .catch(error => console.error('Error:', error));
        }

        function toggleAlasan(id) {
            const status = document.getElementById(`status-${id}`).value;
            document.getElementById(`alasan-${id}`).style.display = status === 'ditolak' ? 'block' : 'none';
        }

        function simpanStatus(id) {
            const status = document.getElementById(`status-${id}`).value;
            const alasan = document.getElementById(`alasan-${id}`).value.trim();

            if (status === 'ditolak' && !alasan) {
                alert("Alasan penolakan wajib diisi.");
                return;
            }

            fetch(`${baseURL}/pesanan_api.php?api_key=joybite123`, {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    id_pesanan: id,
                    id_penjual: idPenjual,
                    status: status,
                    alasan_penolakan: alasan
                })
            })
                .then(res => res.json())
                .then(res => {
                    alert(res.message);
                    muatDataPesanan();
                })
                .catch(err => console.error(err));
        }

        function editDessert(item) {
            document.getElementById('edit_id').value = item.id_produk;
            document.getElementById('nama').value = item.nama_produk;
            document.getElementById('deskripsi').value = item.deskripsi || '';
            document.getElementById('kategori').value = item.kategori;
            document.getElementById('harga').value = parseInt(item.harga);
            document.getElementById('stok').value = item.stok;
            document.getElementById('gambar').value = '';

            document.getElementById('btnCancel').style.display = "block";
            document.getElementById('formTitleText').innerText = `Ubah produk: ${item.nama_produk}`;
            document.getElementById('hintValidasi').innerHTML = `Status validasi saat ini: <strong>${item.status_validasi}</strong>. Harga dan stok baru tidak mengubah riwayat pesanan lama.`;
            window.scrollTo({ top: document.body.scrollHeight, behavior: 'smooth' });
        }

        function batalEdit() {
            document.getElementById('formTambah').reset();
            document.getElementById('edit_id').value = "";
            document.getElementById('btnCancel').style.display = "none";
            document.getElementById('formTitleText').innerText = "Formulir tambah / ubah produk";
            document.getElementById('hintValidasi').innerHTML = 'Produk baru akan berstatus <strong>pending</strong> sampai disetujui admin.';
        }

        document.getElementById('formTambah').addEventListener('submit', function (e) {
            e.preventDefault();

            const idEdit = document.getElementById('edit_id').value;
            const urlTarget = `${baseURL}/dessert_api.php?api_key=joybite123`;

            const formData = new FormData();
            formData.append('id_penjual', idPenjual);
            formData.append('nama_produk', document.getElementById('nama').value);
            formData.append('deskripsi', document.getElementById('deskripsi').value);
            formData.append('kategori', document.getElementById('kategori').value);
            formData.append('harga', document.getElementById('harga').value);
            formData.append('stok', document.getElementById('stok').value);

            if (idEdit) {
                formData.append('id_produk', idEdit);
                // PHP tidak mem-parsing body multipart pada request PUT.
                // Kirim POST + method spoofing agar Laravel memakai route PUT.
                formData.append('_method', 'PUT');
            }

            const gambar = document.getElementById('gambar').files[0];
            if (gambar) {
                formData.append('gambar', gambar);
            }

            fetch(urlTarget, { method: 'POST', body: formData })
                .then(response => response.json())
                .then(hasil => {
                    if (hasil.status === "success") {
                        alert(hasil.message);
                        batalEdit();
                        muatDataDessert();
                    } else {
                        const detail = hasil.errors
                            ? Object.values(hasil.errors).flat().join(' ')
                            : (hasil.message || 'periksa kembali data produk');
                        alert("Gagal: " + detail);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert("Terjadi kesalahan jaringan.");
                });
        });

        function toggleNotifications() {
            const panel = document.getElementById('notification-panel');
            panel.classList.toggle('open');
            if (panel.classList.contains('open')) {
                muatNotifikasi();
            }
        }

        function muatNotifikasi() {
            fetch(`${notifURL}&id_user=${idUser}`)
                .then(res => res.json())
                .then(hasil => {
                    const list = document.getElementById('notification-list');
                    const items = hasil.data || [];
                    document.getElementById('notif-count').innerText = hasil.unread ?? 0;

                    if (!items.length) {
                        list.innerHTML = '<p class="js-muted">Belum ada notifikasi.</p>';
                        return;
                    }

                    list.innerHTML = items.map(notif => `
                        <div class="notification-item ${notif.dibaca ? '' : 'unread'}">
                            <strong>${escapeHtml(notif.judul)}</strong>
                            <div>${escapeHtml(notif.pesan)}</div>
                        </div>
                    `).join('');
                })
                .catch(err => console.error(err));
        }

        function markNotificationsRead() {
            fetch(notifURL, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id_user: idUser })
            })
                .then(res => res.json())
                .then(() => {
                    muatNotifikasi();
                    muatDataDessert();
                })
                .catch(err => console.error(err));
        }

        muatDataDessert();
        muatDataPesanan();
        muatNotifikasi();

        // Status validasi berubah dari sisi admin: segarkan tanpa perlu reload halaman.
        setInterval(muatDataDessert, 30000);
        document.addEventListener('visibilitychange', () => {
            if (document.visibilityState === 'visible') {
                muatDataDessert();
            }
        });
    </script>
</body>

</html>

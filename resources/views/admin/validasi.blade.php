<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JoyBite - Validasi Produk</title>
        <link rel="stylesheet" href="{{ asset('css/joybite-theme.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin-transitions.css') }}">
<style>* {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            display: flex;
            background-color: var(--joy-canvas);
            color: var(--joy-text);
        }

        .sidebar {
            width: 260px;
            min-height: 100vh;
            background-color: var(--joy-soft);
            border-right: 1px solid var(--joy-border);
            padding: 30px 20px;
            position: fixed;
        }

        .logo {
            font-size: 28px;
            font-weight: 800;
            color: var(--joy-amber);
            margin-bottom: 40px;
            text-align: center;
            letter-spacing: 1px;
        }

        .nav-menu { display: grid; gap: 10px; list-style: none; padding: 0; margin: 0; }

        .nav-item {
            display: block;
            width: 100%;
            padding: 14px 20px;
            border: none;
            border-radius: 15px;
            background: transparent;
            font: inherit;
            font-size: 14px;
            font-weight: 500;
            text-align: left;
            text-decoration: none;
            color: var(--joy-text);
            cursor: pointer;
            transition: background 0.25s ease, color 0.25s ease;
        }

        .nav-item:hover { background-color: var(--joy-soft); color: var(--joy-amber); }

        .nav-item.active {
            background: var(--joy-soft);
            color: var(--joy-amber);
            font-weight: 700;
        }

        .nav-item.nav-logout {
            margin-top: 30px;
            color: var(--joy-danger);
            font-weight: 700;
        }

        .nav-item.nav-logout:hover {
            background: var(--joy-danger-soft);
            color: var(--joy-danger);
        }

        .main-content {
            margin-left: 260px;
            padding: 40px;
            width: calc(100% - 260px);
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        header h1 { margin: 0; font-size: 24px; color: var(--joy-text); }

        .criteria {
            background: var(--joy-white);
            border: 1px dashed var(--joy-border);
            border-radius: 14px;
            padding: 14px 18px;
            font-size: 13px;
            line-height: 1.7;
            margin-bottom: 26px;
            color: var(--joy-muted);
        }

        .validation-toolbar { margin-bottom: 24px; }

        .search-form {
            display: flex;
            max-width: 620px;
            gap: 10px;
        }

        .search-form input {
            flex: 1;
            min-width: 0;
            padding: 11px 14px;
            border: 1px solid var(--joy-border);
            border-radius: 10px;
            background: var(--joy-white);
            color: var(--joy-text);
            font: inherit;
        }

        .search-form input:focus { outline: 2px solid var(--joy-amber); }

        .btn-search,
        .btn-approve-all {
            border: 0;
            border-radius: 10px;
            padding: 11px 16px;
            display: inline-flex;
            align-items: center;
            font: inherit;
            font-weight: 700;
            cursor: pointer;
            white-space: nowrap;
            text-decoration: none;
        }

        .btn-search {
            background: var(--joy-soft);
            color: var(--joy-amber);
        }

        .btn-approve-all {
            background: var(--joy-yellow);
            color: var(--joy-text);
        }

        .btn-approve-all:hover { background: var(--joy-yellow-hover); }

        .success-note {
            margin: 0 0 20px;
            padding: 12px 16px;
            border-radius: 10px;
            background: var(--joy-success-soft);
            color: var(--joy-success);
        }

        .store-group { margin-bottom: 34px; }

        .store-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 14px;
            padding-bottom: 10px;
            border-bottom: 1px solid var(--joy-border);
        }

        .store-actions {
            display: grid;
            justify-items: end;
            gap: 8px;
        }

        .store-heading h2 {
            margin: 0;
            color: var(--joy-text);
            font-size: 20px;
        }

        .store-owner,
        .store-product-count { color: var(--joy-muted); font-size: 13px; }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 25px;
            margin-bottom: 0;
        }

        .product-card {
            background: var(--joy-white);
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.03);
            border: 1px solid transparent;
            transition: border 0.3s, transform 0.3s;
        }

        .product-card:hover {
            border-color: var(--joy-yellow);
            transform: translateY(-3px);
        }

        .product-image {
            width: 100%;
            height: 160px;
            object-fit: cover;
            border-radius: 15px;
            margin-bottom: 15px;
            background-color: var(--joy-soft);
        }

        .product-card h3 { margin: 10px 0 5px 0; font-size: 18px; color: var(--joy-text); }

        .meta-row {
            display: flex;
            gap: 8px;
            align-items: center;
            flex-wrap: wrap;
            margin-bottom: 10px;
            font-size: 13px;
        }

        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
            background-color: var(--joy-soft);
            color: var(--joy-amber);
        }

        .status-badge.pending { background: var(--joy-warning-soft); color: var(--joy-warning); }
        .status-badge.disetujui { background: var(--joy-success-soft); color: var(--joy-success); }
        .status-badge.ditolak { background: var(--joy-danger-soft); color: var(--joy-danger); }
        .status-badge.revisi { background: var(--joy-info-soft); color: var(--joy-info); }

        .desc { font-size: 13px; line-height: 1.5; color: var(--joy-muted); margin: 8px 0 14px; }

        .validation-form {
            display: grid;
            gap: 10px;
            border-top: 1px dashed var(--joy-border);
            padding-top: 14px;
        }

        .validation-form select,
        .validation-form textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid var(--joy-border);
            border-radius: 10px;
            outline: none;
            font: inherit;
            font-size: 13px;
        }

        .validation-form select:focus,
        .validation-form textarea:focus { border-color: var(--joy-amber); }

        .btn-save {
            background: var(--joy-yellow);
            color: var(--joy-text);
            border: none;
            padding: 10px 20px;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
        }

        .btn-save:hover { background: var(--joy-yellow-hover); }

        .empty-note { color: var(--joy-muted); }

        @media (max-width: 900px) {
            .sidebar { width: 210px; }
            .main-content { margin-left: 210px; width: calc(100% - 210px); padding: 24px; }
        }

        @media (max-width: 700px) {
            body { flex-direction: column; }
            .sidebar { position: static; width: 100%; min-height: auto; }
            .main-content { margin-left: 0; width: 100%; padding: 20px; }
            .search-form { max-width: none; flex-wrap: wrap; }
            .search-form input { flex-basis: 100%; }
            .store-heading { align-items: flex-start; flex-direction: column; }
            .store-actions { justify-items: start; }
        }
    </style>
</head>
<body class="page-admin-validations">

    <aside class="sidebar">
        <div class="logo">JoyBite</div>
        <nav class="nav-menu" aria-label="Navigasi admin">
            <a class="nav-item" href="{{ url('/admin/user_admin.php') }}">Manajemen User</a>
            <a class="nav-item active" href="{{ url('/admin/validasi.php') }}" aria-current="page">Validasi Produk</a>
            <a class="nav-item" href="{{ route('admin.promos') }}">Promo Umum</a>
            <a class="nav-item" href="{{ route('admin.banners') }}">Banner</a>
            <button type="button" class="nav-item nav-logout" onclick="logout()">Logout</button>
        </nav>
    </aside>

    <main class="main-content">
        <header>
            <h1>Validasi Produk</h1>
            <span class="empty-note">
                {{ $searchQuery !== '' ? $products->count().' produk ditemukan' : $products->count().' produk terdaftar' }}
            </span>
        </header>

        @if (session('status'))
            <div class="success-note" role="status">{{ session('status') }}</div>
        @endif

        <div class="criteria">
            Admin hanya memvalidasi kelengkapan data dan kesesuaian gambar dengan nama/kategori produk.
            Admin tidak berwenang mengubah harga jual penjual. Periksa: judul, harga wajar, deskripsi terisi,
            serta foto produk sesuai kategori.
        </div>

        <div class="validation-toolbar">
            <form class="search-form" action="{{ route('admin.validasi') }}" method="GET">
                <input
                    type="search"
                    name="q"
                    value="{{ $searchQuery }}"
                    placeholder="Cari nama produk, toko, penjual, atau kategori"
                    aria-label="Cari produk, toko, penjual, atau kategori"
                >
                <button class="btn-search" type="submit">Cari</button>
                @if ($searchQuery !== '')
                    <a class="btn-search" href="{{ route('admin.validasi') }}">Reset</a>
                @endif
            </form>
        </div>

        @if ($products->isEmpty())
            <p class="empty-note">
                {{ $searchQuery !== '' ? 'Tidak ada produk yang cocok dengan pencarian.' : 'Belum ada produk yang diajukan penjual.' }}
            </p>
        @else
            @foreach ($productGroups as $storeProducts)
                @php($store = $storeProducts->first()->penjual)
                @php($storePendingCount = $store ? (int) $pendingCountsByStore->get($store->id_penjual, 0) : 0)
                <section class="store-group">
                    <div class="store-heading">
                        <div>
                            <h2>{{ $store?->nama_toko ?? 'Toko tidak diketahui' }}</h2>
                            @if ($store?->user?->nama)
                                <span class="store-owner">Pemilik: {{ $store->user->nama }}</span>
                            @endif
                        </div>
                        <div class="store-actions">
                            <span class="store-product-count">{{ $storeProducts->count() }} produk ditampilkan</span>
                            @if ($store)
                                <form
                                    action="{{ route('admin.validasi.approve-store') }}"
                                    method="POST"
                                    data-pending-count="{{ $storePendingCount }}"
                                    data-store-name="{{ $store->nama_toko }}"
                                    onsubmit="return confirm('Setujui semua ' + this.dataset.pendingCount + ' produk pending/revisi dari toko ' + this.dataset.storeName + '?')"
                                >
                                    @csrf
                                    <input type="hidden" name="id_penjual" value="{{ $store->id_penjual }}">
                                    <button class="btn-approve-all" type="submit" @disabled($storePendingCount === 0)>
                                        Setujui semua di toko ini ({{ $storePendingCount }})
                                    </button>
                                </form>
                                @if ($storePendingCount === 0)
                                    <span class="store-product-count">Tidak ada produk pending/revisi. Perubahan dropdown belum disimpan tidak dihitung.</span>
                                @else
                                    <span class="store-product-count">Mencakup semua produk pending/revisi di toko ini.</span>
                                @endif
                            @endif
                        </div>
                    </div>

                    <div class="product-grid">
                        @foreach ($storeProducts as $p)
                            <div class="product-card">
                                @if ($p->gambarUrl())
                                    <img src="{{ $p->gambarUrl() }}" alt="{{ $p->nama_produk }}" class="product-image">
                                @else
                                    <div class="product-image"></div>
                                @endif
                                <h3>{{ $p->nama_produk }}</h3>

                                <div class="meta-row">
                                    <span class="status-badge {{ $p->status_validasi }}">{{ $p->status_validasi }}</span>
                                    <span>{{ $p->kategori }}</span>
                                    <span>Rp {{ number_format((float) $p->harga, 0, ',', '.') }}</span>
                                    <span>Stok {{ $p->stok }}</span>
                                </div>

                                <p class="desc">{{ $p->deskripsi ?: 'Deskripsi belum diisi penjual.' }}</p>

                                <form class="validation-form" action="{{ url('/admin/validasi.php') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="id_produk" value="{{ $p->id_produk }}">

                                    <select name="status_validasi" required>
                                        @foreach ($statusOptions as $status)
                                            <option value="{{ $status }}" @selected($p->status_validasi === $status)>{{ $status }}</option>
                                        @endforeach
                                    </select>

                                    <textarea name="catatan_admin" rows="2" placeholder="Catatan revisi/keputusan untuk penjual">{{ $p->catatan_admin }}</textarea>

                                    <button type="submit" class="btn-save">Simpan Keputusan</button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endforeach
        @endif
    </main>

    <form id="admin-logout-form" action="{{ route('logout') }}" method="POST" hidden>@csrf</form>

    <script>
        function logout() {
            if (confirm("Apakah Anda yakin ingin keluar?")) {
                localStorage.clear();
                document.getElementById('admin-logout-form').submit();
            }
        }

        if (localStorage.getItem("role") !== "admin") {
            window.location.href = "{{ url('/login.html') }}";
        }
    </script>
</body>
</html>

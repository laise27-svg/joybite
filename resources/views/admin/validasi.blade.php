<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JoyBite - Validasi Produk</title>
        <link rel="stylesheet" href="{{ asset('css/joybite-theme.css') }}">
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

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 25px;
            margin-bottom: 50px;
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

        .store-name { font-size: 13px; color: var(--joy-muted); margin-bottom: 8px; }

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
        }
    </style>
</head>
<body class="page-admin-validations">

    <aside class="sidebar">
        <div class="logo">JoyBite</div>
        <nav class="nav-menu" aria-label="Navigasi admin">
            <a class="nav-item" href="{{ url('/admin/user_admin.php') }}">Manajemen User</a>
            <a class="nav-item active" href="{{ url('/admin/validasi.php') }}" aria-current="page">Validasi Produk</a>
            <button type="button" class="nav-item nav-logout" onclick="logout()">Logout</button>
        </nav>
    </aside>

    <main class="main-content">
        <header>
            <h1>Validasi Produk</h1>
            <span class="empty-note">{{ $products->count() }} produk terdaftar</span>
        </header>

        <div class="criteria">
            Admin hanya memvalidasi kelengkapan data dan kesesuaian gambar dengan nama/kategori produk.
            Admin tidak berwenang mengubah harga jual penjual. Periksa: judul, harga wajar, deskripsi terisi,
            serta foto produk sesuai kategori.
        </div>

        <section class="product-grid">
            @if ($products->isEmpty())
                <p class="empty-note">Belum ada produk yang diajukan penjual.</p>
            @else
                @foreach ($products as $p)
                    <div class="product-card">
                        @if ($p->gambar)
                            <img src="{{ asset('images/'.$p->gambar) }}" alt="{{ $p->nama_produk }}" class="product-image">
                        @else
                            <div class="product-image"></div>
                        @endif
                        <h3>{{ $p->nama_produk }}</h3>
                        <div class="store-name">{{ $p->penjual?->nama_toko }} • {{ $p->penjual?->user?->nama }}</div>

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
            @endif
        </section>
    </main>

    <script>
        function logout() {
            if (confirm("Apakah Anda yakin ingin keluar?")) {
                localStorage.clear();
                window.location.href = "{{ url('/login.html') }}";
            }
        }

        if (localStorage.getItem("role") !== "admin") {
            window.location.href = "{{ url('/login.html') }}";
        }
    </script>
</body>
</html>

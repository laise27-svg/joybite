<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JoyBite - Manajemen Banner</title>
    <link rel="stylesheet" href="{{ asset('css/joybite-theme.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin-transitions.css') }}">
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; display: flex; background: var(--joy-canvas); color: var(--joy-text); }
        .sidebar { width: 260px; min-height: 100vh; padding: 30px 20px; position: fixed; background: var(--joy-soft); border-right: 1px solid var(--joy-border); }
        .logo { margin-bottom: 32px; color: var(--joy-amber); font-size: 28px; font-weight: 800; text-align: center; }
        .nav-menu { display: grid; gap: 8px; list-style: none; padding: 0; margin: 0; }
        .nav-item { display: block; padding: 12px 16px; border: 0; border-radius: 12px; background: transparent; color: var(--joy-text); font: inherit; text-align: left; text-decoration: none; cursor: pointer; }
        .nav-item:hover, .nav-item.active { background: var(--joy-white); color: var(--joy-amber); font-weight: 700; }
        .nav-logout { margin-top: 20px; color: var(--joy-danger); }
        .main-content { width: calc(100% - 260px); margin-left: 260px; padding: 36px; }
        header { display: flex; align-items: center; justify-content: space-between; gap: 16px; margin-bottom: 20px; }
        h1 { margin: 0; font-size: 24px; }
        .card { margin-bottom: 24px; padding: 22px; border: 1px solid var(--joy-border); border-radius: 18px; background: var(--joy-white); box-shadow: var(--joy-shadow); }
        .form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
        .form-grid label { display: grid; gap: 6px; color: var(--joy-muted); font-size: 13px; }
        .form-grid input, .form-grid textarea { width: 100%; padding: 11px 12px; border: 1px solid var(--joy-border); border-radius: 10px; font: inherit; color: var(--joy-text); }
        .form-grid textarea { min-height: 78px; resize: vertical; }
        .wide { grid-column: 1 / -1; }
        .check-row { display: flex !important; align-items: center; gap: 8px !important; }
        .check-row input { width: auto; }
        .actions { display: flex; align-items: center; gap: 12px; margin-top: 16px; }
        .btn { display: inline-block; padding: 10px 16px; border: 0; border-radius: 10px; background: var(--joy-yellow); color: var(--joy-text); font: inherit; font-weight: 700; text-decoration: none; cursor: pointer; }
        .btn-danger { background: var(--joy-danger-soft); color: var(--joy-danger); }
        .btn-cancel { border: 1px solid var(--joy-border); background: var(--joy-soft); color: var(--joy-amber); }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; min-width: 760px; text-align: left; }
        th, td { padding: 12px; border-bottom: 1px solid var(--joy-border); vertical-align: top; }
        th { color: var(--joy-muted); font-size: 12px; }
        .banner-preview { width: 160px; height: 82px; border-radius: 10px; object-fit: cover; background: var(--joy-soft); }
        .error-box { margin-bottom: 18px; padding: 12px 16px; border-radius: 10px; background: var(--joy-danger-soft); color: var(--joy-danger); }
        .link-edit { margin-right: 12px; color: var(--joy-info); font-weight: 700; text-decoration: none; }
        .link-delete { padding: 0; border: 0; background: transparent; color: var(--joy-danger); font: inherit; font-weight: 700; cursor: pointer; }
        .link-edit:hover, .link-delete:hover { text-decoration: underline; }
        @media (max-width: 760px) {
            body { display: block; }
            .sidebar { position: static; width: 100%; min-height: auto; }
            .main-content { width: 100%; margin: 0; padding: 20px; }
            .form-grid { grid-template-columns: 1fr; }
            .wide { grid-column: auto; }
            header { align-items: flex-start; flex-direction: column; }
        }
    </style>
</head>
<body class="page-admin-users">
    <aside class="sidebar">
        <div class="logo">JoyBite</div>
        <nav class="nav-menu" aria-label="Navigasi admin">
            <a class="nav-item" href="{{ url('/admin/user_admin.php') }}">Manajemen User</a>
            <a class="nav-item" href="{{ url('/admin/validasi.php') }}">Validasi Produk</a>
            <a class="nav-item" href="{{ route('admin.promos') }}">Promo Umum</a>
            <a class="nav-item active" href="{{ route('admin.banners') }}" aria-current="page">Banner</a>
            <button type="button" class="nav-item nav-logout" onclick="logout()">Logout</button>
        </nav>
    </aside>

    <main class="main-content">
        <header><h1>Manajemen Banner</h1></header>
        @if ($errors->any())
            <div class="error-box" role="alert">{{ $errors->first() }}</div>
        @endif

        <section class="card">
            <h2>{{ $editingBanner ? 'Edit Banner' : 'Tambah Banner' }}</h2>
            <form
                action="{{ $editingBanner ? route('admin.banners.update', $editingBanner) : route('admin.banners.store') }}"
                method="POST"
                enctype="multipart/form-data"
            >
                @csrf
                @if ($editingBanner)
                    @method('PUT')
                @endif
                <div class="form-grid">
                    <label>Judul banner
                        <input name="judul" maxlength="255" value="{{ old('judul', $editingBanner?->judul) }}" required>
                    </label>
                    <label>Gambar {{ $editingBanner ? '(kosongkan jika tidak diganti)' : '' }}
                        <input type="file" name="gambar" accept="image/jpeg,image/png,image/webp" {{ $editingBanner ? '' : 'required' }}>
                    </label>
                    <label>Tautan (URL atau path internal)
                        <input name="link_url" maxlength="2048" value="{{ old('link_url', $editingBanner?->link_url) }}" placeholder="/pembeli/promo">
                    </label>
                    <label>Urutan tampil
                        <input type="number" name="urutan" min="0" value="{{ old('urutan', $editingBanner?->urutan ?? 0) }}" required>
                    </label>
                    <label>Mulai tampil (opsional)
                        <input type="date" name="mulai_pada" value="{{ old('mulai_pada', $editingBanner?->mulai_pada?->format('Y-m-d')) }}">
                    </label>
                    <label>Berakhir (opsional)
                        <input type="date" name="berakhir_pada" value="{{ old('berakhir_pada', $editingBanner?->berakhir_pada?->format('Y-m-d')) }}">
                    </label>
                    <label class="wide">Deskripsi
                        <textarea name="deskripsi" maxlength="2000">{{ old('deskripsi', $editingBanner?->deskripsi) }}</textarea>
                    </label>
                    <label class="check-row wide">
                        <input type="checkbox" name="aktif" value="1" @checked(old('aktif', $editingBanner?->aktif ?? true))>
                        Aktifkan banner
                    </label>
                </div>
                @if ($editingBanner)
                    <p>Gambar saat ini: <img class="banner-preview" src="{{ $editingBanner->gambarUrl() }}" alt="{{ $editingBanner->judul }}"></p>
                @endif
                <div class="actions">
                    <button class="btn btn-save" type="submit">{{ $editingBanner ? 'Simpan Perubahan' : 'Tambah Banner' }}</button>
                    @if ($editingBanner)
                        <a class="btn btn-cancel" href="{{ route('admin.banners') }}">Batal</a>
                    @endif
                </div>
            </form>
        </section>

        <section class="card table-wrap">
            <h2>Daftar Banner</h2>
            <table>
                <thead><tr><th>Gambar</th><th>Judul / tautan</th><th>Urutan</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse ($banners as $banner)
                        <tr>
                            <td><img class="banner-preview" src="{{ $banner->gambarUrl() }}" alt="{{ $banner->judul }}"></td>
                            <td><strong>{{ $banner->judul }}</strong><br>{{ $banner->link_url ?: 'Tanpa tautan' }}</td>
                            <td>{{ $banner->urutan }}</td>
                            <td>{{ $banner->aktif ? 'Aktif' : 'Nonaktif' }}</td>
                            <td>
                                <a class="link-edit" href="{{ route('admin.banners', ['edit_id' => $banner->id_banner]) }}">Edit</a>
                                <form action="{{ route('admin.banners.destroy', $banner) }}" method="POST" style="display:inline" onsubmit="return confirm('Hapus banner ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="link-delete" type="submit">[Hapus]</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5">Belum ada banner.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    </main>
    <form id="admin-logout-form" action="{{ route('logout') }}" method="POST" hidden>@csrf</form>
    <script>
        function logout() {
            if (confirm('Apakah Anda yakin ingin keluar?')) {
                localStorage.clear();
                document.getElementById('admin-logout-form').submit();
            }
        }

        if (localStorage.getItem('role') !== 'admin') {
            window.location.href = "{{ url('/login.html') }}";
        }
    </script>
</body>
</html>

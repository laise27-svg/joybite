<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JoyBite - Promo Umum</title>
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
        table { width: 100%; border-collapse: collapse; min-width: 760px; text-align: left; }
        th, td { padding: 12px; border-bottom: 1px solid var(--joy-border); vertical-align: top; }
        th { color: var(--joy-muted); font-size: 12px; }
        .table-wrap { overflow-x: auto; }
        .error-box { margin-bottom: 18px; padding: 12px 16px; border-radius: 10px; background: var(--joy-danger-soft); color: var(--joy-danger); }
        .status { font-weight: 700; }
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
            <a class="nav-item active" href="{{ route('admin.promos') }}" aria-current="page">Promo Umum</a>
            <a class="nav-item" href="{{ route('admin.banners') }}">Banner</a>
            <button type="button" class="nav-item nav-logout" onclick="logout()">Logout</button>
        </nav>
    </aside>

    <main class="main-content">
        <header><h1>Promo Umum</h1></header>
        @if ($errors->any())
            <div class="error-box" role="alert">{{ $errors->first() }}</div>
        @endif

        <section class="card">
            <h2>{{ $editingCampaign ? 'Edit Kampanye' : 'Tambah Kampanye' }}</h2>
            <form
                action="{{ $editingCampaign ? route('admin.promos.update', $editingCampaign) : route('admin.promos.store') }}"
                method="POST"
            >
                @csrf
                @if ($editingCampaign)
                    @method('PUT')
                @endif
                <div class="form-grid">
                    <label>Nama kampanye
                        <input name="judul" maxlength="255" value="{{ old('judul', $editingCampaign?->judul) }}" required>
                    </label>
                    <label>Kode promo
                        <input name="kode" maxlength="50" value="{{ old('kode', $editingCampaign?->kode) }}" placeholder="JOYBITE12" required>
                    </label>
                    <label>Diskon (%)
                        <input type="number" name="diskon" min="0.01" max="100" step="0.01" value="{{ old('diskon', $editingCampaign?->diskon) }}" required>
                    </label>
                    <label>Mulai
                        <input type="date" name="mulai_pada" value="{{ old('mulai_pada', $editingCampaign?->mulai_pada?->format('Y-m-d') ?? today()->toDateString()) }}" required>
                    </label>
                    <label>Berlaku sampai
                        <input type="date" name="berakhir_pada" value="{{ old('berakhir_pada', $editingCampaign?->berakhir_pada?->format('Y-m-d') ?? today()->addMonth()->toDateString()) }}" required>
                    </label>
                    <label class="wide">Deskripsi
                        <textarea name="deskripsi" maxlength="2000">{{ old('deskripsi', $editingCampaign?->deskripsi) }}</textarea>
                    </label>
                    <label class="check-row wide">
                        <input type="checkbox" name="aktif" value="1" @checked(old('aktif', $editingCampaign?->aktif ?? true))>
                        Aktifkan kampanye
                    </label>
                </div>
                <div class="actions">
                    <button class="btn btn-save" type="submit">{{ $editingCampaign ? 'Simpan Perubahan' : 'Tambah Promo' }}</button>
                    @if ($editingCampaign)
                        <a class="btn btn-cancel" href="{{ route('admin.promos') }}">Batal</a>
                    @endif
                </div>
            </form>
        </section>

        <section class="card table-wrap">
            <h2>Daftar Kampanye</h2>
            <table>
                <thead><tr><th>Nama / kode</th><th>Diskon</th><th>Periode</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse ($campaigns as $campaign)
                        <tr>
                            <td><strong>{{ $campaign->judul }}</strong><br>{{ $campaign->kode }}</td>
                            <td>{{ (float) $campaign->diskon }}%</td>
                            <td>{{ $campaign->mulai_pada->format('d-m-Y') }} – {{ $campaign->berakhir_pada->format('d-m-Y') }}</td>
                            <td class="status">{{ $campaign->aktif ? 'Aktif' : 'Nonaktif' }}</td>
                            <td>
                                <a class="link-edit" href="{{ route('admin.promos', ['edit_id' => $campaign->id_kampanye_promo]) }}">Edit</a>
                                <form action="{{ route('admin.promos.destroy', $campaign) }}" method="POST" style="display:inline" onsubmit="return confirm('Hapus kampanye ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="link-delete" type="submit">[Hapus]</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5">Belum ada kampanye promo.</td></tr>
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

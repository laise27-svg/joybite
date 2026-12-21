<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JoyBite - Manajemen User</title>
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
            height: 100vh;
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

        .nav-item:hover {
            background-color: var(--joy-soft);
            color: var(--joy-amber);
        }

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
            margin-bottom: 40px;
        }

        header h1 {
            margin: 0;
            font-size: 24px;
            color: var(--joy-text);
        }

        .card { background-color: var(--joy-white); border-radius: 18px; box-shadow: var(--joy-shadow); padding: 1.5rem; margin-bottom: 2.5rem; border: 1px solid var(--joy-border); overflow-x: auto; }

        table { width: 100%; border-collapse: collapse; text-align: left; min-width: 820px; }
        th { padding: 1rem; border-bottom: 1px solid var(--joy-border); color: var(--joy-muted); font-weight: 600; font-size: 0.95rem; }
        td { padding: 1rem; border-bottom: 1px solid var(--joy-border); vertical-align: top; color: var(--joy-text); font-size: 0.95rem; }

        .action-links { font-weight: bold; font-size: 0.9rem; white-space: nowrap; }
        .link-edit {
            background: none;
            border: none;
            padding: 0;
            font: inherit;
            color: var(--joy-info);
            cursor: pointer;
            margin-right: 12px;
        }

        .link-edit:hover,
        .link-delete:hover { text-decoration: underline; }
        .link-delete { color: var(--joy-danger); text-decoration: none; cursor: pointer; }

        .role-badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            background: var(--joy-soft);
            color: var(--joy-muted);
        }
        .role-badge.admin { background: var(--joy-warning-soft); color: var(--joy-warning); }
        .role-badge.penjual { background: var(--joy-info-soft); color: var(--joy-info); }
        .role-badge.pembeli { background: var(--joy-success-soft); color: var(--joy-success); }

        .store-meta { font-size: 0.8rem; color: var(--joy-muted); line-height: 1.5; margin-top: 4px; }

        .btn-add {
            background-color: var(--joy-yellow);
            color: var(--joy-text);
            border: none;
            padding: 12px 24px;
            border-radius: 25px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(242, 139, 42, 0.3);
            transition: transform 0.2s, background-color 0.2s;
        }

        .btn-add:hover {
            transform: scale(1.05);
            background-color: var(--joy-yellow-hover);
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.4);
            z-index: 1000;
            overflow-y: auto;
        }

        .modal-content {
            background: var(--joy-white);
            width: 440px;
            max-width: calc(100% - 32px);
            margin: 60px auto;
            padding: 30px;
            border-radius: 20px;
        }

        .modal-content h2 { margin-top: 0; color: var(--joy-amber); }

        .modal-content input, .modal-content select {
            width: 100%;
            margin-bottom: 15px;
            padding: 12px;
            border: 1px solid var(--joy-border);
            border-radius: 10px;
            outline: none;
            font: inherit;
        }

        .modal-content input:focus, .modal-content select:focus { border-color: var(--joy-amber); }

        .seller-fields { display: none; }
        .seller-fields.open { display: block; }

        .hint { font-size: 0.78rem; color: var(--joy-muted); margin: -8px 0 15px; }

        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .btn-cancel { background: var(--joy-soft); border: none; padding: 10px 20px; border-radius: 10px; cursor: pointer; }
        .btn-save { background: var(--joy-yellow); color: var(--joy-text); border: none; padding: 10px 20px; border-radius: 10px; cursor: pointer; }
    </style>
</head>
<body class="page-admin-users">

    <aside class="sidebar">
        <div class="logo">JoyBite</div>
        <nav class="nav-menu" aria-label="Navigasi admin">
            <a class="nav-item active" href="{{ url('/admin/user_admin.php') }}" aria-current="page">Manajemen User</a>
            <a class="nav-item" href="{{ url('/admin/validasi.php') }}">Validasi Produk</a>
            <a class="nav-item" href="{{ route('admin.promos') }}">Promo Umum</a>
            <a class="nav-item" href="{{ route('admin.banners') }}">Banner</a>
            <button type="button" class="nav-item nav-logout" onclick="logout()">Logout</button>
        </nav>
    </aside>

    <main class="main-content">
        <header>
            <h1>Manajemen User</h1>
            <button class="btn-add" onclick="openModal()">+ Tambah User</button>
        </header>

        @if ($errors->any())
            <div class="form-error" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama / Email</th>
                        <th>No. HP</th>
                        <th>Role</th>
                        <th>Profil Tambahan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($users->isEmpty())
                        <tr><td colspan="6" style="text-align: center;">Tidak ada data user.</td></tr>
                    @else
                        @foreach ($users as $u)
                            <tr>
                                <td>{{ $u->id_user }}</td>
                                <td>
                                    <strong>{{ $u->nama }}</strong>
                                    <div class="store-meta">{{ $u->email }}</div>
                                </td>
                                <td>{{ $u->no_hp ?: '-' }}</td>
                                <td><span class="role-badge {{ $u->role }}">{{ $u->role }}</span></td>
                                <td>
                                    @if ($u->role === 'penjual' && $u->penjual)
                                        <strong>{{ $u->penjual->nama_toko }}</strong>
                                        <div class="store-meta">{{ $u->penjual->deskripsi_toko ?: 'Deskripsi toko belum diisi.' }}</div>
                                        <div class="store-meta">{{ $u->penjual->alamat_toko ?: 'Alamat toko belum diisi.' }}</div>
                                        <div class="store-meta">Rating {{ number_format((float) $u->penjual->rating_toko, 1, ',', '.') }}</div>
                                    @elseif ($u->role === 'pembeli' && $u->pembeli)
                                        <div class="store-meta">Lahir: {{ $u->pembeli->tanggal_lahir?->format('d-m-Y') ?: '-' }}</div>
                                        <div class="store-meta">{{ $u->pembeli->alamat->count() }} alamat tersimpan</div>
                                    @elseif ($u->role === 'admin' && $u->admin)
                                        <div class="store-meta">Level: {{ $u->admin->level_akses }}</div>
                                    @else
                                        <div class="store-meta">-</div>
                                    @endif
                                </td>
                                <td class="action-links">
                                    <button type="button" class="link-edit"
                                        data-id="{{ $u->id_user }}"
                                        data-nama="{{ $u->nama }}"
                                        data-email="{{ $u->email }}"
                                        data-no-hp="{{ $u->no_hp }}"
                                        data-role="{{ $u->role }}"
                                        data-nama-toko="{{ $u->penjual?->nama_toko }}"
                                        data-alamat-toko="{{ $u->penjual?->alamat_toko }}"
                                        data-level-akses="{{ $u->admin?->level_akses }}"
                                        onclick="editUser(this)">Edit</button>
                                    <a href="{{ url('/admin/user_admin.php') }}?delete_id={{ $u->id_user }}" class="link-delete" onclick="return confirm('Yakin ingin menghapus user ini?')">[Hapus]</a>
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>
    </main>

    <form id="admin-logout-form" action="{{ route('logout') }}" method="POST" hidden>@csrf</form>

    <div id="userModal" class="modal">
        <div class="modal-content">
            <h2 id="modalTitle">Tambah User</h2>
            <form action="{{ url('/admin/user_admin.php') }}" method="POST">
                @csrf
                <input type="hidden" name="edit_id" id="edit_id">
                <input type="text" name="nama" id="nama" placeholder="Nama lengkap" required>
                <input type="email" name="email" id="email" placeholder="Email" required>
                <input type="text" name="no_hp" id="no_hp" placeholder="No. HP" maxlength="20">
                <input type="password" name="password" id="password" placeholder="Password (min. 6 karakter)">
                <p class="hint" id="passwordHint">Kosongkan password saat edit bila tidak ingin mengganti.</p>
                <select name="role" id="role" required onchange="toggleRoleFields()">
                    <option value="">-- Pilih Role --</option>
                    <option value="admin">Admin</option>
                    <option value="penjual">Penjual</option>
                    <option value="pembeli">Pembeli</option>
                </select>

                <div class="seller-fields" id="sellerFields">
                    <input type="text" name="nama_toko" id="nama_toko" placeholder="Nama toko">
                    <input type="text" name="alamat_toko" id="alamat_toko" placeholder="Alamat toko">
                </div>

                <div class="seller-fields" id="adminFields">
                    <input type="text" name="level_akses" id="level_akses" placeholder="Level akses (contoh: admin)">
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeModal()">Batal</button>
                    <button type="submit" class="btn-save">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleRoleFields() {
            const role = document.getElementById('role').value;
            document.getElementById('sellerFields').classList.toggle('open', role === 'penjual');
            document.getElementById('adminFields').classList.toggle('open', role === 'admin');
        }

        function openModal() {
            document.getElementById('modalTitle').innerText = "Tambah User";
            document.getElementById('edit_id').value = "";
            document.getElementById('nama').value = "";
            document.getElementById('email').value = "";
            document.getElementById('no_hp').value = "";
            document.getElementById('password').value = "";
            document.getElementById('role').value = "";
            document.getElementById('nama_toko').value = "";
            document.getElementById('alamat_toko').value = "";
            document.getElementById('level_akses').value = "";
            document.getElementById('passwordHint').style.display = 'none';
            toggleRoleFields();
            document.getElementById('userModal').style.display = 'block';
        }

        function closeModal() { document.getElementById('userModal').style.display = 'none'; }

        window.onclick = function(event) {
            const modal = document.getElementById('userModal');
            if (event.target === modal) closeModal();
        }

        function editUser(element) {
            const data = element.dataset;

            document.getElementById('modalTitle').innerText = "Edit User";
            document.getElementById('edit_id').value = data.id;
            document.getElementById('nama').value = data.nama || '';
            document.getElementById('email').value = data.email || '';
            document.getElementById('no_hp').value = data.noHp || '';
            document.getElementById('password').value = '';
            document.getElementById('role').value = data.role || '';
            document.getElementById('nama_toko').value = data.namaToko || '';
            document.getElementById('alamat_toko').value = data.alamatToko || '';
            document.getElementById('level_akses').value = data.levelAkses || '';
            document.getElementById('passwordHint').style.display = 'block';
            toggleRoleFields();
            document.getElementById('userModal').style.display = 'block';
        }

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

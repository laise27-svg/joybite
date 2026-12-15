<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ulasan Produk - JoyBite</title>
    <link rel="stylesheet" href="{{ asset('css/joybite-theme.css') }}">
    <style>
        .page-reviews * { box-sizing: border-box; }
        .page-reviews { padding: 2rem 1.25rem 4rem; }
        .container { max-width: 800px; margin: 0 auto; }
        h1 { margin: 0 0 2rem; text-align: center; letter-spacing: -0.02em; }

        .card {
            background: var(--joy-white);
            padding: 2rem;
            border: 1px solid var(--joy-border);
            border-radius: 18px;
            box-shadow: var(--joy-shadow);
            margin-bottom: 2rem;
        }
        .card h3 { margin: 0 0 1.25rem; }
        .form-group { margin-bottom: 1rem; }
        label { display: block; font-weight: 600; margin-bottom: 0.5rem; font-size: 0.9rem; }
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid var(--joy-border);
            border-radius: 10px;
            background: var(--joy-white);
            color: var(--joy-text);
            font: inherit;
        }
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--joy-amber);
            box-shadow: var(--joy-focus-ring);
        }
        .form-actions { display: flex; gap: 10px; flex-wrap: wrap; margin-top: 1.25rem; }
        button {
            background: var(--joy-yellow);
            color: var(--joy-text);
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 999px;
            font: inherit;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.2s ease;
        }
        button:hover { background: var(--joy-yellow-hover); }
        #btnBatal { background: var(--joy-soft); color: var(--joy-amber); border: 1px solid var(--joy-border); }
        #btnBatal:hover { background: var(--joy-border); }

        .ulasan-list { display: flex; flex-direction: column; gap: 1rem; }
        .ulasan-item {
            background: var(--joy-white);
            padding: 1.5rem;
            border: 1px solid var(--joy-border);
            border-radius: 16px;
            position: relative;
        }
        .rating { color: var(--joy-amber); font-weight: 700; margin-bottom: 0.5rem; }
        .komentar { margin-bottom: 1rem; line-height: 1.6; }
        .nama { font-size: 0.9rem; color: var(--joy-muted); }

        .action-links { position: absolute; top: 1.25rem; right: 1.25rem; display: flex; gap: 8px; }
        .action-links .edit,
        .action-links .hapus {
            background: none;
            border: 1px solid transparent;
            padding: 4px 8px;
            border-radius: 8px;
            font: inherit;
            font-size: 0.85rem;
            font-weight: 700;
            cursor: pointer;
        }
        .edit { color: var(--joy-info); }
        .hapus { color: var(--joy-danger); }
        .action-links .edit:hover { background: var(--joy-info-soft); }
        .action-links .hapus:hover { background: var(--joy-danger-soft); }

        .empty-note { text-align: center; color: var(--joy-muted); }

        .btn-kembali {
            background: transparent;
            border: 1px solid var(--joy-border);
            color: var(--joy-text);
            margin-bottom: 1.5rem;
            display: inline-block;
            text-decoration: none;
            padding: 0.55rem 1.1rem;
            border-radius: 999px;
            font-size: 0.9rem;
            font-weight: 600;
        }
        .btn-kembali:hover { background: var(--joy-soft); color: var(--joy-amber); }

        @media (max-width: 560px) {
            .card { padding: 1.25rem; }
            .ulasan-item { padding: 1.25rem; }
            .action-links { position: static; margin-bottom: 0.75rem; }
        }
    </style>
</head>
<body class="page-reviews">
    <div class="container">
        <a href="{{ url('/pembeli/menu.php') }}" class="btn-kembali">Kembali ke Menu</a>
        <h1>Ulasan Produk JoyBite</h1>

        <div class="card">
            <h3 id="formTitle">Tulis Ulasan Baru</h3>
            <form id="formUlasan">
                <input type="hidden" id="edit_id">
                <div class="form-group">
                    <label for="id_produk">Produk</label>
                    <select id="id_produk" required>
                        <option value="">-- Pilih Produk --</option>
                        @foreach ($products as $product)
                            <option value="{{ $product->id_produk }}">{{ $product->nama_produk }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="rating">Rating (1 - 5)</label>
                    <select id="rating" required>
                        <option value="5">5 Bintang</option>
                        <option value="4">4 Bintang</option>
                        <option value="3">3 Bintang</option>
                        <option value="2">2 Bintang</option>
                        <option value="1">1 Bintang</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="komentar">Komentar</label>
                    <textarea id="komentar" rows="3" required></textarea>
                </div>
                <div class="form-actions">
                    <button type="submit">Simpan Ulasan</button>
                    <button type="button" id="btnBatal" style="display:none;" onclick="batalEdit()">Batal</button>
                </div>
            </form>
        </div>

        <div class="ulasan-list" id="ulasanContainer" aria-live="polite">
            <!-- Data Ulasan dari API -->
        </div>
    </div>

    <script>
        if (localStorage.getItem("isLoggedIn") !== "true") window.location.href = "{{ url('/login.html') }}";

        const idPembeli = parseInt(localStorage.getItem("id_pembeli") || "0", 10);
        const API_URL = "{{ url('/pembeli/ulasan_api.php?api_key=joybite123') }}";

        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, character => ({
                '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
            })[character]);
        }

        function muatUlasan() {
            fetch(API_URL)
                .then(res => res.json())
                .then(hasil => {
                    const container = document.getElementById('ulasanContainer');
                    container.innerHTML = '';
                    if (hasil.status === 'success' && hasil.data.length > 0) {
                        hasil.data.forEach(u => {
                            const actions = u.id_pembeli === idPembeli ? `
                                <div class="action-links">
                                    <button type="button" class="edit" onclick="editUlasan(${u.id_ulasan}, ${u.id_produk}, ${u.rating}, '${escapeHtml(u.komentar).replace(/'/g, "\\'")}')">Ubah</button>
                                    <button type="button" class="hapus" onclick="hapusUlasan(${u.id_ulasan})">Hapus</button>
                                </div>` : '';

                            container.innerHTML += `
                                <div class="ulasan-item">
                                    ${actions}
                                    <div class="rating">${'★'.repeat(u.rating)} (${u.rating}/5) - ${escapeHtml(u.nama_produk || 'Produk')}</div>
                                    <div class="komentar">"${escapeHtml(u.komentar)}"</div>
                                    <div class="nama">Oleh: <b>${escapeHtml(u.nama_pembeli)}</b></div>
                                </div>
                            `;
                        });
                    } else {
                        container.innerHTML = '<p class="empty-note">Belum ada ulasan.</p>';
                    }
                });
        }

        document.getElementById('formUlasan').addEventListener('submit', function (e) {
            e.preventDefault();

            const idEdit = document.getElementById('edit_id').value;
            const payload = {
                id_pembeli: idPembeli,
                id_produk: parseInt(document.getElementById('id_produk').value, 10),
                rating: parseInt(document.getElementById('rating').value, 10),
                komentar: document.getElementById('komentar').value
            };

            if (idEdit) {
                payload.id_ulasan = parseInt(idEdit, 10);
            }

            fetch(API_URL, {
                method: idEdit ? 'PUT' : 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            })
                .then(res => res.json())
                .then(hasil => {
                    alert(hasil.message);
                    if (hasil.status === 'success') {
                        batalEdit();
                        muatUlasan();
                    }
                });
        });

        function editUlasan(id, idProduk, rating, komentar) {
            document.getElementById('formTitle').innerText = "Edit Ulasan";
            document.getElementById('edit_id').value = id;
            document.getElementById('id_produk').value = idProduk;
            document.getElementById('id_produk').disabled = true;
            document.getElementById('rating').value = rating;
            document.getElementById('komentar').value = komentar;
            document.getElementById('btnBatal').style.display = 'inline-block';
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function batalEdit() {
            document.getElementById('formTitle').innerText = "Tulis Ulasan Baru";
            document.getElementById('formUlasan').reset();
            document.getElementById('edit_id').value = '';
            document.getElementById('id_produk').disabled = false;
            document.getElementById('btnBatal').style.display = 'none';
        }

        function hapusUlasan(id) {
            if (confirm("Yakin menghapus ulasan ini?")) {
                fetch(`${API_URL}&id=${id}&id_pembeli=${idPembeli}`, { method: 'DELETE' })
                    .then(res => res.json())
                    .then(hasil => {
                        alert(hasil.message);
                        muatUlasan();
                    });
            }
        }

        muatUlasan();
    </script>
</body>
</html>

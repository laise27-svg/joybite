<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->nama_produk }} - JoyBite</title>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/joybite-theme.css') }}">
    <style>
        :root { --canvas:#fff5ce; --surface:#fff; --yellow:#f4c430; --yellow-dark:#7a5a00; --ink:#231f20; --muted:#6e675c; --border:#e8d9b0; }
        * { box-sizing:border-box; }
        body { margin:0; background:var(--canvas); color:var(--ink); font-family:var(--joy-font-body,'Familjen Grotesk','Segoe UI',sans-serif); }
        a { color:inherit; }
        .detail-shell { width:min(1180px,calc(100% - 40px)); margin:28px auto 60px; }
        .back-link { display:inline-flex; align-items:center; gap:7px; margin-bottom:18px; color:var(--muted); font-size:13px; font-weight:700; text-decoration:none; }
        .back-link .material-symbols-outlined { font-size:18px; }
        .detail-card { display:grid; grid-template-columns:minmax(0,1fr) minmax(360px,.82fr); gap:34px; padding:28px; border:1px solid rgba(232,217,176,.8); border-radius:24px; background:var(--surface); box-shadow:0 12px 32px rgba(140,105,20,.09); }
        .product-image { display:grid; min-height:520px; place-items:center; overflow:hidden; border-radius:18px; background:#fff9dd; }
        .product-image img { width:100%; height:100%; max-height:520px; object-fit:cover; }
        .product-info { display:flex; flex-direction:column; gap:14px; }
        .category-badge { align-self:flex-start; padding:7px 11px; border-radius:999px; background:#fff2b2; color:var(--yellow-dark); font-size:12px; font-weight:800; }
        h1 { margin:0; font-size:clamp(28px,4vw,44px); line-height:1.08; letter-spacing:-1.5px; }
        .rating-summary { display:flex; align-items:center; gap:7px; color:var(--muted); font-size:13px; }
        .rating-summary .material-symbols-outlined { color:#dba900; font-variation-settings:'FILL' 1; }
        .price { margin:4px 0 0; color:var(--yellow-dark); font-size:31px; font-weight:900; }
        .promo-card { display:flex; align-items:flex-start; gap:12px; padding:14px; border:1px solid #fde68a; border-radius:14px; background:#fffbeb; }
        .promo-card .material-symbols-outlined { color:#b45309; }
        .promo-card strong { display:block; margin-bottom:3px; }
        .promo-card span { color:var(--muted); font-size:12px; }
        .stock { color:#38761d; font-size:13px; font-weight:800; }
        .stock.out { color:#b42318; }
        .quantity-row { display:flex; align-items:center; gap:10px; }
        .quantity-control { display:grid; grid-template-columns:42px 64px 42px; height:44px; overflow:hidden; border:1px solid var(--border); border-radius:12px; }
        .quantity-control button { border:0; background:#fffaf0; cursor:pointer; }
        .quantity-control button:disabled { cursor:not-allowed; opacity:.45; }
        .quantity-control input { width:64px; border:0; border-inline:1px solid var(--border); text-align:center; outline:0; }
        .add-cart { min-height:48px; border:0; border-radius:12px; background:var(--yellow); color:var(--ink); font-weight:900; cursor:pointer; }
        .add-cart:disabled { background:#d9d5c9; color:#777; cursor:not-allowed; }
        .lower-grid { display:grid; grid-template-columns:minmax(0,1fr) 340px; gap:24px; margin-top:24px; }
        .panel { padding:24px; border:1px solid rgba(232,217,176,.8); border-radius:20px; background:var(--surface); }
        .panel h2 { margin:0 0 14px; font-size:18px; }
        .description { margin:0; color:var(--muted); line-height:1.8; white-space:normal; }
        .store-rating { display:flex; align-items:center; gap:8px; margin-bottom:12px; color:#8a6800; font-weight:800; }
        .store-meta { display:grid; gap:8px; color:var(--muted); font-size:13px; line-height:1.5; }
        .store-meta strong { color:var(--ink); }
        .reviews { margin-top:24px; }
        .review-summary { display:flex; align-items:center; gap:12px; margin-bottom:16px; }
        .review-score { font-size:38px; font-weight:900; color:var(--yellow-dark); }
        .review-list { display:grid; gap:12px; }
        .review-card { padding:16px; border:1px solid #eee3bd; border-radius:14px; background:#fffdf7; }
        .review-head { display:flex; justify-content:space-between; gap:10px; }
        .review-head strong { font-size:13px; }
        .review-stars { color:#dba900; letter-spacing:1px; font-size:12px; }
        .review-date { color:var(--muted); font-size:11px; }
        .review-card p { margin:10px 0 0; color:var(--muted); line-height:1.6; }
        .empty-review { color:var(--muted); font-size:13px; }
        .notice { display:none; margin-top:10px; padding:10px 12px; border-radius:10px; background:#fff2b2; font-size:12px; }
        @media (max-width:900px) { .detail-card,.lower-grid { grid-template-columns:1fr; } .product-image { min-height:320px; } .product-image img { max-height:420px; } }
        @media (max-width:560px) { .detail-shell { width:min(100% - 24px,1180px); margin-top:16px; } .detail-card { padding:14px; gap:20px; } .product-image { min-height:260px; } .product-image img { max-height:340px; } .panel { padding:18px; } }
    </style>
</head>
<body class="page-detail">
    @include('pembeli.partials.header', ['activePage' => 'menu', 'showCartBadge' => true])

    <main class="detail-shell">
        <a class="back-link" href="{{ route('pembeli.menu') }}">
            <span class="material-symbols-outlined">arrow_back</span>
            Kembali ke menu
        </a>

        <section class="detail-card">
            <div class="product-image">
                @if ($product->gambarUrl())
                    <img src="{{ $product->gambarUrl() }}" alt="{{ $product->nama_produk }}">
                @else
                    <span class="material-symbols-outlined" style="font-size:84px;color:#c69d20;">cake</span>
                @endif
            </div>

            <div class="product-info">
                <span class="category-badge">{{ $product->kategori }}</span>
                <h1>{{ $product->nama_produk }}</h1>
                <div class="rating-summary">
                    <span class="material-symbols-outlined">star</span>
                    <strong>{{ number_format($averageRating, 1) }}</strong>
                    <span>({{ $product->ulasan_count }} ulasan)</span>
                </div>
                <p class="price">Rp {{ number_format((float) $product->harga, 0, ',', '.') }}</p>

                @if ($activePromo)
                    <div class="promo-card">
                        <span class="material-symbols-outlined">local_offer</span>
                        <div>
                            <strong>{{ $activePromo->kode }} - {{ rtrim(rtrim(number_format((float) $activePromo->diskon, 2, ',', '.'), '0'), ',') }}%</strong>
                            <span>Berlaku sampai {{ $activePromo->berlaku_sampai?->format('d M Y') ?? 'tanpa batas' }}</span>
                        </div>
                    </div>
                @endif

                <div class="stock {{ $product->stok < 1 ? 'out' : '' }}">
                    {{ $product->stok > 0 ? 'Tersedia: '.$product->stok.' pcs' : 'Stok habis' }}
                </div>

                <div class="quantity-row">
                    <div class="quantity-control" aria-label="Jumlah produk">
                        <button type="button" id="qty-minus" {{ $product->stok < 1 ? 'disabled' : '' }}>−</button>
                        <input id="qty-input" type="number" value="1" min="1" max="{{ $product->stok }}" {{ $product->stok < 1 ? 'disabled' : '' }}>
                        <button type="button" id="qty-plus" {{ $product->stok < 1 ? 'disabled' : '' }}>+</button>
                    </div>
                </div>

                <button type="button" class="add-cart" id="add-cart" {{ $product->stok < 1 ? 'disabled' : '' }}>
                    Tambah ke Keranjang
                </button>
                <div class="notice" id="cart-notice" role="status"></div>
            </div>
        </section>

        <div class="lower-grid">
            <section class="panel">
                <h2>Deskripsi Produk</h2>
                <div class="description">{!! nl2br(e($product->deskripsi ?: 'Tidak ada deskripsi produk.')) !!}</div>
            </section>

            <aside class="panel">
                <h2>Info Toko</h2>
                <div class="store-rating">
                    <span class="material-symbols-outlined" style="font-variation-settings:'FILL' 1;">storefront</span>
                    {{ $product->penjual->nama_toko }}
                </div>
                <div class="store-meta">
                    <div><strong>Rating:</strong> {{ number_format((float) $product->penjual->rating_toko, 1) }}</div>
                    <div><strong>Lokasi:</strong> {{ $product->penjual->alamat_toko ?: '-' }}</div>
                    <div><strong>Tentang:</strong> {{ $product->penjual->deskripsi_toko ?: '-' }}</div>
                    <div><strong>Bergabung:</strong> {{ $product->penjual->tanggal_bergabung?->format('d M Y') ?: '-' }}</div>
                </div>
            </aside>
        </div>

        <section class="panel reviews">
            <h2>Ulasan Pembeli</h2>
            <div class="review-summary">
                <span class="review-score">{{ number_format($averageRating, 1) }}</span>
                <div>
                    <div class="rating-summary">
                        <span class="material-symbols-outlined">star</span>
                        <span>{{ $product->ulasan_count }} ulasan</span>
                    </div>
                </div>
            </div>

            @if ($product->ulasan->isEmpty())
                <p class="empty-review">Belum ada ulasan untuk produk ini.</p>
            @else
                <div class="review-list">
                    @foreach ($product->ulasan as $review)
                        <article class="review-card">
                            <div class="review-head">
                                <strong>{{ $review->pembeli?->user?->nama ?: 'Pembeli JoyBite' }}</strong>
                                <span class="review-stars">{{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}</span>
                            </div>
                            <time class="review-date">{{ $review->created_at?->format('d M Y') }}</time>
                            <p>{{ $review->komentar ?: 'Tidak ada komentar.' }}</p>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    </main>

    <script>
        function logout() {
            if (confirm('Apakah kamu yakin ingin keluar?')) {
                localStorage.clear();
                window.location.href = '{{ url('/login.html') }}';
            }
        }

        async function loadHeaderCartCount() {
            const idPembeli = Number.parseInt(localStorage.getItem('id_pembeli') || '0', 10);
            const badge = document.getElementById('header-cart-badge');
            if (!idPembeli || !badge) {
                if (badge) badge.style.display = 'none';
                return;
            }

            try {
                const response = await fetch(`{{ url('/pembeli/cart_api.php?api_key=joybite123') }}&id_pembeli=${idPembeli}`);
                if (!response.ok) return;
                const items = await response.json();
                const totalQty = items.reduce((total, item) => total + Number(item.jumlah || 0), 0);
                badge.textContent = totalQty;
                badge.style.display = totalQty > 0 ? 'flex' : 'none';
            } catch (error) {
                badge.style.display = 'none';
            }
        }

        const maxQty = {{ max(0, (int) $product->stok) }};
        const qtyInput = document.getElementById('qty-input');
        const qtyMinus = document.getElementById('qty-minus');
        const qtyPlus = document.getElementById('qty-plus');
        const addCart = document.getElementById('add-cart');
        const notice = document.getElementById('cart-notice');

        function clampQuantity(value) {
            return Math.max(1, Math.min(maxQty, Number.parseInt(value, 10) || 1));
        }

        qtyMinus?.addEventListener('click', () => { qtyInput.value = clampQuantity(Number(qtyInput.value) - 1); });
        qtyPlus?.addEventListener('click', () => { qtyInput.value = clampQuantity(Number(qtyInput.value) + 1); });
        qtyInput?.addEventListener('change', () => { qtyInput.value = clampQuantity(qtyInput.value); });

        addCart?.addEventListener('click', async () => {
            const idPembeli = Number.parseInt(localStorage.getItem('id_pembeli') || '0', 10);
            if (!idPembeli) {
                notice.textContent = 'Silakan login sebagai pembeli terlebih dahulu.';
                notice.style.display = 'block';
                return;
            }

            addCart.disabled = true;
            try {
                const response = await fetch('{{ route('keranjang.store') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        id_pembeli: idPembeli,
                        id_produk: {{ (int) $product->id_produk }},
                        jumlah: clampQuantity(qtyInput.value)
                    })
                });
                const data = await response.json();
                notice.textContent = data.message || 'Produk ditambahkan ke keranjang.';
                notice.style.display = 'block';
                if (response.ok) {
                    await loadHeaderCartCount();
                }
            } catch (error) {
                notice.textContent = 'Produk gagal ditambahkan ke keranjang.';
                notice.style.display = 'block';
            } finally {
                addCart.disabled = maxQty < 1;
            }
        });

        loadHeaderCartCount();
    </script>
</body>
</html>

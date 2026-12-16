<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Promo Toko - JoyBite</title>
    <link rel="stylesheet" href="{{ asset('css/joybite-theme.css') }}">
    <style>
        .promo-page * { box-sizing: border-box; }
        .promo-page {
            min-height: 100vh;
            margin: 0;
            padding: 0 5% 60px;
            color: var(--joy-text);
        }
        .page-promos .buyer-header { margin: 0 -5% 34px; }
        .promo-intro { margin-bottom: 24px; }
        .promo-intro h1 { margin: 0 0 8px; font-size: clamp(24px, 4vw, 34px); }
        .promo-intro p { margin: 0; color: var(--joy-muted); }
        .promo-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 18px; }
        .promo-card {
            overflow: hidden;
            border: 1px solid var(--joy-border);
            border-radius: 18px;
            background: var(--joy-white);
            box-shadow: var(--joy-shadow);
        }
        .promo-image { display: block; width: 100%; height: 190px; object-fit: cover; background: var(--joy-soft); }
        .promo-image-placeholder { display: grid; place-items: center; color: var(--joy-amber); }
        .promo-image-placeholder .material-symbols-outlined { font-size: 42px; }
        .promo-card-content { display: grid; gap: 10px; padding: 18px; }
        .promo-store { color: var(--joy-muted); font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; }
        .promo-discount { color: var(--joy-amber); font-size: 28px; font-weight: 800; }
        .promo-product { margin: 0; font-size: 17px; }
        .promo-code {
            width: fit-content;
            padding: 7px 10px;
            border: 1px dashed var(--joy-amber);
            border-radius: 8px;
            background: var(--joy-warning-soft);
            font-weight: 800;
            letter-spacing: 0.06em;
        }
        .promo-expiry { margin: 0; color: var(--joy-muted); font-size: 12px; }
        .promo-card a {
            display: flex;
            min-height: 42px;
            align-items: center;
            justify-content: center;
            margin-top: 4px;
            border-radius: 10px;
            background: var(--joy-yellow);
            color: var(--joy-text);
            font-size: 13px;
            font-weight: 800;
            text-decoration: none;
        }
        .promo-card a:hover { background: var(--joy-yellow-hover); }
        .promo-empty {
            padding: 44px 20px;
            border: 1px solid var(--joy-border);
            border-radius: 18px;
            background: var(--joy-white);
            color: var(--joy-muted);
            text-align: center;
        }
        @media (max-width: 560px) {
            .promo-page { padding: 0 16px 40px; }
            .page-promos .buyer-header { margin: 0 -16px 26px; }
        }
    </style>
</head>
<body class="page-promos promo-page">
@include('pembeli.partials.header', ['activePage' => 'promo'])

<main>
    <section class="promo-intro">
        <h1>Promo dari toko JoyBite</h1>
        <p>Setiap promo disediakan oleh tokonya dan hanya berlaku untuk produk yang tercantum. Pilih promo saat checkout.</p>
    </section>

    @if ($promos->isEmpty())
        <div class="promo-empty">Saat ini belum ada promo produk yang tersedia.</div>
    @else
        <div class="promo-grid">
            @foreach ($promos as $promo)
                <article class="promo-card">
                    @if ($promo->produk?->gambarUrl())
                        <img
                            class="promo-image"
                            src="{{ $promo->produk->gambarUrl() }}"
                            alt="{{ $promo->produk?->nama_produk ?? 'Produk promo' }}"
                            loading="lazy"
                        >
                    @else
                        <div
                            class="promo-image promo-image-placeholder"
                            role="img"
                            aria-label="Gambar {{ $promo->produk?->nama_produk ?? 'produk promo' }} belum tersedia"
                        >
                            <span class="material-symbols-outlined" aria-hidden="true">bakery_dining</span>
                        </div>
                    @endif
                    <div class="promo-card-content">
                        <span class="promo-store">{{ $promo->penjual?->nama_toko ?? 'Toko JoyBite' }}</span>
                        <span class="promo-discount">Diskon {{ (float) $promo->diskon }}%</span>
                        <h2 class="promo-product">{{ $promo->produk?->nama_produk }}</h2>
                        <span class="promo-code">{{ $promo->kode }}</span>
                        <p class="promo-expiry">
                            {{ $promo->berlaku_sampai ? 'Berlaku sampai '.$promo->berlaku_sampai->format('d-m-Y') : 'Tidak ada tanggal kedaluwarsa' }}
                        </p>
                        <a href="{{ route('toko.preview', ['idPenjual' => $promo->id_penjual]) }}">Lihat produk toko</a>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</main>

<script>
    if (localStorage.getItem('isLoggedIn') !== 'true') {
        window.location.href = "{{ url('/login.html') }}";
    }

    function logout() {
        localStorage.clear();
        window.location.href = "{{ url('/login.html') }}";
    }
</script>
</body>
</html>

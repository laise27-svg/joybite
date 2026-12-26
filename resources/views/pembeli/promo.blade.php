<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Promo - JoyBite</title>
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
        .campaign-section { margin-bottom: 30px; }
        .campaign-section h2 { margin: 0 0 14px; font-size: 20px; }
        .campaign-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 16px; }
        .campaign-card {
            display: grid;
            gap: 8px;
            padding: 20px;
            border: 1px solid var(--joy-border);
            border-radius: 18px;
            background: linear-gradient(135deg, #FFF8D6, #FFFFFF);
            box-shadow: var(--joy-shadow);
        }
        .campaign-card strong { color: var(--joy-amber); font-size: 25px; }
        .campaign-card h3 { margin: 0; font-size: 17px; }
        .campaign-card p { margin: 0; color: var(--joy-muted); }
        .campaign-code { width: fit-content; padding: 6px 10px; border: 1px dashed var(--joy-amber); border-radius: 8px; font-weight: 800; }
        .campaign-period { color: var(--joy-muted); font-size: 12px; }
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
        <h1>Promo JoyBite</h1>
        <p>Pilih kampanye umum untuk semua produk dan tambahkan promo toko yang cocok saat checkout.</p>
    </section>

    @if ($campaigns->isNotEmpty())
        <section class="campaign-section" aria-labelledby="campaign-title">
            <h2 id="campaign-title">Kampanye Promo JoyBite</h2>
            <div class="campaign-grid">
                @foreach ($campaigns as $campaign)
                    <article class="campaign-card">
                        <strong>Diskon {{ (float) $campaign->diskon }}%</strong>
                        <h3>{{ $campaign->judul }}</h3>
                        @if ($campaign->deskripsi)
                            <p>{{ $campaign->deskripsi }}</p>
                        @endif
                        <span class="campaign-code">{{ $campaign->kode }}</span>
                        <span class="campaign-period">
                            Berlaku {{ $campaign->mulai_pada->format('d-m-Y') }} sampai {{ $campaign->berakhir_pada->format('d-m-Y') }}.
                            Pilih saat checkout; bisa digabung dengan promo toko.
                        </span>
                    </article>
                @endforeach
            </div>
        </section>
    @endif

    @if ($promos->isEmpty())
        @if ($campaigns->isEmpty())
            <div class="promo-empty">Saat ini belum ada promo yang tersedia.</div>
        @endif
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

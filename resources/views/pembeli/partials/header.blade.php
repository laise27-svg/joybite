<header class="buyer-header">
    <a href="{{ route('pembeli.menu') }}" class="buyer-logo">JoyBite</a>
    <nav class="buyer-nav" aria-label="Navigasi pembeli">
        <a href="{{ route('pembeli.menu') }}">
            <span class="material-symbols-outlined">home</span>
            Beranda
        </a>
        <a href="{{ route('pembeli.menu') }}">
            <span class="material-symbols-outlined">menu_book</span>
            Menu
        </a>
        <a href="{{ route('pembeli.promo') }}" @if ($activePage === 'promo') aria-current="page" @endif>
            <span class="material-symbols-outlined">local_offer</span>
            Promo
        </a>
        <a href="{{ route('pembeli.ulasan') }}" @if ($activePage === 'reviews') aria-current="page" @endif>
            <span class="material-symbols-outlined">rate_review</span>
            Ulasan
        </a>
        <a href="{{ route('pembeli.pesanan') }}" @if ($activePage === 'orders') aria-current="page" @endif>
            <span class="material-symbols-outlined">package_2</span>
            Pesanan Saya
        </a>
    </nav>
    <div class="buyer-tools">
        <a
            href="{{ route('pembeli.keranjang') }}"
            class="buyer-cart-link"
            title="Keranjang Belanja"
            aria-label="Keranjang Belanja"
            @if ($activePage === 'cart') aria-current="page" @endif
        >
            <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">shopping_basket</span>
            @if ($showCartBadge ?? false)
                <span class="buyer-cart-badge" id="header-cart-badge">0</span>
            @endif
        </a>
        <a href="#" onclick="logout()" title="Keluar" aria-label="Keluar" class="buyer-logout-link">
            <span class="material-symbols-outlined">logout</span>
        </a>
    </div>
</header>

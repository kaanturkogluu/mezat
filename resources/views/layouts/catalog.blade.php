@php
    $brandName = $settings['brand_name'] ?? 'Miras Atölye';
    $brandTagline = $settings['brand_tagline'] ?? 'Tespih & Koleksiyon Kataloğu';
    $announcementText = $settings['announcement_text'] ?? 'Atölyeden seçilmiş tespih, koleksiyon objesi ve yasal koleksiyon bıçakları';
    $whatsappDisplay = $settings['whatsapp_display'] ?? '+90 532 000 00 00';
    $rawPhone = preg_replace('/\D+/', '', (string) ($settings['whatsapp_phone'] ?? '905320000000')) ?: '905320000000';
    $generalWaUrl = 'https://wa.me/'.$rawPhone.'?text='.rawurlencode('Merhaba, katalog hakkında bilgi almak istiyorum.');
    $footerAbout = $settings['footer_about'] ?? 'Usta işi tespihler, nadir koleksiyon objeleri ve yasal mevzuata uygun el yapımı koleksiyon bıçakları kataloğu.';
    $legalNotice = $settings['legal_notice'] ?? 'Koleksiyon bıçakları yalnızca yasal mevzuat sınırları dâhilinde sergileme ve koleksiyon amaçlı sunulmaktadır.';
    $activeCatSlug = request()->query('kategori');
@endphp
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', $brandName.' — '.$brandTagline)</title>
    <meta name="description" content="@yield('meta_description', $footerAbout)">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/tokens.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/catalog.css') }}">
</head>
<body>
    <div class="top-strip">
        <div class="container top-strip__inner">
            <span class="top-strip__text">{{ $announcementText }}</span>
            <span class="top-strip__phone font-mono">WhatsApp: {{ $whatsappDisplay }}</span>
        </div>
    </div>

    <header class="site-header">
        <div class="container site-header__inner">
            <a href="{{ route('catalog.index') }}" class="brand-mark">
                <span class="brand-mark__name">{{ $brandName }}</span>
                <span class="brand-mark__sub">{{ $brandTagline }}</span>
            </a>

            <nav class="site-nav" aria-label="Ana menü">
                <a href="{{ route('catalog.index') }}"
                   class="site-nav__link {{ request()->routeIs('catalog.index') && blank($activeCatSlug) ? 'is-active' : '' }}">
                    Katalog
                </a>
                @foreach ($categories ?? [] as $navCategory)
                    <a href="{{ route('catalog.index', ['kategori' => $navCategory->slug]) }}"
                       class="site-nav__link {{ $activeCatSlug === $navCategory->slug ? 'is-active' : '' }}">
                        {{ $navCategory->name }}
                    </a>
                @endforeach
            </nav>

            <div class="header-actions">
                <a href="{{ $generalWaUrl }}" target="_blank" rel="noopener noreferrer" class="header-wa-btn">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20.52 3.48A11.86 11.86 0 0012.06 0C5.5 0 .16 5.34.16 11.9c0 2.1.55 4.15 1.6 5.95L0 24l6.32-1.66a11.87 11.87 0 005.74 1.47h.01c6.56 0 11.9-5.34 11.9-11.9 0-3.18-1.24-6.17-3.45-8.43zm-8.46 18.32h-.01a9.87 9.87 0 01-5.04-1.38l-.36-.21-3.75.98 1-3.66-.24-.38a9.84 9.84 0 01-1.51-5.25c0-5.45 4.44-9.89 9.9-9.89 2.64 0 5.12 1.03 6.99 2.9a9.82 9.82 0 012.9 7c0 5.45-4.44 9.89-9.88 9.89zm5.42-7.41c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.76-1.66-2.06-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.07-.15-.67-1.61-.92-2.21-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.07 2.88 1.22 3.08.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.09 1.76-.72 2.01-1.42.25-.7.25-1.3.17-1.42-.07-.12-.27-.2-.57-.35z"/></svg>
                    <span class="header-wa-btn__long">WhatsApp İletişim</span>
                    <span class="header-wa-btn__short">WhatsApp</span>
                </a>

                <button type="button"
                        class="mobile-menu-btn"
                        data-mobile-menu-toggle
                        aria-expanded="false"
                        aria-label="Menüyü aç veya kapat">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M4 7h16M4 12h16M4 17h16" />
                    </svg>
                </button>
            </div>
        </div>

        <nav class="mobile-nav-drawer" data-mobile-nav-drawer aria-label="Mobil menü">
            <div class="mobile-nav-list">
                <a href="{{ route('catalog.index') }}"
                   class="{{ request()->routeIs('catalog.index') && blank($activeCatSlug) ? 'is-active' : '' }}">
                    <span>Tüm Katalog</span>
                </a>
                @foreach ($categories ?? [] as $mobileCategory)
                    <a href="{{ route('catalog.index', ['kategori' => $mobileCategory->slug]) }}"
                       class="{{ $activeCatSlug === $mobileCategory->slug ? 'is-active' : '' }}">
                        <span>{{ $mobileCategory->name }}</span>
                    </a>
                @endforeach
            </div>
        </nav>
    </header>

    @yield('content')

    <footer class="site-footer">
        <div class="container">
            <div class="site-footer__grid">
                <div>
                    <div class="footer-brand">{{ $brandName }}</div>
                    <p class="footer-text">{{ $footerAbout }}</p>
                </div>

                <div>
                    <div class="footer-heading">Kategoriler</div>
                    <div class="footer-links">
                        <a href="{{ route('catalog.index') }}">Tüm Ürünler</a>
                        @foreach ($categories ?? [] as $footCategory)
                            <a href="{{ route('catalog.index', ['kategori' => $footCategory->slug]) }}">{{ $footCategory->name }}</a>
                        @endforeach
                    </div>
                </div>

                <div>
                    <div class="footer-heading">Bilgi &amp; İletişim</div>
                    <p class="footer-text">
                        Online ödeme ve sepet bulunmamaktadır. İlgilendiğiniz parçalar için ürün kodu ile doğrudan WhatsApp üzerinden bilgi alabilirsiniz.
                    </p>
                    <div class="footer-phone font-mono">WhatsApp: {{ $whatsappDisplay }}</div>
                </div>
            </div>

            <div class="site-footer__bottom">
                <span>© {{ date('Y') }} {{ $brandName }}</span>
                <span>{{ $legalNotice }}</span>
                <a href="{{ route('admin.dashboard') }}" class="footer-admin-link">Yönetim</a>
            </div>
        </div>
    </footer>

    <script src="{{ asset('assets/js/catalog.js') }}" defer></script>
</body>
</html>

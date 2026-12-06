@php
    $brandName = \App\Models\Setting::getValue('brand_name', 'Miras Atölye');
@endphp
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Yönetim Paneli') — {{ $brandName }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/tokens.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
</head>
<body class="admin-body">
    <div class="admin-layout">
        <aside class="admin-sidebar">
            <div class="admin-sidebar__top">
                <div>
                    <div class="admin-sidebar__name">{{ $brandName }}</div>
                    <div class="admin-sidebar__tag">Yönetim Paneli</div>
                </div>

                <button type="button"
                        class="admin-mobile-toggle"
                        data-admin-menu-toggle
                        aria-expanded="false">
                    Menü
                </button>
            </div>

            <div class="admin-sidebar__collapsible" data-admin-menu-body>
                <nav class="admin-nav" aria-label="Yönetim menüsü">
                    <a href="{{ route('admin.dashboard') }}"
                       class="admin-nav__link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}">
                        <span>Genel Bakış</span>
                    </a>
                    <a href="{{ route('admin.products.index') }}"
                       class="admin-nav__link {{ request()->routeIs('admin.products.*') ? 'is-active' : '' }}">
                        <span>Ürünler</span>
                    </a>
                    <a href="{{ route('admin.categories.index') }}"
                       class="admin-nav__link {{ request()->routeIs('admin.categories.*') ? 'is-active' : '' }}">
                        <span>Kategoriler</span>
                    </a>
                    <a href="{{ route('admin.settings.edit') }}"
                       class="admin-nav__link {{ request()->routeIs('admin.settings.*') ? 'is-active' : '' }}">
                        <span>Katalog &amp; WhatsApp Ayarları</span>
                    </a>
                </nav>

                <div class="admin-sidebar__footer">
                    <a href="{{ route('catalog.index') }}" target="_blank" rel="noopener noreferrer" class="admin-sidebar__ext">
                        Kataloğu Görüntüle ↗
                    </a>

                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="admin-logout-btn">Çıkış Yap ({{ auth()->user()?->name }})</button>
                    </form>
                </div>
            </div>
        </aside>

        <main class="admin-content">
            @if (session('status'))
                <div class="admin-alert admin-alert--success">{{ session('status') }}</div>
            @endif

            @if (session('error'))
                <div class="admin-alert admin-alert--error">{{ session('error') }}</div>
            @endif

            @if ($errors->any())
                <div class="admin-alert admin-alert--error">
                    <strong>Lütfen formdaki hataları kontrol edin:</strong>
                    <ul style="margin-top:6px; padding-left:18px; list-style:disc;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script src="{{ asset('assets/js/admin.js') }}" defer></script>
</body>
</html>

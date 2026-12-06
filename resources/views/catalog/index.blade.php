@extends('layouts.catalog')

@section('title', ($activeCategory ? $activeCategory->name.' — ' : 'Ürün Kataloğu — ').($settings['brand_name'] ?? 'Miras Atölye'))

@section('content')
    @php
        $hasActiveFilter = $activeCategory
            || $filters['ara'] !== ''
            || $filters['malzeme'] !== ''
            || $filters['ozellik'] !== '';

        $tagLabels = [
            'yeni' => 'Yeni Gelenler',
            'one-cikan' => 'Öne Çıkanlar',
            'stokta' => 'Yalnızca Stoktakiler',
            'fiyatli' => 'Fiyatı Gösterilenler',
        ];
    @endphp

    <main class="catalog-main">
        <div class="container">
            <div class="catalog-head">
                <div>
                    <div class="breadcrumb">
                        <a href="{{ route('catalog.index') }}">Ana Sayfa</a>
                        <span class="breadcrumb__sep">/</span>
                        <span class="breadcrumb__current">{{ $activeCategory ? $activeCategory->name : 'Ürün Kataloğu' }}</span>
                    </div>
                    <h1 class="catalog-head__title">
                        {{ $activeCategory ? $activeCategory->name : 'Ürün Kataloğu' }}
                    </h1>
                    <p class="catalog-head__desc">
                        {{ $activeCategory?->description ?: 'Gerçek doğal ışık fotoğraflarıyla seçkin tespihler, el işçiliği koleksiyon parçaları ve yasal koleksiyon bıçakları.' }}
                    </p>
                </div>

                <div class="catalog-count font-mono">
                    <strong>{{ $products->total() }}</strong> parça listeleniyor
                </div>
            </div>

            <div class="category-strip" role="navigation" aria-label="Kategoriler">
                <a href="{{ route('catalog.index', array_filter(['ara' => $filters['ara'], 'ozellik' => $filters['ozellik'], 'sirala' => $filters['sirala'] !== 'onerilen' ? $filters['sirala'] : null])) }}"
                   class="cat-pill {{ $activeCategory === null ? 'is-active' : '' }}">
                    <span>Tümü</span>
                    <span class="cat-pill__count font-mono">({{ $totalProductsCount }})</span>
                </a>

                @foreach ($categories as $category)
                    <a href="{{ route('catalog.index', array_filter(['kategori' => $category->slug, 'ara' => $filters['ara'], 'ozellik' => $filters['ozellik'], 'sirala' => $filters['sirala'] !== 'onerilen' ? $filters['sirala'] : null])) }}"
                       class="cat-pill {{ $activeCategory?->id === $category->id ? 'is-active' : '' }}">
                        <span>{{ $category->name }}</span>
                        <span class="cat-pill__count font-mono">({{ $category->products_count }})</span>
                    </a>
                @endforeach
            </div>

            <section class="filter-panel" aria-label="Arama ve filtreler">
                <form method="GET" action="{{ route('catalog.index') }}" class="filter-form">
                    @if ($activeCategory)
                        <input type="hidden" name="kategori" value="{{ $activeCategory->slug }}">
                    @endif

                    <div class="filter-search-row">
                        <div class="search-box">
                            <svg class="search-box__icon" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                <circle cx="11" cy="11" r="7" />
                                <path d="M20 20l-3.5-3.5" />
                            </svg>
                            <input type="search"
                                   name="ara"
                                   value="{{ $filters['ara'] }}"
                                   class="filter-input"
                                   placeholder="Ürün adı, kodu (ör. TSP-104) veya malzeme ara...">
                        </div>

                        <button type="button"
                                class="mobile-filter-toggle"
                                data-filter-toggle
                                aria-expanded="false">
                            Filtrele
                        </button>
                    </div>

                    <div class="filter-controls {{ ($filters['malzeme'] !== '' || $filters['ozellik'] !== '' || $filters['sirala'] !== 'onerilen') ? 'is-open' : '' }}" data-filter-controls>
                        <select name="malzeme" class="filter-select" aria-label="Malzeme filtresi" onchange="this.form.submit()">
                            <option value="">Malzeme: Tümü</option>
                            @foreach ($materials as $materialItem)
                                <option value="{{ $materialItem }}" @selected($filters['malzeme'] === $materialItem)>
                                    {{ $materialItem }}
                                </option>
                            @endforeach
                        </select>

                        <select name="ozellik" class="filter-select" aria-label="Özellik filtresi" onchange="this.form.submit()">
                            <option value="">Özellik: Tümü</option>
                            @foreach ($tagLabels as $tagKey => $tagLabel)
                                <option value="{{ $tagKey }}" @selected($filters['ozellik'] === $tagKey)>
                                    {{ $tagLabel }}
                                </option>
                            @endforeach
                        </select>

                        <select name="sirala" class="filter-select" aria-label="Sıralama" onchange="this.form.submit()">
                            <option value="onerilen" @selected($filters['sirala'] === 'onerilen')>Sıralama: Öne Çıkanlar</option>
                            <option value="yeni" @selected($filters['sirala'] === 'yeni')>En Yeniler</option>
                            <option value="kod" @selected($filters['sirala'] === 'kod')>Ürün Kodu (A-Z)</option>
                            <option value="fiyat-artan" @selected($filters['sirala'] === 'fiyat-artan')>Fiyat: Artan</option>
                            <option value="fiyat-azalan" @selected($filters['sirala'] === 'fiyat-azalan')>Fiyat: Azalan</option>
                        </select>

                        <button type="submit" class="filter-submit">Uygula</button>
                    </div>
                </form>

                @if ($hasActiveFilter)
                    <div class="active-filters">
                        @if ($activeCategory)
                            <span class="filter-chip">Kategori: {{ $activeCategory->name }}</span>
                        @endif
                        @if ($filters['ara'] !== '')
                            <span class="filter-chip">Arama: "{{ $filters['ara'] }}"</span>
                        @endif
                        @if ($filters['malzeme'] !== '')
                            <span class="filter-chip">Malzeme: {{ $filters['malzeme'] }}</span>
                        @endif
                        @if ($filters['ozellik'] !== '' && isset($tagLabels[$filters['ozellik']]))
                            <span class="filter-chip">{{ $tagLabels[$filters['ozellik']] }}</span>
                        @endif
                        <a href="{{ route('catalog.index') }}" class="filter-clear-link">Filtreleri Temizle</a>
                    </div>
                @endif
            </section>

            @if ($products->isEmpty())
                <div class="empty-catalog">
                    <h2 class="empty-catalog__title">Aradığınız kriterlere uygun parça bulunamadı.</h2>
                    <p class="empty-catalog__text">Filtreleri sıfırlayarak tüm koleksiyonu inceleyebilirsiniz.</p>
                    <a href="{{ route('catalog.index') }}" class="btn-dark">Tüm Ürünleri Göster</a>
                </div>
            @else
                <section class="product-grid" aria-label="Ürün listesi">
                    @foreach ($products as $product)
                        @include('catalog.partials.product-card', ['product' => $product])
                    @endforeach
                </section>

                {{ $products->links('catalog.partials.pagination') }}
            @endif
        </div>
    </main>
@endsection

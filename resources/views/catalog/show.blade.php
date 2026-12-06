@extends('layouts.catalog')

@section('title', $product->name.' ('.$product->code.') — '.($settings['brand_name'] ?? 'Miras Atölye'))
@section('meta_description', \Illuminate\Support\Str::limit((string) $product->description, 155))

@section('content')
    @php
        $images = $product->images;
        $mainImage = $images->first();
        $formattedPrice = $product->formattedPrice();
        $waMessage = $product->whatsappMessage();
        $waUrl = $product->whatsappUrl();

        $specRows = [];
        if ($product->material) {
            $specRows['Malzeme'] = $product->material;
        }
        if ($product->dimensions) {
            $specRows['Ölçü'] = $product->dimensions;
        }
        foreach ($product->attributesList as $attr) {
            if (! array_key_exists($attr->label, $specRows)) {
                $specRows[$attr->label] = $attr->value;
            }
        }
        $specRows['Stok Durumu'] = $product->stock_status->label();
    @endphp

    <main class="catalog-main catalog-main--detail">
        <div class="container">
            <div class="detail-topbar">
                <div class="breadcrumb">
                    <a href="{{ route('catalog.index') }}">Katalog</a>
                    @if ($product->category)
                        <span class="breadcrumb__sep">/</span>
                        <a href="{{ route('catalog.index', ['kategori' => $product->category->slug]) }}">{{ $product->category->name }}</a>
                    @endif
                    <span class="breadcrumb__sep">/</span>
                    <span class="breadcrumb__current font-mono">{{ $product->code }}</span>
                </div>

                <a href="{{ route('catalog.index', $product->category ? ['kategori' => $product->category->slug] : []) }}" class="back-link">
                    ← Kataloğa Dön
                </a>
            </div>

            <div class="detail-grid">
                <div>
                    <div class="gallery-stage" @if ($mainImage) data-gallery-stage @endif>
                        @if ($mainImage)
                            <img src="{{ $mainImage->url() }}"
                                 alt="{{ $mainImage->alt ?: $product->name }}"
                                 class="gallery-stage__img"
                                 data-gallery-main>
                            <div class="gallery-zoom-hint">
                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                    <circle cx="11" cy="11" r="7" />
                                    <path d="M20 20l-3.5-3.5M11 8v6M8 11h6" />
                                </svg>
                                <span>Büyütmek için tıklayın</span>
                            </div>
                        @else
                            <div class="product-card__placeholder">Fotoğraf Eklenmemiş</div>
                        @endif
                    </div>

                    @if ($images->count() > 1)
                        <div class="gallery-thumbs" role="list" aria-label="Ürün fotoğrafları">
                            @foreach ($images as $index => $img)
                                <button type="button"
                                        class="thumb-btn {{ $index === 0 ? 'is-active' : '' }}"
                                        data-gallery-thumb
                                        data-src="{{ $img->url() }}"
                                        data-alt="{{ $img->alt ?: $product->name }}"
                                        aria-label="Fotoğraf {{ $index + 1 }}">
                                    <img src="{{ $img->url() }}" alt="{{ $img->alt ?: $product->name }}" loading="lazy">
                                </button>
                            @endforeach
                        </div>
                    @elseif ($mainImage)
                        <button type="button"
                                class="sr-only"
                                data-gallery-thumb
                                data-src="{{ $mainImage->url() }}"
                                data-alt="{{ $mainImage->alt ?: $product->name }}">
                            Fotoğraf 1
                        </button>
                    @endif
                </div>

                <div>
                    <div class="detail-status-row">
                        <div class="detail-badges">
                            @if ($product->is_new)
                                <span class="badge badge--new">Yeni</span>
                            @endif
                            @if ($product->is_featured)
                                <span class="badge badge--featured">Öne Çıkan</span>
                            @endif
                        </div>

                        <div class="stock-pill stock-pill--{{ $product->stock_status->badgeModifier() }}">
                            <span class="stock-pill__dot"></span>
                            <span>{{ $product->stock_status->label() }}</span>
                        </div>
                    </div>

                    <h1 class="detail-title">{{ $product->name }}</h1>

                    <div class="detail-code-row">
                        <span class="detail-code-row__label">Ürün Kodu:</span>
                        <span class="detail-code-pill font-mono">{{ $product->code }}</span>
                        <button type="button" class="copy-code-btn" data-copy-code="{{ $product->code }}">Kopyala</button>
                    </div>

                    <div class="detail-price-box">
                        @if ($formattedPrice)
                            <div class="detail-price font-mono">{{ $formattedPrice }}</div>
                            <p class="detail-price__note">Kargo ve teslimat detayları WhatsApp üzerinden paylaşılır.</p>
                        @else
                            <div class="detail-price--inquiry">Fiyat bilgisi için iletişime geçiniz</div>
                            <p class="detail-price__note">Özel koleksiyon parçasıdır; güncel bilgi WhatsApp hattından verilir.</p>
                        @endif
                    </div>

                    <div class="detail-wa-wrap">
                        <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="wa-primary-btn">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20.52 3.48A11.86 11.86 0 0012.06 0C5.5 0 .16 5.34.16 11.9c0 2.1.55 4.15 1.6 5.95L0 24l6.32-1.66a11.87 11.87 0 005.74 1.47h.01c6.56 0 11.9-5.34 11.9-11.9 0-3.18-1.24-6.17-3.45-8.43zm-8.46 18.32h-.01a9.87 9.87 0 01-5.04-1.38l-.36-.21-3.75.98 1-3.66-.24-.38a9.84 9.84 0 01-1.51-5.25c0-5.45 4.44-9.89 9.9-9.89 2.64 0 5.12 1.03 6.99 2.9a9.82 9.82 0 012.9 7c0 5.45-4.44 9.89-9.88 9.89zm5.42-7.41c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.76-1.66-2.06-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.07-.15-.67-1.61-.92-2.21-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.07 2.88 1.22 3.08.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.09 1.76-.72 2.01-1.42.25-.7.25-1.3.17-1.42-.07-.12-.27-.2-.57-.35z"/></svg>
                            <span>WhatsApp Üzerinden Bilgi Al</span>
                        </a>

                        <div class="wa-message-preview">
                            <span class="wa-message-preview__label">Otomatik WhatsApp Mesajı</span>
                            <span class="wa-message-preview__text">"{{ $waMessage }}"</span>
                        </div>
                    </div>

                    @if ($product->description)
                        <div class="detail-section">
                            <h2 class="detail-section__heading">Ürün Açıklaması</h2>
                            <p class="detail-description">{{ $product->description }}</p>
                        </div>
                    @endif

                    <div class="detail-section">
                        <h2 class="detail-section__heading">Malzeme, Ölçü ve Özellikler</h2>
                        <dl class="specs-list">
                            @foreach ($specRows as $label => $value)
                                <div class="specs-row">
                                    <dt>{{ $label }}</dt>
                                    <dd>{{ $value }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    </div>

                    @if ($product->is_legal_collector_item)
                        <div class="legal-note">
                            Bu parça, yasal mevzuata uygun olarak yalnızca koleksiyon, sergileme ve hobi amaçlı sunulmaktadır.
                        </div>
                    @endif
                </div>
            </div>

            @if ($relatedProducts->isNotEmpty())
                <section class="related-section" aria-label="Benzer parçalar">
                    <div class="related-section__head">
                        <h2 class="related-section__title">Benzer Parçalar</h2>
                        <a href="{{ route('catalog.index') }}" class="related-section__all">Tüm Kataloğu Gör →</a>
                    </div>

                    <div class="product-grid">
                        @foreach ($relatedProducts as $related)
                            @include('catalog.partials.product-card', ['product' => $related])
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </main>

    @if ($mainImage)
        <div class="lightbox" data-lightbox role="dialog" aria-modal="true" aria-label="Fotoğraf büyütme">
            <div class="lightbox__bar">
                <span class="lightbox__title font-mono">{{ $product->code }} — {{ $product->name }}</span>
                <div class="lightbox__actions">
                    <span class="font-mono" data-lightbox-counter>1 / {{ max(1, $images->count()) }}</span>
                    <button type="button" class="lightbox__btn" data-lightbox-close>Kapat (ESC)</button>
                </div>
            </div>

            <div class="lightbox__frame">
                <img src="{{ $mainImage->url() }}" alt="{{ $product->name }}" class="lightbox__img" data-lightbox-img>
            </div>

            <div class="lightbox__nav">
                @if ($images->count() > 1)
                    <button type="button" class="lightbox__btn" data-lightbox-prev>← Önceki</button>
                    <span>Yakınlaştırmak için fotoğrafa tıklayın</span>
                    <button type="button" class="lightbox__btn" data-lightbox-next>Sonraki →</button>
                @else
                    <span>Yakınlaştırmak için fotoğrafa tıklayın</span>
                @endif
            </div>
        </div>
    @endif

    <div class="mobile-sticky-wa" aria-label="Hızlı WhatsApp iletişim çubuğu">
        <div class="mobile-sticky-wa__info">
            <span class="mobile-sticky-wa__code font-mono">{{ $product->code }}</span>
            <span class="mobile-sticky-wa__price font-mono">{{ $formattedPrice ?? 'Fiyat için bilgi alın' }}</span>
        </div>
        <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="mobile-sticky-wa__btn">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20.52 3.48A11.86 11.86 0 0012.06 0C5.5 0 .16 5.34.16 11.9c0 2.1.55 4.15 1.6 5.95L0 24l6.32-1.66a11.87 11.87 0 005.74 1.47h.01c6.56 0 11.9-5.34 11.9-11.9 0-3.18-1.24-6.17-3.45-8.43zm-8.46 18.32h-.01a9.87 9.87 0 01-5.04-1.38l-.36-.21-3.75.98 1-3.66-.24-.38a9.84 9.84 0 01-1.51-5.25c0-5.45 4.44-9.89 9.9-9.89 2.64 0 5.12 1.03 6.99 2.9a9.82 9.82 0 012.9 7c0 5.45-4.44 9.89-9.88 9.89zm5.42-7.41c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.76-1.66-2.06-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.07-.15-.67-1.61-.92-2.21-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.07 2.88 1.22 3.08.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.09 1.76-.72 2.01-1.42.25-.7.25-1.3.17-1.42-.07-.12-.27-.2-.57-.35z"/></svg>
            <span>WhatsApp Bilgi Al</span>
        </a>
    </div>
@endsection

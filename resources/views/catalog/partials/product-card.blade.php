@php
    $imageUrl = $product->primaryImageUrl();
    $formattedPrice = $product->formattedPrice();
    $isUnavailable = ! $product->stock_status->isAvailable();
@endphp
<article class="product-card">
    <a href="{{ route('catalog.show', $product) }}" class="product-card__media">
        @if ($imageUrl)
            <img src="{{ $imageUrl }}"
                 alt="{{ $product->name }}"
                 loading="lazy"
                 class="product-card__img {{ $isUnavailable ? 'is-dimmed' : '' }}">
        @else
            <div class="product-card__placeholder">Fotoğraf Yok</div>
        @endif

        @if ($product->is_new || $product->is_featured)
            <div class="card-badges">
                @if ($product->is_new)
                    <span class="badge badge--new">Yeni</span>
                @endif
                @if ($product->is_featured)
                    <span class="badge badge--featured">Öne Çıkan</span>
                @endif
            </div>
        @endif

        @if ($isUnavailable)
            <span class="card-stock-tag">{{ $product->stock_status->label() }}</span>
        @endif
    </a>

    <div class="product-card__body">
        <div class="product-card__meta">
            <span class="font-mono">{{ $product->code }}</span>
            <span class="product-card__material">{{ $product->material ?: $product->category?->name }}</span>
        </div>

        <h3 class="product-card__title">
            <a href="{{ route('catalog.show', $product) }}">{{ $product->name }}</a>
        </h3>

        <div class="product-card__footer">
            @if ($formattedPrice)
                <span class="product-card__price font-mono">{{ $formattedPrice }}</span>
            @else
                <span class="product-card__price--hidden">Fiyat için bilgi alın</span>
            @endif

            <a href="{{ $product->whatsappUrl() }}"
               target="_blank"
               rel="noopener noreferrer"
               title="WhatsApp ile bilgi al ({{ $product->code }})"
               class="card-wa-link">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20.52 3.48A11.86 11.86 0 0012.06 0C5.5 0 .16 5.34.16 11.9c0 2.1.55 4.15 1.6 5.95L0 24l6.32-1.66a11.87 11.87 0 005.74 1.47h.01c6.56 0 11.9-5.34 11.9-11.9 0-3.18-1.24-6.17-3.45-8.43zm-8.46 18.32h-.01a9.87 9.87 0 01-5.04-1.38l-.36-.21-3.75.98 1-3.66-.24-.38a9.84 9.84 0 01-1.51-5.25c0-5.45 4.44-9.89 9.9-9.89 2.64 0 5.12 1.03 6.99 2.9a9.82 9.82 0 012.9 7c0 5.45-4.44 9.89-9.88 9.89zm5.42-7.41c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.76-1.66-2.06-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.07-.15-.67-1.61-.92-2.21-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.07 2.88 1.22 3.08.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.09 1.76-.72 2.01-1.42.25-.7.25-1.3.17-1.42-.07-.12-.27-.2-.57-.35z"/></svg>
                <span class="card-wa-link__text">Bilgi Al</span>
            </a>
        </div>
    </div>
</article>

@extends('layouts.admin')

@section('title', 'Ürün Düzenle — '.$product->code)

@section('content')
    <div class="admin-header">
        <div>
            <div class="admin-header__eyebrow font-mono">{{ $product->code }}</div>
            <h1 class="admin-header__title">{{ $product->name }}</h1>
        </div>

        <div class="table-actions">
            <a href="{{ route('catalog.show', $product) }}" target="_blank" rel="noopener noreferrer" class="adm-btn adm-btn--secondary">Katalogda Gör ↗</a>
            <a href="{{ route('admin.products.index') }}" class="adm-btn adm-btn--secondary">← Ürün Listesi</a>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data" style="margin-top:22px;">
        @csrf
        @method('PUT')

        @include('admin.products.partials.form', ['product' => $product])

        <div class="form-actions">
            <button type="submit" class="adm-btn adm-btn--primary">Değişiklikleri Kaydet</button>
            <a href="{{ route('admin.products.index') }}" class="adm-btn adm-btn--secondary">İptal</a>
        </div>
    </form>

    @if ($product->images->isNotEmpty())
        <section class="admin-card">
            <h2 class="admin-card__title">Yüklü Ürün Fotoğrafları ({{ $product->images->count() }})</h2>

            <div class="image-grid">
                @foreach ($product->images as $image)
                    <div class="image-tile {{ $image->is_primary ? 'is-primary' : '' }}">
                        <img src="{{ $image->url() }}" alt="{{ $image->alt ?: $product->name }}" class="image-tile__photo">

                        <div class="image-tile__bar">
                            @if ($image->is_primary)
                                <span class="primary-tag">Kapak Fotoğrafı</span>
                            @else
                                <form method="POST" action="{{ route('admin.images.primary', $image) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="adm-btn adm-btn--secondary adm-btn--sm">Kapak Yap</button>
                                </form>
                            @endif

                            <form method="POST" action="{{ route('admin.images.destroy', $image) }}" data-confirm="Bu fotoğrafı silmek istediğinize emin misiniz?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="adm-btn adm-btn--danger adm-btn--sm">Sil</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif
@endsection

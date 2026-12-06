@extends('layouts.admin')

@section('title', 'Ürünler')

@section('content')
    <div class="admin-header">
        <div>
            <div class="admin-header__eyebrow">Katalog Yönetimi</div>
            <h1 class="admin-header__title">Ürünler</h1>
        </div>

        <a href="{{ route('admin.products.create') }}" class="adm-btn adm-btn--primary">+ Yeni Ürün Ekle</a>
    </div>

    <form method="GET" action="{{ route('admin.products.index') }}" class="admin-filter-bar">
        <input type="search" name="ara" value="{{ $filters['ara'] }}" class="field__input" placeholder="Ad, ürün kodu veya malzeme...">

        <select name="kategori" class="field__select">
            <option value="">Tüm Kategoriler</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected($filters['kategori'] === $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <select name="stok" class="field__select">
            <option value="">Tüm Stok Durumları</option>
            @foreach ($stockStatuses as $status)
                <option value="{{ $status->value }}" @selected($filters['stok'] === $status->value)>
                    {{ $status->label() }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="adm-btn adm-btn--secondary">Filtrele</button>
        @if ($filters['ara'] !== '' || $filters['kategori'] > 0 || $filters['stok'] !== '')
            <a href="{{ route('admin.products.index') }}" class="adm-btn adm-btn--secondary">Temizle</a>
        @endif
    </form>

    <section class="admin-card" style="padding:0; overflow:hidden;">
        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Ürün &amp; Kod</th>
                        <th>Kategori</th>
                        <th>Fiyat / Görünürlük</th>
                        <th>Etiketler</th>
                        <th>Stok Durumu</th>
                        <th>İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td>
                                <div class="table-product">
                                    @if ($product->primaryImageUrl())
                                        <img src="{{ $product->primaryImageUrl() }}" alt="{{ $product->name }}" class="table-thumb">
                                    @else
                                        <div class="table-thumb"></div>
                                    @endif
                                    <div>
                                        <a href="{{ route('admin.products.edit', $product) }}" class="table-product__name">{{ $product->name }}</a>
                                        <span class="table-product__code font-mono">{{ $product->code }}</span>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $product->category?->name ?? '—' }}</td>
                            <td>
                                <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
                                    <span class="font-mono">
                                        {{ $product->price !== null ? '₺'.number_format((float) $product->price, 0, ',', '.') : '—' }}
                                    </span>
                                    <form method="POST" action="{{ route('admin.products.quick', $product) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="field" value="show_price">
                                        <button type="submit" class="quick-toggle quick-toggle--green {{ $product->show_price ? 'is-on' : '' }}">
                                            {{ $product->show_price ? 'Fiyat Açık' : 'Fiyat Gizli' }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                            <td>
                                <div style="display:flex; gap:6px; flex-wrap:wrap;">
                                    <form method="POST" action="{{ route('admin.products.quick', $product) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="field" value="is_featured">
                                        <button type="submit" class="quick-toggle quick-toggle--bronze {{ $product->is_featured ? 'is-on' : '' }}">
                                            Öne Çıkan
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.products.quick', $product) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="field" value="is_new">
                                        <button type="submit" class="quick-toggle {{ $product->is_new ? 'is-on' : '' }}">
                                            Yeni
                                        </button>
                                    </form>
                                </div>
                            </td>
                            <td>
                                <form method="POST" action="{{ route('admin.products.quick', $product) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="field" value="stock_status">
                                    <select name="value" class="inline-select" onchange="this.form.submit()" aria-label="Stok durumu">
                                        @foreach ($stockStatuses as $status)
                                            <option value="{{ $status->value }}" @selected($product->stock_status === $status)>
                                                {{ $status->label() }}
                                            </option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                            <td>
                                <div class="table-actions">
                                    <a href="{{ route('admin.products.edit', $product) }}" class="adm-btn adm-btn--secondary adm-btn--sm">Düzenle</a>
                                    <form method="POST"
                                          action="{{ route('admin.products.destroy', $product) }}"
                                          data-confirm="{{ $product->code }} kodlu ürünü silmek istediğinize emin misiniz?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="adm-btn adm-btn--danger adm-btn--sm">Sil</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center; padding:32px; color:var(--ink-muted);">Kayıtlı ürün bulunamadı.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <div style="margin-top:18px;">
        {{ $products->links('catalog.partials.pagination') }}
    </div>
@endsection

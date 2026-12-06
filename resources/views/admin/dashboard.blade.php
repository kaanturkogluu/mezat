@extends('layouts.admin')

@section('title', 'Genel Bakış')

@section('content')
    <div class="admin-header">
        <div>
            <div class="admin-header__eyebrow">Atölye Özeti</div>
            <h1 class="admin-header__title">Genel Bakış</h1>
        </div>

        <a href="{{ route('admin.products.create') }}" class="adm-btn adm-btn--primary">+ Yeni Ürün Ekle</a>
    </div>

    <div class="stat-grid">
        <div class="stat-card">
            <div class="stat-card__label">Toplam Ürün</div>
            <div class="stat-card__value">{{ $stats['total_products'] }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-card__label">Stokta Mevcut</div>
            <div class="stat-card__value">{{ $stats['in_stock_products'] }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-card__label">Öne Çıkanlar</div>
            <div class="stat-card__value">{{ $stats['featured_products'] }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-card__label">Kategoriler</div>
            <div class="stat-card__value">{{ $stats['total_categories'] }}</div>
        </div>
    </div>

    <section class="admin-card">
        <div style="display:flex; align-items:center; justify-content:space-between; gap:12px; margin-bottom:14px;">
            <h2 class="admin-card__title" style="margin-bottom:0; padding-bottom:0; border-bottom:0;">Son Eklenen Ürünler</h2>
            <a href="{{ route('admin.products.index') }}" class="adm-btn adm-btn--secondary adm-btn--sm">Tümünü Yönet</a>
        </div>

        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Ürün</th>
                        <th>Kategori</th>
                        <th>Fiyat</th>
                        <th>Stok</th>
                        <th>İşlem</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentProducts as $product)
                        <tr>
                            <td>
                                <div class="table-product">
                                    @if ($product->primaryImageUrl())
                                        <img src="{{ $product->primaryImageUrl() }}" alt="{{ $product->name }}" class="table-thumb">
                                    @else
                                        <div class="table-thumb"></div>
                                    @endif
                                    <div>
                                        <span class="table-product__name">{{ $product->name }}</span>
                                        <span class="table-product__code font-mono">{{ $product->code }}</span>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $product->category?->name ?? '—' }}</td>
                            <td class="font-mono">
                                {{ $product->formattedPrice() ?? 'Gizli' }}
                            </td>
                            <td>{{ $product->stock_status->label() }}</td>
                            <td>
                                <div class="table-actions">
                                    <a href="{{ route('admin.products.edit', $product) }}" class="adm-btn adm-btn--secondary adm-btn--sm">Düzenle</a>
                                    <a href="{{ route('catalog.show', $product) }}" target="_blank" rel="noopener noreferrer" class="adm-btn adm-btn--secondary adm-btn--sm">Gör ↗</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center; padding:28px; color:var(--ink-muted);">Henüz ürün eklenmemiş.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection

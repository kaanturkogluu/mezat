@extends('layouts.admin')

@section('title', 'Kategoriler')

@section('content')
    <div class="admin-header">
        <div>
            <div class="admin-header__eyebrow">Katalog Yapısı</div>
            <h1 class="admin-header__title">Kategoriler</h1>
        </div>
    </div>

    <div class="form-grid form-grid--split" style="margin-top:22px;">
        <section class="admin-card" style="margin-top:0; padding:0; overflow:hidden;">
            <div style="padding:14px 16px; background-color:var(--surface-linen); border-bottom:1px solid var(--border-stone); font-size:11px; font-weight:600; letter-spacing:0.1em; text-transform:uppercase; color:var(--ink-stone);">
                Mevcut Kategoriler ({{ $categories->count() }})
            </div>

            <div class="category-list">
                @forelse ($categories as $category)
                    <div class="category-item">
                        <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="category-edit-grid">
                            @csrf
                            @method('PUT')

                            <div class="field">
                                <label class="field__label">Kategori Adı</label>
                                <input type="text" name="name" value="{{ $category->name }}" required class="field__input">
                            </div>

                            <div class="field">
                                <label class="field__label">Açıklama</label>
                                <input type="text" name="description" value="{{ $category->description }}" class="field__input" placeholder="Kısa kategori açıklaması">
                            </div>

                            <div class="field">
                                <label class="field__label">Sıra</label>
                                <input type="number" name="sort_order" value="{{ $category->sort_order }}" min="0" class="field__input font-mono">
                            </div>

                            <div class="field">
                                <label class="field__label">Durum</label>
                                <label class="check-item" style="min-height:38px; padding:6px 10px;">
                                    <input type="hidden" name="is_active" value="0">
                                    <input type="checkbox" name="is_active" value="1" @checked($category->is_active)>
                                    <span>Aktif</span>
                                </label>
                            </div>

                            <div class="field">
                                <label class="field__label">&nbsp;</label>
                                <button type="submit" class="adm-btn adm-btn--secondary">Kaydet</button>
                            </div>
                        </form>

                        <div class="category-edit-meta">
                            <span class="field__hint font-mono">{{ $category->slug }} • {{ $category->products_count }} ürün</span>

                            @if ($category->products_count === 0)
                                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" data-confirm="{{ $category->name }} kategorisini silmek istediğinize emin misiniz?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="adm-btn adm-btn--danger adm-btn--sm">Kategoriyi Sil</button>
                                </form>
                            @endif
                        </div>
                    </div>
                @empty
                    <div style="text-align:center; padding:28px; color:var(--ink-muted);">Henüz kategori oluşturulmamış.</div>
                @endforelse
            </div>
        </section>

        <section class="admin-card" style="margin-top:0;">
            <h2 class="admin-card__title">Yeni Kategori Oluştur</h2>

            <form method="POST" action="{{ route('admin.categories.store') }}" class="form-grid">
                @csrf

                <div class="field">
                    <label for="cat_name" class="field__label">Kategori Adı *</label>
                    <input id="cat_name" type="text" name="name" value="{{ old('name') }}" required class="field__input" placeholder="Ör. Kehribar Tespihler">
                </div>

                <div class="field">
                    <label for="cat_desc" class="field__label">Açıklama</label>
                    <textarea id="cat_desc" name="description" class="field__textarea" style="min-height:84px;" placeholder="Kategori başlığının altında görünen kısa açıklama...">{{ old('description') }}</textarea>
                </div>

                <div class="field">
                    <label for="cat_order" class="field__label">Sıralama</label>
                    <input id="cat_order" type="number" name="sort_order" value="{{ old('sort_order', 0) }}" min="0" class="field__input font-mono">
                </div>

                <label class="check-item">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" checked>
                    <span>Katalogda aktif olarak göster</span>
                </label>

                <button type="submit" class="adm-btn adm-btn--primary">Kategori Ekle</button>
            </form>
        </section>
    </div>
@endsection

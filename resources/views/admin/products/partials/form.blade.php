@php
    $isEdit = isset($product) && $product->exists;
    $existingAttrs = old('attr_labels')
        ? collect(old('attr_labels'))->map(fn ($label, $i) => ['label' => $label, 'value' => old('attr_values')[$i] ?? ''])
        : ($isEdit ? $product->attributesList->map(fn ($a) => ['label' => $a->label, 'value' => $a->value]) : collect([['label' => '', 'value' => '']]));
    if ($existingAttrs->isEmpty()) {
        $existingAttrs = collect([['label' => '', 'value' => '']]);
    }
@endphp

<div class="form-grid form-grid--split">
    <div class="form-grid">
        <div class="admin-card" style="margin-top:0;">
            <h2 class="admin-card__title">Temel Ürün Bilgileri</h2>

            <div class="form-grid">
                <div class="field">
                    <label for="name" class="field__label">Ürün Adı *</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $product->name ?? '') }}" required class="field__input" placeholder="Ör. Sıkma Ateş Kehribar Usta İşi Tespih">
                </div>

                <div class="form-row-2">
                    <div class="field">
                        <label for="code" class="field__label">Ürün Kodu *</label>
                        <input id="code" type="text" name="code" value="{{ old('code', $product->code ?? '') }}" required class="field__input font-mono" placeholder="Ör. TSP-104">
                        <span class="field__hint">WhatsApp mesajına otomatik eklenir.</span>
                    </div>

                    <div class="field">
                        <label for="category_id" class="field__label">Kategori *</label>
                        <select id="category_id" name="category_id" required class="field__select">
                            <option value="">Seçiniz...</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected((int) old('category_id', $product->category_id ?? 0) === $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="form-row-2">
                    <div class="field">
                        <label for="material" class="field__label">Ana Malzeme (Filtrelerde Görünür)</label>
                        <input id="material" type="text" name="material" value="{{ old('material', $product->material ?? '') }}" class="field__input" placeholder="Ör. Ateş Kehribar, Şam Çeliği, Kuka Ağacı">
                    </div>

                    <div class="field">
                        <label for="dimensions" class="field__label">Ölçü / Boyut</label>
                        <input id="dimensions" type="text" name="dimensions" value="{{ old('dimensions', $product->dimensions ?? '') }}" class="field__input" placeholder="Ör. 9 × 11 mm / Toplam 34 cm">
                    </div>
                </div>

                <div class="field">
                    <label for="description" class="field__label">Ürün Açıklaması</label>
                    <textarea id="description" name="description" class="field__textarea" placeholder="Parçanın işçiliği, kondisyonu ve ayırt edici özellikleri...">{{ old('description', $product->description ?? '') }}</textarea>
                </div>
            </div>
        </div>

        <div class="admin-card" style="margin-top:0;">
            <div style="display:flex; align-items:center; justify-content:space-between; gap:10px; padding-bottom:12px; border-bottom:1px solid var(--border-stone); margin-bottom:14px;">
                <h2 class="admin-card__title" style="margin:0; padding:0; border:0;">Teknik Özellikler Tablosu</h2>
                <button type="button" class="adm-btn adm-btn--secondary adm-btn--sm" data-add-attr>+ Özellik Satırı Ekle</button>
            </div>

            <div class="attr-rows" data-attr-rows>
                @foreach ($existingAttrs as $attr)
                    <div class="attr-row">
                        <input type="text" name="attr_labels[]" value="{{ $attr['label'] }}" class="field__input" placeholder="Özellik adı (ör. Püskül, Çelik Türü)">
                        <input type="text" name="attr_values[]" value="{{ $attr['value'] }}" class="field__input" placeholder="Değer (ör. 925 Ayar Gümüş)">
                        <button type="button" class="adm-btn adm-btn--danger adm-btn--sm" data-remove-attr>Sil</button>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="admin-card" style="margin-top:0;">
            <h2 class="admin-card__title">Fotoğraf Yükle (Çoklu Seçim)</h2>

            <div class="upload-zone">
                <input type="file" name="images[]" accept="image/jpeg,image/png,image/webp" multiple data-photo-input>
                <p class="field__hint" style="margin-top:8px;">
                    Kare (1:1) veya doğal ışıkla çekilmiş JPG / PNG / WebP fotoğraflar (en fazla 6 MB). İlk fotoğraf otomatik kapak olur.
                </p>
            </div>

            <div class="image-grid" data-photo-preview></div>
        </div>
    </div>

    <div class="form-grid">
        <div class="admin-card" style="margin-top:0;">
            <h2 class="admin-card__title">Fiyat &amp; Stok Durumu</h2>

            <div class="form-grid">
                <div class="field">
                    <label for="price" class="field__label">Fiyat (₺ — İsteğe Bağlı)</label>
                    <input id="price" type="number" step="0.01" min="0" name="price" value="{{ old('price', $product->price ?? '') }}" class="field__input font-mono" placeholder="Ör. 4850">
                </div>

                <label class="check-item">
                    <input type="hidden" name="show_price" value="0">
                    <input type="checkbox" name="show_price" value="1" @checked((bool) old('show_price', $product->show_price ?? true))>
                    <span>Fiyatı katalogda göster</span>
                </label>

                <div class="field">
                    <label for="stock_status" class="field__label">Stok Durumu *</label>
                    <select id="stock_status" name="stock_status" required class="field__select">
                        @foreach ($stockStatuses as $status)
                            <option value="{{ $status->value }}" @selected(old('stock_status', ($product->stock_status ?? \App\StockStatus::InStock)->value) === $status->value)>
                                {{ $status->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <label for="sort_order" class="field__label">Sıralama Önceliği</label>
                    <input id="sort_order" type="number" min="0" name="sort_order" value="{{ old('sort_order', $product->sort_order ?? 0) }}" class="field__input font-mono">
                    <span class="field__hint">Küçük sayı daha üstte görünür.</span>
                </div>
            </div>
        </div>

        <div class="admin-card" style="margin-top:0;">
            <h2 class="admin-card__title">Etiketler &amp; Rozetler</h2>

            <div class="check-list">
                <label class="check-item">
                    <input type="hidden" name="is_featured" value="0">
                    <input type="checkbox" name="is_featured" value="1" @checked((bool) old('is_featured', $product->is_featured ?? false))>
                    <span>Öne çıkan ürün olarak işaretle</span>
                </label>

                <label class="check-item">
                    <input type="hidden" name="is_new" value="0">
                    <input type="checkbox" name="is_new" value="1" @checked((bool) old('is_new', $product->is_new ?? false))>
                    <span>Yeni gelen ürün etiketi göster</span>
                </label>

                <label class="check-item">
                    <input type="hidden" name="is_legal_collector_item" value="0">
                    <input type="checkbox" name="is_legal_collector_item" value="1" @checked((bool) old('is_legal_collector_item', $product->is_legal_collector_item ?? false))>
                    <span>Koleksiyon bıçağı yasal bilgilendirme notunu göster</span>
                </label>
            </div>
        </div>
    </div>
</div>

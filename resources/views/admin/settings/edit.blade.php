@extends('layouts.admin')

@section('title', 'Katalog & WhatsApp Ayarları')

@section('content')
    <div class="admin-header">
        <div>
            <div class="admin-header__eyebrow">Genel Yapılandırma</div>
            <h1 class="admin-header__title">Katalog &amp; WhatsApp Ayarları</h1>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.settings.update') }}" class="admin-card">
        @csrf
        @method('PUT')

        <div class="form-grid">
            <div class="form-row-2">
                <div class="field">
                    <label for="brand_name" class="field__label">Marka / Atölye Adı *</label>
                    <input id="brand_name" type="text" name="brand_name" value="{{ old('brand_name', $settings['brand_name'] ?? 'Miras Atölye') }}" required class="field__input">
                </div>

                <div class="field">
                    <label for="brand_tagline" class="field__label">Alt Başlık (Tagline)</label>
                    <input id="brand_tagline" type="text" name="brand_tagline" value="{{ old('brand_tagline', $settings['brand_tagline'] ?? 'Tespih & Koleksiyon Kataloğu') }}" class="field__input">
                </div>
            </div>

            <div class="field">
                <label for="announcement_text" class="field__label">Üst Şerit Bilgi Metni</label>
                <input id="announcement_text" type="text" name="announcement_text" value="{{ old('announcement_text', $settings['announcement_text'] ?? '') }}" class="field__input">
            </div>

            <div class="form-row-2">
                <div class="field">
                    <label for="whatsapp_phone" class="field__label">WhatsApp Numarası (Ülke Koduyla, Sadece Rakam) *</label>
                    <input id="whatsapp_phone" type="text" name="whatsapp_phone" value="{{ old('whatsapp_phone', $settings['whatsapp_phone'] ?? '905320000000') }}" required class="field__input font-mono" placeholder="905320000000">
                </div>

                <div class="field">
                    <label for="whatsapp_display" class="field__label">Görünen Telefon Biçimi</label>
                    <input id="whatsapp_display" type="text" name="whatsapp_display" value="{{ old('whatsapp_display', $settings['whatsapp_display'] ?? '+90 532 000 00 00') }}" class="field__input font-mono" placeholder="+90 532 000 00 00">
                </div>
            </div>

            <div class="field">
                <label for="whatsapp_template" class="field__label">Otomatik WhatsApp Mesaj Şablonu *</label>
                <input id="whatsapp_template" type="text" name="whatsapp_template" value="{{ old('whatsapp_template', $settings['whatsapp_template'] ?? 'Merhaba, "{name}" (Ürün Kodu: {code}) hakkında bilgi almak istiyorum.') }}" required class="field__input">
                <span class="field__hint"><code class="font-mono">{name}</code> yerine ürün adı, <code class="font-mono">{code}</code> yerine ürün kodu otomatik eklenir.</span>
            </div>

            <div class="field">
                <label for="footer_about" class="field__label">Alt Bilgi (Footer) Kısa Açıklama</label>
                <textarea id="footer_about" name="footer_about" class="field__textarea" style="min-height:80px;">{{ old('footer_about', $settings['footer_about'] ?? '') }}</textarea>
            </div>

            <div class="field">
                <label for="legal_notice" class="field__label">Yasal Sergileme Notu</label>
                <input id="legal_notice" type="text" name="legal_notice" value="{{ old('legal_notice', $settings['legal_notice'] ?? '') }}" class="field__input">
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="adm-btn adm-btn--primary">Ayarları Kaydet</button>
        </div>
    </form>
@endsection

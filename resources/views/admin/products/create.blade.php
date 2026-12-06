@extends('layouts.admin')

@section('title', 'Yeni Ürün Ekle')

@section('content')
    <div class="admin-header">
        <div>
            <div class="admin-header__eyebrow">Ürün Yönetimi</div>
            <h1 class="admin-header__title">Yeni Ürün Ekle</h1>
        </div>

        <a href="{{ route('admin.products.index') }}" class="adm-btn adm-btn--secondary">← Ürün Listesine Dön</a>
    </div>

    <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" style="margin-top:22px;">
        @csrf

        @include('admin.products.partials.form')

        <div class="form-actions">
            <button type="submit" class="adm-btn adm-btn--primary">Ürünü Kaydet</button>
            <a href="{{ route('admin.products.index') }}" class="adm-btn adm-btn--secondary">İptal</a>
        </div>
    </form>
@endsection

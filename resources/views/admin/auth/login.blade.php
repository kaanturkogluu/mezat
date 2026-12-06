@php
    $brandName = $settings['brand_name'] ?? 'Miras Atölye';
@endphp
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yönetici Girişi — {{ $brandName }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/tokens.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
</head>
<body class="admin-body">
    <div class="auth-shell">
        <div class="auth-card">
            <div class="auth-card__brand">{{ $brandName }}</div>
            <p class="auth-card__sub">Ürün kataloğu yönetim paneline giriş yapın.</p>

            @if ($errors->any())
                <div class="admin-alert admin-alert--error" style="margin-top:16px;">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.store') }}" class="auth-card__form">
                @csrf

                <div class="field">
                    <label for="email" class="field__label">E-posta Adresi</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="field__input" placeholder="admin@mirasatolye.com">
                </div>

                <div class="field">
                    <label for="password" class="field__label">Parola</label>
                    <input id="password" type="password" name="password" required class="field__input">
                </div>

                <label class="check-item">
                    <input type="checkbox" name="remember" value="1">
                    <span>Oturumu açık tut</span>
                </label>

                <button type="submit" class="adm-btn adm-btn--primary" style="width:100%; height:40px;">
                    Giriş Yap
                </button>
            </form>

            <div style="margin-top:18px; text-align:center; font-size:12px; color:var(--ink-muted);">
                <a href="{{ route('catalog.index') }}" style="text-decoration:underline; text-underline-offset:3px;">← Kataloğa Dön</a>
            </div>
        </div>
    </div>
</body>
</html>

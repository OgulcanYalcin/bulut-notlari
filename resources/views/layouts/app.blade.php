<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('baslik', 'Bulut Notları') – Oğulcan Yalçın</title>
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
<header>
    <div class="wrap">
        <a class="logo" href="/">Bulut<span>Notları</span></a>
        <nav>
            <a href="/" class="{{ request()->is('/') ? 'aktif' : '' }}">Ana Sayfa</a>
            <a href="/hakkinda" class="{{ request()->is('hakkinda') ? 'aktif' : '' }}">Hakkında</a>
            <a href="/api/ipuclari">API</a>
        </nav>
    </div>
</header>

<main class="wrap">
    @yield('icerik')
</main>

<footer>
    Oğulcan Yalçın · Tech Istanbul Bulut Teknolojileri Eğitimi · Ödev 03<br>
    Bu sayfa şu anda <span class="platform">{{ $platform }}</span> üzerinde çalışıyor.
</footer>
<script src="/js/app.js"></script>
</body>
</html>

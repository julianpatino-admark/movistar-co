<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, follow">
    <meta name="description" content="Conoce las ofertas de Tigo. Déjanos tu nombre y celular para recibir información.">
    <meta name="theme-color" content="#001eb4">
    <title>@yield('title', 'Conecta con lo que quieres | Tigo')</title>
    <link rel="icon" href="{{ Vite::asset('resources/img/tigo/logo-blue.svg') }}" type="image/svg+xml">
    @vite(['resources/sass/tigo.scss', 'resources/js/tigo.js'])
</head>
<body class="tigo-page">
    <a class="skip-link" href="#contenido">Saltar al contenido</a>
    <header class="tigo-header">
        <div class="tigo-container header-inner">
            <a class="tigo-wordmark" href="{{ route('tigo.index', ['tsource' => config('tigo.tsource')]) }}" aria-label="Tigo, inicio"><img src="{{ Vite::asset('resources/img/tigo/logo-blue.svg') }}" alt="Tigo" width="74" height="56" fetchpriority="high"></a>
            <span class="header-caption">Más cerca de lo que te conecta</span>
            <a class="header-contact" href="{{ route('tigo.index', ['tsource' => config('tigo.tsource')]) }}#formulario">Te llamamos</a>
        </div>
    </header>
    <main id="contenido">@yield('content')</main>
    <footer class="tigo-footer">
        <div class="tigo-container footer-inner">
            <a class="tigo-wordmark" href="{{ route('tigo.index', ['tsource' => config('tigo.tsource')]) }}" aria-label="Tigo, inicio"><img src="{{ Vite::asset('resources/img/tigo/logo-blue.svg') }}" alt="Tigo" width="74" height="56" loading="lazy"></a>
            <span>Un primer paso para conectar contigo.</span>
            @if(config('tigo.privacy_url'))
                <a href="{{ config('tigo.privacy_url') }}" target="_blank" rel="noopener noreferrer">Tratamiento de datos personales</a>
            @endif
        </div>
    </footer>
</body>
</html>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'AlertaCívica') }} | Acceso ciudadano</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/alertacivica-ui.css') }}">
</head>
<body class="font-sans antialiased ac-auth-body">
    <main class="ac-auth-shell">
        <aside class="ac-auth-aside">
            <a href="{{ route('home') }}" class="ac-auth-brand">
                <span class="ac-brand-mark">AC</span>
                <span>Alerta<span>Cívica</span></span>
            </a>
            <div class="ac-auth-message">
                <span class="ac-eyebrow">PARTICIPACIÓN QUE TRANSFORMA</span>
                <h1>Una mejor ciudad comienza con <em>tu voz.</em></h1>
                <p>Reporta, comparte y ayuda a construir espacios públicos más seguros y agradables para todos.</p>
                <div class="ac-auth-points">
                    <div><span>✓</span> Reportes con ubicación precisa</div>
                    <div><span>✓</span> Evidencias en foto y video</div>
                    <div><span>✓</span> Seguimiento de tus solicitudes</div>
                </div>
            </div>
            <div class="ac-auth-aside-foot">AlertaCívica · Tu comunidad cuenta</div>
        </aside>
        <section class="ac-auth-content">
            <div class="ac-auth-mobile-brand">
                <a href="{{ route('home') }}" class="ac-auth-brand"><span class="ac-brand-mark">AC</span><span>Alerta<span>Cívica</span></span></a>
            </div>
            <div class="ac-auth-card">
                {{ $slot }}
            </div>
            <p class="ac-auth-footer">© {{ date('Y') }} AlertaCívica. Construyendo comunidad.</p>
        </section>
    </main>
</body>
</html>

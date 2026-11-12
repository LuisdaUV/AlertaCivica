<x-app-layout>
    <x-slot name="header">
        <div class="ac-page-heading">
            <div>
                <span class="ac-page-kicker">TU ESPACIO CIUDADANO</span>
                <h1>Hola, {{ Auth::user()->name }} <span>👋</span></h1>
                <p>Desde aquí puedes crear reportes y consultar tus solicitudes.</p>
            </div>
            <a href="{{ route('solicitudes.create') }}" class="ac-primary-action"><span>＋</span> Crear Reporte</a>
        </div>
    </x-slot>

    <div class="ac-dashboard-bg">
        <div class="mx-auto max-w-7xl px-4 py-9 sm:px-6 lg:px-8">
            <section class="ac-dashboard-welcome">
                <div class="ac-welcome-copy">
                    <span class="ac-welcome-tag">ALERTACÍVICA · PARTICIPACIÓN CIUDADANA</span>
                    <h2>Tu ciudad mejora cuando <em>participas.</em></h2>
                    <p>¿Notaste algo que necesita atención? Cuéntanos qué sucede, indícanos dónde y adjunta evidencia para ayudar a identificarlo.</p>
                    <a href="{{ route('solicitudes.create') }}" class="ac-welcome-button">Reportar una situación <span>→</span></a>
                </div>
                <div class="ac-welcome-art" aria-hidden="true">
                    <div class="ac-art-circle ac-art-circle-one"></div><div class="ac-art-circle ac-art-circle-two"></div>
                    <div class="ac-art-pin">📍</div>
                    <div class="ac-art-label"><strong>Tu voz cuenta</strong><small>Construyamos comunidad</small></div>
                </div>
            </section>

            <div class="ac-section-title"><div><span class="ac-page-kicker">ACCESOS RÁPIDOS</span><h2>¿Qué deseas hacer hoy?</h2></div></div>
            <div class="grid gap-5 md:grid-cols-2">
                <a href="{{ route('solicitudes.create') }}" class="ac-action-card">
                    <span class="ac-action-icon ac-icon-teal">＋</span>
                    <span class="ac-action-text"><strong>Crear una reporte</strong><small>Registra un problema de tu comunidad con ubicación y evidencias.</small><b>Crear reporte <span>→</span></b></span>
                </a>
                <a href="{{ route('solicitudes.index') }}" class="ac-action-card">
                    <span class="ac-action-icon ac-icon-blue">▤</span>
                    <span class="ac-action-text"><strong>Mis reportes</strong><small>Consulta los reportes que has enviado y revisa su información.</small><b>Ver mis reportes <span>→</span></b></span>
                </a>
            </div>

            <section class="ac-dashboard-help">
                <div class="ac-help-icon">💡</div>
                <div><strong>Un buen reporte ayuda a todos</strong><p>Describe claramente lo que ocurre, agrega una dirección precisa y, si puedes, adjunta una fotografía o video del lugar.</p></div>
            </section>
        </div>
    </div>
</x-app-layout>

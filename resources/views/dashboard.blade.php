<x-app-layout>
    <div class="ac-dashboard-bg">
        <div class="mx-auto max-w-7xl space-y-6 px-4 py-8 sm:px-6 sm:py-10 lg:px-8">
            <section aria-labelledby="dashboard-title" class="ac-dashboard-welcome">
                <div class="ac-welcome-copy">
                    <h1 id="dashboard-title">Hola, {{ auth()->user()->name }}</h1>
                    <p>Reporta problemas de tu comunidad con su ubicación y consulta el estado de lo que ya enviaste.</p>
                    <div class="ac-dashboard-actions">
                        <a href="{{ route('solicitudes.create') }}" class="ac-welcome-button">
                            Crear un reporte <span aria-hidden="true">→</span>
                        </a>
                        <a href="{{ route('solicitudes.index') }}" class="ac-dashboard-secondary">Mis solicitudes</a>
                        <a href="{{ route('reportes.mapa') }}" class="ac-dashboard-secondary">Mapa de reportes</a>
                    </div>
                </div>
                <div class="ac-welcome-art" aria-hidden="true">
                    <div class="ac-art-circle ac-art-circle-one"></div>
                    <div class="ac-art-circle ac-art-circle-two"></div>
                    <div class="ac-art-pin"></div>
                </div>
            </section>

            <section aria-labelledby="recent-reports" class="ac-recent-reports">
                <h2 id="recent-reports" class="text-xl font-bold tracking-tight text-slate-900">Actividad reciente</h2>
                @if ($recentReports->isEmpty())
                    <p class="mt-2 text-sm leading-6 text-slate-600">Aquí verás tus reportes más recientes después de enviarlos.</p>
                @else
                    <ul role="list" class="mt-3 divide-y divide-slate-200">
                        @foreach ($recentReports as $report)
                            <li>
                                <a href="{{ route('solicitudes.show', $report) }}" class="ac-recent-link">
                                    <div class="min-w-0">
                                        <span class="block break-words font-semibold">{{ $report->title ?: 'Reporte #'.$report->id }}</span>
                                        @if ($report->created_at)
                                            <time datetime="{{ $report->created_at->toAtomString() }}" class="text-sm text-slate-600">{{ $report->created_at->format('d/m/Y') }}</time>
                                        @endif
                                    </div>
                                    <x-report-status :status="$report->status" />
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        </div>
    </div>
</x-app-layout>

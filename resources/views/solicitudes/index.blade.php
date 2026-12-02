<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-medium text-teal-700">ALERTACÍVICA / PARTICIPACIÓN CIUDADANA</p>
                <h2 class="text-2xl font-bold text-gray-900">Mis reportes</h2>
                <p class="mt-1 text-sm text-gray-500">Consulta los reportes que has realizado a tu comunidad.</p>
            </div>
            <a href="{{ route('solicitudes.create') }}" class="inline-flex items-center justify-center rounded-xl bg-teal-700 px-5 py-3 text-sm font-bold text-white shadow-sm hover:bg-teal-800">＋ Nueva reporte</a>
        </div>
    </x-slot>

    <div class="min-h-[60vh] bg-slate-50 py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-medium text-emerald-800">{{ session('success') }}</div>
            @endif
            @if ($alerts->count())
                <div class="mb-4 flex items-center justify-between"><p class="text-sm text-gray-500">{{ $alerts->total() }} Reporte(s) registrada(s)</p></div>
                <div class="grid gap-5 md:grid-cols-2">
                    @foreach ($alerts as $alert)
                        <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                            <div class="p-5">
                                <div class="flex items-start justify-between gap-3">
                                    <span class="rounded-full bg-teal-50 px-3 py-1 text-xs font-semibold text-teal-800">{{ $alert->category?->name ?? 'Sin categoría' }}</span>
                                    <x-report-status :status="$alert->status" />
                                </div>
                                <h3 class="mt-4 text-lg font-bold text-gray-900">{{ $alert->title }}</h3>
                                <p class="mt-2 line-clamp-3 text-sm leading-6 text-gray-600">{{ $alert->description }}</p>
                                <div class="mt-4 flex items-start gap-2 text-sm text-gray-500"><span>📍</span><span>{{ $alert->address ?: 'Ubicación registrada en el mapa' }}</span></div>
                                <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-4 text-xs text-gray-400">
                                    <span>{{ $alert->created_at->format('d/m/Y · h:i A') }}</span>
                                    <span>{{ $alert->evidences->count() }} evidencia(s)</span>
                                </div>
                            </div>
                            @if ($alert->evidences->isNotEmpty())
                                <div class="flex gap-2 overflow-x-auto border-t border-slate-100 bg-slate-50 p-3">
                                    @foreach ($alert->evidences as $evidence)
                                        @if (str_starts_with($evidence->file_type ?? '', 'image/'))
                                            <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($evidence->file_path) }}" target="_blank" rel="noopener" class="shrink-0"><img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($evidence->file_path) }}" alt="Evidencia del reporte" class="h-16 w-20 rounded-lg object-cover"></a>
                                        @else
                                            <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($evidence->file_path) }}" target="_blank" rel="noopener" class="flex h-16 w-20 shrink-0 items-center justify-center rounded-lg bg-slate-200 text-xs font-semibold text-slate-700">▶ Video</a>
                                        @endif
                                    @endforeach
                                </div>
                            @endif
                            <div class="border-t border-slate-200 px-5 py-3">
                                <a href="{{ route('solicitudes.show', ['alert' => $alert, 'page' => $alerts->currentPage() > 1 ? $alerts->currentPage() : null]) }}"
                                    aria-label="Ver detalle de {{ $alert->title }}"
                                    class="inline-flex min-h-11 items-center gap-2 rounded-lg px-2 text-sm font-semibold text-teal-800 hover:bg-teal-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal-700">
                                    Ver detalle <span aria-hidden="true">→</span>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
                <div class="mt-6">{{ $alerts->links() }}</div>
            @else
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
                    <div class="mx-auto grid h-16 w-16 place-items-center rounded-2xl bg-teal-50 text-3xl">📍</div>
                    <h3 class="mt-5 text-lg font-bold text-gray-900">Aún no tienes reportes</h3>
                    <p class="mx-auto mt-2 max-w-md text-sm text-gray-500">Cuando identifiques una situación que necesite atención en tu comunidad, crea tu primer reporte y comparte su ubicación.</p>
                    <a href="{{ route('solicitudes.create') }}" class="mt-6 inline-flex items-center rounded-xl bg-teal-700 px-5 py-3 text-sm font-bold text-white hover:bg-teal-800">Crear mi primera solicitud</a>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>

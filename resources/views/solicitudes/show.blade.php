<x-app-layout>
    <x-slot name="header">
        <div class="space-y-2">
            <a href="{{ route('solicitudes.index', ['page' => $page > 1 ? $page : null]) }}"
                class="inline-flex min-h-11 items-center gap-2 rounded-lg px-2 text-sm font-semibold text-teal-800 hover:bg-teal-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal-700">
                <span aria-hidden="true">←</span> Volver a Mis solicitudes
            </a>
            <h1 class="break-words text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">{{ $report->title ?: 'Detalle del reporte' }}</h1>
            <div class="flex flex-wrap items-center gap-2 text-sm text-slate-600">
                <span>Reporte #{{ $report->id }}</span>
                <span class="sr-only">Estado del reporte</span>
                <x-report-status :status="$report->status" />
            </div>
        </div>
    </x-slot>

    <div class="mx-auto grid max-w-7xl gap-5 px-4 py-6 sm:px-6 lg:grid-cols-3 lg:px-8">
        <section aria-labelledby="report-description" class="min-w-0 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6 lg:col-span-2">
            <h2 id="report-description" class="text-lg font-bold text-slate-900">Descripción del incidente</h2>
            <p class="mt-3 whitespace-pre-wrap break-words text-sm leading-7 text-slate-700">{{ $report->description ?: 'Este reporte no tiene descripción registrada.' }}</p>
        </section>

        <section aria-labelledby="report-data" class="min-w-0 rounded-2xl border border-teal-200 bg-teal-50 p-5 sm:p-6">
            <h2 id="report-data" class="text-lg font-bold text-slate-900">Datos del reporte</h2>
            <dl class="mt-4 grid gap-4 text-sm">
                <div>
                    <dt class="font-semibold text-slate-700">Categoría</dt>
                    <dd class="mt-1 break-words text-slate-900">{{ $report->category?->name ?? 'Sin categoría' }}</dd>
                </div>
                <div>
                    <dt class="font-semibold text-slate-700">Fecha de envío</dt>
                    <dd class="mt-1 text-slate-900">
                        @if ($report->created_at)
                            <time datetime="{{ $report->created_at->toAtomString() }}">{{ $report->created_at->format('d/m/Y · h:i a') }}</time>
                        @else
                            Sin fecha registrada
                        @endif
                    </dd>
                </div>
                @if ($report->is_anonymous)
                    <div>
                        <dt class="font-semibold text-slate-700">Identidad</dt>
                        <dd class="mt-1 text-slate-900">Reporte anónimo</dd>
                    </div>
                @endif
            </dl>
        </section>

        <section aria-labelledby="report-location" class="min-w-0 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6 lg:col-span-3">
            <h2 id="report-location" class="text-lg font-bold text-slate-900">Ubicación</h2>
            <p class="mt-2 break-words text-sm leading-6 text-slate-700">{{ $report->address ?: 'Sin dirección registrada' }}</p>
            @if (is_numeric($report->latitude) && is_numeric($report->longitude))
                <a href="https://www.openstreetmap.org/?mlat={{ $report->latitude }}&amp;mlon={{ $report->longitude }}#map=17/{{ $report->latitude }}/{{ $report->longitude }}"
                    target="_blank" rel="noopener noreferrer"
                    class="mt-2 inline-flex min-h-11 items-center rounded-lg px-2 text-sm font-semibold text-teal-800 hover:bg-teal-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal-700">
                    Ver en el mapa <span class="sr-only">(abre en otra pestaña)</span>
                </a>
            @endif
        </section>

        <section aria-labelledby="report-evidences" class="min-w-0 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6 lg:col-span-3">
            <h2 id="report-evidences" class="text-lg font-bold text-slate-900">Evidencias</h2>
            @if ($report->evidences->isEmpty())
                <p class="mt-2 text-sm text-slate-700">Este reporte no tiene archivos adjuntos.</p>
            @else
                <ul class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($report->evidences as $evidence)
                        @php
                            $evidenceUrl = \Illuminate\Support\Facades\Storage::disk('public')->url($evidence->file_path);
                            $isImage = str_starts_with($evidence->file_type ?? '', 'image/');
                            $isVideo = str_starts_with($evidence->file_type ?? '', 'video/');
                            $evidenceLabel = ($isImage ? 'Foto' : ($isVideo ? 'Video' : 'Archivo')).' '.$loop->iteration;
                        @endphp
                        <li class="min-w-0 overflow-hidden rounded-xl border border-slate-200 bg-slate-50">
                            @if ($isImage)
                                <img src="{{ $evidenceUrl }}" alt="{{ $evidenceLabel }} del reporte" loading="lazy" class="aspect-video w-full bg-slate-100 object-contain">
                            @elseif ($isVideo)
                                <video src="{{ $evidenceUrl }}" aria-label="{{ $evidenceLabel }} del reporte" controls preload="none" class="aspect-video w-full bg-slate-900"></video>
                            @endif
                            <a href="{{ $evidenceUrl }}" target="_blank" rel="noopener"
                                class="mx-2 my-1 inline-flex min-h-11 items-center rounded-lg px-2 text-sm font-semibold text-teal-800 hover:bg-teal-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal-700">
                                Abrir {{ mb_strtolower($evidenceLabel) }} <span class="sr-only">(abre en otra pestaña)</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>
</x-app-layout>

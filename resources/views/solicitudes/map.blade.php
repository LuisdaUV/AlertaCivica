<x-app-layout>
    <x-slot name="header">
        <div>
            <a href="{{ route('dashboard') }}" class="inline-flex min-h-11 items-center gap-2 rounded-lg text-sm font-semibold text-teal-800">
                <span aria-hidden="true">←</span> Volver al panel
            </a>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Mapa de reportes</h1>
            <p class="mt-2 text-sm text-slate-700">Consulta dónde se han reportado incidentes y filtra el mapa por categoría.</p>
        </div>
    </x-slot>

    <div class="mx-auto max-w-7xl space-y-5 px-4 py-6 sm:px-6 lg:px-8">
        <dl class="grid grid-cols-2 gap-3">
            <div class="ac-map-stat">
                <dt>Total de reportes</dt>
                <dd>{{ number_format($total, 0, ',', '.') }}</dd>
            </div>
            <div class="ac-map-stat">
                <dt>Con ubicación en el mapa</dt>
                <dd>{{ number_format($mapped, 0, ',', '.') }}</dd>
            </div>
        </dl>

        <div class="grid gap-4 lg:grid-cols-3">
            <section aria-labelledby="community-map-heading" class="min-w-0 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5 lg:col-span-2">
                <h2 id="community-map-heading" class="text-lg font-bold text-slate-900">Incidentes reportados</h2>
                <p id="community-map-help" class="mt-1 text-sm text-slate-600">Los marcadores muestran ubicaciones aproximadas. Selecciona uno para identificar el tipo de incidente.</p>
                <p id="community-map-status" role="status" class="my-3 rounded-lg bg-slate-100 px-3 py-2 text-sm text-slate-800">
                    @if ($mapped === 0)
                        Aún no hay reportes con ubicación.
                    @else
                        {{ number_format($mapped, 0, ',', '.') }} de {{ number_format($total, 0, ',', '.') }} reportes tienen ubicación.
                    @endif
                </p>
                <div id="community-map" role="region" aria-labelledby="community-map-heading" aria-describedby="community-map-help" class="ac-community-map"></div>
                <noscript><p class="my-3 text-sm text-slate-700">Activa JavaScript para usar el mapa interactivo.</p></noscript>
            </section>

            <aside aria-labelledby="map-categories-heading" class="min-w-0 self-start rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                <h2 id="map-categories-heading" class="text-lg font-bold text-slate-900">Categorías</h2>
                <div id="community-filter-options" hidden class="mt-3">
                    <label for="community-category" class="mb-2 block text-sm font-semibold text-slate-800">Filtrar por categoría</label>
                    <select id="community-category" class="min-h-11 w-full rounded-xl border-slate-400 px-3 text-sm focus:border-teal-700 focus:ring-teal-700">
                        <option value="">Todas las categorías</option>
                        @foreach ($categories as $id => $category)
                            <option value="{{ $id }}">{{ $category['label'] }}</option>
                        @endforeach
                    </select>
                </div>
                <ul role="list" class="mt-4 divide-y divide-slate-200">
                    @foreach ($categories as $category)
                        <li class="flex items-center justify-between gap-2 py-2.5 text-sm text-slate-800">
                            <span class="flex min-w-0 items-center gap-2">
                                <span aria-hidden="true" class="ac-map-swatch" style="--map-category-color: {{ $category['color'] }}"></span>
                                <span class="break-words">{{ $category['label'] }}</span>
                            </span>
                            <span class="font-semibold tabular-nums">{{ number_format($category['total'], 0, ',', '.') }}<span class="sr-only"> reportes</span></span>
                        </li>
                    @endforeach
                </ul>
            </aside>
        </div>
    </div>

    <x-report-map-assets />
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const element = document.getElementById('community-map');
            const status = document.getElementById('community-map-status');
            const select = document.getElementById('community-category');
            const maps = window.AlertaCivicaMaps;
            const map = maps?.create(element, {scrollWheelZoom: false});

            if (!map) {
                status.textContent = 'El mapa no cargó. Puedes consultar los totales por categoría.';
                element.hidden = true;
                return;
            }

            const categories = @js($categories);
            const points = @js($points);
            const total = {{ $total }};
            const markers = L.layerGroup().addTo(map);
            const formatter = new Intl.NumberFormat('es-CO');

            function updateMap() {
                markers.clearLayers();
                const selected = select.value;
                const category = selected ? categories[selected] : null;
                const positions = [];
                let visible = 0;

                for (const point of points) {
                    if (category && String(point.category) !== selected) continue;

                    const type = categories[point.category];
                    const position = [point.lat, point.lng];
                    const label = point.count === 1
                        ? type.label
                        : type.label + ' · ' + formatter.format(point.count) + ' reportes';

                    const popup = document.createElement('p');
                    popup.textContent = label;

                    const marker = L.marker(position, {
                        icon: maps.pin(type.color, point.count),
                        title: label,
                        alt: label,
                    }).bindPopup(popup).addTo(markers);

                    marker.getElement()?.setAttribute('aria-label', label);
                    positions.push(position);
                    visible += point.count;
                }

                const bounds = L.latLngBounds(positions);
                if (bounds.isValid()) {
                    map.fitBounds(bounds, {padding: [35, 35], maxZoom: 15, animate: false});
                }

                status.textContent = visible === 0
                    ? (category ? 'Esta categoría no tiene reportes con ubicación.' : 'Aún no hay reportes con ubicación.')
                    : 'Reportes en el mapa: ' + formatter.format(visible) + ' de ' + formatter.format(category?.total ?? total) + '.';
            }

            document.getElementById('community-filter-options').hidden = false;
            select.addEventListener('change', updateMap);
            updateMap();
        });
    </script>
</x-app-layout>

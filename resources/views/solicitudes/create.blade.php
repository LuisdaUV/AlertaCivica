<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-medium text-teal-700">ALERTACÍVICA / PARTICIPACIÓN CIUDADANA</p>
                <h2 class="text-2xl font-bold text-gray-900">Nuevo reporte</h2>
                <p class="mt-1 text-sm text-gray-500">Cuéntanos qué sucede y dónde está ocurriendo.</p>
            </div>
            <a href="{{ route('solicitudes.index') }}" class="text-sm font-semibold text-teal-700 hover:text-teal-900">← Volver a mis solicitudes</a>
        </div>
    </x-slot>

    <div class="bg-slate-50 py-8">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    <p class="font-semibold">Revisa la información del formulario:</p>
                    <ul class="mt-2 list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif
            @if (session('error'))
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">{{ session('error') }}</div>
            @endif

            <form method="POST" action="{{ route('solicitudes.store') }}" enctype="multipart/form-data" id="request-form" class="space-y-6">
                @csrf
                <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-100 px-6 py-5">
                        <div class="flex items-center gap-3">
                            <span class="grid h-10 w-10 place-items-center rounded-xl bg-teal-50 text-xl">📝</span>
                            <div><h3 class="font-bold text-gray-900">Información del reporte</h3><p class="text-sm text-gray-500">Describe la situación para que pueda ser atendida.</p></div>
                        </div>
                    </div>
                    <div class="grid gap-5 p-6 md:grid-cols-2">
                        <div class="md:col-span-2">
                            <label for="title" class="mb-2 block text-sm font-semibold text-gray-700">Título del reporte <span class="text-red-500">*</span></label>
                            <input id="title" name="title" value="{{ old('title') }}" required maxlength="150" placeholder="Ej. Luminaria dañada en el parque principal" class="w-full rounded-xl border-slate-300 px-4 py-3 shadow-sm focus:border-teal-500 focus:ring-teal-500">
                        </div>
                        <div class="md:col-span-2">
                            <label for="category_id" class="mb-2 block text-sm font-semibold text-gray-700">Categoría <span class="text-red-500">*</span></label>
                            <select id="category_id" name="category_id" required class="w-full rounded-xl border-slate-300 px-4 py-3 shadow-sm focus:border-teal-500 focus:ring-teal-500">
                                <option value="">Selecciona el tipo de situación</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="md:col-span-2">
                            <label for="description" class="mb-2 block text-sm font-semibold text-gray-700">Descripción <span class="text-red-500">*</span></label>
                            <textarea id="description" name="description" rows="4" required maxlength="5000" placeholder="Describe qué sucede, desde cuándo y cualquier detalle que ayude a identificar el problema..." class="w-full rounded-xl border-slate-300 px-4 py-3 shadow-sm focus:border-teal-500 focus:ring-teal-500">{{ old('description') }}</textarea>
                            <p class="mt-1 text-right text-xs text-gray-400"><span id="description-count">0</span>/5000</p>
                        </div>
                    </div>
                </section>

                <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-100 px-6 py-5">
                        <div class="flex items-center gap-3">
                            <span class="grid h-10 w-10 place-items-center rounded-xl bg-emerald-50 text-xl">📍</span>
                            <div><h3 class="font-bold text-gray-900">Ubicación del incidente</h3><p class="text-sm text-gray-500">Busca una dirección o selecciona el punto exacto en el mapa.</p></div>
                        </div>
                    </div>
                    <div class="space-y-4 p-6">
                        <div>
                            <label for="address" class="mb-2 block text-sm font-semibold text-gray-700">Dirección o lugar <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <input id="address" name="address" value="{{ old('address') }}" autocomplete="off" required maxlength="500" placeholder="Escribe una dirección, barrio o punto de referencia..." class="w-full rounded-xl border-slate-300 px-4 py-3 pr-12 shadow-sm focus:border-teal-500 focus:ring-teal-500">
                                <span class="pointer-events-none absolute right-4 top-3.5 text-gray-400">⌕</span>
                                <div id="address-suggestions" class="absolute z-[1000] mt-1 hidden max-h-64 w-full overflow-y-auto rounded-xl border border-slate-200 bg-white shadow-xl"></div>
                            </div>
                            <p class="mt-2 text-xs text-gray-500">Las sugerencias de dirección requieren conexión a internet. También puedes marcar directamente el mapa.</p>
                        </div>
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div><p class="text-sm font-semibold text-gray-800">Marca la ubicación</p><p class="text-xs text-gray-500">Toca el mapa para ajustar el punto del reporte.</p></div>
                            <button type="button" id="locate-button" class="inline-flex items-center gap-2 rounded-xl border border-teal-200 bg-teal-50 px-4 py-2.5 text-sm font-semibold text-teal-800 hover:bg-teal-100">◎ Usar mi ubicación</button>
                        </div>
                        <div id="request-map" class="z-0 h-80 w-full overflow-hidden rounded-xl border border-slate-200 bg-slate-100 sm:h-96"></div>
                        <div id="location-status" role="status" aria-live="polite" class="text-sm text-gray-500">Selecciona una ubicación en el mapa o utiliza el GPS.</div>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div><label for="latitude" class="mb-1 block text-xs font-semibold uppercase tracking-wide text-gray-500">Latitud *</label><input id="latitude" name="latitude" value="{{ old('latitude') }}" readonly required class="w-full rounded-lg border-slate-200 bg-slate-50 px-3 py-2 text-sm text-gray-700"></div>
                            <div><label for="longitude" class="mb-1 block text-xs font-semibold uppercase tracking-wide text-gray-500">Longitud *</label><input id="longitude" name="longitude" value="{{ old('longitude') }}" readonly required class="w-full rounded-lg border-slate-200 bg-slate-50 px-3 py-2 text-sm text-gray-700"></div>
                        </div>
                    </div>
                </section>

                <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-100 px-6 py-5">
                        <div class="flex items-center gap-3">
                            <span class="grid h-10 w-10 place-items-center rounded-xl bg-amber-50 text-xl">📎</span>
                            <div><h3 class="font-bold text-gray-900">Evidencias (opcional)</h3><p class="text-sm text-gray-500">Agrega fotos o videos para ayudar a comprender el reporte.</p></div>
                        </div>
                    </div>
                    <div class="p-6">
                        <label for="evidences" class="flex cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed border-slate-300 bg-slate-50 px-6 py-8 text-center transition hover:border-teal-400 hover:bg-teal-50/40">
                            <span class="mb-3 grid h-12 w-12 place-items-center rounded-full bg-white text-2xl shadow-sm">☁</span>
                            <span class="font-semibold text-gray-800">Selecciona imágenes o videos</span>
                            <span class="mt-1 text-sm text-gray-500">JPG, PNG, WEBP, MP4, MOV o WEBM</span>
                            <span class="mt-2 text-xs text-gray-400">Máximo 8 archivos · 20 MB por archivo</span>
                            <input id="evidences" name="evidences[]" type="file" accept="image/jpeg,image/png,image/webp,video/mp4,video/quicktime,video/webm" multiple class="sr-only">
                        </label>
                        <div id="file-preview" class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-4"></div>
                        <p id="file-error" class="mt-2 hidden text-sm text-red-600"></p>
                    </div>
                </section>

                <div class="flex flex-col-reverse justify-end gap-3 sm:flex-row">
                    <a href="{{ route('solicitudes.index') }}" class="rounded-xl border border-slate-300 bg-white px-6 py-3 text-center text-sm font-semibold text-gray-700 hover:bg-gray-50">Cancelar</a>
                    <button id="submit-button" type="submit" class="rounded-xl bg-teal-700 px-7 py-3 text-sm font-bold text-white shadow-lg shadow-teal-700/20 transition hover:bg-teal-800 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-offset-2">Enviar solicitud <span aria-hidden="true">→</span></button>
                </div>
            </form>
        </div>
    </div>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const addressInput = document.getElementById('address');
        const suggestions = document.getElementById('address-suggestions');
        const latInput = document.getElementById('latitude');
        const lngInput = document.getElementById('longitude');
        const status = document.getElementById('location-status');
        const locateButton = document.getElementById('locate-button');
        let marker = null, searchTimer = null, selectedAddress = false;

        const map = L.map('request-map').setView([3.4216, -76.5205], 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19, attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        }).addTo(map);

        function setPoint(lat, lng, label = null) {
            latInput.value = Number(lat).toFixed(8);
            lngInput.value = Number(lng).toFixed(8);
            if (marker) marker.setLatLng([lat, lng]);
            else marker = L.marker([lat, lng], {draggable: true}).addTo(map);
            marker.off('dragend').on('dragend', e => {
                const point = e.target.getLatLng();
                setPoint(point.lat, point.lng);
                reverseGeocode(point.lat, point.lng);
            });
            status.textContent = label || `Ubicación seleccionada: ${Number(lat).toFixed(5)}, ${Number(lng).toFixed(5)}`;
        }

        async function reverseGeocode(lat, lng) {
            try {
                status.textContent = 'Buscando dirección...';
                const response = await fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lng}`);
                if (!response.ok) throw new Error('Geocodificación no disponible');
                const data = await response.json();
                if (data.display_name) {
                    addressInput.value = data.display_name;
                    selectedAddress = true;
                    status.textContent = 'Dirección encontrada para el punto seleccionado.';
                }
            } catch (error) {
                status.textContent = 'Punto guardado. Escribe la dirección manualmente si es necesario.';
            }
        }

        map.on('click', e => {
            setPoint(e.latlng.lat, e.latlng.lng);
            reverseGeocode(e.latlng.lat, e.latlng.lng);
        });

        addressInput.addEventListener('input', () => {
            selectedAddress = false;
            clearTimeout(searchTimer);
            const query = addressInput.value.trim();
            if (query.length < 4) { suggestions.classList.add('hidden'); return; }
            searchTimer = setTimeout(async () => {
                suggestions.innerHTML = '<div class="px-4 py-3 text-sm text-gray-500">Buscando direcciones...</div>';
                suggestions.classList.remove('hidden');
                try {
                    const url = `https://nominatim.openstreetmap.org/search?format=jsonv2&addressdetails=1&limit=6&countrycodes=co&q=${encodeURIComponent(query)}`;
                    const response = await fetch(url);
                    if (!response.ok) throw new Error();
                    const results = await response.json();
                    suggestions.innerHTML = '';
                    if (!results.length) {
                        suggestions.innerHTML = '<div class="px-4 py-3 text-sm text-gray-500">No encontramos coincidencias. Puedes marcar el mapa.</div>';
                        return;
                    }
                    results.forEach(result => {
                        const option = document.createElement('button');
                        option.type = 'button';
                        option.className = 'block w-full border-b border-slate-100 px-4 py-3 text-left text-sm text-gray-700 hover:bg-teal-50';
                        option.textContent = result.display_name;
                        option.addEventListener('click', () => {
                            addressInput.value = result.display_name;
                            selectedAddress = true;
                            const lat = Number(result.lat), lng = Number(result.lon);
                            setPoint(lat, lng, 'Dirección seleccionada correctamente.');
                            map.setView([lat, lng], 17);
                            suggestions.classList.add('hidden');
                        });
                        suggestions.appendChild(option);
                    });
                } catch (error) {
                    suggestions.innerHTML = '<div class="px-4 py-3 text-sm text-gray-500">No fue posible consultar direcciones. Puedes marcar el mapa.</div>';
                }
            }, 650);
        });

        document.addEventListener('click', e => {
            if (!suggestions.contains(e.target) && e.target !== addressInput) suggestions.classList.add('hidden');
        });

        locateButton.addEventListener('click', () => {
            if (!navigator.geolocation) {
                status.textContent = 'Tu navegador no permite obtener la ubicación.';
                return;
            }
            locateButton.disabled = true;
            locateButton.textContent = 'Obteniendo ubicación...';
            navigator.geolocation.getCurrentPosition(position => {
                const {latitude, longitude} = position.coords;
                setPoint(latitude, longitude, 'Ubicación GPS obtenida correctamente.');
                map.setView([latitude, longitude], 17);
                reverseGeocode(latitude, longitude);
                locateButton.disabled = false;
                locateButton.textContent = '◎ Usar mi ubicación';
            }, error => {
                status.textContent = error.code === 1 ? 'Permite el acceso a tu ubicación en el navegador.' : 'No pudimos obtener tu ubicación. Selecciona el punto en el mapa.';
                locateButton.disabled = false;
                locateButton.textContent = '◎ Usar mi ubicación';
            }, {enableHighAccuracy: true, timeout: 12000, maximumAge: 0});
        });

        const initialLat = Number(latInput.value);
        const initialLng = Number(lngInput.value);
        if (latInput.value && lngInput.value && !Number.isNaN(initialLat) && !Number.isNaN(initialLng)) {
            setPoint(initialLat, initialLng, 'Ubicación cargada desde el formulario.');
            map.setView([initialLat, initialLng], 16);
        }

        const description = document.getElementById('description');
        const descriptionCount = document.getElementById('description-count');
        const updateCount = () => descriptionCount.textContent = description.value.length;
        description.addEventListener('input', updateCount); updateCount();

        const fileInput = document.getElementById('evidences');
        const preview = document.getElementById('file-preview');
        const fileError = document.getElementById('file-error');
        fileInput.addEventListener('change', () => {
            preview.innerHTML = ''; fileError.classList.add('hidden');
            const files = Array.from(fileInput.files);
            const allowed = ['image/jpeg','image/png','image/webp','video/mp4','video/quicktime','video/webm'];
            if (files.length > 8 || files.some(file => file.size > 20*1024*1024 || !allowed.includes(file.type))) {
                fileError.textContent = 'Selecciona máximo 8 archivos permitidos de hasta 20 MB cada uno.';
                fileError.classList.remove('hidden'); fileInput.value = ''; return;
            }
            files.forEach(file => {
                const url = URL.createObjectURL(file);
                const card = document.createElement('div');
                card.className = 'overflow-hidden rounded-xl border border-slate-200 bg-white';
                const media = file.type.startsWith('image/') ? document.createElement('img') : document.createElement('video');
                media.src = url; media.className = 'h-28 w-full object-cover'; media.setAttribute('aria-label', file.name);
                if (media.tagName === 'VIDEO') media.muted = true;
                const name = document.createElement('p'); name.className = 'truncate px-2 py-2 text-xs text-gray-600'; name.textContent = file.name;
                card.append(media, name); preview.appendChild(card);
            });
        });

        document.getElementById('request-form').addEventListener('submit', e => {
            if (!latInput.value || !lngInput.value) {
                e.preventDefault();
                status.textContent = 'Debes seleccionar la ubicación en el mapa o usar el GPS antes de enviar.';
                document.getElementById('request-map').scrollIntoView({behavior:'smooth', block:'center'});
                return;
            }
            const button = document.getElementById('submit-button');
            button.disabled = true; button.textContent = 'Enviando solicitud...';
        });
        setTimeout(() => map.invalidateSize(), 250);
    });
    </script>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Nuevo reporte</h2>
                <p class="mt-1 text-sm text-slate-600">Describe el incidente, ubícalo y revisa el reporte antes de enviarlo.</p>
            </div>
            <a href="{{ route('solicitudes.index') }}" class="text-sm font-semibold text-teal-700 hover:text-teal-900">← Volver a mis solicitudes</a>
        </div>
    </x-slot>

    <div class="bg-slate-50 py-8">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            @if ($errors->any())
                <div role="alert" class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                    <p class="font-semibold">Revisa la información del formulario:</p>
                    <ul class="mt-2 list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif
            @if (session('error'))
                <div role="alert" class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">{{ session('error') }}</div>
            @endif

            <form method="POST" action="{{ route('solicitudes.store') }}" enctype="multipart/form-data" id="request-form"
                data-initial-step="{{ $errors->hasAny(['title', 'category_id', 'description']) ? 0 : ($errors->hasAny(['address', 'latitude', 'longitude']) ? 1 : (($errors->any() || session('error')) ? 2 : 0)) }}"
                class="space-y-6">
                @csrf
                <div id="report-progress" hidden>
                    <ol role="list" aria-label="Progreso del reporte" class="grid grid-cols-3 gap-1.5 sm:gap-3">
                        @foreach (['Detalles', 'Ubicación', 'Revisión'] as $stepLabel)
                            <li data-report-progress class="flex min-w-0 flex-col items-center gap-1.5 rounded-xl border border-slate-300 bg-white px-2 py-2.5 text-center text-xs font-semibold text-slate-700 aria-[current=step]:border-teal-700 aria-[current=step]:bg-teal-50 aria-[current=step]:text-teal-900 data-[complete=true]:border-teal-200 sm:flex-row sm:justify-center sm:gap-2 sm:text-sm">
                                <span class="grid h-6 w-6 shrink-0 place-items-center rounded-full bg-slate-100 tabular-nums" data-step-number>{{ $loop->iteration }}</span>
                                <span>{{ $stepLabel }}<span class="sr-only" data-step-complete hidden>, completado</span></span>
                            </li>
                        @endforeach
                    </ol>
                </div>

                <section data-report-step aria-labelledby="details-heading" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-200 bg-teal-50 px-5 py-5 sm:px-6">
                        <h3 id="details-heading" tabindex="-1" class="text-lg font-bold text-slate-900">Información del reporte</h3>
                        <p class="mt-1 text-sm text-slate-700">Cuéntanos qué pasó. Todos los campos de este paso son obligatorios.</p>
                    </div>
                    <div class="grid gap-5 p-6 md:grid-cols-2">
                        <div class="md:col-span-2">
                            <label for="title" class="mb-2 block text-sm font-semibold text-gray-700">Título del reporte</label>
                            <input id="title" name="title" value="{{ old('title') }}" required maxlength="150" placeholder="Ej. Luminaria dañada en el parque principal" class="w-full rounded-xl border-slate-300 px-4 py-3 shadow-sm focus:border-teal-500 focus:ring-teal-500">
                        </div>
                        <div class="md:col-span-2">
                            <label for="category_id" class="mb-2 block text-sm font-semibold text-gray-700">Categoría</label>
                            <select id="category_id" name="category_id" required aria-describedby="category-map-preview" class="w-full rounded-xl border-slate-300 px-4 py-3 shadow-sm focus:border-teal-500 focus:ring-teal-500">
                                <option value="">Selecciona el tipo de situación</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" data-map-color="{{ $category->mapColor() }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                                @endforeach
                            </select>
                            <p id="category-map-preview" class="mt-2 flex items-center gap-2 text-sm text-slate-600">
                                <span id="category-map-swatch" class="ac-map-swatch" aria-hidden="true"></span>
                                <span id="category-map-text">La categoría determina el color en el mapa comunitario.</span>
                            </p>
                        </div>
                        <div class="md:col-span-2">
                            <label for="description" class="mb-2 block text-sm font-semibold text-gray-700">Descripción</label>
                            <textarea id="description" name="description" rows="4" required maxlength="5000" placeholder="Describe qué sucede, desde cuándo y cualquier detalle que ayude a identificar el problema..." class="w-full rounded-xl border-slate-300 px-4 py-3 shadow-sm focus:border-teal-500 focus:ring-teal-500">{{ old('description') }}</textarea>
                            <p class="mt-1 text-right text-xs text-gray-400"><span id="description-count">0</span>/5000</p>
                        </div>
                    </div>
                </section>

                <section data-report-step aria-labelledby="location-heading" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-200 bg-teal-50 px-5 py-5 sm:px-6">
                        <h3 id="location-heading" tabindex="-1" class="text-lg font-bold text-slate-900">Ubicación del incidente</h3>
                        <p class="mt-1 text-sm text-slate-700">Indica la dirección y confirma el punto donde ocurrió el incidente.</p>
                    </div>
                    <div class="space-y-5 p-5 sm:p-6">
                        <div>
                            <label for="address" class="mb-2 block text-sm font-semibold text-slate-900">Dirección o lugar <span class="font-normal text-slate-600">(obligatorio)</span></label>
                            <div class="flex flex-col gap-2 sm:flex-row">
                                <input id="address" name="address" value="{{ old('address') }}" autocomplete="off" required maxlength="500" aria-describedby="address-help" placeholder="Ej. Calle 10 # 5-20, Jamundí" class="min-w-0 flex-1 rounded-xl border-slate-400 px-4 py-3 text-slate-900 focus:border-teal-700 focus:ring-teal-700">
                                <button type="button" id="search-address" class="min-h-11 rounded-xl bg-teal-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-teal-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal-700">Buscar dirección</button>
                            </div>
                            <p id="address-help" class="mt-2 text-sm text-slate-600">Incluye el barrio o municipio. Si la búsqueda falla, escribe la dirección y marca el punto en el mapa.</p>
                            <ul id="address-suggestions" aria-label="Direcciones encontradas" class="mt-2 hidden divide-y divide-slate-200 rounded-xl border border-slate-300"></ul>
                        </div>
                        <div class="space-y-3">
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <div>
                                    <p id="map-label" class="text-sm font-semibold text-slate-900">Punto en el mapa</p>
                                    <p id="map-help" class="mt-1 text-sm text-slate-600">Haz clic en el lugar o arrastra el marcador. Con el teclado, enfoca el mapa y muévelo con las flechas.</p>
                                </div>
                                <button type="button" id="locate-button" class="min-h-11 rounded-xl border border-teal-700 px-4 py-2.5 text-sm font-semibold text-teal-800 hover:bg-teal-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal-700 disabled:opacity-60">Usar mi ubicación</button>
                            </div>
                            <div class="relative">
                                <div id="request-map" role="region" aria-labelledby="map-label" aria-describedby="map-help" class="z-0 h-64 w-full overflow-hidden rounded-xl border border-slate-300 bg-slate-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal-700 sm:h-80"></div>
                                <span id="map-center-marker" aria-hidden="true" class="pointer-events-none absolute inset-0 hidden place-items-center text-2xl font-bold text-teal-900"><span class="grid h-7 w-7 place-items-center rounded-full bg-white leading-none shadow">+</span></span>
                            </div>
                            <button type="button" id="confirm-map-center" class="hidden min-h-11 rounded-xl border border-slate-400 px-4 py-2.5 text-sm font-semibold text-slate-800 hover:bg-slate-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal-700">Marcar el centro del mapa</button>
                        </div>
                        <div id="location-status" role="status" tabindex="-1" class="rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-800 focus:outline focus:outline-2 focus:outline-offset-2 focus:outline-teal-700">Ubicación pendiente. Busca una dirección, marca el mapa o usa tu ubicación actual.</div>
                        <input type="hidden" id="latitude" name="latitude" value="{{ old('latitude') }}">
                        <input type="hidden" id="longitude" name="longitude" value="{{ old('longitude') }}">
                    </div>
                </section>

                <section data-report-step aria-labelledby="review-heading" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-200 bg-teal-50 px-5 py-5 sm:px-6">
                        <h3 id="review-heading" tabindex="-1" class="text-lg font-bold text-slate-900">Revisa y envía tu reporte</h3>
                        <p class="mt-1 text-sm text-slate-700">Verifica la información y agrega evidencias si las tienes.</p>
                    </div>
                    <div class="space-y-6 p-5 sm:p-6">
                        <div id="report-summary" hidden>
                            <dl class="grid gap-4 rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm sm:grid-cols-2">
                                <div class="min-w-0">
                                    <dt class="font-semibold text-slate-700">Título</dt>
                                    <dd id="review-title" class="mt-1 break-words text-slate-900"></dd>
                                </div>
                                <div class="min-w-0">
                                    <dt class="font-semibold text-slate-700">Categoría</dt>
                                    <dd id="review-category" class="mt-1 break-words text-slate-900"></dd>
                                </div>
                                <div class="min-w-0 sm:col-span-2">
                                    <dt class="font-semibold text-slate-700">Dirección</dt>
                                    <dd id="review-address" class="mt-1 break-words text-slate-900"></dd>
                                </div>
                                <div class="min-w-0 sm:col-span-2">
                                    <dt class="font-semibold text-slate-700">Descripción</dt>
                                    <dd id="review-description" class="mt-1 whitespace-pre-wrap break-words text-slate-900"></dd>
                                </div>
                            </dl>
                        </div>
                        <fieldset>
                            <legend class="mb-3 font-semibold text-slate-900">Identidad del reporte</legend>
                            <div class="flex items-start gap-3 rounded-xl border border-slate-300 bg-white p-4">
                                <input type="checkbox" id="is_anonymous" name="is_anonymous" value="1"
                                    @checked(old('is_anonymous') == '1')
                                    aria-describedby="anonymous-help"
                                    class="mt-0.5 h-5 w-5 shrink-0 rounded border-slate-500 text-teal-700 focus:ring-teal-700">
                                <div class="min-w-0">
                                    <label for="is_anonymous" class="cursor-pointer font-semibold text-slate-900">Enviar como anónimo</label>
                                    <p id="anonymous-help" class="mt-1 text-sm text-slate-600">El reporte se registra como anónimo. Tu cuenta sigue vinculada para que puedas consultarlo en Mis solicitudes.</p>
                                </div>
                            </div>
                        </fieldset>
                        <div>
                            <h4 class="mb-3 font-semibold text-slate-900">Evidencias <span class="text-sm font-normal text-slate-600">(opcional)</span></h4>
                            <label for="evidences" class="flex cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed border-slate-400 bg-slate-50 px-6 py-8 text-center hover:border-teal-700 hover:bg-teal-50 focus-within:outline focus-within:outline-2 focus-within:outline-offset-2 focus-within:outline-teal-700">
                                <span id="file-label" class="font-semibold text-gray-800">Selecciona imágenes o videos</span>
                                <span id="file-types" class="mt-1 text-sm text-slate-600">JPG, PNG, WEBP, MP4, MOV o WEBM</span>
                                <span id="file-limits" class="mt-2 text-sm text-slate-600">Máximo 8 archivos · 20 MB por archivo</span>
                                <input id="evidences" name="evidences[]" type="file" accept="image/jpeg,image/png,image/webp,video/mp4,video/quicktime,video/webm" multiple aria-labelledby="file-label" aria-describedby="file-types file-limits file-error" class="sr-only">
                            </label>
                            <ul id="file-preview" class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-4"></ul>
                            <p id="file-error" role="status" class="mt-2 text-sm text-red-800"></p>
                            <button type="button" id="remove-evidences" hidden class="mt-2 min-h-11 rounded-xl border border-slate-400 px-4 text-sm font-semibold text-slate-700 hover:bg-slate-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal-700">Quitar archivos adjuntos</button>
                        </div>
                    </div>
                </section>

                <div class="flex flex-col gap-3 border-t border-slate-200 pt-4 sm:flex-row sm:justify-end">
                    <button type="button" id="previous-step" hidden class="min-h-11 rounded-xl border border-slate-400 bg-white px-5 py-2.5 text-sm font-semibold text-slate-800 hover:bg-slate-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal-700 sm:mr-auto">Volver</button>
                    <button type="button" id="next-step" hidden class="min-h-11 rounded-xl bg-teal-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-teal-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal-700">Continuar</button>
                    <button type="submit" id="submit-button" class="min-h-11 rounded-xl bg-teal-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-teal-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal-700 disabled:opacity-60">Enviar reporte</button>
                </div>
            </form>
        </div>
    </div>

    <x-report-map-assets />
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const addressInput = document.getElementById('address');
        const searchButton = document.getElementById('search-address');
        const suggestions = document.getElementById('address-suggestions');
        const latInput = document.getElementById('latitude');
        const lngInput = document.getElementById('longitude');
        const status = document.getElementById('location-status');
        const locateButton = document.getElementById('locate-button');
        const centerButton = document.getElementById('confirm-map-center');
        const mapElement = document.getElementById('request-map');
        const category = document.getElementById('category_id');
        const categorySwatch = document.getElementById('category-map-swatch');
        const categoryText = document.getElementById('category-map-text');
        let marker;
        let request;
        let interaction = 0;
        let automaticAddress = '';
        const maps = window.AlertaCivicaMaps;
        const map = maps?.create(mapElement);

        function categoryColor() {
            return category.selectedOptions[0]?.dataset.mapColor || '#475569';
        }

        function updateCategoryMarker() {
            const color = categoryColor();
            categorySwatch.style.setProperty('--map-category-color', color);
            categoryText.textContent = category.value
                ? 'Color en el mapa: ' + category.selectedOptions[0].textContent.trim()
                : 'La categoría determina el color en el mapa comunitario.';
            if (marker) marker.setIcon(maps.pin(color));
        }

        category.addEventListener('change', updateCategoryMarker);
        updateCategoryMarker();

        if (map) {
            centerButton.classList.remove('hidden');
            const centerMarker = document.getElementById('map-center-marker');
            centerMarker.classList.remove('hidden');
            centerMarker.classList.add('grid');
            centerButton.addEventListener('click', () => markPoint(map.getCenter()));
            map.on('click', event => markPoint(event.latlng));
        } else {
            mapElement.classList.add('hidden');
            document.getElementById('map-help').textContent = 'El mapa no cargó. Busca una dirección o usa tu ubicación actual.';
        }

        function showStatus(message, confirmed = false) {
            status.textContent = message;
            status.classList.toggle('border-teal-300', confirmed);
            status.classList.toggle('bg-teal-50', confirmed);
            status.classList.toggle('border-slate-300', !confirmed);
            status.classList.toggle('bg-slate-50', !confirmed);
        }

        function cancelPending() {
            interaction += 1;
            request?.abort();
            suggestions.classList.add('hidden');
            suggestions.replaceChildren();
        }

        function setPoint(lat, lng) {
            latInput.value = lat.toFixed(8);
            lngInput.value = lng.toFixed(8);
            if (!map) return;

            if (marker) {
                marker.setLatLng([lat, lng]);
            } else {
                marker = L.marker([lat, lng], {
                    draggable: true,
                    icon: maps.pin(categoryColor()),
                    title: 'Ubicación del reporte',
                    alt: 'Ubicación del reporte'
                }).addTo(map);
                marker.on('dragend', event => markPoint(event.target.getLatLng()));
            }
        }

        async function markPoint({lat, lng}) {
            cancelPending();
            setPoint(lat, lng);

            if (addressInput.value.trim() && addressInput.value !== automaticAddress) {
                showStatus('Punto confirmado. Verifica que la dirección escrita corresponda al marcador.', true);
                return;
            }

            addressInput.value = '';
            automaticAddress = '';
            const currentRequest = new AbortController();
            request = currentRequest;
            showStatus('Punto confirmado. Buscando la dirección del lugar…', true);

            try {
                const response = await fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lng}`, {signal: currentRequest.signal});
                if (!response.ok) throw new Error();
                const data = await response.json();
                if (currentRequest.signal.aborted) return;
                if (!data.display_name) throw new Error();

                automaticAddress = data.display_name.slice(0, 500);
                addressInput.value = automaticAddress;
                showStatus('Ubicación confirmada. Revisa la dirección antes de enviar.', true);
            } catch {
                if (!currentRequest.signal.aborted) {
                    showStatus('Punto confirmado. Escribe la dirección o una referencia del lugar.', true);
                }
            }
        }

        async function searchAddress() {
            cancelPending();
            const query = addressInput.value.trim();
            const fallback = map ? 'Puedes marcar el punto en el mapa.' : 'Puedes usar tu ubicación actual.';
            if (query.length < 4) {
                showStatus('Escribe al menos 4 caracteres para buscar una dirección.');
                addressInput.focus();
                return;
            }

            const currentRequest = new AbortController();
            request = currentRequest;
            showStatus('Buscando direcciones…');
            try {
                const url = `https://nominatim.openstreetmap.org/search?format=jsonv2&limit=6&countrycodes=co&q=${encodeURIComponent(query)}`;
                const response = await fetch(url, {signal: currentRequest.signal});
                if (!response.ok) throw new Error();
                const results = await response.json();
                if (currentRequest.signal.aborted) return;

                results.forEach(result => {
                    const lat = Number(result.lat);
                    const lng = Number(result.lon);
                    if (!Number.isFinite(lat) || !Number.isFinite(lng) || !result.display_name) return;

                    const item = document.createElement('li');
                    const option = document.createElement('button');
                    option.type = 'button';
                    option.className = 'min-h-11 w-full break-words px-4 py-3 text-left text-sm text-slate-800 hover:bg-teal-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-teal-700';
                    option.textContent = result.display_name;
                    option.addEventListener('click', () => {
                        cancelPending();
                        automaticAddress = result.display_name.slice(0, 500);
                        addressInput.value = automaticAddress;
                        setPoint(lat, lng);
                        map?.setView([lat, lng], 17);
                        showStatus('Ubicación confirmada. ' + (map ? 'Puedes ajustar el marcador en el mapa.' : 'Revisa la dirección antes de enviar.'), true);
                        addressInput.focus();
                    });
                    item.appendChild(option);
                    suggestions.appendChild(item);
                });

                if (!suggestions.childElementCount) {
                    showStatus(`No encontramos coincidencias. Añade el barrio o municipio. ${fallback}`);
                    return;
                }

                suggestions.classList.remove('hidden');
                showStatus('Elige una dirección de la lista para confirmar el punto.');
            } catch {
                if (!currentRequest.signal.aborted) {
                    showStatus(`La búsqueda no está disponible en este momento. ${fallback}`);
                }
            }
        }

        addressInput.addEventListener('input', () => {
            cancelPending();
            automaticAddress = '';
            const hasPoint = Boolean(latInput.value && lngInput.value);
            showStatus(hasPoint
                ? 'Dirección editada. Busca el nuevo lugar o verifica que coincida con el punto marcado.'
                : 'Busca la dirección o marca el punto donde ocurrió el incidente.', hasPoint);
        });
        addressInput.addEventListener('keydown', event => {
            if (event.key === 'Enter' && !event.isComposing) {
                event.preventDefault();
                searchAddress();
            }
        });
        searchButton.addEventListener('click', searchAddress);

        locateButton.addEventListener('click', () => {
            if (!navigator.geolocation) {
                showStatus('Tu navegador no permite obtener la ubicación. Prueba con una dirección.');
                return;
            }

            cancelPending();
            const currentInteraction = interaction;
            locateButton.disabled = true;
            locateButton.textContent = 'Obteniendo ubicación…';
            showStatus('Obteniendo tu ubicación…');

            function finishLocation() {
                locateButton.disabled = false;
                locateButton.textContent = 'Usar mi ubicación';
                return currentInteraction === interaction;
            }

            navigator.geolocation.getCurrentPosition(position => {
                if (!finishLocation()) return;
                const {latitude, longitude} = position.coords;
                map?.setView([latitude, longitude], 17);
                markPoint({lat: latitude, lng: longitude});
            }, error => {
                if (!finishLocation()) return;
                showStatus(error.code === 1
                    ? 'El navegador no tiene permiso para acceder a tu ubicación. Prueba con una dirección.'
                    : 'No pudimos obtener tu ubicación. Prueba con una dirección.');
            }, {enableHighAccuracy: true, timeout: 12000, maximumAge: 0});
        });

        const initialLat = Number(latInput.value);
        const initialLng = Number(lngInput.value);
        if (latInput.value && lngInput.value && Number.isFinite(initialLat) && Number.isFinite(initialLng)
            && Math.abs(initialLat) <= 90 && Math.abs(initialLng) <= 180) {
            setPoint(initialLat, initialLng);
            map?.setView([initialLat, initialLng], 16);
            showStatus('Punto recuperado. Revisa la dirección antes de volver a enviar.', true);
        }

        const description = document.getElementById('description');
        const descriptionCount = document.getElementById('description-count');
        const updateCount = () => descriptionCount.textContent = description.value.length;
        description.addEventListener('input', updateCount); updateCount();

        const fileInput = document.getElementById('evidences');
        const preview = document.getElementById('file-preview');
        const fileError = document.getElementById('file-error');
        const removeFiles = document.getElementById('remove-evidences');
        const previewUrls = [];
        const allowedTypes = ['image/jpeg', 'image/png', 'image/webp', 'video/mp4', 'video/quicktime', 'video/webm'];
        const allowedExtension = /\.(jpe?g|png|webp|mp4|mov|webm)$/i;

        function updateEvidence() {
            previewUrls.forEach(url => URL.revokeObjectURL(url));
            previewUrls.length = 0;
            preview.replaceChildren();

            const files = Array.from(fileInput.files);
            removeFiles.hidden = files.length === 0;
            const invalid = files.length > 8 || files.some(file =>
                file.size > 20 * 1024 * 1024
                || !(file.type ? allowedTypes.includes(file.type) : allowedExtension.test(file.name))
            );
            fileError.textContent = invalid ? 'Selecciona hasta 8 archivos permitidos de máximo 20 MB cada uno o quita los adjuntos.' : '';
            fileInput.setCustomValidity(fileError.textContent);
            if (invalid) return;

            for (const file of files) {
                const url = URL.createObjectURL(file);
                previewUrls.push(url);
                const card = document.createElement('li');
                card.className = 'overflow-hidden rounded-xl border border-slate-300 bg-white';
                const isImage = file.type.startsWith('image/') || (!file.type && /\.(jpe?g|png|webp)$/i.test(file.name));
                const media = document.createElement(isImage ? 'img' : 'video');
                media.src = url;
                media.className = 'h-28 w-full object-cover';
                if (isImage) media.alt = '';
                else {
                    media.setAttribute('aria-label', file.name);
                    media.muted = true;
                }

                const name = document.createElement('p');
                name.className = 'break-words px-2 py-2 text-xs text-slate-700';
                name.textContent = file.name;
                card.append(media, name);
                preview.appendChild(card);
            }
        }

        fileInput.addEventListener('change', updateEvidence);
        removeFiles.addEventListener('click', () => {
            fileInput.value = '';
            updateEvidence();
            fileInput.focus();
        });
        updateEvidence();

        const form = document.getElementById('request-form');
        const panels = [...form.querySelectorAll('[data-report-step]')];
        const progress = [...form.querySelectorAll('[data-report-progress]')];
        const previous = document.getElementById('previous-step');
        const next = document.getElementById('next-step');
        const submit = document.getElementById('submit-button');
        const title = document.getElementById('title');
        const fieldsByStep = [[title, category, description], [addressInput], [fileInput]];
        let step = 0;

        function showStep(index, moveFocus = true) {
            step = index;
            panels.forEach((panel, position) => {
                panel.hidden = position !== step;
                const item = progress[position];
                if (position === step) item.setAttribute('aria-current', 'step');
                else item.removeAttribute('aria-current');
                item.dataset.complete = String(position < step);
                item.querySelector('[data-step-complete]').hidden = position >= step;
                item.querySelector('[data-step-number]').textContent = position < step ? '✓' : position + 1;
            });

            previous.hidden = step === 0;
            next.hidden = step === panels.length - 1;
            submit.hidden = !next.hidden;
            next.textContent = step === 0 ? 'Continuar a ubicación' : 'Continuar a revisión';

            if (step === 1 && map) requestAnimationFrame(() => map.invalidateSize());
            if (step === 2) {
                document.getElementById('review-title').textContent = title.value;
                document.getElementById('review-category').textContent = category.selectedOptions[0]?.textContent ?? '';
                document.getElementById('review-address').textContent = addressInput.value;
                document.getElementById('review-description').textContent = description.value;
            }
            if (moveFocus) panels[step].querySelector('h3').focus();
        }

        function validateStep(index) {
            for (const field of fieldsByStep[index]) {
                if (field.required && !field.value.trim()) {
                    field.value = '';
                }
                if (!field.validity.valid) {
                    if (step !== index) showStep(index);
                    field.reportValidity();
                    return false;
                }
            }

            if (index === 1 && (!latInput.value || !lngInput.value)) {
                if (step !== index) showStep(index);
                showStatus('Falta confirmar el punto. Elige una dirección de la lista, marca el mapa o usa tu ubicación.');
                status.focus();
                return false;
            }
            return true;
        }

        function continueReport() {
            if (validateStep(step)) showStep(step + 1);
        }

        previous.addEventListener('click', () => showStep(step - 1));
        next.addEventListener('click', continueReport);
        form.addEventListener('submit', event => {
            if (step < panels.length - 1) {
                event.preventDefault();
                continueReport();
                return;
            }

            if (!panels.every((panel, index) => validateStep(index))) {
                event.preventDefault();
                return;
            }

            submit.disabled = true;
            submit.textContent = 'Enviando reporte…';
        });
        window.addEventListener('pageshow', () => {
            submit.disabled = false;
            submit.textContent = 'Enviar reporte';
        });

        form.noValidate = true;
        document.getElementById('report-progress').hidden = false;
        document.getElementById('report-summary').hidden = false;
        showStep(Number(form.dataset.initialStep), false);
    });
    </script>
</x-app-layout>

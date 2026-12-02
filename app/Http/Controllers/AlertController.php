<?php

namespace App\Http\Controllers;

use App\Models\Alert;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class AlertController extends Controller
{
    public function index(): View
    {
        $alerts = Alert::with(['category', 'evidences'])
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('solicitudes.index', compact('alerts'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('name')->get();

        return view('solicitudes.create', compact('categories'));
    }

    public function show(Request $request, string $alert): View
    {
        $report = Alert::with(['category', 'evidences'])
            ->where('user_id', $request->user()->id)
            ->findOrFail($alert);

        $page = max(1, $request->integer('page', 1));

        return view('solicitudes.show', compact('report', 'page'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:5000'],
            'category_id' => ['required', 'integer', Rule::exists('categories', 'id')],
            'address' => ['required', 'string', 'max:500'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'is_anonymous' => ['sometimes', 'boolean'],
            'evidences' => ['nullable', 'array', 'max:8'],
            'evidences.*' => ['file', 'max:20480', 'mimes:jpg,jpeg,png,webp,mp4,mov,webm'],
        ], [
            'title.required' => 'Escribe un título para la solicitud.',
            'description.required' => 'Describe la situación que deseas reportar.',
            'category_id.required' => 'Selecciona una categoría.',
            'category_id.exists' => 'La categoría seleccionada no es válida.',
            'address.required' => 'Indica la dirección del reporte.',
            'latitude.required' => 'Selecciona la ubicación en el mapa o usa tu GPS.',
            'longitude.required' => 'Selecciona la ubicación en el mapa o usa tu GPS.',
            'is_anonymous.boolean' => 'La opción de reporte anónimo no es válida.',
            'evidences.max' => 'Puedes adjuntar máximo 8 archivos.',
            'evidences.*.max' => 'Cada archivo debe pesar máximo 20 MB.',
            'evidences.*.mimes' => 'Solo se permiten imágenes JPG, PNG, WEBP y videos MP4, MOV o WEBM.',
        ]);

        $isAnonymous = (bool) ($validated['is_anonymous'] ?? false);
        $storedPaths = [];

        try {
            DB::transaction(function () use ($request, $validated, $isAnonymous, &$storedPaths) {
                $alert = Alert::create([
                    'user_id' => auth()->id(),
                    'category_id' => $validated['category_id'],
                    'title' => $validated['title'],
                    'description' => $validated['description'],
                    'address' => $validated['address'],
                    'latitude' => $validated['latitude'],
                    'longitude' => $validated['longitude'],
                    'status' => 'pending',
                    'is_anonymous' => $isAnonymous,
                ]);

                foreach ($request->file('evidences', []) as $file) {
                    $path = $file->store('evidences', 'public');
                    if (!$path) {
                        throw new \RuntimeException('No fue posible guardar uno de los archivos adjuntos.');
                    }
                    $storedPaths[] = $path;

                    $alert->evidences()->create([
                        'file_path' => $path,
                        'file_type' => $file->getMimeType(),
                    ]);
                }
            });
        } catch (Throwable $exception) {
            foreach ($storedPaths as $path) {
                Storage::disk('public')->delete($path);
            }
            report($exception);

            return back()->withInput()->with('error', 'No se pudo guardar la solicitud. Inténtalo nuevamente.');
        }

        return redirect()->route('solicitudes.index')
            ->with('success', $isAnonymous
                ? 'Tu reporte anónimo quedó registrado. Puedes consultarlo en Mis solicitudes.'
                : 'Tu solicitud fue registrada correctamente.');
    }
}

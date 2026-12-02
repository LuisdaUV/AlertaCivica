<?php

namespace App\Http\Controllers;

use App\Models\Alert;
use App\Models\Category;
use Illuminate\View\View;

class CommunityMapController extends Controller
{
    public function __invoke(): View
    {
        $categories = Category::query()
            ->orderBy('name')
            ->get(['id', 'name'])
            ->mapWithKeys(fn (Category $category) => [
                $category->id => [
                    'label' => $category->name,
                    'color' => $category->mapColor(),
                    'total' => 0,
                    'mapped' => 0,
                ],
            ])
            ->all();

        $points = [];
        $total = 0;
        $mapped = 0;
        $reports = Alert::query()->toBase()->select('category_id', 'latitude', 'longitude')->cursor();

        foreach ($reports as $report) {
            $categoryId = $report->category_id;
            if (! isset($categories[$categoryId])) {
                $categoryId = 0;
                $categories[0] ??= [
                    'label' => 'Sin categoría',
                    'color' => '#111827',
                    'total' => 0,
                    'mapped' => 0,
                ];
            }

            $total++;
            $categories[$categoryId]['total']++;

            if (! is_numeric($report->latitude) || ! is_numeric($report->longitude)
                || abs((float) $report->latitude) > 90 || abs((float) $report->longitude) > 180) {
                continue;
            }

            $mapped++;
            $categories[$categoryId]['mapped']++;

            // Representa la ubicación aproximada en la vista comunitaria.
            $lat = round((float) $report->latitude, 4);
            $lng = round((float) $report->longitude, 4);
            $key = "$categoryId:$lat:$lng";
            $points[$key] ??= ['category' => $categoryId, 'lat' => $lat, 'lng' => $lng, 'count' => 0];
            $points[$key]['count']++;
        }

        return view('solicitudes.map', [
            'categories' => $categories,
            'points' => array_values($points),
            'total' => $total,
            'mapped' => $mapped,
        ]);
    }
}

<?php

namespace Tests\Feature;

use App\Models\Alert;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommunityMapTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_community_map_requires_an_account(): void
    {
        $this->get(route('reportes.mapa'))->assertRedirect(route('login'));
    }

    public function test_the_map_counts_reports_from_all_accounts_and_shares_only_aggregated_locations(): void
    {
        $this->withoutVite();

        $viewer = User::factory()->create();
        $reporter = User::factory()->create(['name' => 'Autor que debe permanecer privado']);
        $category = Category::where('name', 'Alumbrado público')->firstOrFail();
        $otherCategory = Category::where('name', 'Infraestructura vial')->firstOrFail();

        $report = [
            'title' => 'Título privado del reporte',
            'description' => 'Descripción privada del incidente.',
            'address' => 'Dirección privada del incidente',
            'latitude' => 3.26001234,
            'longitude' => -76.53001123,
            'status' => 'pending',
        ];

        Alert::create($report + ['user_id' => $viewer->id, 'category_id' => $category->id]);
        Alert::create($report + ['user_id' => $reporter->id, 'category_id' => $category->id, 'is_anonymous' => true]);
        Alert::create(array_replace($report, [
            'user_id' => $reporter->id,
            'category_id' => $otherCategory->id,
            'latitude' => 95,
        ]));

        $this->actingAs($viewer)
            ->get(route('reportes.mapa'))
            ->assertOk()
            ->assertViewHas('total', 3)
            ->assertViewHas('mapped', 2)
            ->assertViewHas('points', [['category' => $category->id, 'lat' => 3.26, 'lng' => -76.53, 'count' => 2]])
            ->assertViewHas('categories', fn (array $categories) =>
                $categories[$category->id]['color'] === $category->mapColor()
                && $categories[$category->id]['color'] !== $categories[$otherCategory->id]['color']
                && $categories[$category->id]['total'] === 2
                && $categories[$otherCategory->id]['total'] === 1
                && $categories[$otherCategory->id]['mapped'] === 0)
            ->assertDontSee($reporter->name)
            ->assertDontSee($report['title'])
            ->assertDontSee($report['description'])
            ->assertDontSee($report['address']);

        $this->get(route('solicitudes.create'))
            ->assertOk()
            ->assertSee('data-map-color="'.$category->mapColor().'"', false);
    }
}

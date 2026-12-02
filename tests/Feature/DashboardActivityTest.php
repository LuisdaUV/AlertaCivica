<?php

namespace Tests\Feature;

use App\Models\Alert;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardActivityTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_shows_only_the_current_users_three_most_recent_reports(): void
    {
        $this->withoutVite();
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $data = [
            'category_id' => Category::firstOrFail()->id,
            'description' => 'Descripción del incidente.',
            'address' => 'Parque principal, Jamundí',
            'latitude' => 3.26,
            'longitude' => -76.53,
            'status' => 'pending',
        ];

        foreach (range(1, 4) as $number) {
            Alert::create($data + ['title' => 'Reporte propio '.$number, 'user_id' => $owner->id]);
        }
        Alert::create($data + ['title' => 'Reporte de otra cuenta', 'user_id' => $other->id]);

        $this->actingAs($owner)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSeeInOrder(['Reporte propio 4', 'Reporte propio 3', 'Reporte propio 2'])
            ->assertDontSee('Reporte propio 1')
            ->assertDontSee('Reporte de otra cuenta');
    }
}

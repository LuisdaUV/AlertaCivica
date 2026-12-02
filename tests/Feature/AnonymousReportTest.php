<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnonymousReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_guest_cannot_submit_an_anonymous_report(): void
    {
        $this->post(route('solicitudes.store'), $this->reportData() + ['is_anonymous' => '1'])
            ->assertRedirect(route('login'));

        $this->assertDatabaseCount('alerts', 0);
    }

    public function test_an_anonymous_report_remains_linked_to_its_owner(): void
    {
        $this->withoutVite();
        $owner = User::factory()->create();

        $this->actingAs($owner)
            ->post(route('solicitudes.store'), $this->reportData() + ['is_anonymous' => '1'])
            ->assertRedirect(route('solicitudes.index'))
            ->assertSessionHas('success', 'Tu reporte anónimo quedó registrado. Puedes consultarlo en Mis solicitudes.');

        $this->assertDatabaseHas('alerts', [
            'title' => 'Luminaria apagada en el parque',
            'user_id' => $owner->id,
            'is_anonymous' => true,
        ]);

        $this->get(route('solicitudes.index'))
            ->assertOk()
            ->assertSee('Luminaria apagada en el parque');

        $this->actingAs(User::factory()->create())
            ->get(route('solicitudes.index'))
            ->assertOk()
            ->assertDontSee('Luminaria apagada en el parque');
    }

    public function test_an_existing_client_can_submit_without_the_anonymous_option(): void
    {
        $owner = User::factory()->create();

        $this->actingAs($owner)
            ->post(route('solicitudes.store'), $this->reportData())
            ->assertRedirect(route('solicitudes.index'))
            ->assertSessionHas('success', 'Tu solicitud fue registrada correctamente.');

        $this->assertDatabaseHas('alerts', [
            'user_id' => $owner->id,
            'is_anonymous' => false,
        ]);
    }

    private function reportData(): array
    {
        return [
            'category_id' => Category::firstOrFail()->id,
            'title' => 'Luminaria apagada en el parque',
            'description' => 'La luminaria de la entrada lleva dos noches apagada.',
            'address' => 'Parque principal, Jamundí',
            'latitude' => '3.26',
            'longitude' => '-76.53',
        ];
    }
}

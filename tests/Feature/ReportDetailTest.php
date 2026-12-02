<?php

namespace Tests\Feature;

use App\Models\Alert;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportDetailTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_owner_can_open_the_complete_report_from_the_list(): void
    {
        $this->withoutVite();
        $owner = User::factory()->create();
        $report = $this->createReport($owner, ['is_anonymous' => true]);
        $report->evidences()->create(['file_path' => 'evidences/foto.jpg', 'file_type' => 'image/jpeg']);
        $report->evidences()->create(['file_path' => 'evidences/video.mp4', 'file_type' => 'video/mp4']);

        $this->actingAs($owner)
            ->get(route('solicitudes.index'))
            ->assertOk()
            ->assertSee(route('solicitudes.show', $report));

        $this->get(route('solicitudes.show', $report))
            ->assertOk()
            ->assertSee($report->title)
            ->assertSee($report->description)
            ->assertSee('En proceso')
            ->assertSee($report->address)
            ->assertSee('Ver en el mapa')
            ->assertSee('Reporte anónimo')
            ->assertSee('evidences/foto.jpg')
            ->assertSee('evidences/video.mp4');
    }

    public function test_a_visitor_and_another_account_cannot_open_a_report(): void
    {
        $report = $this->createReport(User::factory()->create());

        $this->get(route('solicitudes.show', $report))
            ->assertRedirect(route('login'));

        $this->actingAs(User::factory()->create())
            ->get(route('solicitudes.show', $report))
            ->assertNotFound();
    }

    public function test_an_existing_report_without_evidence_or_address_can_be_opened(): void
    {
        $this->withoutVite();
        $owner = User::factory()->create();
        $report = $this->createReport($owner, ['address' => null]);

        $this->actingAs($owner)
            ->get(route('solicitudes.show', ['alert' => $report, 'page' => 2]))
            ->assertOk()
            ->assertSee('Sin dirección registrada')
            ->assertSee('Este reporte no tiene archivos adjuntos.')
            ->assertSee(route('solicitudes.index', ['page' => 2]))
            ->assertDontSee('Reporte anónimo');
    }

    private function createReport(User $owner, array $attributes = []): Alert
    {
        return Alert::create(array_replace([
            'user_id' => $owner->id,
            'category_id' => Category::firstOrFail()->id,
            'title' => 'Luminaria del parque',
            'description' => 'Descripción completa del incidente para consultar en la pantalla de detalle.',
            'address' => 'Parque principal, Jamundí',
            'latitude' => 3.26,
            'longitude' => -76.53,
            'status' => 'in_progress',
        ], $attributes));
    }
}

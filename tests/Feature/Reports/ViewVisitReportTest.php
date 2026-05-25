<?php

namespace Tests\Feature\Reports;

use App\Models\Assessment;
use App\Models\Visit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ViewVisitReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_visit_report_lists_required_columns_for_assessed_visits(): void
    {
        $this->actingAsAdmin();

        $visit = Visit::factory()->create([
            'status' => Visit::STATUS_ASSESSED,
        ]);

        Assessment::factory()->for($visit)->create([
            'initial_diagnosis' => 'Sinusitis',
        ]);

        $response = $this->get(route('reports.visits'));

        $response->assertOk();
        $response->assertSee($visit->patient->name);
        $response->assertSee($visit->clinic->name);
        $response->assertSee($visit->doctor->name);
        $response->assertSee('Sinusitis');
        $response->assertSee('Total Kunjungan');
        $response->assertSee('Detail assessment');
        $response->assertSee(route('assessments.edit', $visit->assessment));
    }
}

<?php

namespace Tests\Feature\Reports;

use App\Models\Assessment;
use App\Models\Doctor;
use App\Models\Visit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FilterVisitReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_report_filters_rows_and_total_by_patient_date_doctor_diagnosis_and_status(): void
    {
        $this->actingAsAdmin();

        $doctor = Doctor::factory()->create([
            'name' => 'dr. Laporan',
        ]);

        $matchingVisit = Visit::factory()->for($doctor)->create([
            'status' => Visit::STATUS_ASSESSED,
            'visit_date' => '2026-05-25',
        ]);

        $matchingVisit->patient()->update([
            'name' => 'Pasien Laporan',
        ]);

        Assessment::factory()->for($matchingVisit)->create([
            'initial_diagnosis' => 'Hipertensi',
        ]);

        $otherVisit = Visit::factory()->create([
            'status' => Visit::STATUS_REGISTERED,
            'visit_date' => '2026-05-25',
        ]);

        Assessment::factory()->for(Visit::factory()->create([
            'status' => Visit::STATUS_ASSESSED,
            'visit_date' => '2026-05-26',
        ]))->create([
            'initial_diagnosis' => 'Demam',
        ]);

        $response = $this->get(route('reports.visits', [
            'patient_name' => 'Pasien Laporan',
            'visit_date' => '2026-05-25',
            'doctor_id' => $doctor->id,
            'diagnosis' => 'Hiper',
            'status' => Visit::STATUS_ASSESSED,
        ]));

        $response->assertOk();
        $response->assertSee('Pasien Laporan');
        $response->assertSee('Hipertensi');
        $response->assertDontSee($otherVisit->patient->name);
        $response->assertSee('Total Kunjungan: 1');
    }

    public function test_registered_and_cancelled_filters_include_visits_without_assessment(): void
    {
        $this->actingAsAdmin();

        $registeredVisit = Visit::factory()->create([
            'status' => Visit::STATUS_REGISTERED,
        ]);

        $cancelledVisit = Visit::factory()->create([
            'status' => Visit::STATUS_CANCELLED,
        ]);

        $registeredResponse = $this->get(route('reports.visits', [
            'status' => Visit::STATUS_REGISTERED,
        ]));

        $registeredResponse->assertOk();
        $registeredResponse->assertSee($registeredVisit->patient->name);
        $registeredResponse->assertDontSee($cancelledVisit->patient->name);

        $cancelledResponse = $this->get(route('reports.visits', [
            'status' => Visit::STATUS_CANCELLED,
        ]));

        $cancelledResponse->assertOk();
        $cancelledResponse->assertSee($cancelledVisit->patient->name);
        $cancelledResponse->assertSee('-');
    }
}

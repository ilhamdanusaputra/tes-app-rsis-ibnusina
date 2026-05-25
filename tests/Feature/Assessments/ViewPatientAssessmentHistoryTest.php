<?php

namespace Tests\Feature\Assessments;

use App\Models\Assessment;
use App\Models\Patient;
use App\Models\Visit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ViewPatientAssessmentHistoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_patient_assessment_history_lists_assessed_visits_in_descending_order(): void
    {
        $patient = Patient::factory()->create([
            'name' => 'Pasien Riwayat',
        ]);

        $olderVisit = Visit::factory()->for($patient)->create([
            'visit_date' => '2026-05-10',
            'status' => Visit::STATUS_ASSESSED,
        ]);

        $newerVisit = Visit::factory()->for($patient)->create([
            'visit_date' => '2026-05-20',
            'status' => Visit::STATUS_ASSESSED,
        ]);

        Assessment::factory()->for($olderVisit)->create([
            'initial_diagnosis' => 'Diagnosis Lama',
        ]);

        Assessment::factory()->for($newerVisit)->create([
            'initial_diagnosis' => 'Diagnosis Baru',
        ]);

        $response = $this->get(route('assessments.history', $patient));

        $response->assertOk();
        $response->assertSee('Pasien Riwayat');
        $response->assertSeeInOrder(['Diagnosis Baru', 'Diagnosis Lama']);
    }
}

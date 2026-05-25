<?php

namespace Tests\Feature\Assessments;

use App\Models\Assessment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Visit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ViewPatientAssessmentHistoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_patient_assessment_history_lists_assessed_visits_in_descending_order(): void
    {
        $this->actingAsAdmin();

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

    public function test_doctor_only_sees_assessment_history_for_owned_visits(): void
    {
        $doctor = Doctor::factory()->create();
        $this->actingAsDoctor($doctor);

        $patient = Patient::factory()->create();

        $ownedVisit = Visit::factory()->for($patient)->for($doctor)->create([
            'status' => Visit::STATUS_ASSESSED,
            'visit_date' => '2026-05-18',
        ]);
        $otherVisit = Visit::factory()->for($patient)->create([
            'status' => Visit::STATUS_ASSESSED,
            'visit_date' => '2026-05-19',
        ]);

        Assessment::factory()->for($ownedVisit)->create([
            'initial_diagnosis' => 'Diagnosis Milik Sendiri',
        ]);
        Assessment::factory()->for($otherVisit)->create([
            'initial_diagnosis' => 'Diagnosis Dokter Lain',
        ]);

        $response = $this->get(route('assessments.history', $patient));

        $response->assertOk();
        $response->assertSee('Diagnosis Milik Sendiri');
        $response->assertDontSee('Diagnosis Dokter Lain');
    }

    public function test_doctor_cannot_open_history_for_patient_without_owned_visits(): void
    {
        $this->actingAsDoctor(Doctor::factory()->create());

        $patient = Patient::factory()->create();
        $visit = Visit::factory()->for($patient)->create([
            'status' => Visit::STATUS_ASSESSED,
        ]);
        Assessment::factory()->for($visit)->create();

        $this->get(route('assessments.history', $patient))->assertForbidden();
    }
}

<?php

namespace Tests\Feature\Assessments;

use App\Models\Visit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreateAssessmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_creating_assessment_stores_clinical_data_and_updates_visit_status(): void
    {
        $visit = Visit::factory()->create([
            'status' => Visit::STATUS_REGISTERED,
        ]);
        $this->actingAsDoctor($visit->doctor);

        $response = $this->post(route('assessments.store', $visit), [
            'chief_complaint' => 'Demam sejak dua hari',
            'blood_pressure' => '120/80',
            'body_temperature' => 37.8,
            'body_weight' => 56.5,
            'initial_diagnosis' => 'ISPA',
            'therapy' => 'Paracetamol dan istirahat',
            'doctor_notes' => 'Kontrol jika belum membaik',
        ]);

        $response->assertRedirect(route('patients.index'));
        $response->assertSessionHas('status');

        $this->assertDatabaseHas('assessments', [
            'visit_id' => $visit->id,
            'chief_complaint' => 'Demam sejak dua hari',
            'initial_diagnosis' => 'ISPA',
        ]);

        $visit->refresh();

        $this->assertSame(Visit::STATUS_ASSESSED, $visit->status);
    }

    public function test_cannot_create_duplicate_assessment_for_a_visit(): void
    {
        $visit = Visit::factory()->create([
            'status' => Visit::STATUS_REGISTERED,
        ]);
        $this->actingAsDoctor($visit->doctor);

        $visit->assessment()->create([
            'chief_complaint' => 'Nyeri kepala',
            'blood_pressure' => '110/70',
            'body_temperature' => 36.9,
            'body_weight' => 60.0,
            'initial_diagnosis' => 'Migrain',
            'therapy' => 'Analgesik',
            'doctor_notes' => 'Istirahat cukup',
        ]);

        $response = $this->post(route('assessments.store', $visit), [
            'chief_complaint' => 'Keluhan baru',
            'blood_pressure' => '120/80',
            'body_temperature' => 37.0,
            'body_weight' => 60.0,
            'initial_diagnosis' => 'ISPA',
            'therapy' => 'Obat',
            'doctor_notes' => 'Catatan',
        ]);

        $response->assertSessionHasErrors('visit');
        $this->assertDatabaseCount('assessments', 1);
    }

    public function test_cannot_create_assessment_for_cancelled_visit(): void
    {
        $visit = Visit::factory()->create([
            'status' => Visit::STATUS_CANCELLED,
        ]);
        $this->actingAsDoctor($visit->doctor);

        $response = $this->post(route('assessments.store', $visit), [
            'chief_complaint' => 'Demam',
            'blood_pressure' => '120/80',
            'body_temperature' => 37.1,
            'body_weight' => 58,
            'initial_diagnosis' => 'ISPA',
            'therapy' => 'Obat',
            'doctor_notes' => 'Catatan',
        ]);

        $response->assertSessionHasErrors('visit');
        $this->assertDatabaseMissing('assessments', [
            'visit_id' => $visit->id,
        ]);
    }
}

<?php

namespace Tests\Feature\Assessments;

use App\Models\Assessment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UpdateAssessmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_editing_assessment_updates_clinical_fields(): void
    {
        $assessment = Assessment::factory()->create([
            'chief_complaint' => 'Keluhan lama',
            'initial_diagnosis' => 'Diagnosis lama',
        ]);
        $this->actingAsDoctor($assessment->visit->doctor);

        $response = $this->put(route('assessments.update', $assessment), [
            'chief_complaint' => 'Batuk dan pilek',
            'blood_pressure' => '130/85',
            'body_temperature' => 38.2,
            'body_weight' => 62.4,
            'initial_diagnosis' => 'Influenza',
            'therapy' => 'Terapi baru',
            'doctor_notes' => 'Observasi lanjutan',
        ]);

        $response->assertRedirect(route('patients.index'));
        $response->assertSessionHas('status');

        $assessment->refresh();

        $this->assertSame('Batuk dan pilek', $assessment->chief_complaint);
        $this->assertSame('Influenza', $assessment->initial_diagnosis);
    }
}

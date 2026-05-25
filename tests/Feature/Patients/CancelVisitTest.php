<?php

namespace Tests\Feature\Patients;

use App\Models\Patient;
use App\Models\Visit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CancelVisitTest extends TestCase
{
    use RefreshDatabase;

    public function test_cancelling_a_visit_marks_it_cancelled_without_deleting_patient(): void
    {
        $this->actingAsAdmin();

        $visit = Visit::factory()->create();

        $response = $this->patch(route('patients.cancel', $visit));

        $response->assertRedirect(route('patients.index'));
        $response->assertSessionHas('status');

        $visit->refresh();

        $this->assertSame(Visit::STATUS_CANCELLED, $visit->status);
        $this->assertDatabaseHas('patients', [
            'id' => $visit->patient_id,
        ]);
    }

    public function test_cancelling_an_already_cancelled_visit_keeps_status_stable(): void
    {
        $this->actingAsAdmin();

        $visit = Visit::factory()->create([
            'status' => Visit::STATUS_CANCELLED,
        ]);

        $response = $this->patch(route('patients.cancel', $visit));

        $response->assertRedirect(route('patients.index'));

        $this->assertDatabaseCount('patients', Patient::query()->count());
        $this->assertDatabaseHas('visits', [
            'id' => $visit->id,
            'status' => Visit::STATUS_CANCELLED,
        ]);
    }
}

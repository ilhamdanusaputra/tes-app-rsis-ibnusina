<?php

namespace Tests\Feature\Patients;

use App\Models\Doctor;
use App\Models\Visit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ViewScopedPatientListTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_sees_visits_from_multiple_doctors(): void
    {
        $this->actingAsAdmin();

        $visitOne = Visit::factory()->create();
        $visitOne->patient()->update(['name' => 'Pasien Admin Satu']);
        $visitTwo = Visit::factory()->create();
        $visitTwo->patient()->update(['name' => 'Pasien Admin Dua']);

        $response = $this->get(route('patients.index'));

        $response->assertOk();
        $response->assertSee('Pasien Admin Satu');
        $response->assertSee('Pasien Admin Dua');
    }

    public function test_doctor_only_sees_their_own_visits_in_patient_index(): void
    {
        $doctor = Doctor::factory()->create([
            'name' => 'dr. Pemilik',
        ]);
        $this->actingAsDoctor($doctor);

        $ownedVisit = Visit::factory()->for($doctor)->create();
        $ownedVisit->patient()->update(['name' => 'Pasien Dokter Sendiri']);
        $otherVisit = Visit::factory()->create();
        $otherVisit->patient()->update(['name' => 'Pasien Dokter Lain']);

        $response = $this->get(route('patients.index'));

        $response->assertOk();
        $response->assertSee('Pasien Dokter Sendiri');
        $response->assertDontSee('Pasien Dokter Lain');
        $response->assertDontSee('Daftar Rawat Jalan');
    }
}

<?php

namespace Tests\Feature\Auth;

use App\Models\Assessment;
use App\Models\Doctor;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthorizationMatrixTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_access_all_protected_areas(): void
    {
        $this->seed();
        $this->actingAsAdmin();

        $visit = Visit::factory()->create([
            'status' => Visit::STATUS_REGISTERED,
        ]);
        $assessment = Assessment::factory()->for($visit)->create();

        $this->get(route('patients.index'))->assertOk();
        $this->get(route('patients.create'))->assertOk();
        $this->get(route('patients.edit', $visit))->assertOk();
        $this->get(route('assessments.create', $visit))->assertOk();
        $this->get(route('assessments.edit', $assessment))->assertOk();
        $this->get(route('reports.visits'))->assertOk();
        $this->get(route('master-data.doctors.index'))->assertOk();
    }

    public function test_doctor_cannot_access_admin_only_areas(): void
    {
        $doctor = Doctor::factory()->create();
        $user = $this->actingAsDoctor($doctor);
        $visit = Visit::factory()->for($doctor)->create();

        $this->get(route('patients.create'))->assertForbidden();
        $this->post(route('patients.store'), [
            'name' => 'Pasien Baru',
            'date_of_birth' => '1990-05-17',
            'gender' => 'Laki-laki',
            'phone_number' => '08123456789',
            'address' => 'Jl. Mawar No. 1',
            'visit_date' => '2026-05-25',
            'clinic_id' => $visit->clinic_id,
            'doctor_id' => $doctor->id,
            'payment_method_id' => $visit->payment_method_id,
        ])->assertForbidden();
        $this->get(route('reports.visits'))->assertForbidden();
        $this->get(route('master-data.doctors.index'))->assertForbidden();

        $this->assertAuthenticatedAs($user);
    }

    public function test_doctor_cannot_access_other_doctors_assessment_resources(): void
    {
        $this->actingAsDoctor(Doctor::factory()->create());

        $otherVisit = Visit::factory()->create([
            'status' => Visit::STATUS_REGISTERED,
        ]);
        $otherAssessment = Assessment::factory()->for($otherVisit)->create();

        $this->get(route('assessments.create', $otherVisit))->assertForbidden();
        $this->put(route('assessments.update', $otherAssessment), [
            'chief_complaint' => 'Tes',
            'blood_pressure' => '120/80',
            'body_temperature' => 36.8,
            'body_weight' => 65,
            'initial_diagnosis' => 'Tes',
            'therapy' => 'Tes',
            'doctor_notes' => 'Tes',
        ])->assertForbidden();
    }

    public function test_doctor_without_linked_doctor_record_is_denied_operational_access(): void
    {
        $user = User::factory()->create([
            'role' => User::ROLE_DOCTOR,
            'doctor_id' => null,
        ]);

        $this->actingAs($user);

        $this->get(route('patients.index'))->assertOk()->assertDontSee('Daftar Rawat Jalan');

        $visit = Visit::factory()->create();
        $this->get(route('assessments.create', $visit))->assertForbidden();
    }
}

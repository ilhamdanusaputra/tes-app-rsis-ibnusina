<?php

namespace Tests\Feature\Patients;

use App\Models\Clinic;
use App\Models\Doctor;
use App\Models\PaymentMethod;
use App\Models\Visit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UpdatePatientRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_editing_registration_updates_patient_and_visit_fields(): void
    {
        $this->seed();
        $this->actingAsAdmin();

        $visit = Visit::factory()->create();
        $newClinic = Clinic::factory()->create();
        $newDoctor = Doctor::factory()->create();
        $newPaymentMethod = PaymentMethod::factory()->create();

        $response = $this->put(route('patients.update', $visit), [
            'name' => 'Pasien Diperbarui',
            'date_of_birth' => '1994-02-10',
            'gender' => 'Perempuan',
            'phone_number' => '081900000000',
            'address' => 'Alamat baru',
            'visit_date' => '2026-06-01',
            'clinic_id' => $newClinic->id,
            'doctor_id' => $newDoctor->id,
            'payment_method_id' => $newPaymentMethod->id,
        ]);

        $response->assertRedirect(route('patients.index'));
        $response->assertSessionHas('status');

        $visit->refresh();

        $this->assertSame('Pasien Diperbarui', $visit->patient->name);
        $this->assertSame('Perempuan', $visit->patient->gender);
        $this->assertSame('2026-06-01', $visit->visit_date->format('Y-m-d'));
        $this->assertSame($newClinic->id, $visit->clinic_id);
        $this->assertSame($newDoctor->id, $visit->doctor_id);
        $this->assertSame($newPaymentMethod->id, $visit->payment_method_id);
    }

    public function test_updating_missing_registration_returns_not_found(): void
    {
        $this->seed();
        $this->actingAsAdmin();

        $clinic = Clinic::query()->firstOrFail();
        $doctor = Doctor::query()->firstOrFail();
        $paymentMethod = PaymentMethod::query()->firstOrFail();

        $response = $this->put(route('patients.update', 999999), [
            'name' => 'Ghost',
            'date_of_birth' => '1991-01-01',
            'gender' => 'Laki-laki',
            'phone_number' => '081111111111',
            'address' => 'Nowhere',
            'visit_date' => '2026-05-27',
            'clinic_id' => $clinic->id,
            'doctor_id' => $doctor->id,
            'payment_method_id' => $paymentMethod->id,
        ]);

        $response->assertNotFound();
    }
}

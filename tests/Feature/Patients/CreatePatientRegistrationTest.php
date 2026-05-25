<?php

namespace Tests\Feature\Patients;

use App\Models\Clinic;
use App\Models\Doctor;
use App\Models\PaymentMethod;
use App\Models\Visit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreatePatientRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_patient_registration_creates_patient_and_visit(): void
    {
        $this->seed();
        $this->actingAsAdmin();

        $clinic = Clinic::query()->firstOrFail();
        $doctor = Doctor::query()->firstOrFail();
        $paymentMethod = PaymentMethod::query()->firstOrFail();

        $response = $this->post(route('patients.store'), [
            'name' => 'Budi Hartono',
            'date_of_birth' => '1990-05-17',
            'gender' => 'Laki-laki',
            'phone_number' => '08123456789',
            'address' => 'Jl. Mawar No. 1',
            'visit_date' => '2026-05-25',
            'clinic_id' => $clinic->id,
            'doctor_id' => $doctor->id,
            'payment_method_id' => $paymentMethod->id,
        ]);

        $response->assertRedirect(route('patients.index'));
        $response->assertSessionHas('status');

        $this->assertDatabaseHas('patients', [
            'name' => 'Budi Hartono',
            'gender' => 'Laki-laki',
        ]);

        $storedVisit = Visit::query()->latest('id')->firstOrFail();

        $this->assertSame('2026-05-25', $storedVisit->visit_date->format('Y-m-d'));
        $this->assertSame($clinic->id, $storedVisit->clinic_id);
        $this->assertSame($doctor->id, $storedVisit->doctor_id);
        $this->assertSame($paymentMethod->id, $storedVisit->payment_method_id);
        $this->assertSame(Visit::STATUS_REGISTERED, $storedVisit->status);
    }

    public function test_patient_index_lists_registered_data(): void
    {
        $this->seed();
        $this->actingAsAdmin();

        $clinic = Clinic::query()->firstOrFail();
        $doctor = Doctor::query()->firstOrFail();
        $paymentMethod = PaymentMethod::query()->firstOrFail();

        $this->post(route('patients.store'), [
            'name' => 'Siti Aminah',
            'date_of_birth' => '1988-07-09',
            'gender' => 'Perempuan',
            'phone_number' => '082222222222',
            'address' => 'Jl. Melati No. 3',
            'visit_date' => '2026-05-26',
            'clinic_id' => $clinic->id,
            'doctor_id' => $doctor->id,
            'payment_method_id' => $paymentMethod->id,
        ]);

        $response = $this->get(route('patients.index'));

        $response->assertOk();
        $response->assertSee('Siti Aminah');
        $response->assertSee($clinic->name);
        $response->assertSee($doctor->name);
        $response->assertSee(Visit::STATUS_REGISTERED);
    }

    public function test_patient_registration_accepts_master_data_rows_created_after_seed(): void
    {
        $this->seed();
        $this->actingAsAdmin();

        $clinic = Clinic::factory()->create([
            'name' => 'Poli Saraf',
        ]);
        $doctor = Doctor::factory()->create([
            'name' => 'dr. Maya Kusuma',
        ]);
        $paymentMethod = PaymentMethod::factory()->create([
            'name' => 'Perusahaan',
        ]);

        $response = $this->post(route('patients.store'), [
            'name' => 'Rani Puspita',
            'date_of_birth' => '1992-08-11',
            'gender' => 'Perempuan',
            'phone_number' => '081377777777',
            'address' => 'Jl. Anggrek No. 9',
            'visit_date' => '2026-05-27',
            'clinic_id' => $clinic->id,
            'doctor_id' => $doctor->id,
            'payment_method_id' => $paymentMethod->id,
        ]);

        $response->assertRedirect(route('patients.index'));

        $this->assertDatabaseHas('visits', [
            'clinic_id' => $clinic->id,
            'doctor_id' => $doctor->id,
            'payment_method_id' => $paymentMethod->id,
        ]);
    }
}

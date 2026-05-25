<?php

namespace Tests\Feature\MasterData;

use App\Models\Doctor;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ManageDoctorsTest extends TestCase
{
    use RefreshDatabase;

    public function test_doctor_listing_renders_seeded_rows(): void
    {
        $this->seed();
        $this->actingAsAdmin();

        $response = $this->get(route('master-data.doctors.index'));

        $response->assertOk();
        $response->assertSee('Master Data Dokter');
        $response->assertSee(Doctor::query()->firstOrFail()->name);
    }

    public function test_creating_a_doctor_persists_the_row(): void
    {
        $this->actingAsAdmin();

        $response = $this->post(route('master-data.doctors.store'), [
            'name' => 'dr. Maya Kusuma',
        ]);

        $response->assertRedirect(route('master-data.doctors.index'));
        $response->assertSessionHas('status');

        $this->assertDatabaseHas('doctors', [
            'name' => 'dr. Maya Kusuma',
        ]);
    }

    public function test_updating_a_doctor_changes_the_stored_name(): void
    {
        $this->actingAsAdmin();

        $doctor = Doctor::factory()->create([
            'name' => 'dr. Lama',
        ]);

        $response = $this->put(route('master-data.doctors.update', $doctor), [
            'name' => 'dr. Baru',
        ]);

        $response->assertRedirect(route('master-data.doctors.index'));
        $response->assertSessionHas('status');

        $this->assertDatabaseHas('doctors', [
            'id' => $doctor->id,
            'name' => 'dr. Baru',
        ]);
    }

    public function test_doctor_validation_rejects_empty_name(): void
    {
        $this->actingAsAdmin();

        $response = $this->from(route('master-data.doctors.create'))
            ->post(route('master-data.doctors.store'), [
                'name' => '',
            ]);

        $response->assertRedirect(route('master-data.doctors.create'));
        $response->assertSessionHasErrors('name');
    }

    public function test_updating_missing_doctor_returns_not_found(): void
    {
        $this->actingAsAdmin();

        $response = $this->put(route('master-data.doctors.update', 999999), [
            'name' => 'dr. Hilang',
        ]);

        $response->assertNotFound();
    }

    public function test_deleting_a_referenced_doctor_is_blocked(): void
    {
        $this->actingAsAdmin();

        $visit = Visit::factory()->create();

        $response = $this->delete(route('master-data.doctors.destroy', $visit->doctor));

        $response->assertRedirect(route('master-data.doctors.index'));
        $response->assertSessionHasErrors('doctor');

        $this->assertDatabaseHas('doctors', [
            'id' => $visit->doctor_id,
        ]);
    }

    public function test_deleting_a_doctor_linked_to_a_user_account_is_blocked(): void
    {
        $this->actingAsAdmin();

        $doctor = Doctor::factory()->create();
        User::factory()->doctor($doctor)->create();

        $response = $this->delete(route('master-data.doctors.destroy', $doctor));

        $response->assertRedirect(route('master-data.doctors.index'));
        $response->assertSessionHasErrors('doctor');
        $this->assertDatabaseHas('doctors', ['id' => $doctor->id]);
    }
}

<?php

namespace Tests\Feature\MasterData;

use App\Models\Clinic;
use App\Models\Visit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ManageClinicsTest extends TestCase
{
    use RefreshDatabase;

    public function test_clinic_listing_renders_seeded_rows(): void
    {
        $this->seed();
        $this->actingAsAdmin();

        $response = $this->get(route('master-data.clinics.index'));

        $response->assertOk();
        $response->assertSee('Master Data Poli');
        $response->assertSee(Clinic::query()->firstOrFail()->name);
    }

    public function test_creating_a_clinic_persists_the_row(): void
    {
        $this->actingAsAdmin();

        $response = $this->post(route('master-data.clinics.store'), [
            'name' => 'Poli Saraf',
        ]);

        $response->assertRedirect(route('master-data.clinics.index'));
        $response->assertSessionHas('status');

        $this->assertDatabaseHas('clinics', [
            'name' => 'Poli Saraf',
        ]);
    }

    public function test_updating_a_clinic_changes_the_stored_name(): void
    {
        $this->actingAsAdmin();

        $clinic = Clinic::factory()->create([
            'name' => 'Poli Lama',
        ]);

        $response = $this->put(route('master-data.clinics.update', $clinic), [
            'name' => 'Poli Baru',
        ]);

        $response->assertRedirect(route('master-data.clinics.index'));
        $response->assertSessionHas('status');

        $this->assertDatabaseHas('clinics', [
            'id' => $clinic->id,
            'name' => 'Poli Baru',
        ]);
    }

    public function test_clinic_validation_rejects_duplicate_name(): void
    {
        $this->actingAsAdmin();

        Clinic::factory()->create([
            'name' => 'Poli Umum',
        ]);

        $response = $this->from(route('master-data.clinics.create'))
            ->post(route('master-data.clinics.store'), [
                'name' => 'Poli Umum',
            ]);

        $response->assertRedirect(route('master-data.clinics.create'));
        $response->assertSessionHasErrors('name');
    }

    public function test_updating_missing_clinic_returns_not_found(): void
    {
        $this->actingAsAdmin();

        $response = $this->put(route('master-data.clinics.update', 999999), [
            'name' => 'Poli Hilang',
        ]);

        $response->assertNotFound();
    }

    public function test_deleting_a_referenced_clinic_is_blocked(): void
    {
        $this->actingAsAdmin();

        $visit = Visit::factory()->create();

        $response = $this->delete(route('master-data.clinics.destroy', $visit->clinic));

        $response->assertRedirect(route('master-data.clinics.index'));
        $response->assertSessionHasErrors('clinic');

        $this->assertDatabaseHas('clinics', [
            'id' => $visit->clinic_id,
        ]);
    }
}

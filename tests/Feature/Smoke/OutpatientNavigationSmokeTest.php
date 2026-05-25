<?php

namespace Tests\Feature\Smoke;

use App\Models\Assessment;
use App\Models\Doctor;
use App\Models\Visit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OutpatientNavigationSmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_main_pages_render_successfully(): void
    {
        $this->actingAsAdmin();

        $visit = Visit::factory()->create([
            'status' => Visit::STATUS_ASSESSED,
        ]);

        $assessment = Assessment::factory()->for($visit)->create();

        $this->get('/')
            ->assertRedirect(route('patients.index'));

        $this->get(route('patients.index'))
            ->assertOk()
            ->assertSee('Daftar Pendaftaran Pasien');

        $this->get(route('patients.create'))
            ->assertOk()
            ->assertSee('Pendaftaran Pasien Baru');

        $this->get(route('assessments.edit', $assessment))
            ->assertOk()
            ->assertSee('Edit Asesmen Rawat Jalan');

        $this->get(route('assessments.history', $visit->patient))
            ->assertOk()
            ->assertSee($visit->patient->name);

        $this->get(route('reports.visits'))
            ->assertOk()
            ->assertSee('Laporan Kunjungan');

        $this->get(route('master-data.clinics.index'))
            ->assertOk()
            ->assertSee('Master Data Poli')
            ->assertSee('Master Data Dokter')
            ->assertSee('Master Data Jenis Pembayaran');
    }

    public function test_doctor_main_pages_render_with_role_limited_navigation(): void
    {
        $doctor = Doctor::factory()->create([
            'name' => 'dr. Smoke',
        ]);
        $this->actingAsDoctor($doctor);

        $visit = Visit::factory()->for($doctor)->create([
            'status' => Visit::STATUS_ASSESSED,
        ]);
        $assessment = Assessment::factory()->for($visit)->create();

        $this->get(route('patients.index'))
            ->assertOk()
            ->assertSee('Daftar Pendaftaran Pasien')
            ->assertDontSee('Master Data Dokter')
            ->assertDontSee('Laporan');

        $this->get(route('assessments.edit', $assessment))
            ->assertOk()
            ->assertSee('Edit Asesmen Rawat Jalan');

        $this->get(route('assessments.history', $visit->patient))
            ->assertOk()
            ->assertSee($visit->patient->name);
    }
}

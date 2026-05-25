<?php

namespace Tests\Feature\Database;

use App\Models\Assessment;
use App\Models\Clinic;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\PaymentMethod;
use App\Models\Visit;
use Database\Seeders\ReferenceDataSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class OutpatientSchemaTest extends TestCase
{
    use RefreshDatabase;

    public function test_outpatient_tables_have_expected_columns(): void
    {
        $this->assertTrue(Schema::hasTable('patients'));
        $this->assertTrue(Schema::hasColumns('patients', [
            'name',
            'date_of_birth',
            'gender',
            'phone_number',
            'address',
        ]));

        $this->assertTrue(Schema::hasTable('visits'));
        $this->assertTrue(Schema::hasColumns('visits', [
            'patient_id',
            'clinic_id',
            'doctor_id',
            'payment_method_id',
            'visit_date',
            'status',
        ]));

        $this->assertTrue(Schema::hasTable('assessments'));
        $this->assertTrue(Schema::hasColumns('assessments', [
            'visit_id',
            'chief_complaint',
            'blood_pressure',
            'body_temperature',
            'body_weight',
            'initial_diagnosis',
            'therapy',
            'doctor_notes',
        ]));
    }

    public function test_reference_data_seeder_provides_form_options(): void
    {
        $this->seed(ReferenceDataSeeder::class);

        $this->assertGreaterThanOrEqual(4, Clinic::query()->count());
        $this->assertGreaterThanOrEqual(4, Doctor::query()->count());
        $this->assertGreaterThanOrEqual(3, PaymentMethod::query()->count());
    }

    public function test_reference_data_seeder_is_idempotent_for_lookup_tables(): void
    {
        $this->seed(ReferenceDataSeeder::class);
        $this->seed(ReferenceDataSeeder::class);

        $this->assertSame(4, Clinic::query()->count());
        $this->assertSame(4, Doctor::query()->count());
        $this->assertSame(3, PaymentMethod::query()->count());
    }

    public function test_assessment_requires_a_valid_visit(): void
    {
        $this->expectException(QueryException::class);

        Assessment::query()->create([
            'visit_id' => 999999,
            'chief_complaint' => 'Demam tinggi',
            'blood_pressure' => '120/80',
            'body_temperature' => 37.5,
            'body_weight' => 55.0,
            'initial_diagnosis' => 'ISPA',
            'therapy' => 'Istirahat dan obat',
            'doctor_notes' => 'Observasi 3 hari',
        ]);
    }

    public function test_visit_can_only_have_one_assessment(): void
    {
        $visit = Visit::factory()->create();

        Assessment::factory()->for($visit)->create();

        $this->expectException(QueryException::class);

        Assessment::factory()->for($visit)->create();
    }

    public function test_patient_visit_and_assessment_relationships_are_traversable(): void
    {
        $patient = Patient::factory()->create();
        $visit = Visit::factory()->for($patient)->create();
        $assessment = Assessment::factory()->for($visit)->create();

        $this->assertTrue($patient->visits->contains($visit));
        $this->assertTrue($visit->patient->is($patient));
        $this->assertTrue($visit->assessment->is($assessment));
        $this->assertTrue($assessment->visit->is($visit));
    }
}

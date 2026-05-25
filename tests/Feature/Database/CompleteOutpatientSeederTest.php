<?php

namespace Tests\Feature\Database;

use App\Models\Patient;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CompleteOutpatientSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_creates_demo_records_for_review_workflows(): void
    {
        $this->seed();

        $this->assertDatabaseHas('users', [
            'email' => 'admin@rsis.test',
            'role' => User::ROLE_ADMIN,
        ]);
        $this->assertGreaterThanOrEqual(6, Patient::query()->count());
        $this->assertGreaterThanOrEqual(8, Visit::query()->count());
        $this->assertGreaterThanOrEqual(3, Visit::query()->withStatus(Visit::STATUS_ASSESSED)->count());
        $this->assertGreaterThanOrEqual(1, Visit::query()->withStatus(Visit::STATUS_REGISTERED)->count());
        $this->assertGreaterThanOrEqual(1, Visit::query()->withStatus(Visit::STATUS_CANCELLED)->count());
        $this->assertGreaterThanOrEqual(5, User::query()->count());
    }

    public function test_database_seeder_creates_patient_history_and_report_filter_coverage(): void
    {
        $this->seed();

        $patientWithMultipleVisits = Patient::query()
            ->withCount('visits')
            ->orderByDesc('visits_count')
            ->first();

        $this->assertNotNull($patientWithMultipleVisits);
        $this->assertGreaterThanOrEqual(2, $patientWithMultipleVisits->visits_count);

        $patientWithAssessmentHistory = Patient::query()
            ->whereHas('visits.assessment')
            ->withCount([
                'visits as assessed_visits_count' => fn ($query) => $query->whereHas('assessment'),
            ])
            ->orderByDesc('assessed_visits_count')
            ->first();

        $this->assertNotNull($patientWithAssessmentHistory);
        $this->assertGreaterThanOrEqual(2, $patientWithAssessmentHistory->assessed_visits_count);

        $diagnoses = Visit::query()
            ->whereHas('assessment')
            ->with('assessment')
            ->get()
            ->pluck('assessment.initial_diagnosis')
            ->filter()
            ->unique()
            ->values();

        $this->assertGreaterThanOrEqual(2, $diagnoses->count());
    }

    public function test_database_seeder_respects_assessment_status_invariants(): void
    {
        $this->seed();

        $this->assertSame(
            0,
            Visit::query()
                ->withStatus(Visit::STATUS_CANCELLED)
                ->whereHas('assessment')
                ->count()
        );

        $this->assertSame(
            0,
            Visit::query()
                ->withStatus(Visit::STATUS_REGISTERED)
                ->whereHas('assessment')
                ->count()
        );

        $this->assertSame(
            0,
            Visit::query()
                ->withStatus(Visit::STATUS_ASSESSED)
                ->whereDoesntHave('assessment')
                ->count()
        );
    }
}

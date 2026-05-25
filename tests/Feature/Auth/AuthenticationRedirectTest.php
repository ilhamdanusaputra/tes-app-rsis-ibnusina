<?php

namespace Tests\Feature\Auth;

use App\Models\Assessment;
use App\Models\Visit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationRedirectTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_protected_pages(): void
    {
        $visit = Visit::factory()->create();
        $assessment = Assessment::factory()->for($visit)->create();

        $this->get(route('patients.index'))->assertRedirect(route('login'));
        $this->get(route('patients.create'))->assertRedirect(route('login'));
        $this->get(route('assessments.create', $visit))->assertRedirect(route('login'));
        $this->get(route('assessments.edit', $assessment))->assertRedirect(route('login'));
        $this->get(route('reports.visits'))->assertRedirect(route('login'));
        $this->get(route('master-data.clinics.index'))->assertRedirect(route('login'));
    }
}

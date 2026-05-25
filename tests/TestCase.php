<?php

namespace Tests;

use App\Models\Doctor;
use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /**
     * Authenticate an admin user for the current test.
     *
     * @param  array<string, mixed>  $attributes
     */
    protected function actingAsAdmin(array $attributes = []): User
    {
        $user = User::factory()->admin()->create($attributes);

        $this->actingAs($user);

        return $user;
    }

    /**
     * Authenticate a doctor user for the current test.
     *
     * @param  array<string, mixed>  $attributes
     */
    protected function actingAsDoctor(?Doctor $doctor = null, array $attributes = []): User
    {
        $user = User::factory()->doctor($doctor)->create($attributes);

        $this->actingAs($user);

        return $user;
    }
}

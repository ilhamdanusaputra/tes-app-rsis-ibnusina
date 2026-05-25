<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserAccountSeeder extends Seeder
{
    /**
     * Seed admin and doctor login accounts.
     */
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@rsis.test'],
            [
                'name' => 'Admin RSIS',
                'role' => User::ROLE_ADMIN,
                'doctor_id' => null,
                'password' => 'password',
            ],
        );

        Doctor::query()
            ->orderBy('id')
            ->get()
            ->each(function (Doctor $doctor): void {
                $slug = str($doctor->name)
                    ->lower()
                    ->replaceMatches('/[^a-z0-9]+/', '.')
                    ->trim('.');

                User::query()->updateOrCreate(
                    ['email' => "{$slug}@rsis.test"],
                    [
                        'name' => $doctor->name,
                        'role' => User::ROLE_DOCTOR,
                        'doctor_id' => $doctor->id,
                        'password' => 'password',
                    ],
                );
            });
    }
}

<?php

namespace Database\Factories;

use App\Models\Clinic;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Clinic>
 */
class ClinicFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<Clinic>
     */
    protected $model = Clinic::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->randomElement([
                'Poli Umum',
                'Poli Anak',
                'Poli Penyakit Dalam',
                'Poli Gigi',
            ]).' '.fake()->unique()->numberBetween(1, 99),
        ];
    }
}

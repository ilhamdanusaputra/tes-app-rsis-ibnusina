<?php

namespace Database\Factories;

use App\Models\Patient;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Patient>
 */
class PatientFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<Patient>
     */
    protected $model = Patient::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement([
                'Ahmad Fauzi',
                'Siti Rahma',
                'Budi Hartono',
                'Dewi Lestari',
                'Rina Maharani',
                'Agus Saputra',
                'Nina Permata',
                'Rizky Pratama',
            ]),
            'date_of_birth' => fake()->dateTimeBetween('-80 years', '-1 years')->format('Y-m-d'),
            'gender' => fake()->randomElement(['Laki-laki', 'Perempuan']),
            'phone_number' => fake()->numerify('08##########'),
            'address' => fake()->randomElement([
                'Jl. Melati No. 12, Samarinda',
                'Jl. Pahlawan No. 8, Balikpapan',
                'Jl. Ahmad Yani No. 27, Bontang',
                'Jl. Diponegoro No. 5, Tenggarong',
            ]),
        ];
    }
}

<?php

namespace Database\Factories;

use App\Models\Assessment;
use App\Models\Visit;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Assessment>
 */
class AssessmentFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<Assessment>
     */
    protected $model = Assessment::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'visit_id' => Visit::factory(),
            'chief_complaint' => fake()->randomElement([
                'Demam dan batuk sejak tiga hari',
                'Nyeri ulu hati setelah makan',
                'Sakit kepala dan tekanan darah naik',
                'Pilek disertai tenggorokan sakit',
            ]),
            'blood_pressure' => fake()->numberBetween(100, 140).'/'.fake()->numberBetween(60, 90),
            'body_temperature' => fake()->randomFloat(1, 36, 39),
            'body_weight' => fake()->randomFloat(2, 35, 95),
            'initial_diagnosis' => fake()->randomElement([
                'ISPA',
                'Gastritis',
                'Hipertensi ringan',
                'Demam viral',
            ]),
            'therapy' => fake()->randomElement([
                'Obat simptomatik dan istirahat',
                'Antasida serta diet lunak',
                'Kontrol tekanan darah dan edukasi',
                'Cairan, vitamin, dan observasi',
            ]),
            'doctor_notes' => fake()->randomElement([
                'Kontrol ulang bila keluhan menetap.',
                'Edukasi pola makan dan istirahat cukup.',
                'Pantau tanda bahaya dan kembali bila memburuk.',
                'Lanjutkan terapi sesuai anjuran dokter.',
            ]),
        ];
    }
}

<?php

namespace Database\Factories;

use App\Models\Clinic;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\PaymentMethod;
use App\Models\Visit;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * @extends Factory<Visit>
 */
class VisitFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<Visit>
     */
    protected $model = Visit::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'patient_id' => Patient::factory(),
            'clinic_id' => Clinic::factory(),
            'doctor_id' => Doctor::factory(),
            'payment_method_id' => PaymentMethod::factory(),
            'visit_date' => fake()->dateTimeBetween('-45 days', '-1 day')->format('Y-m-d'),
            'status' => Visit::STATUS_REGISTERED,
        ];
    }

    public function registered(?string $visitDate = null): static
    {
        return $this->state(fn () => [
            'status' => Visit::STATUS_REGISTERED,
            'visit_date' => $visitDate ?? fake()->dateTimeBetween('-30 days', '-1 day')->format('Y-m-d'),
        ]);
    }

    public function assessed(?string $visitDate = null): static
    {
        return $this->state(fn () => [
            'status' => Visit::STATUS_ASSESSED,
            'visit_date' => $visitDate ?? fake()->dateTimeBetween('-30 days', '-1 day')->format('Y-m-d'),
        ]);
    }

    public function cancelled(?string $visitDate = null): static
    {
        return $this->state(fn () => [
            'status' => Visit::STATUS_CANCELLED,
            'visit_date' => $visitDate ?? Carbon::yesterday()->format('Y-m-d'),
        ]);
    }
}

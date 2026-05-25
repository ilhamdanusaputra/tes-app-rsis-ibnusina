<?php

namespace Database\Seeders;

use App\Models\Assessment;
use App\Models\Clinic;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\PaymentMethod;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;

class DemoOutpatientSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $clinics = Clinic::query()->orderBy('id')->get()->keyBy('name');
        $doctors = Doctor::query()->orderBy('id')->get()->keyBy('name');
        $paymentMethods = PaymentMethod::query()->orderBy('id')->get()->keyBy('name');

        User::query()->updateOrCreate(
            ['email' => 'admin@rsis.test'],
            [
                'name' => 'Admin RSIS',
                'role' => User::ROLE_ADMIN,
                'doctor_id' => null,
                'password' => 'password',
            ],
        );

        foreach ($doctors as $doctor) {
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
        }

        $patientOne = Patient::factory()->create([
            'name' => 'Bapak Hendra Gunawan',
            'date_of_birth' => '1980-04-12',
            'gender' => 'Laki-laki',
            'phone_number' => '081234567801',
            'address' => 'Jl. Cendana No. 14, Samarinda',
        ]);

        $patientTwo = Patient::factory()->create([
            'name' => 'Ibu Maya Sari',
            'date_of_birth' => '1992-09-03',
            'gender' => 'Perempuan',
            'phone_number' => '081234567802',
            'address' => 'Jl. Flamboyan No. 22, Samarinda',
        ]);

        $patientThree = Patient::factory()->create([
            'name' => 'Ananda Rafi Prakoso',
            'date_of_birth' => '2015-01-15',
            'gender' => 'Laki-laki',
            'phone_number' => '081234567803',
            'address' => 'Jl. Durian No. 9, Samarinda',
        ]);

        $patientFour = Patient::factory()->create([
            'name' => 'Nyonya Sulastri',
            'date_of_birth' => '1971-11-24',
            'gender' => 'Perempuan',
            'phone_number' => '081234567804',
            'address' => 'Jl. Anggrek No. 5, Tenggarong',
        ]);

        $patientFive = Patient::factory()->create([
            'name' => 'Saudara Andika Putra',
            'date_of_birth' => '1988-02-18',
            'gender' => 'Laki-laki',
            'phone_number' => '081234567805',
            'address' => 'Jl. Sungai Kunjang No. 18, Samarinda',
        ]);

        $patientSix = Patient::factory()->create([
            'name' => 'Ibu Rani Wulandari',
            'date_of_birth' => '1996-06-07',
            'gender' => 'Perempuan',
            'phone_number' => '081234567806',
            'address' => 'Jl. Wijaya Kusuma No. 11, Balikpapan',
        ]);

        $this->createAssessedVisit(
            $patientOne,
            $clinics,
            $doctors,
            $paymentMethods,
            'Poli Penyakit Dalam',
            'dr. Andi Pratama',
            'BPJS',
            '2026-05-04',
            'Hipertensi ringan'
        );

        $this->createAssessedVisit(
            $patientOne,
            $clinics,
            $doctors,
            $paymentMethods,
            'Poli Umum',
            'dr. Siti Lestari',
            'Umum',
            '2026-05-19',
            'ISPA'
        );

        $this->createRegisteredVisit(
            $patientTwo,
            $clinics,
            $doctors,
            $paymentMethods,
            'Poli Umum',
            'dr. Budi Santoso',
            'Asuransi Swasta',
            '2026-05-24'
        );

        $this->createCancelledVisit(
            $patientTwo,
            $clinics,
            $doctors,
            $paymentMethods,
            'Poli Gigi',
            'dr. Rina Permata',
            'Umum',
            '2026-05-10'
        );

        $this->createAssessedVisit(
            $patientThree,
            $clinics,
            $doctors,
            $paymentMethods,
            'Poli Anak',
            'dr. Siti Lestari',
            'BPJS',
            '2026-05-14',
            'Demam viral'
        );

        $this->createRegisteredVisit(
            $patientFour,
            $clinics,
            $doctors,
            $paymentMethods,
            'Poli Penyakit Dalam',
            'dr. Andi Pratama',
            'BPJS',
            '2026-05-25'
        );

        $this->createAssessedVisit(
            $patientFive,
            $clinics,
            $doctors,
            $paymentMethods,
            'Poli Umum',
            'dr. Budi Santoso',
            'Umum',
            '2026-05-21',
            'Gastritis'
        );

        $this->createCancelledVisit(
            $patientSix,
            $clinics,
            $doctors,
            $paymentMethods,
            'Poli Gigi',
            'dr. Rina Permata',
            'Asuransi Swasta',
            '2026-05-16'
        );

        $this->createRegisteredVisit(
            $patientSix,
            $clinics,
            $doctors,
            $paymentMethods,
            'Poli Umum',
            'dr. Siti Lestari',
            'Umum',
            '2026-05-26'
        );
    }

    /**
     * @param  Collection<string, Clinic>  $clinics
     * @param  Collection<string, Doctor>  $doctors
     * @param  Collection<string, PaymentMethod>  $paymentMethods
     */
    private function createRegisteredVisit(
        Patient $patient,
        Collection $clinics,
        Collection $doctors,
        Collection $paymentMethods,
        string $clinicName,
        string $doctorName,
        string $paymentMethodName,
        string $visitDate,
    ): Visit {
        return Visit::factory()
            ->for($patient)
            ->registered($visitDate)
            ->create([
                'clinic_id' => $clinics->get($clinicName)->id,
                'doctor_id' => $doctors->get($doctorName)->id,
                'payment_method_id' => $paymentMethods->get($paymentMethodName)->id,
            ]);
    }

    /**
     * @param  Collection<string, Clinic>  $clinics
     * @param  Collection<string, Doctor>  $doctors
     * @param  Collection<string, PaymentMethod>  $paymentMethods
     */
    private function createCancelledVisit(
        Patient $patient,
        Collection $clinics,
        Collection $doctors,
        Collection $paymentMethods,
        string $clinicName,
        string $doctorName,
        string $paymentMethodName,
        string $visitDate,
    ): Visit {
        return Visit::factory()
            ->for($patient)
            ->cancelled($visitDate)
            ->create([
                'clinic_id' => $clinics->get($clinicName)->id,
                'doctor_id' => $doctors->get($doctorName)->id,
                'payment_method_id' => $paymentMethods->get($paymentMethodName)->id,
            ]);
    }

    /**
     * @param  Collection<string, Clinic>  $clinics
     * @param  Collection<string, Doctor>  $doctors
     * @param  Collection<string, PaymentMethod>  $paymentMethods
     */
    private function createAssessedVisit(
        Patient $patient,
        Collection $clinics,
        Collection $doctors,
        Collection $paymentMethods,
        string $clinicName,
        string $doctorName,
        string $paymentMethodName,
        string $visitDate,
        string $diagnosis,
    ): Visit {
        $visit = Visit::factory()
            ->for($patient)
            ->assessed($visitDate)
            ->create([
                'clinic_id' => $clinics->get($clinicName)->id,
                'doctor_id' => $doctors->get($doctorName)->id,
                'payment_method_id' => $paymentMethods->get($paymentMethodName)->id,
            ]);

        Assessment::factory()
            ->for($visit)
            ->create([
                'initial_diagnosis' => $diagnosis,
            ]);

        return $visit;
    }
}

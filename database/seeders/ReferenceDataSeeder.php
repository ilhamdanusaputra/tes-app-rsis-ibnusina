<?php

namespace Database\Seeders;

use App\Models\Clinic;
use App\Models\Doctor;
use App\Models\PaymentMethod;
use Illuminate\Database\Seeder;

class ReferenceDataSeeder extends Seeder
{
    private const CLINICS = [
        'Poli Umum',
        'Poli Anak',
        'Poli Penyakit Dalam',
        'Poli Gigi',
    ];

    private const DOCTORS = [
        'dr. Andi Pratama',
        'dr. Siti Lestari',
        'dr. Budi Santoso',
        'dr. Rina Permata',
    ];

    private const PAYMENT_METHODS = [
        'Umum',
        'BPJS',
        'Asuransi Swasta',
    ];

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        foreach (self::CLINICS as $clinicName) {
            Clinic::query()->firstOrCreate(['name' => $clinicName]);
        }

        foreach (self::DOCTORS as $doctorName) {
            Doctor::query()->firstOrCreate(['name' => $doctorName]);
        }

        foreach (self::PAYMENT_METHODS as $paymentMethodName) {
            PaymentMethod::query()->firstOrCreate(['name' => $paymentMethodName]);
        }
    }
}

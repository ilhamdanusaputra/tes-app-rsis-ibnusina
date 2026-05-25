<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePatientRegistrationRequest;
use App\Http\Requests\UpdatePatientRegistrationRequest;
use App\Models\Clinic;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\PaymentMethod;
use App\Models\Visit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PatientRegistrationController extends Controller
{
    /**
     * Display a listing of the patient registrations.
     */
    public function index(): View
    {
        $visits = Visit::query()
            ->visibleTo(request()->user())
            ->with(['patient', 'clinic', 'doctor', 'paymentMethod', 'assessment'])
            ->latest('visit_date')
            ->latest('id')
            ->paginate(10);

        return view('patients.index', [
            'visits' => $visits,
        ]);
    }

    /**
     * Show the form for creating a new registration.
     */
    public function create(): View
    {
        return view('patients.create', $this->formOptions());
    }

    /**
     * Store a newly created patient registration.
     */
    public function store(StorePatientRegistrationRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request): void {
            $patient = Patient::query()->create($request->safe()->only([
                'name',
                'date_of_birth',
                'gender',
                'phone_number',
                'address',
            ]));

            $patient->visits()->create([
                'clinic_id' => $request->validated('clinic_id'),
                'doctor_id' => $request->validated('doctor_id'),
                'payment_method_id' => $request->validated('payment_method_id'),
                'visit_date' => $request->validated('visit_date'),
                'status' => Visit::STATUS_REGISTERED,
            ]);
        });

        return redirect()
            ->route('patients.index')
            ->with('status', 'Pendaftaran pasien berhasil disimpan.');
    }

    /**
     * Show the form for editing the specified registration.
     */
    public function edit(Visit $visit): View
    {
        $visit->load(['patient', 'clinic', 'doctor', 'paymentMethod']);

        return view('patients.edit', [
            'visit' => $visit,
            ...$this->formOptions(),
        ]);
    }

    /**
     * Update the specified registration.
     */
    public function update(UpdatePatientRegistrationRequest $request, Visit $visit): RedirectResponse
    {
        DB::transaction(function () use ($request, $visit): void {
            $visit->patient->update($request->safe()->only([
                'name',
                'date_of_birth',
                'gender',
                'phone_number',
                'address',
            ]));

            $visit->update($request->safe()->only([
                'clinic_id',
                'doctor_id',
                'payment_method_id',
                'visit_date',
            ]));
        });

        return redirect()
            ->route('patients.index')
            ->with('status', 'Data pasien dan kunjungan berhasil diperbarui.');
    }

    /**
     * Cancel the specified visit.
     */
    public function cancel(Visit $visit): RedirectResponse
    {
        if ($visit->status !== Visit::STATUS_CANCELLED) {
            $visit->update([
                'status' => Visit::STATUS_CANCELLED,
            ]);
        }

        return redirect()
            ->route('patients.index')
            ->with('status', 'Kunjungan pasien berhasil dibatalkan.');
    }

    /**
     * Get the select options for patient forms.
     *
     * @return array<string, mixed>
     */
    protected function formOptions(): array
    {
        return [
            'clinics' => Clinic::query()->orderBy('name')->get(),
            'doctors' => Doctor::query()->orderBy('name')->get(),
            'paymentMethods' => PaymentMethod::query()->orderBy('name')->get(),
        ];
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAssessmentRequest;
use App\Http\Requests\UpdateAssessmentRequest;
use App\Models\Assessment;
use App\Models\Patient;
use App\Models\Visit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AssessmentController extends Controller
{
    /**
     * Show the form for creating an assessment.
     */
    public function create(Visit $visit): View
    {
        $this->authorize('createAssessment', $visit);

        $visit->load(['patient', 'clinic', 'doctor']);

        return view('assessments.create', [
            'visit' => $visit,
        ]);
    }

    /**
     * Store a newly created assessment.
     *
     * @throws ValidationException
     */
    public function store(StoreAssessmentRequest $request, Visit $visit): RedirectResponse
    {
        $this->authorize('createAssessment', $visit);

        $this->ensureVisitCanBeAssessed($visit);

        DB::transaction(function () use ($request, $visit): void {
            $visit->assessment()->create($request->validated());
            $visit->update(['status' => Visit::STATUS_ASSESSED]);
        });

        return redirect()
            ->route('patients.index')
            ->with('status', 'Asesmen rawat jalan berhasil disimpan.');
    }

    /**
     * Show the form for editing an assessment.
     */
    public function edit(Assessment $assessment): View
    {
        $this->authorize('update', $assessment);

        $assessment->load(['visit.patient', 'visit.clinic', 'visit.doctor']);

        return view('assessments.edit', [
            'assessment' => $assessment,
            'visit' => $assessment->visit,
        ]);
    }

    /**
     * Update the specified assessment.
     */
    public function update(UpdateAssessmentRequest $request, Assessment $assessment): RedirectResponse
    {
        $this->authorize('update', $assessment);

        $assessment->update($request->validated());

        return redirect()
            ->route('patients.index')
            ->with('status', 'Asesmen rawat jalan berhasil diperbarui.');
    }

    /**
     * Display the assessment history for a patient.
     */
    public function history(Patient $patient): View
    {
        $user = request()->user();
        $historyQuery = $patient->visits()->visibleTo($user);

        if ($user->isDoctor() && ! $historyQuery->exists()) {
            abort(403);
        }

        $visits = $patient->visits()
            ->visibleTo($user)
            ->with(['assessment', 'clinic', 'doctor'])
            ->whereHas('assessment')
            ->latest('visit_date')
            ->latest('id')
            ->get();

        return view('assessments.show-history', [
            'patient' => $patient,
            'visits' => $visits,
        ]);
    }

    /**
     * Ensure the visit is eligible for assessment.
     *
     * @throws ValidationException
     */
    protected function ensureVisitCanBeAssessed(Visit $visit): void
    {
        if ($visit->status === Visit::STATUS_CANCELLED) {
            throw ValidationException::withMessages([
                'visit' => 'Kunjungan yang dibatalkan tidak dapat diasesmen.',
            ]);
        }

        if ($visit->assessment()->exists()) {
            throw ValidationException::withMessages([
                'visit' => 'Kunjungan ini sudah memiliki asesmen.',
            ]);
        }
    }
}

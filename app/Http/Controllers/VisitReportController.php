<?php

namespace App\Http\Controllers;

use App\Http\Requests\VisitReportFilterRequest;
use App\Models\Doctor;
use App\Models\Visit;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;

class VisitReportController extends Controller
{
    /**
     * Display the visit report page.
     */
    public function index(VisitReportFilterRequest $request): View
    {
        $query = Visit::query()
            ->with(['patient', 'clinic', 'doctor', 'assessment'])
            ->latest('visit_date')
            ->latest('id');

        $this->applyFilters($query, $request->validated());

        $visits = $query->get();

        return view('reports.visits', [
            'visits' => $visits,
            'totalVisits' => $visits->count(),
            'doctors' => Doctor::query()->orderBy('name')->get(),
            'filters' => $request->validated(),
        ]);
    }

    /**
     * Apply report filters to the base query.
     *
     * @param  array<string, mixed>  $filters
     */
    protected function applyFilters(Builder $query, array $filters): void
    {
        $query
            ->when($filters['patient_name'] ?? null, function (Builder $builder, string $patientName): void {
                $builder->whereHas('patient', function (Builder $patientQuery) use ($patientName): void {
                    $patientQuery->where('name', 'like', '%'.$patientName.'%');
                });
            })
            ->when($filters['visit_date'] ?? null, function (Builder $builder, string $visitDate): void {
                $builder->whereDate('visit_date', $visitDate);
            })
            ->when($filters['doctor_id'] ?? null, function (Builder $builder, int|string $doctorId): void {
                $builder->where('doctor_id', $doctorId);
            })
            ->when($filters['diagnosis'] ?? null, function (Builder $builder, string $diagnosis): void {
                $builder->whereHas('assessment', function (Builder $assessmentQuery) use ($diagnosis): void {
                    $assessmentQuery->where('initial_diagnosis', 'like', '%'.$diagnosis.'%');
                });
            })
            ->when($filters['status'] ?? null, function (Builder $builder, string $status): void {
                $builder->where('status', $status);
            });
    }
}

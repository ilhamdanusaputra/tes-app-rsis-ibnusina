<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreClinicRequest;
use App\Http\Requests\UpdateClinicRequest;
use App\Models\Clinic;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ClinicController extends Controller
{
    /**
     * Display a listing of clinics.
     */
    public function index(): View
    {
        return view('master-data.clinics.index', [
            'clinics' => Clinic::query()
                ->withCount('visits')
                ->orderBy('name')
                ->get(),
        ]);
    }

    /**
     * Show the form for creating a new clinic.
     */
    public function create(): View
    {
        return view('master-data.clinics.create', [
            'clinic' => new Clinic,
        ]);
    }

    /**
     * Store a newly created clinic.
     */
    public function store(StoreClinicRequest $request): RedirectResponse
    {
        Clinic::query()->create($request->validated());

        return redirect()
            ->route('master-data.clinics.index')
            ->with('status', 'Data poli berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified clinic.
     */
    public function edit(Clinic $clinic): View
    {
        return view('master-data.clinics.edit', [
            'clinic' => $clinic,
        ]);
    }

    /**
     * Update the specified clinic.
     */
    public function update(UpdateClinicRequest $request, Clinic $clinic): RedirectResponse
    {
        $clinic->update($request->validated());

        return redirect()
            ->route('master-data.clinics.index')
            ->with('status', 'Data poli berhasil diperbarui.');
    }

    /**
     * Remove the specified clinic.
     */
    public function destroy(Clinic $clinic): RedirectResponse
    {
        if ($clinic->visits()->exists()) {
            return redirect()
                ->route('master-data.clinics.index')
                ->withErrors([
                    'clinic' => 'Poli tidak dapat dihapus karena sudah dipakai pada data kunjungan.',
                ]);
        }

        $clinic->delete();

        return redirect()
            ->route('master-data.clinics.index')
            ->with('status', 'Data poli berhasil dihapus.');
    }
}

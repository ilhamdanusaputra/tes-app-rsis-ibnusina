<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDoctorRequest;
use App\Http\Requests\UpdateDoctorRequest;
use App\Models\Doctor;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DoctorController extends Controller
{
    /**
     * Display a listing of doctors.
     */
    public function index(): View
    {
        return view('master-data.doctors.index', [
            'doctors' => Doctor::query()
                ->withCount('visits')
                ->orderBy('name')
                ->get(),
        ]);
    }

    /**
     * Show the form for creating a new doctor.
     */
    public function create(): View
    {
        return view('master-data.doctors.create', [
            'doctor' => new Doctor,
        ]);
    }

    /**
     * Store a newly created doctor.
     */
    public function store(StoreDoctorRequest $request): RedirectResponse
    {
        Doctor::query()->create($request->validated());

        return redirect()
            ->route('master-data.doctors.index')
            ->with('status', 'Data dokter berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified doctor.
     */
    public function edit(Doctor $doctor): View
    {
        return view('master-data.doctors.edit', [
            'doctor' => $doctor,
        ]);
    }

    /**
     * Update the specified doctor.
     */
    public function update(UpdateDoctorRequest $request, Doctor $doctor): RedirectResponse
    {
        $doctor->update($request->validated());

        return redirect()
            ->route('master-data.doctors.index')
            ->with('status', 'Data dokter berhasil diperbarui.');
    }

    /**
     * Remove the specified doctor.
     */
    public function destroy(Doctor $doctor): RedirectResponse
    {
        if ($doctor->user()->exists()) {
            return redirect()
                ->route('master-data.doctors.index')
                ->withErrors([
                    'doctor' => 'Dokter tidak dapat dihapus karena masih terhubung dengan akun login.',
                ]);
        }

        if ($doctor->visits()->exists()) {
            return redirect()
                ->route('master-data.doctors.index')
                ->withErrors([
                    'doctor' => 'Dokter tidak dapat dihapus karena sudah dipakai pada data kunjungan.',
                ]);
        }

        $doctor->delete();

        return redirect()
            ->route('master-data.doctors.index')
            ->with('status', 'Data dokter berhasil dihapus.');
    }
}

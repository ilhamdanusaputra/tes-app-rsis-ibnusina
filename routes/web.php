<?php

use App\Http\Controllers\AssessmentController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\ClinicController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\PatientRegistrationController;
use App\Http\Controllers\PaymentMethodController;
use App\Http\Controllers\VisitReportController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/patients');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('/patients', [PatientRegistrationController::class, 'index'])->name('patients.index');

    Route::get('/visits/{visit}/assessments/create', [AssessmentController::class, 'create'])->name('assessments.create');
    Route::post('/visits/{visit}/assessments', [AssessmentController::class, 'store'])->name('assessments.store');
    Route::get('/assessments/{assessment}/edit', [AssessmentController::class, 'edit'])->name('assessments.edit');
    Route::put('/assessments/{assessment}', [AssessmentController::class, 'update'])->name('assessments.update');
    Route::get('/patients/{patient}/assessments', [AssessmentController::class, 'history'])->name('assessments.history');

    Route::middleware('can:manage-registrations')->group(function (): void {
        Route::get('/patients/create', [PatientRegistrationController::class, 'create'])->name('patients.create');
        Route::post('/patients', [PatientRegistrationController::class, 'store'])->name('patients.store');
        Route::get('/patients/{visit}/edit', [PatientRegistrationController::class, 'edit'])->name('patients.edit');
        Route::put('/patients/{visit}', [PatientRegistrationController::class, 'update'])->name('patients.update');
        Route::patch('/patients/{visit}/cancel', [PatientRegistrationController::class, 'cancel'])->name('patients.cancel');
    });

    Route::middleware('can:view-reports')->group(function (): void {
        Route::get('/reports/visits', [VisitReportController::class, 'index'])->name('reports.visits');
    });

    Route::middleware('can:manage-master-data')->group(function (): void {
        Route::get('/master-data/clinics', [ClinicController::class, 'index'])->name('master-data.clinics.index');
        Route::get('/master-data/clinics/create', [ClinicController::class, 'create'])->name('master-data.clinics.create');
        Route::post('/master-data/clinics', [ClinicController::class, 'store'])->name('master-data.clinics.store');
        Route::get('/master-data/clinics/{clinic}/edit', [ClinicController::class, 'edit'])->name('master-data.clinics.edit');
        Route::put('/master-data/clinics/{clinic}', [ClinicController::class, 'update'])->name('master-data.clinics.update');
        Route::delete('/master-data/clinics/{clinic}', [ClinicController::class, 'destroy'])->name('master-data.clinics.destroy');

        Route::get('/master-data/doctors', [DoctorController::class, 'index'])->name('master-data.doctors.index');
        Route::get('/master-data/doctors/create', [DoctorController::class, 'create'])->name('master-data.doctors.create');
        Route::post('/master-data/doctors', [DoctorController::class, 'store'])->name('master-data.doctors.store');
        Route::get('/master-data/doctors/{doctor}/edit', [DoctorController::class, 'edit'])->name('master-data.doctors.edit');
        Route::put('/master-data/doctors/{doctor}', [DoctorController::class, 'update'])->name('master-data.doctors.update');
        Route::delete('/master-data/doctors/{doctor}', [DoctorController::class, 'destroy'])->name('master-data.doctors.destroy');

        Route::get('/master-data/payment-methods', [PaymentMethodController::class, 'index'])->name('master-data.payment-methods.index');
        Route::get('/master-data/payment-methods/create', [PaymentMethodController::class, 'create'])->name('master-data.payment-methods.create');
        Route::post('/master-data/payment-methods', [PaymentMethodController::class, 'store'])->name('master-data.payment-methods.store');
        Route::get('/master-data/payment-methods/{paymentMethod}/edit', [PaymentMethodController::class, 'edit'])->name('master-data.payment-methods.edit');
        Route::put('/master-data/payment-methods/{paymentMethod}', [PaymentMethodController::class, 'update'])->name('master-data.payment-methods.update');
        Route::delete('/master-data/payment-methods/{paymentMethod}', [PaymentMethodController::class, 'destroy'])->name('master-data.payment-methods.destroy');
    });
});

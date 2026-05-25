<?php

use App\Http\Controllers\AssessmentController;
use App\Http\Controllers\PatientRegistrationController;
use App\Http\Controllers\VisitReportController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/patients');

Route::get('/patients', [PatientRegistrationController::class, 'index'])->name('patients.index');
Route::get('/patients/create', [PatientRegistrationController::class, 'create'])->name('patients.create');
Route::post('/patients', [PatientRegistrationController::class, 'store'])->name('patients.store');
Route::get('/patients/{visit}/edit', [PatientRegistrationController::class, 'edit'])->name('patients.edit');
Route::put('/patients/{visit}', [PatientRegistrationController::class, 'update'])->name('patients.update');
Route::patch('/patients/{visit}/cancel', [PatientRegistrationController::class, 'cancel'])->name('patients.cancel');

Route::get('/visits/{visit}/assessments/create', [AssessmentController::class, 'create'])->name('assessments.create');
Route::post('/visits/{visit}/assessments', [AssessmentController::class, 'store'])->name('assessments.store');
Route::get('/assessments/{assessment}/edit', [AssessmentController::class, 'edit'])->name('assessments.edit');
Route::put('/assessments/{assessment}', [AssessmentController::class, 'update'])->name('assessments.update');
Route::get('/patients/{patient}/assessments', [AssessmentController::class, 'history'])->name('assessments.history');

Route::get('/reports/visits', [VisitReportController::class, 'index'])->name('reports.visits');

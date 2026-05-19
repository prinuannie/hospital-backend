<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PatientController;
use App\Http\Controllers\Api\ReportController;
use Illuminate\Support\Facades\Route;

// Route::get('/test', function () {
//     return 'API OK';
// });

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:api')->group(function () {

    Route::get('patients/search', [PatientController::class, 'search']);
    Route::get('patients/by-patient-id/{patient_id}', [PatientController::class, 'showByPatientId']);
    Route::apiResource('patients', PatientController::class);
    Route::post('/upload-report', [ReportController::class, 'upload']);
    
    Route::get('/dashboard/stats', [\App\Http\Controllers\Api\DashboardController::class, 'stats']);
    
    Route::get('/admissions', [\App\Http\Controllers\Api\AdmissionController::class, 'index']);
    Route::post('/admissions', [\App\Http\Controllers\Api\AdmissionController::class, 'store']);

    Route::get('/patient-reports/{patient_id}', [ReportController::class, 'patientReports']);
});


<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\VisitController;

// Halaman utama
Route::get('/', function () {
    return redirect('/dashboard');
});

Route::get('/farmasi', function(){
    return view('farmasi.home');
});

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');

// Pendaftaran pasien
Route::get('/pendaftaran', [RegistrationController::class, 'create'])
    ->name('registration.create');

Route::post('/pendaftaran', [RegistrationController::class, 'store'])
    ->name('registration.store');

// Data pasien
Route::get('/pasien', [PatientController::class, 'index'])
    ->name('patients.index');


// Detail pasien
Route::get('/pasien/{patient}', [PatientController::class, 'show'])
    ->name('patients.show');

// Data Kunjungan
Route::get('/kunjungan', [VisitController::class, 'index'])
    ->name('visits.index');

Route::get('/kunjungan/tambah', [VisitController::class, 'create'])
    ->name('visits.create');

Route::post('/kunjungan', [VisitController::class, 'store'])
    ->name('visits.store');
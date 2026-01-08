<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Doctor\DashboardController;
use App\Http\Controllers\Doctor\PatientController;
use App\Http\Controllers\Doctor\AppointmentController;
use App\Http\Controllers\Doctor\PrescriptionController;
use App\Http\Controllers\Doctor\ProfileController;
use App\Http\Controllers\Doctor\ScheduleController;
use App\Http\Controllers\Doctor\AvailabilityController;

Route::prefix('doctor')
    ->name('doctor.')
    ->middleware(['auth', 'doctor'])
    ->group(function () {

        // Dashboard
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        
        // My Patients
        Route::get('/patients', [PatientController::class, 'index'])->name('patients');
        
        // Appointments
        Route::get('/appointments', [AppointmentController::class, 'index'])->name('appointments');
        
        // Prescriptions
        Route::get('/prescriptions', [PrescriptionController::class, 'index'])->name('prescriptions');
        
        // Profile
        Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
        
        // Schedule
        Route::get('/schedule', [ScheduleController::class, 'index'])->name('schedule');
        
        // Availability
        Route::get('/availability', [AvailabilityController::class, 'index'])->name('availability');
        
        // Logout
        Route::post('/logout', function () {
            Auth::logout();
            session()->invalidate();
            session()->regenerateToken();
            return redirect('/login');
        })->name('logout');

    });
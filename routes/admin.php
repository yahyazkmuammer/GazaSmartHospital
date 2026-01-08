<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PatientRecordsController;

// 🔥 أضف هذا السطر في الأعلى - DepartmentController مفقود
use App\Http\Controllers\Admin\DepartmentController;

Route::prefix('admin')
    ->name('admin.')
    ->middleware('auth')
    ->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index']);

    /*
    |--------------------------------------------------------------------------
    | Staff Management
    |--------------------------------------------------------------------------
    */
    Route::get('/staff', [StaffController::class, 'index'])->name('staff.index');
    Route::get('/staff/create', [StaffController::class, 'create'])->name('staff.create');
    Route::post('/staff', [StaffController::class, 'store'])->name('staff.store');
    Route::get('/staff/{id}/edit', [StaffController::class, 'edit'])->name('staff.edit');
    Route::put('/staff/{id}', [StaffController::class, 'update'])->name('staff.update');
    Route::delete('/staff/{id}', [StaffController::class, 'destroy'])->name('staff.destroy');

    /*
    |--------------------------------------------------------------------------
    | Departments
    |--------------------------------------------------------------------------
    */
    Route::get('/departments', [DepartmentController::class, 'index'])->name('departments.index');
    Route::post('/departments', [DepartmentController::class, 'store'])->name('departments.store');
    Route::put('/departments/{id}', [DepartmentController::class, 'update'])->name('departments.update');
    Route::delete('/departments/{id}', [DepartmentController::class, 'destroy'])->name('departments.destroy');

    /*
    |--------------------------------------------------------------------------
    | Patients Records
    |--------------------------------------------------------------------------
    */
    Route::get('/patients', [PatientRecordsController::class, 'index'])->name('patients.index');
    Route::get('/patients/create', [PatientRecordsController::class, 'create'])->name('patients.create');
    Route::post('/patients', [PatientRecordsController::class, 'store'])->name('patients.store');
    Route::get('/patients/{patient}', [PatientRecordsController::class, 'show'])->name('patients.show');
    Route::get('/patients/{patient}/edit', [PatientRecordsController::class, 'edit'])->name('patients.edit');
    Route::put('/patients/{patient}', [PatientRecordsController::class, 'update'])->name('patients.update');
    Route::post('/patients/{patient}/status', [PatientRecordsController::class, 'toggleStatus'])->name('patients.status');
    Route::delete('/patients/{patient}', [PatientRecordsController::class, 'destroy'])->name('patients.destroy');
    
    // 🔥 جلب الأطباء حسب القسم
    Route::get('/patients/get-doctors/{departmentId}', [PatientRecordsController::class, 'getDoctorsByDepartment'])
         ->name('patients.get.doctors');

    /*
    |--------------------------------------------------------------------------
    | Admin Profile
    |--------------------------------------------------------------------------
    */
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');

    /*
    |--------------------------------------------------------------------------
    | Settings
    |--------------------------------------------------------------------------
    */
    Route::get('/settings', function () {
        return view('admin.settings.index');
    })->name('settings');

    Route::get('/setup', function () {
        return view('admin.setup.index');
    })->name('setup');

    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

});
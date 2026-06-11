<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\PermissionController;
use Illuminate\Support\Facades\Auth;

// Guest Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// Root route
Route::get('/', function () {
    if (Auth::check()) {
        $user = Auth::user();
        if ($user->isStudent()) {
            return redirect()->route('student.dashboard');
        } elseif ($user->isTeacher() || $user->isAdmin()) {
            return redirect()->route('teacher.dashboard');
        }
    }
    return redirect()->route('login');
});

// Authenticated Routes
Route::middleware(['auth'])->group(function () {
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Student Routes
    Route::prefix('student')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'studentIndex'])->name('student.dashboard');
        Route::post('/attendance/check-in', [AttendanceController::class, 'checkIn'])->name('student.attendance.checkin');
        
        Route::get('/permission', [PermissionController::class, 'studentIndex'])->name('student.permission');
        Route::post('/permission', [PermissionController::class, 'store'])->name('student.permission.store');
        
        Route::get('/history', [AttendanceController::class, 'studentHistory'])->name('student.history');
    });

    // Teacher Routes
    Route::prefix('teacher')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'teacherIndex'])->name('teacher.dashboard');
        
        Route::get('/permissions', [PermissionController::class, 'teacherIndex'])->name('teacher.permissions');
        Route::post('/permissions/{id}/approve', [PermissionController::class, 'approve'])->name('teacher.permissions.approve');
        Route::post('/permissions/{id}/reject', [PermissionController::class, 'reject'])->name('teacher.permissions.reject');
        
        Route::get('/recap', [AttendanceController::class, 'teacherRecap'])->name('teacher.recap');
    });
});

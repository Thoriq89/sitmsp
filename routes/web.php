<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\LeaveController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('departments', DepartmentController::class);
Route::resource('employees', EmployeeController::class);
Route::resource('attendances', AttendanceController::class)->except(['show']);

Route::get('leaves', [LeaveController::class, 'index'])->name('leaves.index');
Route::get('leaves/create', [LeaveController::class, 'create'])->name('leaves.create');
Route::post('leaves', [LeaveController::class, 'store'])->name('leaves.store');
Route::get('leaves/{leave}', [LeaveController::class, 'show'])->name('leaves.show');
Route::post('leaves/{leave}/approve', [LeaveController::class, 'approve'])->name('leaves.approve');
Route::post('leaves/{leave}/reject', [LeaveController::class, 'reject'])->name('leaves.reject');

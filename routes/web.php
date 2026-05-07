<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AttendanceController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AttendanceController::class, 'create'])->name('attendance.form');
Route::post('/attendance', [AttendanceController::class, 'store'])->name('attendance.store');

Route::get('/admin/login', [AdminController::class, 'login'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'authenticate'])->name('admin.login.store');
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');
Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');
Route::get('/admin/attendance/{attendanceRecord}/edit', [AdminController::class, 'edit'])->name('admin.attendance.edit');
Route::put('/admin/attendance/{attendanceRecord}', [AdminController::class, 'update'])->name('admin.attendance.update');
Route::post('/admin/attendance/{attendanceRecord}/status', [AdminController::class, 'updateStatus'])->name('admin.attendance.status');
Route::delete('/admin/attendance/{attendanceRecord}', [AdminController::class, 'destroy'])->name('admin.attendance.destroy');
Route::get('/admin/export', [AdminController::class, 'export'])->name('admin.export');
Route::get('/admin/export/pdf', [AdminController::class, 'exportPdf'])->name('admin.export.pdf');

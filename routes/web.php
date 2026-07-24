<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\KegiatanController;
use Illuminate\Support\Facades\Route;

Route::get('/', [KegiatanController::class, 'index'])->name('home');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.action');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
Route::post('/logout', [AuthController::class, 'logout']);

Route::get('/admin', [KegiatanController::class, 'admin'])->name('admin.dashboard');
Route::post('/admin/kegiatan', [KegiatanController::class, 'store'])->name('admin.store');
Route::put('/admin/kegiatan/{id}', [KegiatanController::class, 'update'])->name('admin.update');
Route::delete('/admin/kegiatan/{id}', [KegiatanController::class, 'destroy'])->name('admin.destroy');

// Export kegiatan CSV
Route::get('/admin/kegiatan/export', [KegiatanController::class, 'exportCsv'])->name('admin.kegiatan.export');

// Admin user management
use App\Http\Controllers\Admin\UserController;

Route::get('/admin/users', [UserController::class, 'index'])->name('admin.users.index');
Route::post('/admin/users', [UserController::class, 'store'])->name('admin.users.store');
Route::get('/admin/users/{id}/edit', [UserController::class, 'edit'])->name('admin.users.edit');
Route::put('/admin/users/{id}', [UserController::class, 'update'])->name('admin.users.update');
Route::delete('/admin/users/{id}', [UserController::class, 'destroy'])->name('admin.users.destroy');

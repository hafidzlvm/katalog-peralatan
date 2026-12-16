<?php

use App\Http\Controllers\Api\EquipmentController as ApiEquipmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EquipmentController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->name('login.store');
});

Route::post('/logout', [AuthController::class, 'destroy'])->name('logout')->middleware('auth');

Route::get('/', function () {
    return redirect()->route('equipment.index');
});

/*
|--------------------------------------------------------------------------
| Endpoint REST JSON (wajib login; 401 untuk tamu)
|--------------------------------------------------------------------------
*/
Route::get('/api/equipment', [ApiEquipmentController::class, 'index'])
    ->name('api.equipment.index');

/*
|--------------------------------------------------------------------------
| Halaman CRUD — hanya admin yang boleh menulis (backend)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/equipment', [EquipmentController::class, 'index'])->name('equipment.index');

    Route::middleware('role:admin')->group(function () {
        Route::get('/equipment/create', [EquipmentController::class, 'create'])->name('equipment.create');
        Route::post('/equipment', [EquipmentController::class, 'store'])->name('equipment.store');
        Route::get('/equipment/{equipment}/edit', [EquipmentController::class, 'edit'])->name('equipment.edit');
        Route::put('/equipment/{equipment}', [EquipmentController::class, 'update'])->name('equipment.update');
        Route::delete('/equipment/{equipment}', [EquipmentController::class, 'destroy'])->name('equipment.destroy');
    });
});

<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SalaryController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

//Kelola karyawan
Route::middleware('auth')->controller(EmployeeController::class)->group(function() {
    Route::get('/karyawan/index', 'index')->name('karyawan.index'); // penampilkan data
    Route::get('/karyawan/create', 'create')->name('karyawan.create'); // menampilkan form tambah data
    Route::post('/karyawan/store', 'store')->name('karyawan.store'); // menyimpan data baru
    Route::get('/karyawan/edit/{id}', 'edit')->name('karyawan.edit'); // menampilkan form edit data
    Route::put('/karyawan/update/{id}', 'update')->name('karyawan.update'); // menyimpan perubahan data
    Route::delete('/karyawan/destroy/{id}', 'destroy')->name('karyawan.destroy'); // menyimpan menghapus data karyawan
});

//Kelola penggajian
Route::middleware('auth')->controller(SalaryController::class)->group(function() {
    Route::get('/gaji/index', 'index')->name('gaji.index');
    Route::get('/gaji/create/{employeeId}', 'create')->name('gaji.create');
    Route::post('/gaji/store', 'store')->name('gaji.store');
    Route::get('/gaji/show/{employeeId}', 'show')->name('gaji.show');
    Route::get('/gaji/download/{id}', 'download')->name('gaji.download');
    Route::delete('/gaji/destroy/{id}', 'destroy')->name('gaji.destroy');
});

require __DIR__.'/auth.php';

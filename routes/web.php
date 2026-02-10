<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KelasController;
use App\http\Controllers\SiswaController;

Route::get('/', function () {
    return view('welcome');
});
// kelas 
Route::get('/kelas',[KelasController::class,'index'])->name('kelas.index');
Route::get('/kelas/create',[KelasController::class, 'create'])->name('kelas.create');
Route::post('/kelas/store',[KelasController::class, 'store'])->name('kelas.store');
Route::get('/kelas/{id}/edit', [KelasController::class, 'edit'])->name('kelas.edit');
Route::put('kelas/{id}', [KelasController::class, 'update'])->name('kelas.update');
Route::get('kelas/{id}', [KelasController::class, 'destroy'])->name('kelas.destroy');

//siswa
Route::resource('siswa', SiswaController::class);
Route::put('/siswa/{id}', [SiswaController::class, 'update'])->name('siswa.update');
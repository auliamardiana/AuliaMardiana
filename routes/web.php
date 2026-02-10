<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KelasConstroller;
use App\Http\Controllers\SiswaController;

Route::get('/', function () {
    return view('welcome');
});
//route kelas <-- Tambahkan route kelas disini
Route::get('/kelas',[KelasConstroller::class,'index'])->name('kelas.index');
Route::get('/kelas/create',[KelasConstroller::class,'create'])->name('kelas.create');
Route::post('/kelas/store',[KelasConstroller::class,'store'])->name('kelas.store');
Route::get('/kelas/{id}/edit',[KelasConstroller::class,'edit'])->name('kelas.edit');
Route::put('/kelas/{id}',[KelasConstroller::class,'update'])->name('kelas.update');
Route::get('/kelas/{id}',[KelasConstroller::class,'destroy'])->name('kelas.destroy');
//akhir rote kelas

Route::get('Siswa',[SiswaController::class,'index'])->name('Siswa.index');
Route::get('Siswa/create',[SiswaController::class,'create'])->name('Siswa.create');
Route::post('/Siswa/store',[SiswaController::class,'store'])->name('Siswa.store');
Route::get('/Siswa/{id}/edit',[SiswaController::class,'edit'])->name('Siswa.edit');
Route::put('/Siswa/{id}',[SiswaController::class,'update'])->name('Siswa.update');
Route::get('/Siswa/{id}',[SiswaController::class,'destroy'])->name('Siswa.destroy');
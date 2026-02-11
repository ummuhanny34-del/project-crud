<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\MatKulController;  // <-- INI YANG BENAR!

Route::get('/', function () {
    return view('welcome');
});

Route::resource('mahasiswa', MahasiswaController::class);
Route::resource('matakuliah', MatKulController::class);  // <-- INI YANG BENAR!
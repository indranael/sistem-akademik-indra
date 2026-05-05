<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KurikulumControllerIndra;
use App\Http\Controllers\KelasControllerIndra;
use App\Http\Controllers\JadwalControllerIndra;
use App\Http\Controllers\NilaiControllerIndra;

Route::get('/kurikulum', [KurikulumControllerIndra::class, 'index']);
Route::get('/kelas', [KelasControllerIndra::class, 'index']);
Route::get('/jadwal', [JadwalControllerIndra::class, 'index']);
Route::get('/nilai', [NilaiControllerIndra::class, 'index']);
Route::get('/', function () {
    return view('welcome');
});

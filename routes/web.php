<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CalculatorController;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/simpson', [CalculatorController::class, 'simpsonIndex'])->name('simpson.index');
Route::post('/simpson', [CalculatorController::class, 'simpsonCalculate'])->name('simpson.calculate');

Route::get('/selisih-mundur', [CalculatorController::class, 'selisihMundurIndex'])->name('selisih-mundur.index');
Route::post('/selisih-mundur', [CalculatorController::class, 'selisihMundurCalculate'])->name('selisih-mundur.calculate');
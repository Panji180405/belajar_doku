<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DokuPaymentController;

Route::get('/checkout', [DokuPaymentController::class, 'index'])->name('doku.index');
Route::post('/checkout/process', [DokuPaymentController::class, 'process'])->name('doku.process');
Route::get('/', function () {
    return view('welcome');
});

<?php

use App\Http\Controllers\Api\CurrencyController;
use Illuminate\Support\Facades\Route;

Route::get('/exchange-rate', [CurrencyController::class, 'exchangeRate']);
Route::post('/convert', [CurrencyController::class, 'convert']);

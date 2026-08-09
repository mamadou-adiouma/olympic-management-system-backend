<?php

use Illuminate\Support\Facades\Route;
use App\Services\Soap\OlympicSoapController;

Route::get('/', function () {
    return view('welcome');
});

Route::any('/soap', [OlympicSoapController::class, 'handle']);

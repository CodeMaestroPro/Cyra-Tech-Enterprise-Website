<?php

use App\Http\Controllers\Web\SummitRegistrationController;
use Illuminate\Support\Facades\Route;

Route::get('/summit', [SummitRegistrationController::class, 'show'])->name('summit');
Route::post('/summit', [SummitRegistrationController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('summit.store');

<?php

use App\Http\Controllers\Web\SummitRegistrationController;
use Illuminate\Support\Facades\Route;

Route::get('/forum', [SummitRegistrationController::class, 'show'])->name('summit');
Route::post('/forum', [SummitRegistrationController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('summit.store');

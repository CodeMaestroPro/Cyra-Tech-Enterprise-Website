<?php

use App\Http\Controllers\Admin\ForumRegistrationController;
use App\Http\Controllers\Web\SummitRegistrationController;
use Illuminate\Support\Facades\Route;

Route::get('/forum', [SummitRegistrationController::class, 'show'])->name('summit');
Route::post('/forum', [SummitRegistrationController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('summit.store');

Route::middleware(['auth', 'permission:dashboard.access', 'permission:modules.view'])
    ->prefix('admin/forum')
    ->name('admin.forum.')
    ->group(function () {
        Route::get('/', [ForumRegistrationController::class, 'index'])->name('index');
        Route::get('/{reference}', [ForumRegistrationController::class, 'show'])->name('show');
    });

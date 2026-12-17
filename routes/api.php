<?php

use App\Http\Controllers\Api\V1\TiketController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->name('api.v1.')->group(function () {
    Route::apiResource('tickets', TiketController::class);
    Route::post('tickets/{ticket}/transition', [TiketController::class, 'transition'])
        ->name('tickets.transition');
});

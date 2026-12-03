<?php

use App\Http\Controllers\PlantController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home', [
        'plants' => config('plants', []),
    ]);
})->name('home');

Route::prefix('tanaman')->name('plants.')->group(function () {
    Route::get('/', [PlantController::class, 'index'])->name('index');
    Route::get('/{slug}', [PlantController::class, 'show'])->name('show');
});

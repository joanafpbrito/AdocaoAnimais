<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnimalController;
use App\Http\Controllers\ShelterController;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/animals', [AnimalController::class, 'index'])->name('animals.index');
Route::get('/animals/{animal}', [AnimalController::class, 'show'])->name('animals.show');
Route::get('/shelters', [ShelterController::class, 'index'])->name('shelters.index');
Route::get('/shelters/{shelter}', [ShelterController::class, 'show'])->name('shelters.show');

Route::fallback(function () {
    return response() ->view('errors.404', [], 404);
});
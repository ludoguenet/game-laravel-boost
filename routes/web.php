<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CharacterController;

Route::get('/', [CharacterController::class, 'index'])->name('character.create');
Route::post('/characters', [CharacterController::class, 'store'])->name('character.store');

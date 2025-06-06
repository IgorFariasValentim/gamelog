<?php

use App\Http\Controllers\GameController;

Route::get('/', [GameController::class, 'index']);
Route::resource('games', GameController::class);

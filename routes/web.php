<?php

use App\Http\Controllers\TamuController;
use Illuminate\Support\Facades\Route;

Route::resource('tamu', TamuController::class);
Route::get('/', function () {
    return redirect('/tamu');
});
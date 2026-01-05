<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JuaraMLController;

Route::get('/', function () {
    return view('welcome');
});
Route::resource('juara', JuaraMLController::class);
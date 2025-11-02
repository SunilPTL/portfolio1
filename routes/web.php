<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('dfdfdfdg/', function () {
    return view('welcome');
});

Route::get('/',[HomeController::class,'index']);
Route::get('about',[HomeController::class,'about']);
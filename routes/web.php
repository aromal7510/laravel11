<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\stdRegController;

Route::get('/', function () {
    return view('welcome');
});


Route::view('/index', 'studentRegView');

Route::get('/reg', [stdRegController::class, 'store']);
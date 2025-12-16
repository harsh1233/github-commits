<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CommitController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/{user}/{repository}', [CommitController::class, 'index']);
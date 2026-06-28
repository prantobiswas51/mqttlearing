<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::post('/broadcastMsg', [\App\Http\Controllers\BroadcastController::class, 'broadcastMessage'])->name('broadcastMsg');
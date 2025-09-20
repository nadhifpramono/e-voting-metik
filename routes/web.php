<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\VoteController;
use App\Http\Controllers\FotoController;

Route::get('/', function () {
    return redirect()->route('login');   // arahkan ke route login
});


Route::middleware('auth')->group(function () {
    Route::get('/vote', [VoteController::class, 'index'])->name('vote.index');

});

// Route Auth
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout']);

// Route Voting (butuh login)
Route::middleware('auth')->group(function () {
Route::post('/vote', [VoteController::class, 'store']);
Route::get('/vote', [VoteController::class, 'index'])->name('vote.index');
Route::post('/vote/submit', [VoteController::class, 'submit'])->name('vote.submit');
Route::get('/vote/result', [VoteController::class, 'result'])->name('vote.result');

// web.php
// Route::post('/vote', [VoteController::class, 'store'])->name('vote.store');


});

// Form Upload Foto 
Route::get('/upload-form', function () {
    return view('auth.create'); 
});
Route::post('/upload-foto', [FotoController::class, 'upload'])->name('upload.foto');


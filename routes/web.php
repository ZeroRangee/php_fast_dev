<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\BbsController;
use App\Http\Controllers\HomeController;

Route::get('/', [BbsController::class, 'index'])->name('index');
// Route::get('/{bb}', [BbsController::class, 'detail'])->name('detail');

Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::get('/{bb}', [BbsController::class, 'detail'])->name('detail');

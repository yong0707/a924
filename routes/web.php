<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StaticPagesController;

//Route::get('/', 'StaticPagesController@home');
//Route::get('/help', 'StaticPagesController@help');
// Route::get('/about', 'StaticPagesController@about');
Route::get('/about', [StaticPagesController::class, 'about'])->name('about');
Route::get('/home', [StaticPagesController::class, 'home'])->name('home');
Route::get('/help', [StaticPagesController::class, 'help'])->name('help');


<?php

use App\Http\Controllers\LocaleController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

Route::get('/locale/{locale}', LocaleController::class)
    ->where('locale', '[A-Za-z]{2}(?:-[A-Za-z]{2})?')
    ->name('locale.switch');

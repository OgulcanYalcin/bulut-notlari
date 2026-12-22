<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'home', ['platform' => 'Google Cloud Compute Engine (Laravel)'])->name('home');
Route::view('/hakkinda', 'hakkinda', ['platform' => 'Google Cloud Compute Engine (Laravel)'])->name('hakkinda');

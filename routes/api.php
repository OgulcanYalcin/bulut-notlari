<?php

use App\Http\Controllers\Api\IpucuController;
use Illuminate\Support\Facades\Route;

// Bu dosyadaki rotalar otomatik olarak /api ön ekini alır.
Route::get('/ipuclari', [IpucuController::class, 'index']);
Route::get('/ipuclari/rastgele', [IpucuController::class, 'rastgele']);
Route::get('/ipuclari/{id}', [IpucuController::class, 'show'])->whereNumber('id');
Route::get('/durum', [IpucuController::class, 'durum']);

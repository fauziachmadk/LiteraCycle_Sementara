<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BukuApiController;

Route::get('/buku', [BukuApiController::class, 'index']);

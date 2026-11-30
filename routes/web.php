<?php

use App\Http\Controllers\KelasController;
use Illuminate\Support\Facades\Route;

Route::get('/', [KelasController::class, 'index'])->name('beranda');
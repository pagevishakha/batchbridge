<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InsightController;

Route::get('/', [InsightController::class, 'index']);
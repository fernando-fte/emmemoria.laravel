<?php

use App\Http\Controllers\Home\HomeIndexController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeIndexController::class);

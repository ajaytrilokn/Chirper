<?php

use App\Http\Controllers\ChirperController;
use Illuminate\Support\Facades\Route;

// Use for dynamic content pages or logic
Route::get('/', [ChirperController::class, 'welcome']);
Route::get('/about', [ChirperController::class, 'about']);

// Use this Method For Static Content Pages
Route::get('/static', function () {
    return view('static');
});
<?php

use Illuminate\Support\Facades\Route;

// API routes are minimal – JWT challenge uses web routes for cookie auth
Route::get('/health', fn() => response()->json(['status' => 'ok', 'app' => 'CrappyWeb']));

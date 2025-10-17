<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Spatie\RouteDiscovery\Discovery\Discover;
use Laravel\Socialite\Facades\Socialite;

Discover::controllers()->in(app_path('Http/Controllers'));

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


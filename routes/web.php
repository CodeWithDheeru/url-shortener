<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UrlShortener;

Route::get('/', [UrlShortener::class, 'show']);
Route::post('url-shortener', [UrlShortener::class, 'create']);

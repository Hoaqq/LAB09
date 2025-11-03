<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Giới hạn 60 requests/phút cho mỗi IP
Route::middleware(['throttle:60,1'])->group(function () {
    Route::get('/public-info', function () {
        return ['status' => 'ok', 'message' => 'API hoạt động'];
    });
    
    Route::get('/api/articles', function () {
        return \App\Models\Article::paginate(10);
    });
});

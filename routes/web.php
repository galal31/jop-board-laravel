<?php

use App\Http\Controllers\aboutController;
use App\Http\Controllers\api\postApiController;
use App\Http\Controllers\jopController;
use App\Http\Controllers\postController;
use App\Http\Controllers\tagController;
use Illuminate\Support\Facades\Route;
//=========================================================
//================= one page
//=========================================================

Route::get('/', function () {
    return view('welcome');
});
Route::get('about',aboutController::class);

Route::resource('posts',postController::class);


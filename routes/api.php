<?php

use App\Http\Controllers\api\postApiController;
use App\Http\Controllers\jopController;
use App\Http\Controllers\postController;
use App\Http\Controllers\tagController;
use Illuminate\Support\Facades\Route;


Route::apiResource('posts',postApiController::class);
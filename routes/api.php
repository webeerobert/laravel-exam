<?php

use App\Http\Controllers\api\PostController;
use Illuminate\Support\Facades\Route;

Route::apiResources([
    "posts" => PostController::class
    // "users" => PostController::class
]);
<?php

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\WazoCategory;
use App\Http\Controllers\API\WazoPostController;
use App\Http\Controllers\TestController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
//     return $request->user();
// });
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:3,1');

Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/user', function (Request $request) {
        return response()->json($request->user());
    });

    Route::middleware('role:admin')->group(function () {
        Route::apiResource('categories', WazoCategory::class);
    });
    Route::middleware('role:admin,author')->group(function () {
        Route::post('/blog-post-image/{post}', [WazoPostController::class, 'blogPostImage']);
        Route::apiResource('posts', WazoPostController::class);
    });
    // route for updating blog post image
   
    Route::apiResource('posts', WazoPostController::class);

});



// Route::post('/login', [AuthController::class, 'login']);
// Route::post('/logout', [AuthController::class, 'logout']);

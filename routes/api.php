<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CategoryApiController;
use App\Http\Controllers\DistrictTalukaController;
use App\Http\Controllers\Api\AppUserController;
use App\Http\Controllers\Api\PostDetailsController;

// register - login route
Route::post('/register', [AppUserController::class, 'register']);
Route::post('/login', [AppUserController::class, 'login']);
Route::post('/verify-otp-reset', [AppUserController::class, 'verifyOtpAndReset']);
Route::post('/send-otp', [AppUserController::class, 'sendOtp']);

//get + post = caterory + subcategory
Route::get('/get-categories', [CategoryApiController::class, 'index']);
Route::post('/insert-category', [CategoryApiController::class, 'store_categories']);
Route::post('/insert-subcategory', [CategoryApiController::class, 'store_subcategory']);

//get + post = district + taluka
Route::get('/get-districts', [DistrictTalukaController::class, 'index']);
Route::post('/insert-districts', [DistrictTalukaController::class, 'store_districts']);
Route::post('/insert-taluka', [DistrictTalukaController::class, 'store_taluka']);


// PostDetails routes
// Route::prefix('posts')->group(function () {
//     Route::post('/', [PostDetailsController::class, 'store']);     // Create
//     Route::get('/', [PostDetailsController::class, 'index']);      // List all
//     Route::get('/{id}', [PostDetailsController::class, 'show']);   // Get one
//     Route::put('/{id}', [PostDetailsController::class, 'update']); // Update
//     Route::delete('/{id}', [PostDetailsController::class, 'destroy']); // Delete
// });

Route::post('/posts', [PostDetailsController::class, 'store']);
Route::get('/posts', [PostDetailsController::class, 'index']);

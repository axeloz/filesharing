<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\WebController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DownloadController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


/**
Public route for login
*/
Route::controller(AuthController::class)->group(function () {
    Route::get('/login', 'login')->name('login');
    Route::middleware('throttle:5,1')->group(function() {
    	Route::post('/login', 'doLogin')->name('login.post');
    });
    Route::get('/logout', 'logout')->name('logout');
});

/**
Upload routes
*/
Route::middleware(['can.upload'])->controller(WebController::class)->group(function () {
    Route::get('/', 'homepage')->name('homepage');
    Route::post('/new', 'newBundle')->name('bundle.new');
    Route::get('/b/{bundle}', 'editBundle')->name('bundle.edit');
});

/**
Download routes
*/
Route::middleware(['access.guest'])->prefix('/d/{bundle}')->controller(DownloadController::class)->name('bundle.')->group(function () {
    Route::get('/preview', 'previewBundle')->name('preview');
    Route::get('/download', 'downloadZip')->name('zip.download');
});

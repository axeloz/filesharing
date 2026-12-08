<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BundleController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware(['access.owner'])->prefix('/b/{bundle}')->controller(BundleController::class)->name('api.bundle.')->group(function () {
   	Route::get('/details', 'getBundleDetails')->name('details');
    Route::post('/', 'storeBundle')->name('store');
    Route::post('/file', 'uploadFile')->name('file.store');
    Route::delete('/file', 'deleteFile')->name('file.delete');
    Route::post('/complete', 'completeBundle')->name('complete');
    Route::delete('/delete', 'deleteBundle')->name('delete');
});

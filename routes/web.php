<?php

use App\Http\Controllers\ComplaintController;
use Illuminate\Support\Facades\Route;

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

Route::get('/', function () {
    return redirect()->route('complaints.create');
});

// Complaint routes
Route::prefix('ouvidoria')->group(function () {
    // Create new complaint
    Route::get('/nova-manifestacao', [ComplaintController::class, 'create'])
        ->name('complaints.create');
    Route::post('/nova-manifestacao', [ComplaintController::class, 'store'])
        ->name('complaints.store');

    // Success page
    Route::get('/sucesso/{protocol}', [ComplaintController::class, 'success'])
        ->name('complaints.success');

    // Track complaint
    Route::get('/acompanhar', [ComplaintController::class, 'track'])
        ->name('complaints.track');
    Route::post('/acompanhar', [ComplaintController::class, 'search'])
        ->name('complaints.search');
});

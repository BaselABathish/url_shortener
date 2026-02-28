<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RedirectController;
use App\Http\Controllers\ShortUrlController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
/*

Route::post('/test', [ShortUrlController::class, 'store']);



Route::post('/test', function (Request $request) {
    // Alert in browser (for debugging)
   // dd('Entered /test route'); // logs to storage/logs/laravel.log

    // Call the controller method
    $controller = new ShortUrlController();


    // Pass the request to the store method
    return $controller->store($request);
});
*/

    Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware(['auth', 'verified'])
        ->name('dashboard');

    Route::post('/shorten', [ShortUrlController::class, 'store']);

    Route::delete('/shorten', [ShortUrlController::class, 'destroy']);

    Route::get('/analytics/{slug}', [ShortUrlController::class, 'analytics'])
        ->name('analytics');

});



require __DIR__.'/auth.php';

Route::get('/{slug}', [RedirectController::class, 'handle']); //must always be at the bottom

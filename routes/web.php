<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VerificationController;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CardController;

Route::post('/card/activate', [CardController::class, 'activate'])->name('card.activate');
Route::post('/card/check', [CardController::class, 'check'])->name('card.check');


Route::group(
    [
        'prefix' => LaravelLocalization::setLocale(),
        'middleware' => [ 'localeSessionRedirect', 'localizationRedirect', 'localeViewPath' ]
    ],
    function () {
        Route::get('/', [HomeController::class, 'index'])->name('home');

        // Toutes tes autres routes ici…
    }
);

Route::get('/', function () {
    return view('home');
})->name('home');

// Pages de vérification
Route::prefix('verificar')->group(function () {
    Route::get('appstore', [VerificationController::class, 'appstore']);
    Route::get('transcash', [VerificationController::class, 'transcash']);
    Route::get('paysafecard', [VerificationController::class, 'paysafecard']);
    Route::get('steam', [VerificationController::class, 'steam']);
});
Route::get('/about', function() {
    return view('about');
    
});




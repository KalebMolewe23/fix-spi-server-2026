<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\Admin\PricingController;
use App\Http\Controllers\Admin\PortfolioController as AdminPortfolioController;
use App\Http\Controllers\Admin\CmsController;
use App\Http\Controllers\Admin\TestimonialController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('pages.home');
});

Route::view('/services', 'pages.services');
Route::view('/pricing', 'pages.pricing');
Route::view('/contact', 'pages.contact');

// PORTFOLIO (PUBLIC - CMS)
Route::get('/portfolio', [PortfolioController::class, 'index']);
Route::get('/portfolio/{slug}', [PortfolioController::class, 'show']);

/*
|--------------------------------------------------------------------------
| AUTH / DASHBOARD
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES (AUTH)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->prefix('admin')->group(function () {

    // CMS STATIC CONTENT
    Route::get('/cms', [CmsController::class, 'index']);
    Route::post('/cms', [CmsController::class, 'save']);

    // PRICING CMS
    Route::get('/pricing', [PricingController::class, 'index']);
    Route::post('/pricing', [PricingController::class, 'store']);
    Route::put('/pricing/{pricing}', [PricingController::class, 'update']);
    Route::delete('/pricing/{pricing}', [PricingController::class, 'destroy']);

    // PORTFOLIO CMS
    Route::get('/portfolio', [AdminPortfolioController::class, 'index']);
    Route::post('/portfolio', [AdminPortfolioController::class, 'store']);
    Route::delete('/portfolio/{portfolio}', [AdminPortfolioController::class, 'destroy']);
    Route::post(
        '/portfolio/{portfolio}/images',
        [AdminPortfolioController::class, 'uploadImages']
    );

    Route::get('testimonial', [TestimonialController::class, 'index']);
    Route::post('testimonial', [TestimonialController::class, 'store']);
    Route::delete('testimonial/{testimonial}', [TestimonialController::class, 'destroy']);
    
});

/*
|--------------------------------------------------------------------------
| PROFILE
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';

<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\InquiryController;
use App\Http\Controllers\Admin\PropertyController;
use App\Http\Controllers\Admin\PropertyImageController;
use App\Http\Controllers\Admin\PropertyTypeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\AuthController as PublicAuthController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InquiryController as PublicInquiryController;
use App\Http\Controllers\ListingController;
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

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/listing', [ListingController::class, 'index'])->name('listing');
Route::get('/properties/{property}', [ListingController::class, 'show'])->name('properties.show');
Route::redirect('/details', '/listing')->name('details');

Route::get('/about', [AboutController::class, 'index'])->name('about');

Route::controller(PublicInquiryController::class)->group(function () {
    Route::get('/contact', 'create')->name('contact');
    Route::post('/contact', 'store')->name('contact.submit');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [PublicAuthController::class, 'create'])->name('login');
    Route::post('/login', [PublicAuthController::class, 'store'])->middleware('throttle:6,1')->name('login.store');
    Route::post('/register', [PublicAuthController::class, 'register'])->middleware('throttle:6,1')->name('register.store');
});

Route::middleware('auth')->post('/logout', [PublicAuthController::class, 'destroy'])->name('logout');
Route::middleware('auth')->group(function () {
    Route::post('/favorites/{propertyId}', [FavoriteController::class, 'store'])->name('favorites.store');
    Route::delete('/favorites/{propertyId}', [FavoriteController::class, 'destroy'])->name('favorites.destroy');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AdminAuthController::class, 'create'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'store'])->middleware('throttle:6,1')->name('login.store');
    });

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'destroy'])->name('logout');
        Route::get('/', DashboardController::class)->name('dashboard');

        Route::resource('properties', PropertyController::class)->except(['show']);
        Route::post('/properties/{property}/images/{image}/primary', [PropertyImageController::class, 'makePrimary'])->name('properties.images.primary');
        Route::delete('/properties/{property}/images/{image}', [PropertyImageController::class, 'destroy'])->name('properties.images.destroy');

        Route::resource('types', PropertyTypeController::class)
            ->parameters(['types' => 'type'])
            ->except(['create', 'show']);
        Route::resource('inquiries', InquiryController::class)->only(['index', 'edit', 'update']);
    });
});

<?php

use App\Http\Controllers\UsersController;
use App\Http\Controllers\ListingsController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\WebsiteController;
use Illuminate\Support\Facades\Route;


Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [AuthController::class, 'showLoginForm'])->name('showLogin');
    Route::post('/admin/login', [AuthController::class, 'login'])->name('login');
});

// Authenticated Routes (Accessible only if logged in)
Route::middleware(['auth', 'check.status'])->group(function () {
    Route::get('/admin', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/admin/listings/search', [ListingsController::class, 'index'])->name('listings.index');

    Route::post('/admin/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/admin/listings', [ListingsController::class, 'showListings'])->name('listings.all');
    Route::get('/admin/listings/add', [ListingsController::class, 'showAdd'])->name('listings.show_add');
    Route::post('/admin/listings/add', [ListingsController::class, 'add'])->name('listings.add');
    Route::get('/admin/listings/{listing}', [ListingsController::class, 'view'])->name('listings.view');
    Route::get('/admin/listings/{listing}/edit', [ListingsController::class, 'showEdit'])->name('listings.showEdit');
    Route::post('/admin/listings/{listing}/edit', [ListingsController::class, 'edit'])->name('listings.edit');
    Route::delete('/admin/listings/{listing}/delete', [ListingsController::class, 'destroy'])->name('listings.delete');
    Route::delete('/admin/listings/{listing}/{listingImage}/delete', [ListingsController::class, 'destroyImage'])->name('listings.images.destroy');
    Route::get('/admin/pending_listings', [ListingsController::class, 'showPending'])->name('listings.show_pending');
    Route::get('/admin/reject_pending_listing/{listing}', [ListingsController::class, 'rejectPending'])->name('listings.reject_pending');
    Route::get('/admin/accept_pending_listing/{listing}', [ListingsController::class, 'acceptPending'])->name('listings.accept_pending');
    Route::get('/admin/my_listings', [ListingsController::class, 'showMyListings'])->name('listings.show_my_listings');

    Route::get('/listings/{listing}/download-gallery', [ListingsController::class, 'downloadAll'])
        ->name('listings.gallery.download');

    Route::post('/listings/{listing}/images/reorder', [ListingsController::class, 'reorder'])
        ->name('listings.images.reorder');

    Route::get('/admin/users', [UsersController::class, 'showAll'])->name('users.all');
    Route::get('/admin/users/add', [UsersController::class, 'showAdd'])->name('users.showAdd');
    Route::post('/admin/users/add', [UsersController::class, 'add'])->name('users.add');
    Route::get('/admin/users/{user}', [UsersController::class, 'view'])->name('users.view');
    Route::get('/admin/users/{user}/edit', [UsersController::class, 'showEdit'])->name('users.showEdit');
    Route::post('/admin/users/{user}/edit', [UsersController::class, 'edit'])->name('users.edit');
    Route::delete('/admin/users/{user}/delete', [UsersController::class, 'destroy'])->name('users.delete');
});

Route::get('/api/cities', [LocationController::class, 'getCities'])->name('api.cities');
Route::get('/api/barangays', [LocationController::class, 'getBarangays'])->name('api.barangays');


// Website Routes

Route::get('/', [WebsiteController::class, 'showLandingPage'])->name('website.show_landing_page');
Route::get('/listings', [WebsiteController::class, 'showListingsPage'])->name('website.show_listings_page');

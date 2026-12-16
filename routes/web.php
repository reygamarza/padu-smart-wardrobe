<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BodyProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StylistController;
use App\Http\Controllers\WardrobeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// Guest Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// User Routes
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('user.dashboard');
    Route::resource('wardrobe', WardrobeController::class)->except(['show']);

    Route::get('/profile/body', [BodyProfileController::class, 'edit'])->name('body-profile.edit');
    Route::put('/profile/body', [BodyProfileController::class, 'update'])->name('body-profile.update');
    Route::delete('/profile/body', [BodyProfileController::class, 'destroy'])->name('body-profile.destroy');

    // AI Stylist & Riwayat
    Route::get('/stylist', [StylistController::class, 'index'])->name('stylist.index');
    Route::get('/history', [StylistController::class, 'history'])->name('stylist.history');
    Route::delete('/history/{recommendation}', [StylistController::class, 'destroyHistory'])->name('stylist.history.destroy');

    // REST API Endpoints (JSON)
    Route::post('/api/stylist/generate', [StylistController::class, 'generate'])->name('api.stylist.generate');
    Route::patch('/api/outfits/{outfit}/favorite', [StylistController::class, 'toggleFavorite'])->name('api.outfits.favorite');

    Route::post('/wardrobe/starter-pack', [WardrobeController::class, 'loadStarterPack'])->name('wardrobe.starter');
    Route::post('/api/wardrobe/analyze', [WardrobeController::class, 'analyzeImage'])->name('api.wardrobe.analyze');
});

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');
});

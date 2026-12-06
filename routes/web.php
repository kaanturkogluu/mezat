<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProductImageController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\CatalogController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('catalog.index'))->name('home');
Route::get('/urunler', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/urun/{product:slug}', [CatalogController::class, 'show'])->name('catalog.show');

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::middleware('guest')->group(function (): void {
        Route::get('/giris', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/giris', [AuthController::class, 'login'])->name('login.store');
    });

    Route::middleware('auth')->group(function (): void {
        Route::post('/cikis', [AuthController::class, 'logout'])->name('logout');

        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/urunler', [ProductController::class, 'index'])->name('products.index');
        Route::get('/urunler/yeni', [ProductController::class, 'create'])->name('products.create');
        Route::post('/urunler', [ProductController::class, 'store'])->name('products.store');
        Route::get('/urunler/{product}/duzenle', [ProductController::class, 'edit'])->name('products.edit');
        Route::put('/urunler/{product}', [ProductController::class, 'update'])->name('products.update');
        Route::delete('/urunler/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
        Route::patch('/urunler/{product}/durum', [ProductController::class, 'quickUpdate'])->name('products.quick');

        Route::delete('/urun-gorselleri/{image}', [ProductImageController::class, 'destroy'])->name('images.destroy');
        Route::patch('/urun-gorselleri/{image}/kapak', [ProductImageController::class, 'setPrimary'])->name('images.primary');

        Route::get('/kategoriler', [CategoryController::class, 'index'])->name('categories.index');
        Route::post('/kategoriler', [CategoryController::class, 'store'])->name('categories.store');
        Route::put('/kategoriler/{category}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/kategoriler/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

        Route::get('/ayarlar', [SettingController::class, 'edit'])->name('settings.edit');
        Route::put('/ayarlar', [SettingController::class, 'update'])->name('settings.update');
    });
});

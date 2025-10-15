<?php

use App\Http\Controllers\Api\BookPackageController;
use App\Http\Controllers\Api\ProductCheckoutController;
use App\Http\Controllers\Api\ServiceBookingController;
use App\Http\Controllers\Web\Frontend\HomeController;
use App\Http\Controllers\Web\Frontend\PageController;
use App\Http\Controllers\Web\Frontend\ResetController;
use Illuminate\Support\Facades\Route;

// ! Route for Reset Database and Optimize Clear
Route::get('/reset', [ResetController::class, 'RunMigrations'])->name('reset');
Route::get('/composer', [ResetController::class, 'composer'])->name('composer');
Route::get('/migrate', [ResetController::class, 'migrate'])->name('migrate');
Route::get('/storage', [ResetController::class, 'storage'])->name('storage');

// ! Route for Landing Page
Route::get('/', [HomeController::class, 'index'])->name('welcome');

// Dynamic Page
Route::get('/page/privacy-and-policy', [PageController::class, 'privacyAndPolicy'])->name('dynamicPage.privacyAndPolicy');

// product

Route::get('/product-checkout-success',[ProductCheckoutController::class,'productCheckoutSuccess'])->name('product.checkout.success');
Route::get('/product-checkout-cancel',[ProductCheckoutController::class,'productCheckoutCancel'])->name('product.checkout.cancel');

Route::get('/service-checkout-success',[ServiceBookingController::class,'serviceCheckoutSuccess'])->name('service.checkout.success');
Route::get('/service-checkout-cancel',[ServiceBookingController::class,'serviceCheckoutCancel'])->name('service.checkout.cancel');

Route::get('/package-checkout-success',[BookPackageController::class,'packageCheckoutSuccess'])->name('package.checkout.success');
Route::get('/package-checkout-cancel',[BookPackageController::class,'packageCheckoutCancel'])->name('package.checkout.cancel');
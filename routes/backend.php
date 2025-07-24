<?php

use App\Http\Controllers\Web\Backend\About\AboutController;
use App\Http\Controllers\Web\Backend\Blog\BlogController;
use App\Http\Controllers\Web\Backend\Category\CategoryController;
use App\Http\Controllers\Web\Backend\CMS\BannerController;
use App\Http\Controllers\Web\Backend\DashboardController;
use App\Http\Controllers\Web\Backend\FaqController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

//FAQ Routes
Route::controller(FaqController::class)->group(function () {
    Route::get('/faqs', 'index')->name('admin.faqs.index');
    Route::get('/faqs/create', 'create')->name('admin.faqs.create');
    Route::post('/faqs/store', 'store')->name('admin.faqs.store');
    Route::get('/faqs/edit/{id}', 'edit')->name('admin.faqs.edit');
    Route::post('/faqs/update/{id}', 'update')->name('admin.faqs.update');
    Route::post('/faqs/status/{id}', 'status')->name('admin.faqs.status');
    Route::post('/faqs/destroy/{id}', 'destroy')->name('admin.faqs.destroy');
});


Route::name('admin.cms.')->prefix('/cms')->group(function(){
    Route::resource('/banner',BannerController::class)->names('banner');
    Route::post('/banner/status_change/{id}',[BannerController::class,'change_status'])->name('banner.status_change');

    //About page cms routes
    Route::controller(AboutController::class)->prefix('/about')->name('about.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/how_works', 'updateHowWork')->name('how_works.update');
        Route::post('/beginning', 'updateBeginning')->name('beginning.update');
        Route::post('/vision', 'visionUpdate')->name('vision.update');
    });
});

Route::resource('category', CategoryController::class)->names('admin.category');
Route::post('/category/status_change/{id}',[CategoryController::class,'change_status'])->name('admin.category.status_change');


//Blog  Routes
Route::resource('blog',BlogController::class)->names('admin.blog');
Route::post('/blog/status_change/{id}',[BlogController::class,'change_status'])->name('admin.blog.status_change');



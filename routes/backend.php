<?php

use App\Http\Controllers\Api\ProductCheckoutController;
use App\Http\Controllers\Web\Backend\About\AboutController;
use App\Http\Controllers\Web\Backend\AfterBeforeCategory\AfterBeforeCategoryController;
use App\Http\Controllers\Web\Backend\AfterBeforeController;
use App\Http\Controllers\Web\Backend\AfterBeforeGallery\AfterBeforeGalleryController;
use App\Http\Controllers\Web\Backend\Availability\AvailabilityController;
use App\Http\Controllers\Web\Backend\Blog\BlogController;
use App\Http\Controllers\Web\Backend\BookingService\BookingServiceController;
use App\Http\Controllers\Web\Backend\BookPackage\BookPackageController;
use App\Http\Controllers\Web\Backend\Category\CategoryController;
use App\Http\Controllers\Web\Backend\CMS\BannerController;
use App\Http\Controllers\Web\Backend\CMS\HomeBannerController;
use App\Http\Controllers\Web\Backend\CMS\HomeWhyChooseController;
use App\Http\Controllers\Web\Backend\CMS\Navigate\NavigateController;
use App\Http\Controllers\Web\Backend\CMS\PotentialController;
use App\Http\Controllers\Web\Backend\CMS\StuffController;
use App\Http\Controllers\Web\Backend\ConditionTreat\ConditionTreatConfigController;
use App\Http\Controllers\Web\Backend\ConditionTreat\ConditionTreatController;
use App\Http\Controllers\Web\Backend\ConditionTreat\SubConditionTreatDetailsController;
use App\Http\Controllers\Web\Backend\Contact\ContactController;
use App\Http\Controllers\Web\Backend\CouponController;
use App\Http\Controllers\Web\Backend\DashboardController;
use App\Http\Controllers\Web\Backend\FaqController;
use App\Http\Controllers\Web\Backend\Package\PackageController;
use App\Http\Controllers\Web\Backend\ProductController;
use App\Http\Controllers\Web\Backend\ProductOrder\ProductOrderController;
use App\Http\Controllers\Web\Backend\Service\ServiceController;
use App\Http\Controllers\Web\Backend\SubService\SubServiceController;
use App\Http\Controllers\Web\Backend\SubServiceDetails\SubServiceDetailsController;
use App\Http\Controllers\Web\Backend\Testimonial\TestimonialController;
use App\Http\Controllers\Web\Backend\TimeSlot\TimeSlotController;
use App\Http\Controllers\Web\Backend\Treatment\TreatmentController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

// FAQ Routes
Route::controller(FaqController::class)->group(function () {
    Route::get('/faqs', 'index')->name('admin.faqs.index');
    Route::get('/faqs/create', 'create')->name('admin.faqs.create');
    Route::post('/faqs/store', 'store')->name('admin.faqs.store');
    Route::get('/faqs/edit/{id}', 'edit')->name('admin.faqs.edit');
    Route::post('/faqs/update/{id}', 'update')->name('admin.faqs.update');
    Route::post('/faqs/status/{id}', 'status')->name('admin.faqs.status');
    Route::post('/faqs/destroy/{id}', 'destroy')->name('admin.faqs.destroy');
});

Route::name('admin.cms.')->prefix('/cms')->group(function () {
    Route::resource('/banner', BannerController::class)->names('banner');
    Route::post('/banner/status_change/{id}', [BannerController::class, 'change_status'])->name('banner.status_change');

    // About page cms routes
    Route::controller(AboutController::class)->prefix('/about')->name('about.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/how_works', 'updateHowWork')->name('how_works.update');
        Route::post('/beginning', 'updateBeginning')->name('beginning.update');
        Route::post('/vision', 'visionUpdate')->name('vision.update');
        Route::post('/doctor', 'doctorUpdate')->name('doctor.update');
    });
    Route::controller(PotentialController::class)->prefix('/potential')->name('potential.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/update', 'update')->name('update');
    });
    Route::controller(HomeWhyChooseController::class)->prefix('/home-why-choose')->name('home-why-choose.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/update', 'update')->name('update');
    });
    Route::controller(StuffController::class)->prefix('/stuff')->name('stuff.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/update', 'update')->name('update');
    });
    Route::controller(NavigateController::class)->prefix('/navigate')->name('navigate.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/update', 'update')->name('update');
    });

    Route::controller(AfterBeforeController::class)->prefix('/after-before')->name('after-before.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/store', 'store')->name('store');
        Route::get('/edit/{id}', 'edit')->name('edit');
        Route::post('/update/{id}', 'update')->name('update');
        Route::get('/delete/{id}', 'destroy')->name('destroy');
        Route::post('/change_status/{id}', 'changStatus')->name('change_status');

        Route::post('/content', 'content')->name('content');
    });

     Route::controller(HomeBannerController::class)->prefix('/home/banner')->name('home.banner.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/store', 'store')->name('store');
        Route::get('/edit/{id}', 'edit')->name('edit');
        Route::post('/update/{id}', 'update')->name('update');
        Route::get('/delete/{id}', 'destroy')->name('destroy');
        Route::post('/change_status/{id}', 'changStatus')->name('change_status');

        Route::post('/content', 'content')->name('content');
    });
});

Route::resource('category', CategoryController::class)->names('admin.category');
Route::post('/category/status_change/{id}', [CategoryController::class, 'change_status'])->name('admin.category.status_change');

// Blog  Routes
Route::resource('blog', BlogController::class)->names('admin.blog');
Route::post('/blog/status_change/{id}', [BlogController::class, 'change_status'])->name('admin.blog.status_change');
// service Controller

Route::controller(ServiceController::class)->prefix('/service')->name('admin.service.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/create', 'create')->name('create');
    Route::post('/store', 'store')->name('store');
    Route::get('/edit/{id}', 'edit')->name('edit');
    Route::get('/edit-sub-service/{id}', 'editSubService')->name('edit-subservice');
    Route::post('/update-sub-service/{id}', 'updateSubService')->name('update-subservice');
    Route::get('/delete-sub-service/{id}', 'deleteSubService')->name('delete-subservice');
    Route::post('/update/{id}', 'update')->name('update');
    Route::post('/status/{id}', 'statusChange')->name('status_change');
    Route::post('/destroy/{id}', 'destroy')->name('destroy');
});

Route::controller(SubServiceController::class)->prefix('/subservice')->name('admin.subservice.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/edit/{id}', 'edit')->name('edit');
    Route::post('/update/{id}', 'update')->name('update');
    Route::get('/subservice-config/{id}', 'subserviceConfig')->name('subservice-config');
});

Route::controller(SubServiceDetailsController::class)->prefix('/subservice-details')->name('admin.subservice-details.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/edit/{id}', 'edit')->name('edit');
    Route::post('/update/{id}', 'update')->name('update');
    Route::get('/subservice-details/{id}', 'subserviceDetails')->name('subservice-details');

    Route::get('/edit-service-faq/{id}', 'editServiceFaq')->name('edit-service-faq');
    Route::post('/update-service-faq/{id}', 'updateServiceFaq')->name('update-service-faq');
    Route::get('/delete-service-faq/{id}', 'deleteServiceFaq')->name('delete-service-faq');

    Route::get('/edit-service-type/{id}', 'editServiceType')->name('edit-service-type');
    Route::post('/update-service-type/{id}', 'updateServiceType')->name('update-service-type');
    Route::get('/delete-service-type/{id}', 'deleteServiceType')->name('delete-service-type');

    Route::get('/edit-benefit/{id}', 'editBenefit')->name('edit-benefit');
    Route::post('/update-benefit/{id}', 'updateBenefit')->name('update-benefit');
    Route::get('/delete-benefit/{id}', 'deleteBenefit')->name('delete-benefit');

    Route::get('/edit-candidate/{id}', 'editCandidate')->name('edit-candidate');
    Route::post('/update-candidate/{id}', 'updateCandidate')->name('update-candidate');
    Route::get('/delete-candidate/{id}', 'deleteCandidate')->name('delete-candidate');

    Route::get('/edit-procedure/{id}', 'editProcedure')->name('edit-procedure');
    Route::post('/update-procedure/{id}', 'updateProcedure')->name('update-procedure');
    Route::get('/delete-procedure/{id}', 'deleteProcedure')->name('delete-procedure');

    Route::get('/edit-result/{id}', 'editResult')->name('edit-result');
    Route::post('/update-result/{id}', 'updateResult')->name('update-result');
    Route::get('/delete-result/{id}', 'deleteResult')->name('delete-result');

    Route::get('/edit-option/{id}', 'editOption')->name('edit-option');
    Route::post('/update-option/{id}', 'updateOption')->name('update-option');
    Route::get('/delete-option/{id}', 'deleteOption')->name('delete-option');

    Route::get('/edit-testimonial/{id}', 'editTestimonial')->name('edit-testimonial');
    Route::post('/update-testimonial/{id}', 'updateTestimonial')->name('update-testimonial');
    Route::get('/delete-testimonial/{id}', 'deleteTestimonial')->name('delete-testimonial');

    Route::get('/edit-treatment/{id}', 'editTreatment')->name('edit-treatment');
    Route::post('/update-treatment/{id}', 'updateTreatment')->name('update-treatment');
    Route::get('/delete-treatment/{id}', 'deleteTreatment')->name('delete-treatment');

    Route::get('/edit-technology/{id}', 'editTechnology')->name('edit-technology');
    Route::post('/update-technology/{id}', 'updateTechnology')->name('update-technology');
    Route::get('/delete-technology/{id}', 'deleteTechnology')->name('delete-technology');

});

Route::controller(ConditionTreatController::class)->prefix('/condition-treat')->name('admin.condition-treat.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/create', 'create')->name('create');
    Route::post('/store', 'store')->name('store');
    Route::get('/edit/{id}', 'edit')->name('edit');
    Route::post('/update/{id}', 'update')->name('update');
    Route::post('/delete/{id}', 'delete')->name('destroy');

    Route::get('/edit-sub-condition-treat/{id}', 'editSubConditionTreat')->name('edit-sub-condition-treat');
    Route::post('/update-sub-condition-treat/{id}', 'updateSubConditionTreat')->name('update-sub-condition-treat');
    Route::get('/delete-sub-condition-treat/{id}', 'deleteSubConditionTreat')->name('delete-sub-condition-treat');
});

Route::controller(ConditionTreatConfigController::class)->prefix('/condition-treat-config')->name('admin.condition-treat-config.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/create', 'create')->name('create');
    Route::post('/store', 'store')->name('store');
    Route::get('/edit/{id}', 'edit')->name('edit');
    Route::post('/update/{id}', 'update')->name('update');
    Route::get('/show/{id}', 'show')->name('show');
});

Route::controller(SubConditionTreatDetailsController::class)->prefix('/sub-condition-treat-details')->name('admin.sub-condition-treat-details.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/edit/{id}', 'edit')->name('edit');
    Route::post('/update/{id}', 'update')->name('update');
    Route::post('/delete/{id}', 'delete')->name('destroy');
});

Route::controller(ProductController::class)->prefix('/product')->name('admin.product.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/create', 'create')->name('create');
    Route::post('/store', 'store')->name('store');
    Route::get('/edit/{id}', 'edit')->name('edit');
    Route::post('/update/{id}', 'update')->name('update');
    Route::post('/status/{id}', 'statusChange')->name('status_change');
    Route::delete('/destroy/{id}', 'destroy')->name('destroy');
    Route::get('/product-benefit-delete/{id}', 'productBenefitDelete')->name('product-benefit-delete');
    Route::get('/product-benefit-edit/{id}', 'productBenefitEdit')->name('product-benefit-edit');
    Route::post('/product-benefit-update/{id}', 'productBenefitUpdate')->name('product-benefit-update');
});

Route::controller(AfterBeforeCategoryController::class)->prefix('/after-before-category')->name('admin.after-before-category.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/create', 'create')->name('create');
    Route::post('/store', 'store')->name('store');
    Route::get('/edit/{id}', 'edit')->name('edit');
    Route::post('/update/{id}', 'update')->name('update');
    Route::post('/status/{id}', 'statusChange')->name('status_change');
    Route::delete('/destroy/{id}', 'destroy')->name('destroy');
});

Route::controller(AfterBeforeGalleryController::class)->prefix('/after-before-gallery')->name('admin.after-before-gallery.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/create', 'create')->name('create');
    Route::post('/store', 'store')->name('store');
    Route::get('/edit/{id}', 'edit')->name('edit');
    Route::post('/update/{id}', 'update')->name('update');
    Route::post('/status/{id}', 'statusChange')->name('status_change');
    Route::delete('/destroy/{id}', 'destroy')->name('destroy');
});

Route::controller(TestimonialController::class)->prefix('/testimonial')->name('admin.testimonial.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/create', 'create')->name('create');
    Route::post('/store', 'store')->name('store');
    Route::get('/edit/{id}', 'edit')->name('edit');
    Route::post('/update/{id}', 'update')->name('update');
    Route::post('/status/{id}', 'statusChange')->name('status_change');
    Route::delete('/destroy/{id}', 'destroy')->name('destroy');
});

Route::resource('/coupon', CouponController::class)->names('admin.coupon');

Route::controller(ContactController::class)->prefix('/contact')->name('admin.contact.')->group(function () {
    Route::get('/contact-lists', 'index')->name('index');
    Route::get('/contact/{id}/show', 'show')->name('show');
    Route::delete('/contact/{id}/delete', 'destroy')->name('destroy');
});



//treatment
Route::controller(TreatmentController::class)->prefix('/treatment')->name('admin.treatment.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/create', 'create')->name('create');
    Route::post('/store', 'store')->name('store');
    Route::get('/edit/{id}', 'edit')->name('edit');
    Route::put('/update/{id}', 'update')->name('update');
    Route::post('/status/{id}', 'statusChange')->name('status_change');
    Route::delete('/destroy/{id}', 'destroy')->name('destroy');
});


Route::resource('package', PackageController::class)->names('admin.package');
Route::post('/package/status_change/{id}', [PackageController::class, 'change_status'])->name('admin.package.status_change');
Route::get("/package/treatment/{id}",[PackageController::class,'getTreatment'])->name('admin.package.treatment');

Route::controller(ProductOrderController::class)->prefix('/product-order')->name('admin.product-order.')->group(function () {
   Route::get('/', 'index')->name('index');
   Route::get("/edit/{id}",'edit')->name('edit');
   Route::put("/update/{id}",'update')->name('update');
   Route::delete("/destroy/{id}",'destroy')->name('destroy');
});


Route::resource('/time-slot', TimeSlotController::class)->names('admin.time-slot');
Route::resource('/availability', AvailabilityController::class)->names('admin.availability');
Route::resource('/booking', BookingServiceController::class)->names('admin.booking');
Route::resource('/book-package', BookPackageController::class)->names('admin.book-package');

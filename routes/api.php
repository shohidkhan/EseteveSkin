<?php

use App\Http\Controllers\Api\AfterBefore\AfterBeforeGalleryController;
use App\Http\Controllers\Api\Auth\LoginController;
use App\Http\Controllers\Api\Auth\RegisterController;
use App\Http\Controllers\Api\Blo\BlogController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\BookPackageController;
use App\Http\Controllers\Api\Cart\CartController;
use App\Http\Controllers\Api\CMS\HomeController;
use App\Http\Controllers\Api\ConditionTreat\ConditionTreatController;
use App\Http\Controllers\Api\ContactController;
use App\Http\Controllers\Api\DynamicPageController;
use App\Http\Controllers\Api\FaqController;
use App\Http\Controllers\Api\PackageController;
use App\Http\Controllers\Api\ProductCheckoutController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\ServiceBookingController;
use App\Http\Controllers\Api\ServiceContent\ServiceContentController;
use App\Http\Controllers\Api\SitesettingController;
use App\Http\Controllers\Api\SocialAuthController;
use App\Http\Controllers\Api\SocialLinkController;
use App\Http\Controllers\Api\SystemSettingController;
use App\Http\Controllers\Api\Testimonial\TestimonialController;
use App\Http\Controllers\Api\TreatmentController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

// Social Login
Route::post('/social-login', [SocialAuthController::class, 'socialLogin']);

// Register API
Route::controller(RegisterController::class)->prefix('users/register')->group(function () {
    // User Register
    Route::post('/', 'userRegister');

    // Verify OTP
    Route::post('/otp-verify', 'otpVerify');

    // Resend OTP
    Route::post('/otp-resend', 'otpResend');
});

// Login API
Route::controller(LoginController::class)->prefix('users/login')->group(function () {

    // User Login
    Route::post('/', 'userLogin');

    // Verify Email
    Route::post('/email-verify', 'emailVerify');

    // Resend OTP
    Route::post('/otp-resend', 'otpResend');

    // Verify OTP
    Route::post('/otp-verify', 'otpVerify');

    // Reset Password
    Route::post('/reset-password', 'resetPassword');
});

Route::controller(SitesettingController::class)->group(function () {
    Route::get('/site-settings', 'siteSettings');
});

// Dynamic Page
Route::controller(DynamicPageController::class)->group(function () {
    Route::get('/dynamic-pages', 'dynamicPages');
    Route::get('/dynamic-pages/single/{slug}', 'single');
});

// Social Links
Route::controller(SocialLinkController::class)->group(function () {
    Route::get('/social-links', 'socialLinks');
});

// FAQ APIs
Route::controller(FaqController::class)->group(function () {
    Route::get('/faq/all', 'FaqAll');
});

Route::group(['middleware' => ['jwt.verify']], function () {

    Route::controller(UserController::class)->prefix('users')->group(function () {
        Route::get('/data', 'userData');
        Route::post('/data/update', 'userUpdate');
        Route::post('/password/change', 'passwordChange');
        Route::post('/logout', 'logoutUser');
        Route::delete('/delete', 'deleteUser');
    });

    Route::controller(CartController::class)->group(function () {
        Route::get('/carts', 'index');
        Route::post('/add-cart', 'store');
        Route::post('/update-cart/{id}', 'update');
        Route::post('/delete-cart/{id}', 'destroy');
        Route::post("/coupon-apply", "applyCoupon");
    });


    Route::controller(ProductCheckoutController::class)->group(function () {
       Route::post("/product/checkout", "productCheckout");
    });




    Route::controller(BookingController::class)->group(function () {
        Route::post('/booking', 'booking');
    });

    Route::controller(ServiceBookingController::class)->group(function () {
        Route::post("/checkout-service", "serviceCheckout");
    });

    Route::controller(BookPackageController::class)->group(function(){
        Route::post("/checkout-package", "packageCheckout");
    });
});

Route::get('/cms/home', [HomeController::class, 'index']);

Route::get('/condition-treats', [ConditionTreatController::class, 'index']);
Route::get('/sub-condition-treats/{slug}', [ConditionTreatController::class, 'getSubConditionTreats']);
Route::get('/services', [ServiceContentController::class, 'index']);
Route::get('/sub-service-details/{slug}', [ServiceContentController::class, 'getSubServiceDetails']);
Route::get('/blogs', [BlogController::class, 'index']);
Route::get('/blog-details/{id}', [BlogController::class, 'getBlogDetails']);

Route::get('/after-before-categories', [AfterBeforeGalleryController::class, 'index']);
Route::get('/after-before-galleries/{id}', [AfterBeforeGalleryController::class, 'getAfterBeforeGalleries']);
Route::get('/after-before-single-image/{id}', [AfterBeforeGalleryController::class, 'getAfterBeforeSingleImage']);
Route::get('/testimonials', [TestimonialController::class, 'index']);

Route::post('/contact-us', [ContactController::class, 'contactUs']);

Route::get("/system-settings",[SystemSettingController::class,'index']);
Route::get("/social-media",[SystemSettingController::class,'socialMedia']);
Route::get("/categories",[TreatmentController::class,'index']);
Route::get("/treatments",[TreatmentController::class,'treatments']);
Route::get("/treatment/{id}",[TreatmentController::class,'singleTreatment']);
Route::get("/availability-slot/{treatment_id}/{date}",[TreatmentController::class,'availabilitySlot']);
Route::get("/packages",[PackageController::class,'index']);
Route::get("/package/{id}/details",[PackageController::class,'getDetails']);


 Route::get("/product",[ProductController::class,'index']);

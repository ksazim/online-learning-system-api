<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\Website\BannerController;
use App\Http\Controllers\Api\Website\BlogController;
use App\Http\Controllers\Api\Website\FaqController;
use App\Http\Controllers\Api\Website\TestimonialController;
use App\Http\Controllers\Api\Website\ProductController;
use App\Http\Controllers\Api\Website\ServiceController;
use App\Http\Controllers\Api\Website\TeamController;
use App\Http\Controllers\Api\Website\ContactController;
use App\Http\Controllers\Api\Website\SettingsController;
use App\Http\Controllers\Api\Website\SubscriptionController;
use App\Http\Controllers\Api\Website\CourseController;
use App\Http\Controllers\Api\Admin\CategoryController;

Route::get('/', function () {
    return "Welcome to Online Education Portal !";
});

Route::get('/test-mail', function () {
    Mail::raw('Mail is working!', function ($msg) {
        $msg->to('your@email.com')
            ->subject('Test Mail');
    });
});

// Route::prefix('admin')->group(function () {
//     require __DIR__ . '/admin_api.php';
// });

// Banner
Route::prefix('banner')->middleware('auth:sanctum')->group(function () {
    Route::get('/list', [BannerController::class, 'list']);
    Route::get('/single/{id}', [BannerController::class, 'single']);
    Route::post('/create', [BannerController::class, 'store']);
    Route::post('/update/{id}', [BannerController::class, 'update']);
    Route::delete('/delete/{id}', [BannerController::class, 'destroy']);
});

Route::get('/banner', [BannerController::class, 'banner']);
Route::get('/blogs', [BlogController::class, 'list']);
Route::get('/blog/{slug}', [BlogController::class, 'single']);
Route::get('/blogs-group-by-categoy', [BlogController::class, 'listGroupByCategory']);
Route::post('/contact', [ContactController::class, 'store']);
Route::get('/services', [ServiceController::class, 'list']);
Route::get('/service/{slug}', [ServiceController::class, 'single']);
Route::get('/faqs', [FaqController::class, 'list']);
Route::get('/team-members', [TeamController::class, 'list']);
Route::get('/team-member/{memberId}', [TeamController::class, 'single']);
Route::get('/products', [ProductController::class, 'list']);
Route::get('/products-group-by-categoy', [BlogController::class, 'listGroupByCategory']);
Route::get('/product/{slug}', [ProductController::class, 'single']);
Route::get('/testimonials', [TestimonialController::class, 'list']);
Route::get('/settings', [SettingsController::class, 'index']);
Route::post('/update-settings', [SettingsController::class, 'updateOrCreate']);
Route::post('/subscribe', [SubscriptionController::class, 'subscribe']);
Route::get('/active-categories', [CategoryController::class, 'activeCategories']);

Route::get('/course/{slug}', [CourseController::class, 'courseMetaInfo'])->name('course.share');
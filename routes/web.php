<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\FrontendController;

use App\Http\Controllers\Admin\{
    DashBoardController, PropertyController, LocationController, PropertyCategoryController, PropertyTypeController, NotificationController,
    ClientController, ClientDocumentController, EnquiryController,LocationEnquiryController,
    FAQsController,ProfileController,TestimonialController,SitePagesController, MediaController,
    EnquiryFollowupController, PropertyVisitController, BannerImageController, SettingController, EditorImageUploadController
};
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Frontend\ThemeController;

Route::middleware(['auth'])->post('/frontend/theme/update', [ThemeController::class, 'update'])->name('frontend.theme.update');

Route::get('/', [FrontendController::class, 'index'])->name('home');

Route::get('/sitemap.xml', [FrontendController::class, 'sitemap']);


Route::get('/aboutus', function(){
    return redirect('/about', 301);
});
Route::get('/about', [FrontendController::class, 'about'])->name('about');

Route::get('/contactus', function(){
    return redirect('/contact', 301);
});


Route::get('/contact', [FrontendController::class, 'contact'])->name('contact');
// Route::get('/contact-captcha', [FrontendController::class, 'captcha'])->name('contact.captcha');
Route::get('/contact/refresh-captcha', function () {

    $num1 = random_int(1, 20);
    $num2 = random_int(1, 20);

    session([
        'contact_captcha_num1' => $num1,
        'contact_captcha_num2' => $num2,    
    ]);

    return response()->json([
        'num1' => $num1,
        'num2' => $num2,
    ]);

})->name('contact.captcha');
Route::post('/contactus', [FrontendController::class, 'store'])->name('contact.post');

Route::get('/login', [AuthController::class, 'index'])->name('login');

// auth part
Route::post('/login', [AuthController::class, 'login'])
    ->name('login.submit');

Route::get('/forgot-password', [AuthController::class, 'forgotPassword'])
    ->name('forgotPassword');

Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])
    ->name('password.email');

Route::get('/reset-password/{token}', [AuthController::class, 'resetPasswordForm'])
    ->name('password.reset');

Route::post('/reset-password', [AuthController::class, 'resetPassword'])
    ->name('password.update');







Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/components', function (){
        return view('admin.components');
    })->name('components');

    // Tasks
    Route::get('/tasks', fn () => view('admin.tasks.index'))->name('tasks.index');


    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/{notification}/open', [NotificationController::class, 'open'])->name('notifications.open');
    Route::delete('/notifications/{notification}', [NotificationController::class, 'destroy'])->name('notifications.destroy');
    Route::post('/notifications/mark-seen-all', [NotificationController::class, 'markSeenAll'])->name('notifications.mark-seen-all');

    // Properties (your existing routes)
    Route::get('/properties', [PropertyController::class, 'index'])->name('properties.index');
    Route::get('/properties/data', [PropertyController::class, 'data'])->name('properties.data');
    Route::get('/properties/edit/{id}', [PropertyController::class, 'edit'])->name('properties.edit');
    Route::post('/properties', [PropertyController::class, 'store'])->name('properties.store');
    Route::delete('/properties/delete', [PropertyController::class, 'destroy'])->name('properties.delete');
    Route::get('/properties/types/{category}', [PropertyController::class, 'types'])->name('properties.types');


    Route::get('location', [LocationController::class, 'index'])->name('location.index');
    Route::post('location', [LocationController::class, 'store'])->name('location.store');
    Route::get('location/{id}', [LocationController::class, 'edit'])->name('location.edit');
    Route::delete('location', [LocationController::class, 'delete'])->name('location.delete');

    // Property Management
    Route::get('property-categories', [PropertyCategoryController::class, 'index'])->name('categories.index');
    Route::get('categories/{id}', [PropertyCategoryController::class, 'edit'])->name('categories.edit');
    Route::post('property-categories', [PropertyCategoryController::class, 'store'])->name('categories.store');
    Route::delete('property-categories', [PropertyCategoryController::class, 'destroy'])->name('categories.delete');



    Route::resource('property-types', PropertyTypeController::class)->except('show');

    // Client Management
    Route::resource('clients', ClientController::class);
    Route::resource('client-documents', ClientDocumentController::class)->except('show');

    // Enquiry Management
    
    Route::get('enquiries', [EnquiryController::class, 'index'])->name('enquiries.index');
    Route::get('enquiries/{id}', [EnquiryController::class, 'show'])->name('enquiries.show');
    Route::post('update-enquiries', [EnquiryController::class, 'updateStatus'])->name('enquiries.update-status');

    Route::get('location-enquiries', [LocationEnquiryController::class, 'index'])->name('location-enquiries.index');
    Route::get('location-enquiries/{id}', [LocationEnquiryController::class, 'show'])->name('location-enquiries.show');
    Route::post('update-location-enquiries', [LocationEnquiryController::class, 'updateStatus'])->name('location-enquiries.update-status');


    // Banner Images Management
    Route::get('/banner-images', [BannerImageController::class, 'index'])->name('banner-images.index');
    Route::post('/banner-images', [BannerImageController::class, 'store'])->name('banner-images.store');
    Route::get('/banner-images/{id}/edit', [BannerImageController::class, 'edit'])->name('banner-images.edit');
    Route::delete('/banner-images/{id}', [BannerImageController::class, 'destroy'])->name('banner-images.destroy');


    // faqs
    Route::get('/faqs', [FAQsController::class, 'index'])->name('faqs.index');
    Route::get('/faqs/edit/{id}', [FAQsController::class, 'edit'])->name('faqs.edit');
    Route::post('/faqs/store', [FAQsController::class, 'store'])->name('faqs.store');
    Route::delete('/faqs/delete', [FAQsController::class, 'destroy'])->name('faqs.delete');


    // testimonials
    Route::get('/testimonials', [TestimonialController::class, 'index'])->name('testimonials.index');
    Route::get('/testimonials/edit/{id}', [TestimonialController::class, 'edit'])->name('testimonials.edit');
    Route::post('/testimonials/store', [TestimonialController::class, 'store'])->name('testimonials.store');
    Route::delete('/testimonials/delete', [TestimonialController::class, 'destroy'])->name('testimonials.delete');


    // media
    Route::get('/media', [MediaController::class, 'index'])->name('media.index');
    Route::post('/media/folder', [MediaController::class, 'storeFolder'])->name('media.folder.store');
    Route::put('/media/folder/{id}', [MediaController::class, 'renameFolder'])->name('media.folder.rename');
    Route::delete('/media/folder/{id}', [MediaController::class, 'media.deleteFolder'])->name('media.folder.delete');
    Route::post('/media/upload', [MediaController::class, 'upload'])->name('media.upload');
    Route::put('/media/file/{id}', [MediaController::class, 'renameFile'])->name('media.file.rename');
    Route::patch('/media/file/{id}/move', [MediaController::class, 'moveFile'])->name('media.file.move');
    Route::delete('/media/file/{id}', [MediaController::class, 'deleteFile'])->name('media.file.delete');

    // Settings
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');

    // site pages
    Route::get('site-pages', [SitePagesController::class, 'index'])->name('site-pages.index');
    Route::post('site-pages', [SitePagesController::class, 'store'])->name('site-pages.store');
    Route::get('site-pages/{id}', [SitePagesController::class, 'edit'])->name('site-pages.edit');
    Route::delete('site-pages', [SitePagesController::class, 'destroy'])->name('site-pages.delete');


    Route::post('/editor-image-upload', [EditorImageUploadController::class, 'store'])->name('editor.image-upload');

    // profile
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/update-password', [ProfileController::class, 'updatePassword'])->name('profile.update-password');
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});



Route::get('/type/{listingtype}', [FrontendController::class, 'properties'])->name('properties');
Route::get('/properties-search', [FrontendController::class, 'properties'])->name('properties.search');
Route::get('/{listingtype}/{slug}', [FrontendController::class, 'properties_show'])->name('properties.show');
Route::post('/properties/{property}/enquiry', [FrontendController::class, 'property_store'])->middleware('throttle:5,1')->name('property.enquiry.store');
Route::post('/locations/{location}/enquiry', [FrontendController::class, 'location_store'])->middleware('throttle:5,1')->name('location.enquiry.store');

// locations
Route::get('/{slug}', [FrontendController::class, 'resolveSlug'])->name('slug.resolve');

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\TouristPlaceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DestinationController;
use App\Http\Controllers\HomeController;
use App\Models\TouristPlace;

use App\Http\Controllers\PackageController;
use App\Http\Controllers\Admin\PackageController as AdminPackageController;

use App\Http\Controllers\User\ProfileController;

use App\Http\Controllers\PackagePaymentController;

use App\Http\Controllers\BookingPaymentController;


use App\Http\Controllers\Auth\PasswordResetController;


Route::get('/mail-test-8f3k2', function () {
    try {
        Mail::raw('SMTP test from Beyond Drive+', fn ($m) =>
            $m->to('support@beyonddriveplus.com')->subject('SMTP test'));
        return 'Mail sent OK';
    } catch (\Throwable $e) {
        return 'ERROR: ' . $e->getMessage();
    }
});


Route::get('/forgot-password', [PasswordResetController::class, 'showForgot'])->name('password.request');
Route::post('/forgot-password', [PasswordResetController::class, 'sendLink'])->middleware('throttle:6,1')->name('password.email');
Route::get('/reset-password/{token}', [PasswordResetController::class, 'showReset'])->name('password.reset');
Route::post('/reset-password', [PasswordResetController::class, 'reset'])->name('password.update');


Route::get('/package-bookings/{booking}/pay', [PackagePaymentController::class, 'pay'])->name('packages.pay');
Route::post('/package-bookings/{booking}/verify', [PackagePaymentController::class, 'verify'])->name('packages.pay.verify');
Route::get('/package-bookings/{booking}/success', [PackagePaymentController::class, 'success'])->name('packages.pay.success');
/*
|--------------------------------------------------------------------------
| Packages (Public)
|--------------------------------------------------------------------------
*/

Route::get('/packages/{package}/book', [PackageController::class, 'book'])->name('packages.book');
Route::post('/packages/{package}/book', [PackageController::class, 'bookStore'])->name('packages.book.store');


Route::get('/packages', [PackageController::class, 'index'])->name('packages');
Route::get('/packages/{package}', [PackageController::class, 'show'])->name('packages.show');
Route::post('/packages/{package}/enquiry', [PackageController::class, 'enquiry'])->name('packages.enquiry');


/*
|--------------------------------------------------------------------------
| Profile (Logged-in users)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // 1) My Profile - profile + trips dekhne ke liye
    Route::get('/my-profile', [ProfileController::class, 'index'])
        ->name('profile.index');

    // 2) Complete / Edit Profile - form dikhana
    Route::get('/profile/edit', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    // 3) Save Profile - form save karna
    Route::put('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    // 4) Password change
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])
        ->name('profile.password');
});


/*
|--------------------------------------------------------------------------
| Public Pages
|--------------------------------------------------------------------------
*/

// Home
Route::get('/', [HomeController::class, 'index'])
    ->name('home');

// Destinations
Route::get('/destinations', [DestinationController::class, 'index'])
    ->name('destinations');

// Destination Details
Route::get('/destinations/{touristPlace}', function (TouristPlace $touristPlace) {
    return view('destination-show', compact('touristPlace'));
})->name('destination.show');

// PDF Download - logged-in users only
Route::get(
    '/tourist-places/{touristPlace}/download-pdf',
    [TouristPlaceController::class, 'downloadPdf']
)->middleware('auth')->name('tourist-places.pdf.download');

// About
Route::view('/about', 'about')->name('about');

// Blog
Route::view('/blog', 'blog')->name('blog');

// Contact
Route::view('/contact', 'contact')->name('contact');

// Terms & Conditions
Route::view('/terms', 'terms')->name('terms');


/*
|--------------------------------------------------------------------------
| Guest Only: Login / Register
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.submit');

});


/*
|--------------------------------------------------------------------------
| Authenticated User Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::get('/booking/{touristPlace}', [BookingController::class, 'create'])
        ->name('booking');

    Route::post('/booking/{touristPlace}', [BookingController::class, 'store'])
        ->name('booking.store');

    // Razorpay payment (destination booking)
    Route::get('/booking-payment/{booking:public_id}', [BookingPaymentController::class, 'pay'])
        ->name('booking.pay');

    Route::post('/booking-payment/{booking:public_id}/verify', [BookingPaymentController::class, 'verify'])
        ->name('booking.pay.verify');

    Route::get('/booking-payment/{booking:public_id}/success', [BookingPaymentController::class, 'success'])
        ->name('booking.pay.success');

});

/*
|--------------------------------------------------------------------------
| Admin Login Page
|--------------------------------------------------------------------------
*/

Route::view('/admin/login', 'admin.login')
    ->name('admin.login');


/*
|--------------------------------------------------------------------------
| Admin Booking Routes
|--------------------------------------------------------------------------
*/



Route::get('/admin/bookings', [BookingController::class, 'adminIndex'])
    ->name('admin.bookings.index');

Route::get('/admin/bookings/{booking}/edit', [BookingController::class, 'edit'])
    ->name('admin.bookings.edit');

Route::put('/admin/bookings/{booking}', [BookingController::class, 'update'])
    ->name('admin.bookings.update');

Route::delete('/admin/bookings/{booking}', [BookingController::class, 'adminDestroy'])
    ->name('admin.bookings.destroy');


/*
|--------------------------------------------------------------------------
| Admin: Tourist Places + Packages
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::resource(
            'tourist-places',
            TouristPlaceController::class
        );

        // Packages (admin.packages.index / create / store / edit / update / destroy)
        Route::resource(
            'packages',
            AdminPackageController::class
        )->except(['show']);

        // NEW: tick = user ko 100 coins dena / untick = hatana
        // (method: App\Http\Controllers\Admin\PackageController@toggle)
        Route::post(
            'package-bookings/{packageBooking}/toggle',
            [AdminPackageController::class, 'toggle']
        )->name('package-bookings.toggle');

    });


/*
|--------------------------------------------------------------------------
| Storage files
|--------------------------------------------------------------------------
*/

Route::get('/storage/{path}', function (string $path) {
    foreach (['app/public', 'app/private'] as $dir) {
        $base = realpath(storage_path($dir));
        $file = $base ? realpath($base . DIRECTORY_SEPARATOR . $path) : false;

        if ($file && str_starts_with($file, $base) && is_file($file)) {
            return response()->file($file);
        }
    }
    abort(404);
})->where('path', '.*');
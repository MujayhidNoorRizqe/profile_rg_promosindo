<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminAuthController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES (TANPA CONTROLLER)
|--------------------------------------------------------------------------
| Menggunakan view: resources/views/public/pages/...
|
*/
Route::view('/', 'public.pages.home')->name('home');
Route::view('/services', 'public.pages.services')->name('services');
Route::view('/about', 'public.pages.about')->name('about');
Route::view('/contact', 'public.pages.contact')->name('contact');


/*
|--------------------------------------------------------------------------
| ADMIN AUTH ROUTES
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->group(function () {

    // login
    Route::get('/login', [AdminAuthController::class, 'showLogin'])
        ->name('admin.login');

    Route::post('/login', [AdminAuthController::class, 'login'])
        ->name('admin.login.submit');

    // logout
    Route::post('/logout', [AdminAuthController::class, 'logout'])
        ->name('admin.logout');

    /*
    |--------------------------------------------------------------------------
    | ADMIN PROTECTED AREA
    |--------------------------------------------------------------------------
    */
    Route::middleware('admin')->group(function () {

        Route::get('/', function () {
            return view('admin.dashboard');
        })->name('admin.dashboard');

    });

});

<?php

use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\SessionController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\RestaurantController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect(auth()->check() ? route('homepage') : route('login')));

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'create']);
    Route::post('/register', [RegisterController::class, 'store']);

    Route::get('/login', [SessionController::class, 'create'])->name('login');
    Route::post('/login', [SessionController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::delete('/logout', [SessionController::class, 'destroy'])->name('logout');

    Route::get('/homepage', function () {
        return view('homepage', [
            'restaurants' => auth()->user()->restaurant,
        ]);
    })->name('homepage');

    // Restaurants
    Route::get('/restaurant', [RestaurantController::class, 'create']);
    Route::post('/restaurant', [RestaurantController::class, 'store']);
    Route::get('/restaurant/{restaurant}', [RestaurantController::class, 'edit'])->where('restaurant', '[a-z0-9-]+')->name('restaurant.edit');
    Route::patch('/restaurant/{restaurant}', [RestaurantController::class, 'update'])->where('restaurant', '[a-z0-9-]+')->name('restaurant.update');
    Route::delete('/restaurant/{restaurant}', [RestaurantController::class, 'destroy'])->where('restaurant', '[a-z0-9-]+')->name('restaurant.destroy');
    Route::get('/restaurant/{restaurant}/panel', [RestaurantController::class, 'panel'])->where('restaurant', '[a-z0-9-]+')->name('panel');

    // Categories
    Route::middleware('restaurant')
        ->prefix('/restaurant/{restaurant}')
        ->where(['restaurant' => '[a-z0-9-]+'])
        ->group(function () {
            Route::resource('categories', CategoryController::class)->scoped();
        });
});

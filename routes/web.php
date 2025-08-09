<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CountryController;

Route::controller(CountryController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::post('/store', 'storeCountry')->name('store');
    Route::get('/get-countries', 'getCountries')->name('get-countries');
    Route::get('/get-country', 'getCountry')->name('get-country');
    Route::put('/update', 'updateCountry')->name('update');
    Route::post('/delete', 'deleteCountry')->name('delete');
    Route::post('/delete-multiple', 'deleteMultiple')->name('delete-multiple');
});

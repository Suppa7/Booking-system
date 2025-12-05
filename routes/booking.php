<?php 

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;

Route::prefix('app/booking')->middleware(['auth'])->name('app.booking.')->controller(BookController::class)->group(function () {
    Route::get('index', 'index')->name('index');
    Route::post('store', 'store')->name('store');
    Route::get('{id}/menu','menu')->name('menu');
    Route::post('{id}/store_order','store_order')->name('store_order');
    Route::get('{id}/payment','payment')->name('payment');
    Route::get('history','history')->name('history');
    Route::get('{id}/show','show')->name('show');
});
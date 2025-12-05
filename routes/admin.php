<?php 

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;

Route::prefix('admin')->middleware(['auth','is_admin'])->name('admin.')->controller(AdminController::class)->group(function () {
    Route::get('index', 'index')->name('index');
    Route::get('{id}/show','show')->name('show');
    Route::put('{id}/status','status')->name('status');
    Route::delete('{id}/destory','destroy')->name('destroy');
});
<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return view('welcome');
})->name('index');

Auth::routes();


include __DIR__ . '/booking.php';
include __DIR__ . '/admin.php';

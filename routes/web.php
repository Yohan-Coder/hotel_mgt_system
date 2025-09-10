<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application.
|
*/

// Homepage route
Route::get('/', function () {
    return view('home'); // This will load resources/views/home.blade.php
});

// Static pages routes (optional, adjust URLs if needed)
Route::get('/about', function () {
    return view('pages.about'); // create resources/views/pages/about.blade.php if needed
});

Route::get('/services', function () {
    return view('pages.services');
});

Route::get('/contact', function () {
    return view('pages.contact');
});

// News routes (optional dynamic example)
Route::get('/news', function () {
    return view('pages.news.index'); // list all news
});

Route::get('/news/{id}', function ($id) {
    return view('pages.news.show', ['id' => $id]); // single news item
});

// Booking route
Route::get('/booking', function () {
    return view('pages.booking');
});

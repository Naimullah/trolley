<?php

use Illuminate\Support\Facades\Route;
// dd("test");
Route::get('/', function () {
    // dd("test",welcome);
    return view('welcome');
});

Route::view('/pages/about', 'about')->name('about');
Route::view('/pages/contact', 'about')->name('contact');
Route::view('/pages/gallary', 'about')->name('gallary');
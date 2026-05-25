<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'website.home');
Route::view('/about', 'website.about');
Route::view('/services', 'website.services');
Route::view('/products', 'website.products');
Route::view('/careers', 'website.careers');
Route::view('/blog', 'website.blog');
Route::view('/contact', 'website.contact');
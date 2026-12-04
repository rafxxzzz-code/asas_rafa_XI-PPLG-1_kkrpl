<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');
Route::view('/dataguru', 'dataguru')->name('dataguru');
Route::view('/about', 'about')->name('about');

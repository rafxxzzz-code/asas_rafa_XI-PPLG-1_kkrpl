<?php

use Illuminate\Support\Facades\Route;

    // Halaman utama langsung diarahkan ke dashboard
    Route::get('/', function () {
        return redirect()->route('dashboard');
    });

    Route::get('/dashboard', function () {
        return view('layouts.dashboard');
    })->name('dashboard');

    Route::get('/dataguru', function () {
        return view('layouts.dataguru');
    })->name('dataguru');

    Route::get('/about', function () {
        return view('layouts.about');
    })->name('about');
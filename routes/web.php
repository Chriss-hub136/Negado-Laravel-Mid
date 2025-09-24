<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProductController;

// Default Laravel route

Route::get('/', function () {

    return view('welcome');

});

// Portfolio routes

Route::get('/portfolio', [PortfolioController::class, 'index'])->name('product.home');

Route::get('/about', [PortfolioController::class, 'about'])->name('product.about');

Route::get('/projects', [PortfolioController::class, 'projects'])->name('product.projects');

Route::get('/contact', [PortfolioController::class, 'contact'])->name('product.contact');

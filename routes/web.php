<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'pages.home')->name('home');
Route::view('/about', 'pages.about')->name('about');
Route::view('/projects', 'pages.projects')->name('projects');

Route::view('/services', 'services.index')->name('services.index');
Route::get('/services/{slug}', [ServiceController::class, 'show'])->name('services.show');

Route::get('/contact', [ContactController::class, 'show'])->name('contact');
Route::post('/contact', [ContactController::class, 'send'])->middleware('throttle:5,1')->name('contact.send');

// Keep old static URLs working (e.g. /about.html, /service-kitchen.html).
Route::get('/index.html', fn () => redirect()->route('home', status: 301));
Route::get('/service-{slug}.html', fn (string $slug) => redirect()->route('services.show', $slug, 301));
Route::get('/{page}.html', fn (string $page) => redirect()->route($page === 'services' ? 'services.index' : $page, status: 301))
    ->whereIn('page', ['about', 'services', 'projects', 'contact']);

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;

// web statis
Route::get('/', function () {
    return view('page.home');
});

Route::get('/about', function () {
    return view('page.about');
});

Route::get('/publishing', function () {
    return view('page.publishing');
});

Route::get('/careers', function () {
    return view('page.careers');
})->name('careers');
Route::view('/contact', 'page.contact')->name('contact');

// web dinamis
Route::get('/project', [ProjectController::class, 'index'])->name('project.index');
Route::get('/project/{id}', [ProjectController::class, 'show'])->name('project.show');

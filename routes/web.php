<?php

use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('home.home');
})->name('home');

Route::get('/about', function () {
    return view('home.about');
})->name('about');

Route::get('/education', function () {
    return view('home.education');
})->name('education');

Route::get('/project', function () {
    return view('home.project');
})->name('project');

Route::get('/gallery', function () {
    return view('home.gallery');
})->name('gallery');

Route::get('/kontak', function () {
    return view('home.kontak');
})->name('kontak');

Route::get('/skills', function () {
    return view('home.skills');
})->name('skills');


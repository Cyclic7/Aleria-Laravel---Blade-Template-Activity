<?php

use Illuminate\Support\Facades\Route;
use App\Models\Page;

Route::get('/', function () {
    $page = Page::where('title', 'Home')->first();
    return view('pages.show', compact('page'));
});

Route::get('/about', function () {
    $page = Page::where('title', 'About')->first();
    return view('pages.show', compact('page'));
});

Route::get('/contact', function () {
    $page = Page::where('title', 'Contact')->first();
    return view('pages.show', compact('page'));
});

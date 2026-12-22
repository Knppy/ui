<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Pages for the browser tests in tests/Browser.
Route::get('/browser/{page}', fn (string $page) => view("browser.{$page}"))->whereAlphaNumeric('page');

Route::get('/browser-assets/app.js', fn () => response()->file(
    dirname(__DIR__, 2).'/build/browser/app.js',
    ['Content-Type' => 'text/javascript'],
));

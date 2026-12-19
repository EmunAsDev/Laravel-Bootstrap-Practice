<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/test', function () {
    return view('test');
});

Route::get('/modals', function () {
    return view('pages.modals');
});

Route::get('/inputs', function () {
    return view('pages.inputs');
});

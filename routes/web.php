<?php

use Illuminate\Support\Facades\Route;

Route::get('/links-ui', function () {
    return view('links');
});

Route::get('/', function () {
    return view('App');
});
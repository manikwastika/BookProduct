<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

route::get('/product', function(){
    return view('product');
});

route::get('/history', function(){
    return view('history');
});

route::get('/contact', function(){
    return view('contact');
});

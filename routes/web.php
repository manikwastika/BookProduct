<?php

use App\Models\Product;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

route::get('/product', function(){
    $product = Product::latest('created_at')->filter(request(['search', 'category', 'author']))->paginate(6)->withQueryString();
    return view('product', ['products' => $product]);
});

route::get('/product/{product:slug}', function(Product $product){
    return view('detailProduct', ['product' => $product]);
});

route::get('/history', function(){
    return view('history');
});

route::get('/contact', function(){
    return view('contact');
});

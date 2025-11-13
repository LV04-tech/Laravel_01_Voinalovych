<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/chi-siamo',function(){
    return view('aboutUs');
});

Route::get('/prodotti',function(){
    return view('ourProduct');
});


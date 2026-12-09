
<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/produit', function () {
    return view('produit');
});


Route::get('/inscription', function () {
    return view('inscription');
});


Route::get('/connection', function () {
    return view('connection');
});


Route::get('/dashbord', function () {
    return view('dashbord');
});

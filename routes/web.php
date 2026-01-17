<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('pages.home', [
//         'cars' => config('demo.cars')
//     ]);
// });

Route::get('/', function () {
    return view('pages.home');
});


Route::get('/cars', function () {
    return view('pages.cars', [
        'cars' => config('demo.cars')
    ]);
});

Route::get('/cars/{id}', function ($id) {
    $car = collect(config('demo.cars'))->firstWhere('id', $id);

    abort_if(!$car, 404);

    return view('pages.car-detail', compact('car'));
});


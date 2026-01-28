<?php

use Illuminate\Support\Facades\Route;

Route::get('home', function () {
    return view('home');
});
Route::get('service', function() {
    return view('service');
});
Route::get('contact', function() {
    return view('contact');
});

Route::get('about', function() {
    return view('about');
});
// Route::get('course_list', function() {
//     return view('course_list');
// });

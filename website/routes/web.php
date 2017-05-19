<?php

/// Public routes

/// Landing / front page
Route::get('/', function () {

    /*
    $locale = App::getLocale();
    if (App::isLocale('de')) {
        App::setLocale('de');
    } else {
        App::setLocale('en');
    }*/

    return view('welcome'); 
});

/// Map editor
Route::get('/editor', function () { return view('welcome'); });
/// Services page
Route::get('/services', function () { return view('welcome'); });
/// Contact page
Route::get('/contact', function () { return view('welcome'); });
/// Terms of service
Route::get('/terms_of_service', function () { return view('welcome'); });
/// Privacy & legal
Route::get('/privacy', function () { return view('welcome'); });

/// Login / register pages
Auth::routes();

// todo (with authentication):
    // my account page
    // my orders page

// todo (without authentication):
    // forgot password page
    // reset password page
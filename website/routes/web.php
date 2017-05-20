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

    return view('main'); 
});

/// Simple accessible pages

Route::group(['middleware' => 'web'], function() {

    Route::get('/editor', function () { return view('editor'); });
    Route::get('/services', function () { return view('services'); });
    Route::get('/contact', function () { return view('contact'); });
    Route::get('/terms_of_service', function () { return view('terms_of_service'); });
    Route::get('/privacy', function () { return view('privacy'); });

    // Routes that need authentication
    Route::auth();
    Route::get('/account', 'AuthController@show_account');
    Route::get('/orders', 'AuthController@show_orders');
});


// todo (with authentication):
    // my account page
    // my orders page

// todo (without authentication):
    // forgot password page
    // reset password page
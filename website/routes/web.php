<?php

Route::group(['middleware' => 'web'], function() {

    /// Public routes
    Route::get('/', function ()                         { return view('main'); });
    Route::get('/editor', function ()                   { return Redirect::to('editor/select-map'); });
    Route::get('/editor/select-map', function ()        { return view('editor/select-map'); });
    Route::get('/editor/select-style', function ()      { return view('editor/select-style'); });
    Route::get('/editor/order-map', function ()         { return view('editor/order-map'); });
    Route::get('/services', function ()                 { return view('services'); });
    Route::get('/contact', function ()                  { return view('contact'); });
    Route::get('/terms_of_service', function ()         { return view('terms_of_service'); });
    Route::get('/privacy', function ()                  { return view('privacy'); });
    Route::get('/downloads', function ()                { return view('downloads'); });

    // Auth routes for FB / Google etc. login
    Route::get('/callback/{provider}', 'SocialAuthController@callback');
    Route::get('/redirect/{provider}', 'SocialAuthController@redirect');

    // Private routes
    Route::auth();
    Route::get('/account', 'AuthController@show_account');
    Route::get('/admin', 'AdminAuthController@show_admin_panel');
});
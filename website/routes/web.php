<?php

Route::group(['middleware' => 'web'], function() {

    /// Public routes
    Route::get('/', function ()                         { return view('main'); });
    Route::get('/services', function ()                 { return view('services'); });
    Route::get('/contact', function ()                  { return view('contact'); });
    Route::get('/terms_of_service', function ()         { return view('terms_of_service'); });
    Route::get('/privacy', function ()                  { return view('privacy'); });
    Route::get('/downloads', function ()                { return view('downloads'); });

    /// Editor routes
    Route::group(['prefix' => 'editor'], function() {
        Route::get('/',                 [
            'uses' => 'EditorController@selectMap',
            'as' => 'editor']);
        Route::get('/select-map',       [
            'uses' => 'EditorController@selectMap',
            'as' => 'editor.select-map']);
        Route::get('/select-style',     [
            'uses' => 'EditorController@selectStyle',
            'as' => 'editor.select-style']);
        Route::get('/login',        [
            'uses' => 'EditorController@loginUser',
            'as' => 'editor.login']);
        Route::get('/order-map',        [
            'uses' => 'EditorController@orderMap',
            'as' => 'editor.order-map']);   
    });
    
    // Auth routes for FB / Google etc. login
    Route::get('/callback/{provider}', 'SocialAuthController@callback');
    Route::get('/redirect/{provider}', 'SocialAuthController@redirect');

    // Private routes
    Route::auth();
    Route::group(['middleware' => 'auth'], function() {
        Route::get('/account', 'AuthController@show_account');
        Route::get('/admin', 'AdminAuthController@show_admin_panel');
    });

});
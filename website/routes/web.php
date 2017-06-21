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
            'as' => 'editor.order-map',
            'middleware' => 'auth']); 

        // post routes (for data verification during the editor)
        // they have the same name to protect against MethodNotAllowed errors.
        // basically, after the user is done with a site via GET request, 
        // he posts the result to the same site, which will first store all 
        // data in a session / cookie so that it doesn't get lost and then 
        // processes it / redirects / redirects to the same page with errors etc.
        Route::post('/select-map',     [
            'uses' => 'EditorController@selectMapFinished',
            'as' => 'editor.select-map-finished']);
        Route::post('/select-style', [
            'uses' => 'EditorController@selectStyleFinished',
            'as' => 'editor.select-style-finished']);

        // checkout routes, user must be logged in for this
        Route::group(['middleware' => 'auth'], function() {

            // special routes for SEPA checkout
            Route::post('/checkout-sepa-begin', [
                'uses' => 'SepaController@sepaCheckoutBegin',
                'as' => 'editor.checkout-sepa-begin',
                ]);

            // special routes for credit card checkout
            Route::post('/checkout-credit-card-begin', [
                'uses' => 'CreditCardController@creditCardCheckoutBegin',
                'as' => 'editor.checkout-credit-card-begin',
                ]);

            // special routes for paypal
            Route::post('/checkout-paypal-begin',  [
                'uses' => 'PayPalController@paypalCheckoutBegin',
                'as' => 'editor.checkout-paypal-begin']); 
            Route::post('/checkout-paypal-done',  [
                'uses' => 'PayPalController@paypalCheckoutDone',
                'as' => 'editor.checkout-paypal-done']);
            
        });
        
    });
    
    // Auth routes for FB / Google etc. login
    Route::get('/callback/{provider}', 'SocialAuthController@callback');
    Route::get('/redirect/{provider}', 'SocialAuthController@redirect');

    // Private routes
    Route::auth();
    Route::group(['middleware' => 'auth'], function() {
        Route::get('/account', [
            'uses' => 'AuthController@show_account',
            'as' => 'user.account']);
        Route::get('/admin', [
            'uses' => 'AdminAuthController@show_admin_panel',
            'as' => 'user.admin']);
        Route::get('/account/invoice/{order_id}', 'InvoicePdfController@createInvoice');
        Route::get('/account/order/{order_id}', 'OrderController@downloadOrder');
    });


});
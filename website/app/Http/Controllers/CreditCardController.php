<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CreditCardController extends Controller
{
    /// User wants to pay after filling out form
    public function handleCheckoutPayment(Request $request)
    {
        $map_data = null;
        $data_session = $request->session()->get('maps_with_styles');
        $data_cookie = $request->cookie('maps_with_styles');

        if ($data_session !== null) {
            $map_data = json_decode($data_session);
        } else if ($data_cookie !== null) {
            $map_data = json_decode($data_cookie);
        }

        if ($map_data === null) {
            return redirect(route('editor.select-style'));
        }

        \Stripe\Stripe::setApiKey($config('app.stripe_api_secret'));

        // Token is created using Stripe.js or Checkout!
        // Get the payment token submitted by the form:
        $token = $request->input('stripeToken');

        if (!isset($token) || $token == null) {
            return redirect(route('editor.order-map'))->with('credit_card_errors', array("Error: Invalid form sent."));
        }

        // Charge the user's card:
        $customer = \Stripe\Customer::create(array(
            'email' => 'customer@example.com',
            'source'  => $token
        ));

        $charge = \Stripe\Charge::create(array(
            'customer' => $customer->id,
            'amount'   => 5000,
            'currency' => 'usd',
            "description" => "Thank you for shopping at Maps4Print.com",
        ));

        return redirect(route('user.account'));
    }
}

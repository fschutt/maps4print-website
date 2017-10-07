<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Lang;
use App\Order;
use App\User;
use App\MapStyle;
use App\Map;
use Auth;
use Cookie;

class CreditCardController extends Controller
{
    /// User wants to pay after filling out form
    public function creditCardCheckoutBegin(Request $request)
    {
        /// Data validation
        $map_data = null;

        $data_session = $request->session()->get('maps');
        $data_cookie = $request->cookie('maps');

        $data_session_with_styles = $request->session()->get('maps_with_styles');
        $data_cookie_with_styles = $request->cookie('maps_with_styles');

        if ($data_session_with_styles !== null) {
            $map_data = json_decode($data_session_with_styles);
        } else if ($data_cookie_with_styles !== null) {
            $map_data = json_decode($data_cookie_with_styles);
        }

        if ($map_data === null) {
            return redirect(route('editor.select-style'));
        }

        $map_data_new = MapStyle::validate($map_data);
        $map_data_clean = $map_data_new[0];
        $map_errors = $map_data_new[1];

        if (!empty($map_errors) || empty($map_data_clean)) {
            return redirect(route('editor.order-map'))->with('errors', $map_errors);
        }

        if (!Auth::check()) { 
            $request->session()->set('before-login-interrupt-url', route('editor.order-map'));
            redirect(route('editor.login')); 
        }

        /// Data is OK, now handle payment. User will be logged in

        \Stripe\Stripe::setApiKey(config('app.stripe_api_secret'));

        // Token is created using Stripe.js or Checkout!
        // Get the payment token submitted by the form:
        $token = $request->input('stripeToken');

        if (!isset($token) || $token == null) {
            return redirect(route('editor.order-map'))->with('credit_card_errors', array("Error: Invalid form sent, could not get payment token"));
        }

        $total = 0;

        foreach ($map_data_clean as $index => $map) {
            $total += $map->getPrice();
        }

        // stripe = cents
        $total = $total * 100;

        try {

            $customer = \Stripe\Customer::create(array(
                'email'   => Auth::user()->email,
                'source'  => $token
            ));

            $charge = \Stripe\Charge::create(array(
                'customer' => $customer->id,
                'amount'   =>  $total,
                'currency' => 'eur',
                "description" => Lang::get('editor.checkout_thankyou_notice'),
            ));

            /// Payment is OK, now store user in database
            $user = Auth::user();

            $order = new Order([
                'payment_type' => 'stripe_credit-card',
                'payment_id' => $charge->id,
            ]);

            // save to generate order ID
            $user->orders()->save($order);

            $ordered_maps = [];

            foreach ($map_data_clean as $index => $map) {
                $total += $map->getPrice();
                $options = $map->available_styles[$map->selected_style]->options;
                $map = new Map([
                    'map_style_id' => $map->available_styles[$map->selected_style]->id,
                    'nice_name' => $map->nice_name,
                    'center_x_deg' => $map->center_x_deg,
                    'center_y_deg' => $map->center_y_deg,
                    'width_mm' => $map->width_mm,
                    'height_mm' => $map->height_mm,
                    'scale' => $map->scale,
                    'status' => 'ORDERED',
                    'has_street_index' => $options->street_index,
                    'has_hill_shading' => $options->hill_shading,
                    'has_height_contours' => $options->height_contours,
                    'label_density' => $options->label_density,
                    'symbol_set' => $options->symbol_set,
                ]);

                array_push($ordered_maps, $map);
            }

            $order->maps()->saveMany($ordered_maps);

            foreach ($ordered_maps as $index => $map_model) {
                $map_model->order()->associate($order);
                $map_model->save();
            }

        } catch (\Exception $e) {
            return redirect()->route('editor.order-map')->with('credit_card_errors', array($e->getMessage()));
        }

        /// Empty shopping cart, clean cookie and session
        if ($request->session()->has('maps')) {
            $request->session()->forget('maps');
        }

        if ($data_cookie !== null) {
            Cookie::queue(Cookie::forget('maps'));
        }

        if ($request->session()->has('maps_with_styles')) {
            $request->session()->forget('maps_with_styles');
        }

        if ($data_cookie_with_styles !== null) {
            Cookie::queue(Cookie::forget('maps_with_styles'));
        }

        /// Done
        return redirect(route('user.account'));
    }
}

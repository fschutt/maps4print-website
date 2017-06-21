<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use App\Order;

class AuthController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function show_account()
    {
        // fuck it. can't figure out how eloquent wants its model today
        $orders = Order::with('maps')->where('user_id', '=', Auth::user()->id)->get();
        return view('auth.account')->with('orders', $orders);
    }
}

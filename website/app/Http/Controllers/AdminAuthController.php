<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminAuthController extends Controller
{
    public function show_admin_panel()
    {
        return view('auth.admin');
    }
}

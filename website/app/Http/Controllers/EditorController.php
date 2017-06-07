<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EditorController extends Controller
{
    
    /// First page: select map
    public function selectMap() {
        return view('editor.select-map');
    }

    /// Second page: select style
    public function selectStyle() {
        return view('editor.select-style');
    }

    /// Third page: login (partial)
    public function loginUser() {
        return view('editor.login');
    }

    /// Third page: login (partial)
    public function orderMap() {
        return view('editor.order-map');
    }
}

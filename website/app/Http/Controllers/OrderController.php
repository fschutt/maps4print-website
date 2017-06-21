<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function downloadOrder($id)
    {
        // check if the order belongs to the currently logged in user
        // fetch the zip file if available
        // download the zip file
    }
}

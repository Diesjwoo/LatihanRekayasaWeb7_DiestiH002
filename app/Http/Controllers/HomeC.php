<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeC extends Controller
{
    function index(){ 
        return view ('Dashboard'); 
    } 
}

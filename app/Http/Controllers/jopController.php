<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class jopController extends Controller
{
    public function index(){
        return view('jop/index');
    }
    public function jop() {
        return view('jop.jop');
    }
}

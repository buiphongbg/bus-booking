<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MainController extends Controller
{
    public function dashboard(){
        return view('dashboard');
    }

    public function booking(){
        return view('booking.index');
    }
}

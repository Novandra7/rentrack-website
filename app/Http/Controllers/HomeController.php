<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Inspiring;

class HomeController extends Controller
{
    public function index(){
        if (Auth::check()) {
            return redirect()->route('app.dashboard');
        } else {
            $quote = Inspiring::quote();
            return view('home.index', compact('quote'));
        }
    }
}
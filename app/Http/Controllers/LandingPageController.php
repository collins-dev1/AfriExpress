<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LandingPageController extends Controller
{
     // Shop Page
    public function shop(){
        return view('shop');
    }

    // About Page
    public function about(){
        return view('about');
    }

    // Contact Page
    public function contact(){
        return view('contact');
    }

    // Cart Page
    public function cart(){
        return view('cart');
    }

    // Terms and Conditions Page
    public function terms(){
        return view('term');
    }

    // Privacy Policy Page
    public function policy(){
        return view('policy');
    }
}

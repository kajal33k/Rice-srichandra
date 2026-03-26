<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(){
        return view('frontend.index');
    }

    public function about(){
        return view('frontend.about');
    }

     public function products(){
        return view('frontend.products');
    }

    public function certification(){
        return view('frontend.certification');
    }

      public function packaging(){
        return view('frontend.packaging');
    }

     public function contact(){
        return view('frontend.contact');
    }
}

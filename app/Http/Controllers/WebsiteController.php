<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
// use Pest\Support\View;

class WebsiteController extends Controller
{

    function index () :View {
        return view ('website.index');
    }

    function login () :View {
        return view ('website.login');
    }
    function register () :View {
        return view ('website.register');
    }

  
}

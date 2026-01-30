<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class authController extends Controller
{
    public function signin()
    {
        return view('Frontend.auth.signin');
    }

    public function signup()
    {
        return view('Frontend.auth.signup');
    }

    public function lostPassword()
    {
        return view('Frontend.auth.lost-password');
    }
}

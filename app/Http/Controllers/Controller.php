<?php

namespace App\Http\Controllers;

abstract class Controller
{
    public function login()
    {
        return view('login');
    }
    public function register()
    {
        return view('register');
    }
}

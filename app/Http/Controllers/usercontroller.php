<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class UserController extends Controller
{
    public function show($page)
    {
        if (method_exists($this, $page)) {
            return $this->$page();
        }

        throw new NotFoundHttpException("Page not found");
    }

    public function app() { 
        $projects = auth()->user()->projects;
        return view('app', compact('projects')); 
    }
    
    public function cards() { 
        $projects = auth()->user()->projects;
        return view('cards', compact('projects')); 
    }
    
    public function inputwave() { 
        $projects = auth()->user()->projects;
        return view('inputwave', compact('projects')); 
    }
    
    public function hover() { 
        $projects = auth()->user()->projects;
        return view('hover', compact('projects')); 
    }
    
    public function navi() { 
        $projects = auth()->user()->projects;
        return view('navi', compact('projects')); 
    }
    
    public function scroll() { 
        $projects = auth()->user()->projects;
        return view('scroll', compact('projects')); 
    }
    
    public function alarm() { 
        $projects = auth()->user()->projects;
        return view('alarm', compact('projects')); 
    }
    
    public function live() { 
        $projects = auth()->user()->projects;
        return view('live', compact('projects')); 
    }
    
    public function movie() { 
        $projects = auth()->user()->projects;
        return view('movie', compact('projects')); 
    }
    
    public function whatsapp() { 
        $projects = auth()->user()->projects;
        return view('whatsapp', compact('projects')); 
    }

    public function login()
    {
        return view('auth.login');
    }

    public function loginuser(Request $request) 
    {
        $user = User::where('email', $request->input('email'))->first();
    
        if ($user && Hash::check($request->input('password'), $user->password)) {
            auth()->login($user); // Laravel auth
            return redirect('/app'); // redirect to your app's main page
        } else {
            return redirect()->route('login')->with('error', 'Email or password is incorrect.');
        }
    }

    public function register()
    {
        return view('auth.register');
    }

    public function registeruser(Request $request)
    {
        $request->validate([
            'fullname' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = new User();
        $user->fullname = $request->input('fullname');
        $user->email = $request->input('email');
        $user->password = Hash::make($request->input('password'));
        // $user->type = 'customer';

        if ($user->save()) {
            return redirect()->route('login')->with('success', 'Congratulations! Your account is ready.');
        }

        return back()->with('error', 'Registration failed. Please try again.');
    }

  public function logout(Request $request)
{
    auth()->logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/login');
}


    
    
    
}
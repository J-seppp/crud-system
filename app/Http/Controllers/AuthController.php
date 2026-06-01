<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    // Show registration form - redirects to dashboard if already logged in
    public function  showRegister()
    {
        if (auth()->check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.register');
    }

    // Shows login form - redirects the user to dashboard if already logged in
    public function showLogin()
    {
        if (auth()->check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    // Handle new user registration - validates input, hashes password, creates user, logs in the user, and redirects to dashboard
    public function register(Request $request)
    {
        // Validate user input - name, unique email, confirmed password
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Create user with hashed password using bcrypt (password_hash equivalent)
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);


        // Log in the newly registered user and regenerate session to prevent fixation
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    // Handle login - validates credentials and starts authenticated session
    public function login(Request $request)
    {
        // Validate email and password format
        $credentials = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        // Attempt authentication - Auth::attempt() uses password_verify() internally
        if (Auth::attempt($credentials)) {
            // Regenerate session ID to prevent session fixation attacks
            $request->session()->regenerate();
            return redirect()->route('dashboard');
        }

        return back()->withErrors([
            'email' => 'Error Email or Password',
        ]);
    }
    
    // Handle logout - destroys session and redirects to login
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}

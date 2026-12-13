<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create($validated);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('tasks.index');
    }
    public function showLogin()
   {
       return view('auth.login');
   }
   /**
    * Handle an authentication attempt.
    */
   public function authenticate(Request $request): RedirectResponse
   {
       $credentials = $request->validate([
           'email' => ['required', 'email'],
           'password' => ['required'],
       ]);
       if (Auth::attempt($credentials)) {
           $request->session()->regenerate();
           return redirect()->intended(route('tasks.index'));
       }
       return back()->withErrors([
           'email' => 'The provided credentials do not match our records.',
       ])->onlyInput('email'); // Always display generic error message so that attackers won’t know either email or password 
   }
   /**
    * Log the user out of the application.
    */
   public function logout(Request $request): RedirectResponse
   {
       Auth::logout();
       $request->session()->invalidate();
       $request->session()->regenerateToken();
       return redirect()->route('login');
   }

}
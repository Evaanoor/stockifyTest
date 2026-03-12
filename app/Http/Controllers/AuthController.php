<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Providers\RouteServiceProvider;

class AuthController extends Controller
{
    public function create()
{
    $title = 'Login ke Akun Stockify'; 
    return view('example.content.authentication.sign-in', compact('title'));
}

    public function store(Request $request)
{

    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        
        $user = Auth::user();

            // tampilan berdasarkan role
            if ($user->role == 'admin') {
                return redirect()->intended(route('dashboard'));
            } elseif ($user->role == 'manager') {
                return redirect()->intended(route('dashboard'));
            } elseif ($user->role == 'staff') {
                //ke dashboard staff 
                return redirect()->intended(route('staff.dashboard')); 
            }

            // Fallback jika role tidak dikenali
            return redirect('/');
        }

    return back()->withErrors([
        'email' => 'Email atau Kata Sandi Salah.',
    ])->onlyInput('email');
}
public function logout(Request $request)
    {
      
        Auth::logout();

    
        $request->session()->invalidate();


        $request->session()->regenerateToken();


        return redirect('/login')->with('success', 'Anda telah berhasil logout.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{

    public function showLogin ()
    {
        return view("auth.login");
    }

    public function login (Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password'=> 'required|min:6'
            ]);

            if (Auth::attempt(['email'=> $request->email,'password'=> $request->password])) {
                $user = Auth::user();
                if ($user ->role ==='admin') {
                    return redirect()->route ('admin.dashboard');
                } else {
                    return redirect()->route('petugas.dashboard');
                }
            }
            return back()->withErrors(['email' => 'Email atau password salah'])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    
    public function register(Request $request)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect()->route('login')->with('error', 'Unauthorized');
        }

        $request->validate([
            'nama_user' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
            'role' => 'required|in:admin,petugas'
        ]);

        User::create([
            'nama_user' => $request->nama_user,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role
        ]);

        return redirect()->route('admin.users')->with('success', 'User berhasil ditambahkan');
    }


    public function logout(Request $request)
    {
    Auth::logout();

    
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    
    return redirect()->route('login')->with('success', 'Logout berhasil');
    }

                
    }



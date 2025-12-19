<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function postLogin(Request $request)
    {


        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

       $user = User::all()
        ->where('email', $request->email)
        ->first();

        if ($user && Hash::check($request->password, $user->password)) {
            Auth::login($user);

            return redirect('dashboard');
        } else {
            dd('Password salah (gagal)');
        }

    
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function portRegister(Request $request)
    {
       $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:6',
        'password_confirmation' => 'required|min:6',
    ]);

    if ($request->password !== $request->password_confirmation) {
        dd('Password dan konfirmasi password tidak sama.');
        return back()->withErrors([
            'password' => 'Password dan konfirmasi password tidak sama.',
        ]);
    }

    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
    ]);

    return redirect('/dashboard')->with('success', 'Akun berhasil dibuat, silakan login.');
}
}

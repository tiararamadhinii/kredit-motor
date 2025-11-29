<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function login()
    {
        if (Auth::check()) {
            $user = Auth::user();

            switch ($user->role) {
                case 1:
                    return redirect('/admin');
                case 2:
                    return redirect('/ceo');
                case 3:
                    return redirect('/marketing');
                case 4:
                    return redirect('/customer');
                default:
                    Auth::logout();
                    return redirect('/login')->with('error', 'Role tidak valid.');
            }
        }

        return view('auth/login');
    }

    public function loginprocess(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::where('username', $credentials['username'])->first();

        if (!$user) {
            return back()->with('error', 'Akun tidak ditemukan.')->withInput($request->only('username'));
        }

        if ($user->status == 0) {
            return back()->with('error', 'Akun Anda nonaktif. Hubungi administrator.')->withInput($request->only('username'));
        }

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            switch ($user->role) {
                case 1:
                    return redirect('/admin');
                case 2:
                    return redirect('/ceo');
                case 3:
                    return redirect('/marketing');
                case 4:
                    return redirect('/customer');
                default:
                    Auth::logout();
                    return redirect('/login')->with('error', 'Role tidak valid.');
            }
        }

        return back()->with('error', 'Username atau password salah.')->withInput($request->only('username'));
    }

    public function register()
    {
        return view('auth/register');
    }

    public function registerprocess(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'username' => 'required|string|max:255|unique:users,username',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'password_confirmation' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        User::create([
            'username' => $request->username,
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 4,
            'status' => 1
        ]);

        return redirect('/register')->with('success', 'Registrasi berhasil! Silakan login.');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}

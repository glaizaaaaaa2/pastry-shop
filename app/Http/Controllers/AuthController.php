<?php

namespace App\Http\Controllers;

use App\Models\User;
use Haruncpi\LaravelIdGenerator\IdGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = new User();
        $user->id = IdGenerator::prefixed('users', 'USR', 4);
        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->role = 'customer';
        $user->password = Hash::make($data['password']);
        $user->save();

        Auth::login($user);

        return redirect()->route('shop.home');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');

        if (!Auth::attempt($credentials, $remember)) {
            return back()
                ->withErrors(['email' => 'Invalid credentials.'])
                ->onlyInput('email');
        }

        // Prevent session fixation
        $request->session()->regenerate();

        // Use Auth::user() to be sure we have the logged-in user
        $user = Auth::user();

        $role = strtolower(trim((string) ($user->role ?? 'customer')));

        // FORCE admins to admin dashboard
        if ($role === 'admin') {
            // Your admin dashboard route name is admin.dashboard -> /admin :contentReference[oaicite:2]{index=2}
            return redirect()->route('admin.dashboard');
        }

        // Customers go back to intended page (or home)
        return redirect()->intended(route('shop.home'));
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('shop.home');
    }
}

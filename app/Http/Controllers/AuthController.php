<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $user = DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
            ]);

            $user->wallets()->create([
                'name' => 'Cash',
                'type' => 'cash',
                'initial_balance' => 0,
            ]);

            $defaults = [
                ['name' => 'Gaji', 'type' => 'income'],
                ['name' => 'Bonus', 'type' => 'income'],
                ['name' => 'Usaha', 'type' => 'income'],
                ['name' => 'Makan & Minum', 'type' => 'expense'],
                ['name' => 'Transportasi', 'type' => 'expense'],
                ['name' => 'Belanja', 'type' => 'expense'],
                ['name' => 'Tagihan', 'type' => 'expense'],
                ['name' => 'Lainnya', 'type' => 'expense'],
            ];

            $user->categories()->createMany($defaults);

            return $user;
        });

        Auth::login($user);

        return redirect()->route('dashboard');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}

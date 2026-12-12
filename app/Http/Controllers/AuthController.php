<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    // Register
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $email = strtolower(trim($validated['email']));

        $domain = substr(strrchr($email, '@'), 1);

        // Only Gmail can register as User
        if ($domain !== 'gmail.com') {
            return back()->withErrors([
                'email' => 'Email atau password tidak valid.',
            ])->withInput($request->only('name', 'email'));
        }

        $user = User::create([
            'name' => $validated['name'],
            'email' => $email,
            'password' => $validated['password'],
        ]);

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()->route('user.dashboard');
    }

    // Login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $email = strtolower(trim($credentials['email']));

        $domain = substr(strrchr($email, '@'), 1);

        // Determine Role Based on Email Domain
        $role = match ($domain) {
            'gmail.com' => 'user',
            'sakuku.com' => 'admin',
            default => null,
        };

        // Reject Unknown Domains
        if ($role === null) {
            return back()->withErrors([
                'email' => 'Email atau password tidak valid.',
            ])->onlyInput('email');
        }

        // Verify Email, Password, Role, and Account Status
        if (Auth::attempt([
            'email' => $email,
            'password' => $credentials['password'],
            'role' => $role,
            'is_active' => true,
        ], $request->boolean('remember'))) {

            $request->session()->regenerate();

            return redirect()->intended(
                $role === 'admin'
                    ? route('admin.dashboard')
                    : route('user.dashboard')
            );
        }

        return back()->withErrors([
            'email' => 'Email atau password tidak valid.',
        ])->onlyInput('email');
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}

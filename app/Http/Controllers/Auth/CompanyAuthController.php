<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class CompanyAuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check() && Auth::user()->isCompany()) {
            return redirect()->route('company.dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt(array_merge($credentials, ['role' => 'company']), $request->boolean('remember'))) {
            if (!Auth::user()->is_active) {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Votre compte a été désactivé par l\'administrateur.',
                ])->onlyInput('email');
            }

            $request->session()->regenerate();
            return redirect()->intended(route('company.dashboard'));
        }

        return back()->withErrors([
            'email' => 'Ces identifiants ne correspondent à aucun compte.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        if (Auth::check() && Auth::user()->isCompany()) {
            return redirect()->route('company.dashboard');
        }

        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'email'        => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phone'        => ['required', 'string', 'max:20'],
            'niche'        => ['required', 'string', 'max:255'],
            'logo'         => ['nullable', 'image', 'max:2048'],
            'password'     => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('logos', 'public');
        }

        $user = User::create([
            'role'         => 'company',
            'company_name' => $validated['company_name'],
            'email'        => $validated['email'],
            'phone'        => $validated['phone'],
            'niche'        => $validated['niche'],
            'description'  => $validated['description'] ?? null,
            'logo'         => $logoPath,
            'password'     => Hash::make($validated['password']),
        ]);

        Auth::login($user);

        return redirect()->route('company.dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('company.login');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Services\SiteConfigService;

class AdminAuthController extends Controller
{
    /**
     * Ensure default admin exists
     */
    protected function ensureDefaultAdmin(): void
    {
        try {
            $adminEmail = config('auth.admin.email');
            $adminPassword = config('auth.admin.password');

            if (empty($adminEmail) || empty($adminPassword)) {
                return;
            }

            $existing = User::where('email', $adminEmail)->first();
            if (!$existing) {
                User::create([
                    'name' => config('auth.admin.name', 'Bright Admin'),
                    'email' => $adminEmail,
                    'password' => Hash::make($adminPassword),
                ]);
            }
        } catch (\Throwable $e) {
            // Log or ignore if db busy
        }
    }

    /**
     * Show Admin Login Page
     */
    public function showLoginForm()
    {
        $this->ensureDefaultAdmin();

        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        $settings = SiteConfigService::getSettings();
        return view('admin.login', compact('settings'));
    }

    /**
     * Process Admin Login
     */
    public function login(Request $request)
    {
        $this->ensureDefaultAdmin();

        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            return redirect()->intended(route('admin.dashboard'))->with('success', 'Welcome back, ' . (Auth::user()->name ?? 'Administrator') . '!');
        }

        return back()->withInput($request->only('email', 'remember'))->withErrors([
            'email' => 'The provided credentials do not match our administrative records.',
        ]);
    }

    /**
     * Process Admin Logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('success', 'You have been securely signed out.');
    }
}

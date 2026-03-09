<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\ActivityLog;
use Exception;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request) {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        Log::debug('Login attempt started', [
            'email'      => $credentials['email'],
            'session_id' => $request->session()->getId(),
        ]);

        try {
            if (!Auth::attempt($credentials)) {
                Log::warning('Login failed', ['email' => $credentials['email']]);
                return back()->withErrors([
                    'email' => 'The provided credentials do not match our records.',
                ])->onlyInput('email');
            }
            $request->session()->regenerate();
        } catch (Exception $e) {
            Log::error('Login error', [
                'email'   => $credentials['email'],
                'message' => $e->getMessage(),
                'trace'   => $e->getTraceAsString(),
            ]);
            return back()->withErrors([
                'email' => 'A system error occurred. Please try again.',
            ])->onlyInput('email');
        }

        try {
            ActivityLog::log('login', 'User logged into the platform');
        } catch (Exception $e) {
            Log::warning('ActivityLog failed on login', ['error' => $e->getMessage()]);
        }

        Log::info('Login successful', ['user_id' => Auth::id()]);

        return $request->user()->isAdmin()
            ? redirect()->intended(route('admin.dashboard'))
            : redirect()->intended(route('user.dashboard'));
    }

    public function logout(Request $request)
    {
        if (Auth::check()) {
            ActivityLog::log('logout', 'User logged out of the platform');
            Auth::logout();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}

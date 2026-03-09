<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Exception;

class GoogleAuthController extends Controller
{
    private array $allowedDomains = ['cps.edu.np', 'techspire.edu.np'];

    /**
     * Redirect user to Google for authentication.
     */
    public function redirect()
    {
        session()->save();

        return Socialite::driver('google')->redirect();
    }

    /**
     * Handle the Google OAuth callback.
     */
    public function callback(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')->user();
            $email      = $googleUser->getEmail();

            $domain = substr(strrchr($email, '@'), 1);
            if (!in_array($domain, $this->allowedDomains)) {
                return redirect()->route('login')->withErrors([
                    'email' => 'Only @cps.edu.np or @techspire.edu.np accounts are allowed.',
                ]);
            }

            $user = User::where('email', $email)->first();

            if (!$user) {
                $role = ($email === config('auth.super_admin_email'))
                    ? 'super_admin'
                    : 'member';

                $user = User::create([
                    'email'     => $email,
                    'name'      => $googleUser->getName(),
                    'google_id' => $googleUser->getId(),
                    'avatar'    => $googleUser->getAvatar(),
                    'password'  => Hash::make(Str::random(24)),
                    'role'      => $role,
                    'status'    => 'active',
                ]);
            } else {
                $user->update([
                    'google_id' => $googleUser->getId(),
                    'avatar'    => $googleUser->getAvatar(),
                ]);
            }

            if ($user->status !== 'active') {
                return redirect()->route('login')->withErrors([
                    'email' => 'Your account has been suspended. Please contact support.',
                ]);
            }

            $request->session()->regenerate();

            Auth::login($user);

            ActivityLog::log('login', 'User logged in via Google OAuth');

            Log::info('Google login successful', [
                'user_id'    => Auth::id(),
                'session_id' => $request->session()->getId(),
            ]);

            $request->session()->save();

            return $user->isAdmin()
                ? redirect()->intended(route('admin.dashboard'))
                : redirect()->intended(route('user.dashboard'));

        } catch (Exception $e) {
            Log::error('Google OAuth callback error', [
                'message'   => $e->getMessage(),
                'exception' => $e,
            ]);

            return redirect()->route('login')->withErrors([
                'email' => 'Google authentication failed. Please try again.',
            ]);
        }
    }
}
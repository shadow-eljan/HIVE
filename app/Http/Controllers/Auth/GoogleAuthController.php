<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class GoogleAuthController extends Controller
{
    private $client;

    public function __construct()
    {
        $this->client = new \Google\Client();
        $this->client->setClientId(env('GOOGLE_CLIENT_ID'));
        $this->client->setClientSecret(env('GOOGLE_CLIENT_SECRET'));
        $this->client->setRedirectUri(route('google.callback', [], true));
        $this->client->addScope("email");
        $this->client->addScope("profile");
    }

    /**
     * Redirect user to Google for authentication.
     */
    public function redirect()
    {
        //force session save
        session->save();

        $url = $this->client->createAuthUrl();
        return redirect($url);
    }

    /**
     * Handle the Google OAuth callback.
     */
    public function callback(Request $request)
    {
        if (!$request->has('code')) {
            return redirect('/login')->with('error', 'Google authentication failed.');
        }

        try {
            // Fetch access token using authorization code
            $token = $this->client->fetchAccessTokenWithAuthCode($request->get('code'));
            $this->client->setAccessToken($token);

            // Get user info from Google
            $oauth = new \Google\Service\Oauth2($this->client);
            $userInfo = $oauth->userinfo->get();

            // Create or find user by email
            $user = User::firstOrCreate(
                ['email' => $userInfo->email],
                [
                    'name' => $userInfo->name ?? ($userInfo->givenName . ' ' . $userInfo->familyName),
                    'password' => Hash::make(Str::random(40)),
                    'role' => 'member',
                ]
            );

            // Log the user in
            Auth::login($user, remember: true);

            return redirect()->intended('/');
        } catch (\Exception $e) {
            return redirect('/login')->with('error', 'Authentication failed: ' . $e->getMessage());
        }
    }
}

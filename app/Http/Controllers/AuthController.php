<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\AuthRegisterRequest;
use App\Http\Requests\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use phpDocumentor\Reflection\PseudoTypes\LowercaseString;
use App\Models\User;
use Laravel\Socialite\Facades\Socialite;
use App\Models\activities;

class AuthController extends Controller
{
    //
    public function register(AuthRegisterRequest $request)
    {
        $validated = $request->validated();
        User::create($validated);

        activities::create([
            'action' => 'registered',
            'description' => 'New registered user: ' . $validated['firstname'] . ' ' . $validated['lastname'],
        ]);

        return redirect()->route('auth.signin');
    }

    public function login(LoginRequest $request)
    {
        // 
        if (Auth::attempt($request->only('email', 'password'), $request->filled('remember'))) {
            $request->session()->regenerate();
            $user = Auth::user();
            //check role for redirection
            switch ($user->role) {
                case 'administrator':
                    return redirect()->route('admin.index');
                case 'member':
                    return redirect()->route('home.index');
                default:
                    Auth::logout();
                    return redirect()->route('auth.signin')->withErrors([
                        'role' => 'Unauthorized Role',
                    ]);
            }
        }

        return back()->withErrors([
            'email' => 'Invalid Credentials',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home.index')->with('success', 'You have been logged out.');
    }

    public function socialiteRedirect($social)
    {
        try {
            return Socialite::driver($social)->redirect();
        } catch (\Exception $e) {
            return redirect()->route('auth.signin');
        }
    }

    public function callbackSocialite(Request $request, $social)
    {
        try {
            $socialUser = Socialite::driver($social)->user();
            $providerColumn = $social . '_id';

            // Split name safely into first and last
            $nameParts = explode(' ', $socialUser->getName(), 2);
            $firstname = $nameParts[0] ?? '';
            $lastname = $nameParts[1] ?? '';

            // Check if user already exists before creating
            $user = User::where($providerColumn, $socialUser->getId())
                ->orWhere('email', $socialUser->getEmail())
                ->first();

            $isNew = false; // default flag

            if (!$user) {
                // first-time login -> new registration
                $user = User::create([
                    $providerColumn => $socialUser->getId(),
                    'firstname' => $firstname,
                    'lastname' => $lastname,
                    'email' => $socialUser->getEmail(),
                    'avatar' => $socialUser->getAvatar(),
                    'password' => bcrypt(str()->random(16)),
                    'role' => 'member', // default role for new users
                ]);

                $isNew = true;

                activities::create([
                    'action' => 'registered',
                    'description' => "{$user->firstname} {$user->lastname} registered using " . ucfirst($social),
                ]);
            } else {
                // update provider data if needed
                $user->update([
                    $providerColumn => $socialUser->getId(),
                    'avatar' => $socialUser->getAvatar(),
                ]);
            }

            Auth::login($user);
            $request->session()->regenerate();

            // You can now use $isNew to handle first-time user logic
            if ($isNew) {
                return redirect()->route('home.index')->with('success', 'Welcome! Your account has been created.');
            }

            // Normal redirection based on role
            switch ($user->role) {
                case 'administrator':
                    return redirect()->route('admin.index');
                case 'member':
                    return redirect()->route('home.index');
                default:
                    Auth::logout();
                    return redirect()->route('auth.signin')->withErrors([
                        'role' => 'Unauthorized Role',
                    ]);
            }
        } catch (\Exception $e) {
            return redirect()->route('auth.signin')->withErrors(['error' => 'Social login failed.']);
        }
    }
}

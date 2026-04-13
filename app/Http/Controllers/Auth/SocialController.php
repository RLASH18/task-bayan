<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserType;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class SocialController extends Controller
{
    protected const PROVIDER = ['google', 'facebook'];

    public function redirect(string $provider)
    {
        if (! in_array($provider, self::PROVIDER)) {
            abort(404);
        }

        return Socialite::driver($provider)
            ->with(['prompt' => 'select_account'])
            ->redirect();
    }

    public function callback(string $provider)
    {
        if (! in_array($provider, self::PROVIDER)) {
            abort(404);
        }

        try {
            $socialUser = Socialite::driver($provider)->user();
        } catch (\Exception $e) {
            return redirect()->route('login')->with('error', 'Login failed or was cancelled.');
        }

        $idColumn = $provider . '_id';

        $user = User::where($idColumn, $socialUser->getId())->first();

        if (! $user) {
            $user = User::where('email', $socialUser->getEmail())->first();

            if ($user) {
                // Link existing user
                $user->update([
                    $idColumn => $socialUser->getId(),
                    'email_verified_at' => $user->email_verified_at ?? now(),
                ]);
            } else {
                // Create new user
                $user = User::create([
                    'name' => $socialUser->getName(),
                    'email' => $socialUser->getEmail(),
                    'email_verified_at' => now(),
                    'password' => Hash::make(Str::random(32)),
                    $idColumn => $socialUser->getId(),
                    'user_type' => UserType::Customer,
                ]);
            }
        }

        Auth::login($user);

        return redirect()->route($user->user_type->value . '.dashboard');
    }
}

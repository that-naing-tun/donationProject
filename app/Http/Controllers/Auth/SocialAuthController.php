<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Laravel\Socialite\Facades\Socialite;

class SocialAuthController
{
    //socialite redirect
    public function redirect($provider)
    {
        // Optional: Clear session to avoid automatic login
        //Session::flush();

        // Force Google to ask for the account selection
        return Socialite::driver($provider)
            ->with(['prompt' => 'select_account']) // THIS forces account chooser
            ->redirect();

    }
    //socialite callback
    public function callback($provider)
    {
        $socialUser = Socialite::driver($provider)->stateless()->user();
        $user = User::updateOrCreate(
            ['email' => $socialUser->getEmail()],
            [
                'name' => $socialUser->getName() ?? $socialUser->getNickname(),
                'provider' => $provider,
                'provider_id' => $socialUser->getId(),
                'provider_token' => $socialUser->token,
            ]
        );

        // Handle polymorphic avatar image
        // if ($socialUser->getAvatar()) {
        //     $user->image()->updateOrCreate([], [
        //         'url' => $socialUser->getAvatar(),
        //     ]);
        // }

        Auth::login($user);
        return redirect()->route('welcome');
    }

}

<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;

class SocialAuthController extends Controller
{
    public function redirect($provider)
    {
        return Socialite::driver($provider)->redirect();
    }

    public function callback($provider, Request $request)
    {
        $socialUser = Socialite::driver($provider)->user();

        // 1️⃣ Trust email as primary identity
        $user = User::where('email', $socialUser->getEmail())->first();

        if ($user) {
            // 2️⃣ Link provider if needed
            $user->update([
                'provider'    => $provider,
                'provider_id' => $socialUser->getId(),
                'avatar'      => $socialUser->getAvatar(),
            ]);
        } else {
            // 3️⃣ Create new user
            $user = User::create([
                'name'        => $socialUser->getName() 
                                 ?? $socialUser->getNickname() 
                                 ?? 'User',
                'email'       => $socialUser->getEmail(),
                'provider'    => $provider,
                'provider_id' => $socialUser->getId(),
                'avatar'      => $socialUser->getAvatar(),
                'password'    => bcrypt(uniqid()), // Laravel requirement
                'role'        => 'candidate',
            ]);
        }

        // 4️⃣ Secure login
        Auth::login($user);
        $request->session()->regenerate(); // IMPORTANT

        return redirect()->route('resume.upload');
    }
}

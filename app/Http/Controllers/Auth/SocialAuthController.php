<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\InvitedUser;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;

class SocialAuthController extends Controller
{
    /**
     * Redirect to provider (Google, etc.)
     */
    public function redirect($provider)
    {
        return Socialite::driver($provider)->redirect();
    }

    /**
     * Handle provider callback
     */
    public function callback($provider, Request $request)
    {
        $socialUser = Socialite::driver($provider)->user();
        $email = $socialUser->getEmail();

        // 1️⃣ Check if user already exists
        $user = User::where('email', $email)->first();

        // 2️⃣ Admin should NEVER be blocked
        if ($user && $user->is_admin) {
            $user->update([
                'provider'    => $provider,
                'provider_id' => $socialUser->getId(),
                'avatar'      => $socialUser->getAvatar(),
            ]);

            Auth::login($user);
            $request->session()->regenerate();

            return redirect('/');
        }

        // 3️⃣ Check invitation (for non-admin users)
        $invited = InvitedUser::where('email', $email)->first();

        if (!$invited) {
            abort(403, 'You are not invited to take this assessment.');
        }

        // 4️⃣ Create or update invited user
        if ($user) {
            // Existing user → allow access
            $user->update([
                'provider'    => $provider,
                'provider_id' => $socialUser->getId(),
                'avatar'      => $socialUser->getAvatar(),
                'is_allowed'  => true,   // ✅ FIX HERE
            ]);
        } else {
            // New invited user → create as allowed
            $user = User::create([
                'name'        => $socialUser->getName()
                    ?? $socialUser->getNickname()
                    ?? 'User',
                'email'       => $email,
                'provider'    => $provider,
                'provider_id' => $socialUser->getId(),
                'avatar'      => $socialUser->getAvatar(),
                'password'    => bcrypt(uniqid()),
                'role'        => 'candidate',
                'is_allowed'  => true,   // ✅ FIX HERE
            ]);
        }

        // 5️⃣ Optional: mark invitation as used (recommended)
        $invited->update([
            'invited_at' => now(),
        ]);

        // 6️⃣ Login user
        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/');
    }
}

<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class SocialiteController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            if (empty($googleUser->getEmail())) {
                return redirect()->route('login')
                    ->with('status', 'Akun Google tidak menyertakan alamat email yang valid.');
            }

            $user = User::where('google_id', $googleUser->getId())
                ->orWhere('email', $googleUser->getEmail())
                ->first();

            if ($user) {
                $updates = [];

                if (empty($user->google_id)) {
                    $updates['google_id'] = $googleUser->getId();
                }

                if (empty($user->email_verified_at)) {
                    $updates['email_verified_at'] = now();
                }

                if (Schema::hasColumn('users', 'avatar') && filled($googleUser->getAvatar())) {
                    $updates['avatar'] = $googleUser->getAvatar();
                }

                if (!empty($updates)) {
                    $user->update($updates);
                }
            } else {
                $newUserData = [
                    'name'              => $googleUser->getName() ?: $googleUser->getNickname() ?: 'User Sport Mania',
                    'email'             => $googleUser->getEmail(),
                    'google_id'         => $googleUser->getId(),
                    'password'          => Hash::make(Str::random(24)),
                    'role'              => 'user',
                    'email_verified_at' => now(),
                ];

                if (Schema::hasColumn('users', 'avatar') && filled($googleUser->getAvatar())) {
                    $newUserData['avatar'] = $googleUser->getAvatar();
                }

                $user = User::create($newUserData);
            }

            Auth::login($user, true);
            $request->session()->regenerate();

            $role = strtolower(trim((string) ($user->role ?? 'user')));

            if ($role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            if ($role === 'owner' && \Illuminate\Support\Facades\Route::has('owner.dashboard')) {
                return redirect()->route('owner.dashboard');
            }

            return redirect()->intended('/');
        } catch (\Throwable $e) {
            return redirect()->route('login')
                ->with('status', 'Autentikasi Google gagal dilakukan. Silakan coba kembali.');
        }
    }
}
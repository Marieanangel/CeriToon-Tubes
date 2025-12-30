<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SocialiteController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback()
    {
        try {
            \Illuminate\Support\Facades\Log::info('Google Login Callback Started');
            
            $googleUser = Socialite::driver('google')->user();
            \Illuminate\Support\Facades\Log::info('Google User received', ['email' => $googleUser->email, 'id' => $googleUser->id]);
            
            $user = User::where('google_id', $googleUser->id)->first();
            
            if (!$user) {
                // Check if user already exists with this email
                $user = User::where('email', $googleUser->email)->first();
                
                if ($user) {
                    \Illuminate\Support\Facades\Log::info('Updating existing user with Google ID');
                    // Update existing user with google_id
                    $user->update([
                        'google_id' => $googleUser->id,
                        'avatar' => $googleUser->avatar
                    ]);
                } else {
                    \Illuminate\Support\Facades\Log::info('Creating new user');
                    // Create new user
                    $user = User::create([
                        'name' => $googleUser->name,
                        'email' => $googleUser->email,
                        'google_id' => $googleUser->id,
                        'avatar' => $googleUser->avatar,
                        'password' => Hash::make(Str::random(16)), // Random password
                        'role' => 'customer',
                    ]);
                }
            } else {
                \Illuminate\Support\Facades\Log::info('User found by Google ID');
            }
            
            Auth::login($user);
            \Illuminate\Support\Facades\Log::info('User logged in manually');
            
            if ($user->role === 'admin') {
                return redirect('/admin');
            }
            
            return redirect()->route('home');
            
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Google Login Error: ' . $e->getMessage());
            return redirect()->route('login')->with('error', 'Login with Google failed: ' . $e->getMessage());
        }
    }
}

<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public LoginForm $form;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate();

        $this->form->authenticate();

        Session::regenerate();

        if (Auth::user()->isAdmin()) {
            $this->redirect('/admin', navigate: false);
        } else {
            $this->redirectIntended(default: route('home', absolute: false), navigate: true);
        }
    }
}; ?>

<div>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form wire:submit="login">
        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input wire:model="form.email" id="email" class="block mt-1 w-full" type="email" name="email" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('form.email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input wire:model="form.password" id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('form.password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember" class="inline-flex items-center">
                <input wire:model="form.remember" id="remember" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}" wire:navigate>
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="ms-3">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>
    
    <div class="mt-6">
        <div class="relative">
            <div class="absolute inset-0 flex items-center">
                <div class="w-full border-t border-gray-300"></div>
            </div>
            <div class="relative flex justify-center text-sm">
                <span class="px-2 bg-white text-gray-500">Or continue with</span>
            </div>
        </div>

        <div class="mt-6">
            <a href="{{ route('auth.google') }}" class="w-full flex justify-center items-center gap-3 px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                <svg class="h-5 w-5" aria-hidden="true" viewBox="0 0 24 24">
                    <path d="M12.0003 20.45c4.6416 0 8.5284-3.1992 9.9324-7.65h-9.9324v-5.1h15.012c.1536 1.05.2448 2.1504.2448 3.3 0 7.95-5.322 13.95-13.95 13.95-6.7908 0-12.75-4.5096-14.7924-10.7004l5.352-4.1496c1.3788 3.45 4.7736 5.8992 8.7072 5.8992l-.5736 4.4508z" fill="#34A853" />
                    <path d="M4.2048 9.7488c-.51-.8496-.8064-1.8492-.8064-2.8992 0-2.3496 1.4748-4.3488 3.5208-5.3508l-5.352-4.1484c-3.1608 2.4996-5.1684 6.3492-5.1684 10.6488 0 2.2992.5628 4.4496 1.5696 6.3492l5.352-4.1496c-.636-1.5504-1.116-3.2-1.116-4.95z" fill="#FBBC05" />
                    <path d="M12.0003 3.5496c3.15 0 5.7516 1.4 7.602 3.6492l.0972-.1 4.7508-4.7496c-3.2508-3.0492-7.5504-4.7496-12.45-4.7496-6.7908 0-12.75 4.5096-14.7924 10.7004l5.352 4.1496c1.3788-3.45 4.7736-5.8992 8.7072-5.8992.4008 0 .7992.0504 1.1508.0996l-.4116-3.0996z" fill="#EA4335" />
                    <path d="M12.0003 24c-2.3004 0-4.4004-.8496-6.0492-2.25l-.1008.0504-5.352 4.1496c3.1608 2.4996 7.1688 3.8496 11.502 3.8496 6.7908 0 12.75-4.5096 14.7924-10.7004l-5.352-4.1496c-1.3788 3.45-4.7736 5.8992-8.7072 5.8992-.3516 0-.702-.0504-1.0416-.0996l.3096 3.1992z" fill="#4285F4" />
                </svg>
                <span class="text-gray-700 font-medium">Log in with Google</span>
            </a>
        </div>
    </div>
</div>

<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
            <x-authentication-card-logo />
        </x-slot>

        <x-validation-errors />

        @session('status')
            <div class="auth-status">
                {{ $value }}
            </div>
        @endsession

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="auth-group">
                <x-label for="email" value="{{ __('Email') }}" />
                <x-input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            </div>

            <div class="auth-group">
                <x-label for="password" value="{{ __('Password') }}" />
                <x-input id="password" type="password" name="password" required autocomplete="current-password" />
            </div>

            <div class="auth-checkbox-row">
                <x-checkbox id="remember_me" name="remember" />
                <label for="remember_me">{{ __('Remember me') }}</label>
            </div>

            <div class="auth-actions">
                @if (Route::has('password.request'))
                    <a class="auth-link" href="{{ route('password.request') }}">
                        {{ __('Forgot your password?') }}
                    </a>
                @else
                    <span></span>
                @endif

                <x-button>
                    {{ __('Log in') }}
                </x-button>
            </div>
        </form>

        <div class="auth-foot">
            {{ __("Don't have an account?") }}
            <a class="auth-link" href="{{ route('register') }}">{{ __('Register') }}</a>
        </div>
    </x-authentication-card>
</x-guest-layout>

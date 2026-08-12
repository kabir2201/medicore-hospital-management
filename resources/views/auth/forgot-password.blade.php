<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
            <x-authentication-card-logo />
        </x-slot>

        <div class="auth-note">
            {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
        </div>

        @session('status')
            <div class="auth-status">
                {{ $value }}
            </div>
        @endsession

        <x-validation-errors />

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <div class="auth-group">
                <x-label for="email" value="{{ __('Email') }}" />
                <x-input id="email"  type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            </div>

            <div class="auth-actions">
                <x-button>
                    {{ __('Email Password Reset Link') }}
                </x-button>
            </div>
        </form>
    </x-authentication-card>
</x-guest-layout>

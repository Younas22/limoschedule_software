<x-customer.layouts.guest :title="__('Forgot Password')">
    <h1 class="ls-auth__title">{{ __('Forgot your password?') }}</h1>
    <p class="ls-auth__sub mb-7">{{ __("Enter your email and we'll send you a reset link.") }}</p>

    @if (session('status'))
        <div class="la-alert la-alert--success">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('customer.password.email') }}" class="space-y-5">
        @csrf

        <div>
            <x-admin.input-label for="email" :value="__('Email Address')" />
            <x-admin.text-input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus />
            <x-admin.input-error :messages="$errors->get('email')" />
        </div>

        <x-admin.button type="submit" variant="primary" class="w-full">
            {{ __('Email Reset Link') }}
        </x-admin.button>

        <a href="{{ route('customer.login') }}" class="block text-center text-sm text-luxury-muted hover:text-luxury-white">
            {{ __('Back to sign in') }}
        </a>
    </form>
</x-customer.layouts.guest>

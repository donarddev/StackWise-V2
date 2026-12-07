<x-guest-layout>
    <header class="mb-8 text-center">
        <h1 class="text-2xl font-semibold tracking-tight text-white sm:text-[1.65rem]">
            {{ __('Welcome back') }}
        </h1>
        <p class="mt-2 text-sm leading-6 text-slate-400">
            {{ __('Continue your StackWise project decision workspace.') }}
        </p>
    </header>

    <x-auth-session-status class="mb-4" variant="guest" :status="session('status')" />
    <x-input-error class="mb-4" variant="guest" :messages="$errors->get('google')" />

    <x-auth-social-login class="mb-5" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="email" variant="guest" :value="__('Email')" />
            <x-text-input
                id="email"
                class="mt-2 block w-full"
                variant="guest"
                type="email"
                name="email"
                :value="old('email')"
                required
                autofocus
                autocomplete="username"
            />
            <x-input-error class="mt-2" variant="guest" :messages="$errors->get('email')" />
        </div>

        <div>
            <x-input-label for="password" variant="guest" :value="__('Password')" />
            <x-text-input
                id="password"
                class="mt-2 block w-full"
                variant="guest"
                type="password"
                name="password"
                required
                autocomplete="current-password"
            />
            <x-input-error class="mt-2" variant="guest" :messages="$errors->get('password')" />
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3">
            <label for="remember_me" class="inline-flex min-h-[44px] cursor-pointer items-center">
                <x-checkbox id="remember_me" name="remember" />
                <span class="ms-2 text-sm text-slate-300">{{ __('Remember me') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a
                    class="inline-flex min-h-[44px] items-center text-sm text-slate-300 underline-offset-4 transition hover:text-emerald-300 hover:underline"
                    href="{{ route('password.request') }}"
                >
                    {{ __('Forgot your password?') }}
                </a>
            @endif
        </div>

        <x-primary-button variant="guest" class="w-full sm:w-auto">
            {{ __('Log in') }}
        </x-primary-button>
    </form>

    <p class="mt-8 text-center text-sm text-slate-400">
        {{ __('New to StackWise?') }}
        <a
            href="{{ route('register') }}"
            class="font-medium text-emerald-300 underline-offset-4 transition hover:text-emerald-200 hover:underline"
        >
            {{ __('Create an account') }}
        </a>
    </p>
</x-guest-layout>

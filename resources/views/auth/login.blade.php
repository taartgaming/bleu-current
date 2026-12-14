
<x-guest-layout>
    <div class="auth-heading">
        <h1>Welcome back.</h1>
        <p>Log in to your Blue Current account.</p>
    </div>

    {{-- Session status --}}
    @if (session('status'))
        <div class="auth-status">
            {{ session('status') }}
        </div>
    @endif

    {{-- Login form --}}
    <form method="POST" action="{{ route('login') }}">
        @csrf

        {{-- Email --}}
        <div class="auth-field">
            <label for="email" class="auth-label">
                Email or username
            </label>

            <input
                id="email"
                class="auth-input"
                type="text"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus
                autocomplete="username"
                placeholder="you@example.com"
            >

            @error('email')
            <p class="auth-error">{{ $message }}</p>
            @enderror
        </div>

        {{-- Password --}}
        <div class="auth-field">
            <label for="password" class="auth-label">
                Password
            </label>

            <input
                id="password"
                class="auth-input"
                type="password"
                name="password"
                required
                autocomplete="current-password"
                placeholder="Enter your password"
            >

            @error('password')
            <p class="auth-error">{{ $message }}</p>
            @enderror
        </div>

        {{-- Remember me and forgot password --}}
        <div class="flex items-center justify-between mb-5">
            <label class="flex items-center gap-2 text-sm text-gray-600">
                <input
                    type="checkbox"
                    name="remember"
                    value="1"
                    class="rounded border-gray-300 text-cyan-600 focus:ring-cyan-500"
                >

                Remember me
            </label>

            @if (Route::has('password.request'))
                <a
                    href="{{ route('password.request') }}"
                    class="auth-link text-sm"
                >
                    Forgot password?
                </a>
            @endif
        </div>

        {{-- Cloudflare Turnstile --}}
        <div class="auth-captcha">
            <div
                class="cf-turnstile"
                data-sitekey="{{ config('services.turnstile.site_key') }}"
                data-callback="turnstileSuccess"
                data-error-callback="turnstileError"
                data-expired-callback="turnstileExpired"
            ></div>

            <div
                id="turnstile-error"
                class="auth-captcha-error"
                role="alert"
                aria-live="polite"
            ></div>

            @error('cf-turnstile-response')
            <div class="auth-captcha-error visible" role="alert">
                {{ $message }}
            </div>
            @enderror
        </div>

        {{-- Submit --}}
        <button type="submit" class="auth-button">
            Log in
        </button>
    </form>

    {{-- Register link --}}
    <p class="text-center text-sm text-gray-500 mt-7">
        Don't have an account?

        <a href="{{ route('register') }}" class="auth-link">
            Create an account
        </a>
    </p>

    {{-- Cloudflare script --}}
    <script
        src="https://challenges.cloudflare.com/turnstile/v0/api.js"
        async
        defer
    ></script>
</x-guest-layout>

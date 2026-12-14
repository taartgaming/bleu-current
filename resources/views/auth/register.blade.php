
<x-guest-layout>
    <div class="auth-heading">
        <h1>Create an account.</h1>
        <p>Join Blue Current and help us fund a cleaner ocean.</p>
    </div>

    {{-- Registration form --}}
    <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
        @csrf

        {{-- Name --}}
        <div class="auth-field">
            <label for="name" class="auth-label">
                Full name
            </label>

            <input
                id="name"
                class="auth-input"
                type="text"
                name="name"
                value="{{ old('name') }}"
                required
                autofocus
                autocomplete="name"
                placeholder="Your full name"
            >

            @error('name')
            <p class="auth-error">{{ $message }}</p>
            @enderror
        </div>

        {{-- Email --}}
        <div class="auth-field">
            <label for="email" class="auth-label">
                Email address
            </label>

            <input
                id="email"
                class="auth-input"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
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
                autocomplete="new-password"
                placeholder="Create a password"
            >

            @error('password')
            <p class="auth-error">{{ $message }}</p>
            @enderror
        </div>

        {{-- Confirm password --}}
        <div class="auth-field">
            <label for="password_confirmation" class="auth-label">
                Confirm password
            </label>

            <input
                id="password_confirmation"
                class="auth-input"
                type="password"
                name="password_confirmation"
                required
                autocomplete="new-password"
                placeholder="Repeat your password"
            >

            @error('password_confirmation')
            <p class="auth-error">{{ $message }}</p>
            @enderror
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
            Create account
        </button>
    </form>

    {{-- Login link --}}
    <p class="text-center text-sm text-gray-500 mt-7">
        Already have an account?

        <a href="{{ route('login') }}" class="auth-link">
            Log in
        </a>
    </p>

    {{-- Cloudflare script --}}
    <script
        src="https://challenges.cloudflare.com/turnstile/v0/api.js"
        async
        defer
    ></script>
</x-guest-layout>

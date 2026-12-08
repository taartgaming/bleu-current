
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Account' }} | Blue Current</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --navy: #001f3f;
            --cyan: #01cbe1;
            --cyan-hover: #00b8cf;
            --text-muted: #71818a;
            --border: #e4ecef;
            --background: #f5f9fa;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Figtree', sans-serif;
            color: var(--navy);
            background: var(--background);
        }

        .auth-page {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Header */

        .auth-header {
            width: 100%;
            height: 82px;
            padding: 0 7%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #fff;
            border-bottom: 1px solid var(--border);
        }

        .auth-logo {
            display: inline-flex;
            align-items: center;
            color: var(--navy);
            text-decoration: none;
            font-size: 23px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .auth-logo span {
            color: var(--cyan);
        }

        .auth-back {
            color: var(--navy);
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: color .2s;
        }

        .auth-back:hover {
            color: var(--cyan);
        }

        /* Main */

        .auth-main {
            flex: 1;
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 65px 20px;
        }

        .auth-card {
            width: 100%;
            max-width: 470px;
            padding: 42px;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 14px;
            box-shadow: 0 12px 40px rgba(0, 31, 63, .055);
        }

        /* Form heading */

        .auth-heading {
            margin-bottom: 30px;
        }

        .auth-heading h1 {
            margin: 0 0 9px;
            color: var(--navy);
            font-size: 30px;
            font-weight: 800;
            line-height: 1.2;
            letter-spacing: -1px;
        }

        .auth-heading p {
            margin: 0;
            color: var(--text-muted);
            font-size: 14px;
            line-height: 1.6;
        }

        /* Inputs */

        .auth-field {
            margin-bottom: 21px;
        }

        .auth-label {
            display: block;
            margin-bottom: 8px;
            color: var(--navy);
            font-size: 14px;
            font-weight: 600;
        }

        .auth-input {
            display: block;
            width: 100%;
            min-width: 0;
            height: 48px;
            padding: 0 14px;
            border: 1px solid #dce5e8;
            border-radius: 7px;
            outline: none;
            background: #fff;
            color: var(--navy);
            font-family: inherit;
            font-size: 14px;
            transition: border-color .2s, box-shadow .2s;
        }

        .auth-input::placeholder {
            color: #a0adb3;
        }

        .auth-input:focus {
            border-color: var(--cyan);
            box-shadow: 0 0 0 3px rgba(1, 203, 225, .12);
        }

        /* CAPTCHA */

        .auth-captcha {
            margin: 24px 0;
            overflow-x: auto;
        }

        /* Buttons */

        .auth-button {
            display: block;
            width: 100%;
            min-height: 49px;
            padding: 13px 18px;
            border: none;
            border-radius: 7px;
            background: var(--cyan);
            color: var(--navy);
            font-family: inherit;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: background .2s, transform .2s;
        }

        .auth-button:hover {
            background: var(--cyan-hover);
            transform: translateY(-1px);
        }

        .auth-button:focus-visible {
            outline: 3px solid rgba(1, 203, 225, .35);
            outline-offset: 3px;
        }

        /* Links and errors */

        .auth-link {
            color: #008fa5;
            font-weight: 600;
            text-decoration: none;
        }

        .auth-link:hover {
            text-decoration: underline;
        }

        .auth-error {
            margin-top: 7px;
            color: #dc2626;
            font-size: 13px;
        }

        .auth-status {
            margin-bottom: 20px;
            padding: 12px 14px;
            border: 1px solid #b8ecef;
            border-radius: 7px;
            background: #e8fafa;
            color: #006d7b;
            font-size: 13px;
        }

        /* Footer */

        .auth-footer {
            padding: 24px 20px;
            border-top: 1px solid var(--border);
            background: #fff;
            color: #87969d;
            text-align: center;
            font-size: 12px;
        }

        /* Responsive */

        @media (max-width: 600px) {
            .auth-header {
                height: 70px;
                padding: 0 20px;
            }

            .auth-logo {
                font-size: 20px;
            }

            .auth-main {
                padding: 35px 16px;
                align-items: flex-start;
            }

            .auth-card {
                padding: 30px 22px;
                border-radius: 11px;
            }

            .auth-heading h1 {
                font-size: 26px;
            }

            .auth-captcha {
                margin: 20px 0;
            }

            .auth-captcha-error {
                display: none;
                margin-top: 10px;
                padding: 12px 14px;
                border: 1px solid #fecaca;
                border-radius: 7px;
                background: #fef2f2;
                color: #b91c1c;
                font-size: 13px;
                line-height: 1.5;
            }

            .auth-captcha-error.visible {
                display: block;
            }
        }
    </style>
</head>

<body>
<div class="auth-page">

    <header class="auth-header">
        <a href="{{ url('/') }}" class="auth-logo">
            BLUE<span>CURRENT</span>
        </a>

        <a href="{{ url('/') }}" class="auth-back">
            Back to website →
        </a>
    </header>

    <main class="auth-main">
        <section class="auth-card">
            {{ $slot }}
        </section>
    </main>

    <footer class="auth-footer">
        Funding a cleaner ocean, together.
        © {{ date('Y') }} Blue Current Foundation.
    </footer>

</div>

<script>
    window.turnstileError = function () {
        showCaptchaError(
            'Cloudflare verification failed. Please try again.'
        );
    };

    window.turnstileExpired = function () {
        showCaptchaError(
            'Your CAPTCHA has expired. Please verify again.'
        );
    };

    window.turnstileSuccess = function () {
        hideCaptchaError();
    };

    function showCaptchaError(message) {
        const error = document.getElementById('turnstile-error');

        if (error) {
            error.textContent = message;
            error.classList.add('visible');
        }
    }

    function hideCaptchaError() {
        const error = document.getElementById('turnstile-error');

        if (error) {
            error.textContent = '';
            error.classList.remove('visible');
        }
    }
</script>
</body>
</html>

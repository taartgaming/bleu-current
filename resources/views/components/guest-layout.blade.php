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
        body {
            margin: 0;
            font-family: 'Figtree', sans-serif;
            background: #f7fafb;
            color: #001f3f;
        }

        .auth-page {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .auth-nav {
            height: 82px;
            padding: 0 8%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: white;
            border-bottom: 1px solid #e8eff1;
        }

        .auth-logo {
            color: #001f3f;
            text-decoration: none;
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .auth-logo span {
            color: #01cbe1;
        }

        .auth-nav a:last-child {
            color: #001f3f;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }

        .auth-main {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 55px 20px;
        }

        .auth-card {
            width: 100%;
            max-width: 460px;
            padding: 42px;
            background: white;
            border: 1px solid #e7eef0;
            border-radius: 14px;
            box-shadow: 0 12px 40px rgba(0, 31, 63, 0.06);
        }

        .auth-heading {
            margin-bottom: 30px;
        }

        .auth-heading h1 {
            margin: 0 0 9px;
            font-size: 30px;
            font-weight: 800;
            letter-spacing: -1px;
            color: #001f3f;
        }

        .auth-heading p {
            margin: 0;
            color: #71818a;
            font-size: 14px;
            line-height: 1.6;
        }

        .auth-field {
            margin-bottom: 21px;
        }

        .auth-label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 600;
            color: #001f3f;
        }

        .auth-input {
            width: 100%;
            box-sizing: border-box;
            padding: 13px 15px;
            border: 1px solid #dce5e8;
            border-radius: 7px;
            outline: none;
            font-family: inherit;
            font-size: 14px;
            color: #001f3f;
            background: white;
            transition: border-color .2s, box-shadow .2s;
        }

        .auth-input:focus {
            border-color: #01cbe1;
            box-shadow: 0 0 0 3px rgba(1, 203, 225, .12);
        }

        .auth-button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 7px;
            background: #01cbe1;
            color: #001f3f;
            font-family: inherit;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: background .2s, transform .2s;
        }

        .auth-button:hover {
            background: #00b8cf;
            transform: translateY(-1px);
        }

        .auth-error {
            margin-top: 7px;
            color: #dc2626;
            font-size: 13px;
        }

        .auth-link {
            color: #008fa5;
            text-decoration: none;
            font-weight: 600;
        }

        .auth-link:hover {
            text-decoration: underline;
        }

        .auth-footer {
            padding: 22px;
            text-align: center;
            color: #87969d;
            font-size: 12px;
        }

        .auth-status {
            margin-bottom: 20px;
            padding: 12px;
            border-radius: 7px;
            background: #e8fafa;
            color: #006d7b;
            font-size: 13px;
        }

        @media (max-width: 520px) {
            .auth-nav {
                padding: 0 20px;
            }

            .auth-card {
                padding: 28px 22px;
            }

            .auth-heading h1 {
                font-size: 26px;
            }
        }
    </style>
</head>

<body>
<div class="auth-page">

    <header class="auth-nav">
        <a href="{{ url('/') }}" class="auth-logo">
            BLUE<span>CURRENT</span>
        </a>

        <a href="{{ url('/') }}">Back to website</a>
    </header>

    <main class="auth-main">
        <div class="auth-card">
            {{ $slot }}
        </div>
    </main>

    <footer class="auth-footer">
        Funding a cleaner ocean, together. © {{ date('Y') }} Blue Current Foundation.
    </footer>

</div>
</body>
</html>

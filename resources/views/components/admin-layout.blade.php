@props(['title' => 'Admin'])

{{-- Admin shell: sidebar + top bar (Figma: admin-new-post). Put top-bar content in the "actions" and "breadcrumb" slots. --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title }} | Blue Current admin</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet"/>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-canvas font-sans text-copy antialiased">
@php
    $user = auth()->user();
    $initials = collect(explode(' ', $user->name))->map(fn ($part) => mb_substr($part, 0, 1))->take(2)->implode('');

    // Only "Blog posts" and "Categories" have an admin page for now; the rest are shown as coming soon.
    $navItems = [
        ['label' => 'Dashboard', 'route' => null],
        ['label' => 'Blog posts', 'route' => 'admin.blog.index', 'active' => 'admin.blog.*'],
        ['label' => 'Categories', 'route' => 'admin.categories.index', 'active' => 'admin.categories.*'],
        ['label' => 'Challenges', 'route' => null],
        ['label' => 'Badges', 'route' => null],
        ['label' => 'Donations', 'route' => null],
        ['label' => 'Users', 'route' => null],
    ];
@endphp

<div class="flex min-h-screen">
    {{-- Sidebar --}}
    <aside class="sticky top-0 hidden h-screen w-60 shrink-0 flex-col border-r border-hairline-soft bg-white px-4 lg:flex">
        <a href="{{ route('Home') }}" class="mt-6 flex items-center px-3">
            <img src="{{ asset('images/blue-current-logo.png') }}" alt="Blue Current" class="h-10 w-auto">
        </a>

        <p class="mt-6 px-3 text-[11px] font-bold uppercase text-muted">Admin</p>

        <nav class="mt-3 space-y-1.5" aria-label="Admin">
            @foreach ($navItems as $item)
                @php($isActive = isset($item['active']) && request()->routeIs($item['active']))

                @if ($item['route'])
                    <a href="{{ route($item['route']) }}"
                       class="flex h-[38px] items-center gap-3 rounded-[10px] px-3 text-sm transition {{ $isActive ? 'bg-ocean-mist font-bold text-ocean' : 'text-copy hover:bg-canvas' }}"
                       @if ($isActive) aria-current="page" @endif>
                        <span class="h-3.5 w-3.5 rounded {{ $isActive ? 'bg-ocean' : 'bg-[#D4D4D4]' }}"></span>
                        {{ $item['label'] }}
                    </a>
                @else
                    <span class="flex h-[38px] cursor-default items-center gap-3 rounded-[10px] px-3 text-sm text-copy" title="Coming soon">
                        <span class="h-3.5 w-3.5 rounded bg-[#D4D4D4]"></span>
                        {{ $item['label'] }}
                    </span>
                @endif
            @endforeach
        </nav>

        <div class="mt-auto mb-6 flex items-center gap-2.5 px-3">
            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-ocean-deep text-[11px] font-bold uppercase text-white">
                {{ $initials }}
            </span>
            <div class="min-w-0 flex-1">
                <p class="truncate text-[13px] font-bold text-copy-strong">{{ $user->name }}</p>
                <p class="text-xs text-muted">Admin</p>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-xs text-muted hover:text-copy-strong">Log out</button>
            </form>
        </div>
    </aside>

    <div class="flex min-w-0 flex-1 flex-col">
        {{-- Top bar --}}
        <div class="sticky top-0 z-20 flex h-[72px] items-center justify-between gap-4 border-b border-hairline-soft bg-white px-6 lg:px-10">
            <div class="text-sm text-muted">
                {{ $breadcrumb ?? '' }}
            </div>
            <div class="flex items-center gap-3">
                {{ $actions ?? '' }}
            </div>
        </div>

        <main class="flex-1 px-6 pb-10 pt-6 lg:px-10">
            @if (session('status'))
                <div class="mb-4 rounded-[10px] bg-ocean-mist px-4 py-3 text-sm font-bold text-ocean-deep" role="status">
                    {{ session('status') }}
                </div>
            @endif

            {{ $slot }}
        </main>
    </div>
</div>

<x-dialog/>
</body>
</html>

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

    // Only "Blog posts", "Categories", "Users" and "Partners" have an admin page for now; the rest are shown as coming soon.
    // Icons are Heroicons (outline, 24x24) path data, drawn with currentColor.
    $navItems = [
        [
            'label' => 'Blog posts', 'route' => 'admin.blog.index', 'active' => 'admin.blog.*',
            'icon' => 'M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z',
        ],
        [
            'label' => 'Categories', 'route' => 'admin.categories.index', 'active' => 'admin.categories.*',
            'icon' => 'M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z M6 6h.008v.008H6V6Z',
        ],
        [
            'label' => 'Challenges', 'route' => null,
            'icon' => 'M16.5 18.75h-9m9 0a3 3 0 0 1 3 3h-15a3 3 0 0 1 3-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 0 1-.982-3.172M9.497 14.25a7.454 7.454 0 0 0 .981-3.172M5.25 4.236c-.982.143-1.954.317-2.916.52A6.003 6.003 0 0 0 7.73 9.728M5.25 4.236V4.5c0 2.108.966 3.99 2.48 5.228M5.25 4.236V2.721C7.456 2.41 9.71 2.25 12 2.25c2.291 0 4.545.16 6.75.47v1.516M7.73 9.728a6.726 6.726 0 0 0 2.748 1.35m8.272-6.842V4.5c0 2.108-.966 3.99-2.48 5.228m2.48-5.492a46.32 46.32 0 0 1 2.916.52 6.003 6.003 0 0 1-5.395 4.972m0 0a6.726 6.726 0 0 1-2.749 1.35m0 0a6.772 6.772 0 0 1-3.044 0',
        ],
        [
            'label' => 'Badges', 'route' => null,
            'icon' => 'M9 12.75 11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 0 1-1.043 3.296 3.746 3.746 0 0 1-3.296 1.043A3.745 3.745 0 0 1 12 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 0 1-3.296-1.043 3.745 3.745 0 0 1-1.043-3.296A3.745 3.745 0 0 1 3 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 0 1 1.043-3.296 3.746 3.746 0 0 1 3.296-1.043A3.746 3.746 0 0 1 12 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 0 1 3.296 1.043 3.746 3.746 0 0 1 1.043 3.296A3.745 3.745 0 0 1 21 12Z',
        ],
        [
            'label' => 'Users', 'route' => 'admin.users.index', 'active' => 'admin.users.*',
            'icon' => 'M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z',
        ],
        [
            'label' => 'Partners', 'route' => 'admin.partners.index', 'active' => 'admin.partners.*',
            'icon' => 'M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21',
        ],
    ];
@endphp

<div class="flex min-h-screen">
    {{-- Sidebar --}}
    <aside
        class="sticky top-0 hidden h-screen w-60 shrink-0 flex-col border-r border-hairline-soft bg-white px-4 lg:flex">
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
                        <svg class="h-[18px] w-[18px] shrink-0 {{ $isActive ? 'text-ocean' : 'text-muted' }}"
                             fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"
                             aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/>
                        </svg>
                        {{ $item['label'] }}
                    </a>
                @else
                    <span class="flex h-[38px] cursor-default items-center gap-3 rounded-[10px] px-3 text-sm text-copy"
                          title="Coming soon">
                        <svg class="h-[18px] w-[18px] shrink-0 text-muted" fill="none" viewBox="0 0 24 24"
                             stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/>
                        </svg>
                        {{ $item['label'] }}
                    </span>
                @endif
            @endforeach
        </nav>

        <div class="mt-auto mb-6 flex items-center gap-2.5 px-3">
            <span
                class="flex h-8 w-8 items-center justify-center rounded-full bg-ocean-deep text-[11px] font-bold uppercase text-white">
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
        <div
            class="sticky top-0 z-20 flex h-[72px] items-center justify-between gap-4 border-b border-hairline-soft bg-white px-6 lg:px-10">
            <div class="text-sm text-muted">
                {{ $breadcrumb ?? '' }}
            </div>
            <div class="flex items-center gap-3">
                {{ $actions ?? '' }}
            </div>
        </div>

        <main class="flex-1 px-6 pb-10 pt-6 lg:px-10">
            @if (session('status'))
                <div class="mb-4 rounded-[10px] bg-ocean-mist px-4 py-3 text-sm font-bold text-ocean-deep"
                     role="status">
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

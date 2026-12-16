<x-app-layout>
    <div x-data="{ filter: 'all' }" class="border-t border-hairline-soft">
        <div class="mx-auto max-w-[880px] px-4 pb-24 pt-[42px] sm:px-0">

            {{-- Header --}}
            <header class="relative flex flex-col gap-6 rounded-[20px] bg-ocean-mist p-6 sm:flex-row sm:items-center">
                <div
                    class="flex aspect-[176/116] w-full shrink-0 items-center justify-center rounded-xl bg-white/80 text-4xl sm:w-44">
                    🏅
                </div>

                <div class="max-w-[440px]">
                    <p class="text-[11px] font-bold uppercase text-ocean">
                        Recognition
                    </p>
                    <h1 class="mt-1 text-[32px] font-bold leading-tight text-ocean-deep">
                        Ocean Badges
                    </h1>
                    <p class="mt-2 text-[15px] leading-[22px] text-copy">
                        Earn badges by supporting ocean cleanup milestones and steady monthly contributions.
                    </p>
                </div>

                <span class="absolute right-6 top-6 rounded-full bg-white px-3 py-1 text-xs font-bold text-ocean">
                    {{ $earnedCount }} / {{ $badges->count() }} unlocked
                </span>
            </header>

            {{-- Filter Pills --}}
            <div class="mt-[22px] flex flex-wrap items-center justify-between gap-4">
                <nav aria-label="Badge filters" class="flex flex-wrap gap-2">
                    @php
                        $pill = 'inline-flex h-8 items-center rounded-full px-[14px] text-[13px] transition cursor-pointer';
                        $pillIdle = $pill.' border border-hairline text-copy hover:border-ocean hover:text-ocean';
                        $pillActive = $pill.' bg-ocean-deep font-bold text-white';
                    @endphp

                    <button
                        type="button"
                        @click="filter = 'all'"
                        :class="filter === 'all' ? '{{ $pillActive }}' : '{{ $pillIdle }}'"
                    >
                        All ({{ $badges->count() }})
                    </button>

                    <button
                        type="button"
                        @click="filter = 'earned'"
                        :class="filter === 'earned' ? '{{ $pillActive }}' : '{{ $pillIdle }}'"
                    >
                        Unlocked ({{ $earnedCount }})
                    </button>

                    <button
                        type="button"
                        @click="filter = 'locked'"
                        :class="filter === 'locked' ? '{{ $pillActive }}' : '{{ $pillIdle }}'"
                    >
                        Locked ({{ $badges->count() - $earnedCount }})
                    </button>
                </nav>

                @auth
                    <a href="{{ route('users.me') }}" class="text-[13px] font-bold text-ocean hover:underline">
                        Back to my profile &rarr;
                    </a>
                @endauth
            </div>

            {{-- Badges Grid --}}
            <div class="mt-[26px] grid gap-x-[17px] gap-y-6 sm:grid-cols-2 md:grid-cols-3">
                @foreach ($badges as $badge)
                    <article
                        x-show="filter === 'all' || (filter === 'earned' && {{ $badge->is_earned ? 'true' : 'false' }}) || (filter === 'locked' && {{ $badge->is_earned ? 'false' : 'true' }})"
                        class="flex flex-col justify-between rounded-[16px] border {{ $badge->is_earned ? 'border-ocean bg-ocean-mist/30' : 'border-hairline bg-white' }} p-5 transition hover:border-ocean"
                    >
                        <div>
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex h-14 w-14 items-center justify-center rounded-full bg-ocean-mist">
                                    <img
                                        src="{{ asset($badge->badge_picture) }}"
                                        alt="{{ $badge->name }}"
                                        class="h-8 w-8 object-contain {{ $badge->is_earned ? '' : 'opacity-40 grayscale' }}"
                                    >
                                </div>

                                @if ($badge->is_earned)
                                    <span
                                        class="rounded-full bg-ocean-deep px-2.5 py-0.5 text-[11px] font-bold text-white">
                                        Unlocked
                                    </span>
                                @else
                                    <span
                                        class="rounded-full border border-hairline bg-white px-2.5 py-0.5 text-[11px] font-medium text-muted">
                                        Locked
                                    </span>
                                @endif
                            </div>

                            <h2 class="mt-4 text-[17px] font-bold leading-snug text-ocean-deep">
                                {{ $badge->name }}
                            </h2>
                            <p class="mt-1.5 text-[13px] leading-[19px] text-copy">
                                {{ $badge->description }}
                            </p>
                        </div>

                        <div class="mt-5 border-t border-hairline-soft pt-3.5">
                            <div class="flex justify-between text-xs">
                                <span class="{{ $badge->is_earned ? 'font-bold text-ocean' : 'text-muted' }}">
                                    {{ $badge->is_earned && $badge->earned_at ? 'Earned ' . \Carbon\Carbon::parse($badge->earned_at)->format('d M Y') : 'Progress' }}
                                </span>
                                <span class="font-bold text-copy-strong">
                                    {{ $badge->progress_text }}
                                </span>
                            </div>

                            <div class="mt-2 h-1.5 w-full overflow-hidden rounded-full bg-ocean-mist">
                                <div
                                    class="h-full rounded-full {{ $badge->is_earned ? 'bg-ocean' : 'bg-ocean-deep' }}"
                                    style="width: {{ $badge->progress_percent }}%"
                                ></div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>

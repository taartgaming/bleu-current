<x-app-layout>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:700,800,900|inter:400,500,600,700" rel="stylesheet">

    <header
        class="px-[max(1.5rem,5vw,calc((100%_-_1728px)/2))] grid items-center gap-12 py-16 lg:grid-cols-[1fr_520px] lg:py-24">
        <section>
            <h1 class="max-w-2xl font-display text-5xl leading-[1.05] font-black text-[#002E40] lg:text-7xl">Our
                partners</h1>
            <p class="mt-6 max-w-xl text-lg leading-relaxed font-semibold text-[#526871]">These companies pledged
                toward our 2026 goal. Every pledge counts the same way, so partners are listed alphabetically.</p>
        </section>

        <section class="rounded-2xl bg-[#002E40] p-8 text-white lg:p-10">
            <h2 class="font-display text-6xl font-black">{{ $raisedShort }}</h2>
            <p class="mt-1 text-[#CADDE3]">raised together of a {{ $goalShort }} goal</p>
            <progress value="{{ $percent }}" max="100"
                      class="mt-8 h-2.5 w-full appearance-none overflow-hidden rounded-full bg-[#315362] [&::-moz-progress-bar]:bg-[#01CBE1] [&::-webkit-progress-bar]:bg-[#315362] [&::-webkit-progress-value]:rounded-full [&::-webkit-progress-value]:bg-[#01CBE1]">
                {{ $percent }}%
            </progress>
            <p class="mt-4 text-sm">
                <strong class="font-bold text-[#01CBE1]">{{ $partners->count() }}</strong>
                {{ Str::plural('partner company', $partners->count()) }}, {{ $percent }}% of goal reached
            </p>
        </section>
    </header>

    <main class="text-[#526871]">
        <section class="px-[max(1.5rem,5vw,calc((100%_-_1728px)/2))] bg-[#EFFAFC] py-16 lg:py-24">
            <h2 class="font-display text-4xl font-extrabold text-[#002E40]">Meet our partners</h2>

            @if ($partners->isEmpty())
                <p class="mt-6 max-w-xl font-semibold leading-relaxed">No confirmed partners yet. Yours could be the
                    first name on this page.</p>
            @else
                <ul class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                    @foreach ($partners as $partner)
                        <li class="rounded-xl border border-[#DFE8EB] bg-white px-5 py-4">
                            <h3 class="font-display text-lg font-bold text-[#002E40]">{{ $partner->company }}</h3>
                            <p class="text-sm font-semibold text-[#007C8A]">{{ $partner->industry }}</p>
                            @if ($partner->tagline)
                                <p class="mt-1 text-sm">{{ $partner->tagline }}</p>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        <section class="px-[max(1.5rem,5vw,calc((100%_-_1728px)/2))] py-16 lg:py-24">
            <h2 class="font-display text-4xl font-extrabold text-[#002E40]">Want your company here?</h2>
            <p class="mt-3 max-w-xl font-semibold leading-relaxed">Pledge any amount. Once we confirm your donation,
                your company appears on this page at the next weekly update.</p>
            <a href="{{ route('partner.index') }}#pledge"
               class="mt-8 inline-block rounded-full bg-[#01CBE1] px-8 py-4 font-display text-lg font-bold text-[#002E40] transition hover:bg-[#007C8A] hover:text-white">Become
                a Blue Current partner →</a>
        </section>
    </main>
</x-app-layout>

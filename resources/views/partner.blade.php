<x-app-layout>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Blue Current – Partners</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:700,800,900|inter:400,500,600,700" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/partners.js'])
    </head>
    <body class="bg-white font-body text-[#4A5568] antialiased">

    <header
        class="px-[max(1.5rem,5vw,calc((100%_-_1728px)/2))] grid items-center gap-12 py-16 lg:grid-cols-[1fr_520px] lg:py-28">
        <section>
            <h1 class="max-w-2xl font-display text-5xl leading-[1.05] font-black text-[#001B3A] lg:text-7xl">Let's
                clean the ocean together.</h1>
            <p class="mt-6 max-w-xl text-lg leading-relaxed font-semibold text-[#4A5568]">Whether you're a small local
                business or a large company, there's a place for you. Leave your details, we'll have a relaxed chat,
                and together we figure out what fits.</p>
            <a href="#pledge"
               class="mt-8 inline-block rounded-full bg-[#01CBE1] px-8 py-4 font-display text-lg font-bold text-[#001B3A] transition hover:bg-[#0089A0] hover:text-white">Let's
                talk →</a>
        </section>

        <section class="rounded-2xl bg-[#001B3A] p-8 text-white lg:p-10">
            <h2 class="font-display text-6xl font-black">{{ $raisedShort }}</h2>
            <p class="mt-1 text-[#B3C3CB]">raised together toward our {{ $goalShort }} goal</p>
            <progress value="{{ $percent }}" max="100"
                      class="mt-8 h-2.5 w-full appearance-none overflow-hidden rounded-full bg-[#113354] [&::-moz-progress-bar]:bg-[#01CBE1] [&::-webkit-progress-bar]:bg-[#113354] [&::-webkit-progress-value]:rounded-full [&::-webkit-progress-value]:bg-[#01CBE1]">
                {{ $percent }}%
            </progress>
            <p class="mt-4 flex justify-between text-sm">
                <span>{{ $percent }}% of the way there</span>
                <span class="font-bold text-[#01CBE1]">
                {{ $remaining > 0 ? $remainingShort . ' still to go' : 'Goal reached, thank you!' }}
            </span>
            </p>
            <ul class="mt-8 grid grid-cols-2 gap-6 border-t border-[#113354] pt-8">
                <li>
                    <strong class="block font-display text-3xl font-black">{{ $partnerCount }}</strong>
                    <p class="text-sm text-[#B3C3CB]">companies already on board</p>
                </li>
                <li>
                    <strong class="block font-display text-3xl font-black">14</strong>
                    <p class="text-sm text-[#B3C3CB]">cleanup projects supported</p>
                </li>
            </ul>
        </section>
    </header>

    <main class="text-[#4A5568]">
        <section class="px-[max(1.5rem,5vw,calc((100%_-_1728px)/2))] bg-[#F2FCFD] py-16 lg:py-24">
            <h2 class="font-display text-4xl font-extrabold text-[#001B3A]">How it works</h2>
            <p class="mt-3 max-w-xl font-semibold leading-relaxed">No tiers, no rankings and no minimum.
                Every partner helps toward the same goal, big or small.</p>

            <ol class="mt-10 grid gap-4 [counter-reset:step] sm:grid-cols-2 lg:grid-cols-4">
                <li class="rounded-xl border border-gray-200 bg-white p-6 [counter-increment:step] before:mb-5 before:grid before:size-9 before:place-items-center before:rounded-md before:bg-[#CCF3FF] before:text-sm before:font-bold before:text-[#001B3A] before:content-[counter(step)] last:before:bg-[#01CBE1]">
                    <h3 class="font-display text-lg font-bold text-[#001B3A]">Say hello</h3>
                    <p class="mt-2 text-sm leading-relaxed">Tell us who you are and how we can reach you. It only takes
                        a minute.</p>
                </li>
                <li class="rounded-xl border border-gray-200 bg-white p-6 [counter-increment:step] before:mb-5 before:grid before:size-9 before:place-items-center before:rounded-md before:bg-[#CCF3FF] before:text-sm before:font-bold before:text-[#001B3A] before:content-[counter(step)] last:before:bg-[#01CBE1]">
                    <h3 class="font-display text-lg font-bold text-[#001B3A]">We have a chat</h3>
                    <p class="mt-2 text-sm leading-relaxed">We get in touch for an informal conversation about what
                        working together could look like. No strings attached.</p>
                </li>
                <li class="rounded-xl border border-gray-200 bg-white p-6 [counter-increment:step] before:mb-5 before:grid before:size-9 before:place-items-center before:rounded-md before:bg-[#CCF3FF] before:text-sm before:font-bold before:text-[#001B3A] before:content-[counter(step)] last:before:bg-[#01CBE1]">
                    <h3 class="font-display text-lg font-bold text-[#001B3A]">We make an impact</h3>
                    <p class="mt-2 text-sm leading-relaxed">Your support goes to one of the verified cleanup projects
                        Blue Current works with.</p>
                </li>
                <li class="rounded-xl border border-gray-200 bg-white p-6 [counter-increment:step] before:mb-5 before:grid before:size-9 before:place-items-center before:rounded-md before:bg-[#CCF3FF] before:text-sm before:font-bold before:text-[#001B3A] before:content-[counter(step)] last:before:bg-[#01CBE1]">
                    <h3 class="font-display text-lg font-bold text-[#001B3A]">Welcome aboard</h3>
                    <p class="mt-2 text-sm leading-relaxed">Once we've agreed on everything together, your company
                        appears on our partners page.</p>
                </li>
            </ol>
        </section>

        <section id="pledge"
                 class="px-[max(1.5rem,5vw,calc((100%_-_1728px)/2))] grid items-start gap-10 py-16 lg:grid-cols-[1fr_400px] lg:gap-16 lg:py-24">
            <form method="POST" action="{{ route('partner.store') }}"
                  class="flex flex-wrap items-center gap-x-6 gap-y-6">
                @csrf
                <h2 class="w-full font-display text-4xl font-extrabold text-[#001B3A]">Let's get to know each other</h2>
                <p class="-mt-4 w-full">Leave your details below and we'll reach out for a friendly, no-pressure
                    conversation.</p>

                @if (session('status'))
                    <p role="status" class="w-full rounded-lg bg-[#CCF3FF] px-4 py-3 font-semibold text-[#001B3A]">
                        {{ session('status') }}
                    </p>
                @endif

                @if ($errors->any())
                    <p role="alert"
                       class="w-full rounded-lg border border-red-600 bg-white px-4 py-3 font-semibold text-red-600">
                        Almost there! Please check the fields marked in red below.
                    </p>
                @endif

                <div class="w-full md:w-[calc(50%_-_0.75rem)]">
                    <label for="company" class="mb-2 block text-sm font-bold text-[#001B3A]">Company name</label>
                    <input id="company" name="company" type="text" value="{{ old('company') }}" required
                           class="w-full rounded-lg border border-gray-200 px-4 py-3 text-[#001B3A] focus:border-[#01CBE1] focus:ring-2 focus:ring-[#01CBE1]/30 focus:outline-none">
                    @error('company') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="w-full md:w-[calc(50%_-_0.75rem)]">
                    <label for="industry" class="mb-2 block text-sm font-bold text-[#001B3A]">What does your company
                        do?</label>
                    <input id="industry" name="industry" type="text" value="{{ old('industry') }}" required
                           placeholder="e.g. Hospitality, Retail, Tech"
                           class="w-full rounded-lg border border-gray-200 px-4 py-3 text-[#001B3A] focus:border-[#01CBE1] focus:ring-2 focus:ring-[#01CBE1]/30 focus:outline-none">
                    @error('industry') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="w-full">
                    <label for="tagline" class="block text-sm font-bold text-[#001B3A]">Tagline <span
                            class="font-normal text-[#4A5568]">(optional)</span></label>
                    <p class="mt-1 mb-2 text-sm">A short line about your company, shown under your name on the partners
                        page. You can always add or change it later.</p>
                    <input id="tagline" name="tagline" type="text" maxlength="80" value="{{ old('tagline') }}"
                           class="w-full rounded-lg border border-gray-200 px-4 py-3 text-[#001B3A] focus:border-[#01CBE1] focus:ring-2 focus:ring-[#01CBE1]/30 focus:outline-none">
                    @error('tagline') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="w-full md:w-[calc(50%_-_0.75rem)]">
                    <label for="contact_name" class="mb-2 block text-sm font-bold text-[#001B3A]">Your name</label>
                    <input id="contact_name" name="contact_name" type="text" value="{{ old('contact_name') }}" required
                           class="w-full rounded-lg border border-gray-200 px-4 py-3 text-[#001B3A] focus:border-[#01CBE1] focus:ring-2 focus:ring-[#01CBE1]/30 focus:outline-none">
                    @error('contact_name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="w-full md:w-[calc(50%_-_0.75rem)]">
                    <label for="email" class="mb-2 block text-sm font-bold text-[#001B3A]">Where can we reach
                        you?</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required
                           placeholder="you@company.com"
                           class="w-full rounded-lg border border-gray-200 px-4 py-3 text-[#001B3A] focus:border-[#01CBE1] focus:ring-2 focus:ring-[#01CBE1]/30 focus:outline-none">
                    @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <button type="submit"
                        class="rounded-full bg-[#01CBE1] px-8 py-4 font-display text-lg font-bold text-[#001B3A] transition hover:bg-[#0089A0] hover:text-white">
                    Start the conversation &rarr;
                </button>
                <p class="text-sm">No commitment, no payment. We'll simply get in touch.</p>
            </form>

            <div class="flex flex-col gap-4 lg:sticky lg:top-8">
                <section class="overflow-hidden rounded-xl border border-gray-200">
                    <p class="border-b border-gray-200 bg-white px-5 py-3 text-xs font-bold tracking-wider uppercase">
                        How you could appear on our partners page</p>
                    <div class="bg-[#F2FCFD] px-5 py-4">
                        <h3 id="preview-name" class="font-display text-lg font-bold text-[#001B3A]">Your company</h3>
                        <p id="preview-industry" class="text-sm font-semibold text-[#0089A0]">Your industry</p>
                        <p id="preview-tagline" class="text-sm">Your tagline</p>
                    </div>
                </section>

                <p class="text-sm leading-relaxed">Nothing is shown publicly until we've talked and you've agreed to
                    the partnership.</p>
            </div>
        </section>
    </main>
    </body>
    </html>
</x-app-layout>

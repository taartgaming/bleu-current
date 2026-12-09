<x-app-layout>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Blue Current – Partners</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:700,800,900|inter:400,500,600,700" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/partner.js'])
    </head>
    <body class="bg-white font-body text-[#526871] antialiased">
    @php($amount = (int) old('amount', 100000))

    <header
        class="px-[max(1.5rem,5vw,calc((100%_-_1728px)/2))] grid items-center gap-12 py-16 lg:grid-cols-[1fr_520px] lg:py-28">
        <section>
            <h1 class="max-w-2xl font-display text-5xl leading-[1.05] font-black text-[#002E40] lg:text-7xl">Partner
                with
                Blue Current.</h1>
            <p class="mt-6 max-w-xl text-lg leading-relaxed font-semibold text-[#526871]">Pledge any amount toward our
                2026 goal. Every dollar funds a verified cleanup project, and every partner is shown on our partners
                page.</p>
            <a href="#pledge"
               class="mt-8 inline-block rounded-full bg-[#01CBE1] px-8 py-4 font-display text-lg font-bold text-[#002E40] transition hover:bg-[#007C8A] hover:text-white">Become
                a Blue Current partner →</a>
        </section>

        <section class="rounded-2xl bg-[#002E40] p-8 text-white lg:p-10">
            <h2 class="font-display text-6xl font-black">{{ $raisedShort }}</h2>
            <p class="mt-1 text-[#CADDE3]">raised of a {{ $goalShort }} goal</p>
            <progress value="{{ $percent }}" max="100"
                      class="mt-8 h-2.5 w-full appearance-none overflow-hidden rounded-full bg-[#315362] [&::-moz-progress-bar]:bg-[#01CBE1] [&::-webkit-progress-bar]:bg-[#315362] [&::-webkit-progress-value]:rounded-full [&::-webkit-progress-value]:bg-[#01CBE1]">
                {{ $percent }}%
            </progress>
            <p class="mt-4 flex justify-between text-sm">
                <span>{{ $percent }}% of goal reached</span>
                <span class="font-bold text-[#01CBE1]">
                {{ $remaining > 0 ? $remainingShort . ' to go' : 'Goal reached!' }}
            </span>
            </p>
            <ul class="mt-8 grid grid-cols-2 gap-6 border-t border-[#315362] pt-8">
                <li>
                    <strong class="block font-display text-3xl font-black">{{ $partnerCount }}</strong>
                    <p class="text-sm text-[#CADDE3]">partner companies</p>
                </li>
                <li>
                    <strong class="block font-display text-3xl font-black">14</strong>
                    <p class="text-sm text-[#CADDE3]">cleanup projects supported</p>
                </li>
            </ul>
        </section>
    </header>

    <main>
        <section class="px-[max(1.5rem,5vw,calc((100%_-_1728px)/2))] bg-[#EFFAFC] py-16 lg:py-24">
            <h2 class="font-display text-4xl font-extrabold text-[#002E40]">What partnering looks like</h2>
            <p class="mt-3 max-w-xl font-semibold leading-relaxed">There are no tiers and no rankings.
                You pledge what fits your company, and every pledge counts toward the
                same goal.</p>

            <ol class="mt-10 grid gap-4 [counter-reset:step] sm:grid-cols-2 lg:grid-cols-4">
                <li class="rounded-xl border border-[#DFE8EB] bg-white p-6 [counter-increment:step] before:mb-5 before:grid before:size-9 before:place-items-center before:rounded-md before:bg-[#CCF4F8] before:text-sm before:font-bold before:text-[#002E40] before:content-[counter(step)] last:before:bg-[#01CBE1]">
                    <h3 class="font-display text-lg font-bold text-[#002E40]">Choose your pledge</h3>
                    <p class="mt-2 text-sm leading-relaxed">Any amount, in US dollars. Tell us your company name,
                        industry and a one-line tagline.</p>
                </li>
                <li class="rounded-xl border border-[#DFE8EB] bg-white p-6 [counter-increment:step] before:mb-5 before:grid before:size-9 before:place-items-center before:rounded-md before:bg-[#CCF4F8] before:text-sm before:font-bold before:text-[#002E40] before:content-[counter(step)] last:before:bg-[#01CBE1]">
                    <h3 class="font-display text-lg font-bold text-[#002E40]">We confirm the donation</h3>
                    <p class="mt-2 text-sm leading-relaxed">We only count confirmed donations, so we check yours in
                        before it is added to the total.</p>
                </li>
                <li class="rounded-xl border border-[#DFE8EB] bg-white p-6 [counter-increment:step] before:mb-5 before:grid before:size-9 before:place-items-center before:rounded-md before:bg-[#CCF4F8] before:text-sm before:font-bold before:text-[#002E40] before:content-[counter(step)] last:before:bg-[#01CBE1]">
                    <h3 class="font-display text-lg font-bold text-[#002E40]">It funds verified cleanup</h3>
                    <p class="mt-2 text-sm leading-relaxed">Every dollar goes to one of the verified cleanup projects
                        Blue Current supports.</p>
                </li>
                <li class="rounded-xl border border-[#DFE8EB] bg-white p-6 [counter-increment:step] before:mb-5 before:grid before:size-9 before:place-items-center before:rounded-md before:bg-[#CCF4F8] before:text-sm before:font-bold before:text-[#002E40] before:content-[counter(step)] last:before:bg-[#01CBE1]">
                    <h3 class="font-display text-lg font-bold text-[#002E40]">You join our partners</h3>
                    <p class="mt-2 text-sm leading-relaxed">Your name, tagline and industry appear on the partners
                        page at the next weekly update.</p>
                </li>
            </ol>
        </section>

        <section id="pledge"
                 class="px-[max(1.5rem,5vw,calc((100%_-_1728px)/2))] grid items-start gap-10 py-16 lg:grid-cols-[1fr_400px] lg:gap-16 lg:py-24">
            <form method="POST" action="{{ route('partner.store') }}" data-goal="{{ $goal }}"
                  data-raised="{{ $raised }}"
                  class="flex flex-wrap items-center gap-x-6 gap-y-6">
                @csrf
                <h2 class="w-full font-display text-4xl font-extrabold text-[#002E40]">Become an ocean partner</h2>
                <p class="-mt-4 w-full">Fill in your details and see what your pledge adds to
                    the 2026 goal.</p>

                @if (session('status'))
                    <p role="status" class="w-full rounded-lg bg-[#CCF4F8] px-4 py-3 font-semibold text-[#002E40]">
                        {{ session('status') }}
                    </p>
                @endif

                @if ($errors->any())
                    <p role="alert" class="w-full rounded-lg bg-red-50 px-4 py-3 font-semibold text-red-700">
                        Something isn't right yet. Check the fields marked in red below.
                    </p>
                @endif

                <fieldset class="w-full min-w-0">
                    <legend class="mb-3 text-sm font-bold text-[#002E40]">Pledge amount (USD)</legend>

                    <div class="relative grid grid-cols-2 gap-3 sm:grid-cols-4">
                        @foreach ([10000 => '$10K', 50000 => '$50K', 100000 => '$100K', 250000 => '$250K'] as $value => $label)
                            <button type="button" data-amount="{{ $value }}"
                                    aria-pressed="{{ $amount === $value ? 'true' : 'false' }}"
                                    class="rounded-full border border-[#DFE8EB] bg-white py-3 font-display text-lg font-bold text-[#002E40] transition hover:border-[#01CBE1] aria-pressed:border-[#002E40] aria-pressed:bg-[#002E40] aria-pressed:text-white">
                                {{ $label }}
                            </button>
                        @endforeach

                        <label for="amount" class="col-span-full mt-2 text-sm">Or enter your own amount</label>
                        <span
                            class="pointer-events-none absolute bottom-0 left-0 flex h-14 items-center pl-5 font-bold text-[#002E40]">$</span>
                        <input id="amount" name="amount" type="number" min="1" max="10000000" value="{{ $amount }}"
                               required
                               class="col-span-full h-14 w-full rounded-lg border border-[#DFE8EB] pr-4 pl-10 text-lg font-bold text-[#002E40] focus:border-[#01CBE1] focus:ring-2 focus:ring-[#01CBE1]/30 focus:outline-none">
                    </div>

                    @error('amount') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                </fieldset>

                <div class="w-full md:w-[calc(50%_-_0.75rem)]">
                    <label for="company" class="mb-2 block text-sm font-bold text-[#002E40]">Company name</label>
                    <input id="company" name="company" type="text" value="{{ old('company') }}" required
                           class="w-full rounded-lg border border-[#DFE8EB] px-4 py-3 text-[#002E40] focus:border-[#01CBE1] focus:ring-2 focus:ring-[#01CBE1]/30 focus:outline-none">
                    @error('company') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="w-full md:w-[calc(50%_-_0.75rem)]">
                    <label for="industry" class="mb-2 block text-sm font-bold text-[#002E40]">Industry</label>
                    <input id="industry" name="industry" type="text" value="{{ old('industry') }}" required
                           class="w-full rounded-lg border border-[#DFE8EB] px-4 py-3 text-[#002E40] focus:border-[#01CBE1] focus:ring-2 focus:ring-[#01CBE1]/30 focus:outline-none">
                    @error('industry') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="w-full">
                    <label for="tagline" class="block text-sm font-bold text-[#002E40]">Tagline</label>
                    <p class="mt-1 mb-2 text-sm">One line, shown under your name on the partners page</p>
                    <input id="tagline" name="tagline" type="text" maxlength="80" value="{{ old('tagline') }}"
                           class="w-full rounded-lg border border-[#DFE8EB] px-4 py-3 text-[#002E40] focus:border-[#01CBE1] focus:ring-2 focus:ring-[#01CBE1]/30 focus:outline-none">
                    @error('tagline') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="w-full md:w-[calc(50%_-_0.75rem)]">
                    <label for="contact_name" class="mb-2 block text-sm font-bold text-[#002E40]">Contact name</label>
                    <input id="contact_name" name="contact_name" type="text" value="{{ old('contact_name') }}" required
                           class="w-full rounded-lg border border-[#DFE8EB] px-4 py-3 text-[#002E40] focus:border-[#01CBE1] focus:ring-2 focus:ring-[#01CBE1]/30 focus:outline-none">
                    @error('contact_name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="w-full md:w-[calc(50%_-_0.75rem)]">
                    <label for="email" class="mb-2 block text-sm font-bold text-[#002E40]">Work email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required
                           class="w-full rounded-lg border border-[#DFE8EB] px-4 py-3 text-[#002E40] focus:border-[#01CBE1] focus:ring-2 focus:ring-[#01CBE1]/30 focus:outline-none">
                    @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <label class="flex w-full items-center gap-3 text-sm">
                    <input type="checkbox" name="consent" required
                           @checked(old('consent')) class="size-4 shrink-0 accent-[#01CBE1]">
                    I agree that my company name, industry and tagline are shown publicly on the partners page.
                </label>
                @error('consent') <p class="-mt-4 w-full text-sm text-red-600">{{ $message }}</p> @enderror

                <button type="submit"
                        class="rounded-full bg-[#01CBE1] px-8 py-4 font-display text-lg font-bold text-[#002E40] transition hover:bg-[#007C8A] hover:text-white">
                    Pledge <span id="pledge-label">${{ number_format($amount) }}</span> &rarr;
                </button>
                <p class="text-sm">No payment yet. We contact you to confirm.</p>
            </form>

            <div class="flex flex-col gap-4 lg:sticky lg:top-8">
                <section class="rounded-2xl bg-[#002E40] p-8 text-white">
                    <p class="text-xs font-bold tracking-wider text-[#01CBE1] uppercase">Your contribution</p>
                    <h2 id="contribution" class="mt-3 font-display text-5xl font-black">
                        +${{ number_format($amount) }}</h2>
                    <p class="mt-1 text-[#CADDE3]">toward the 2026 goal</p>
                    <progress id="goal-bar" value="0" max="100"
                              class="mt-6 h-2.5 w-full appearance-none overflow-hidden rounded-full bg-[#315362] [&::-moz-progress-bar]:bg-[#01CBE1] [&::-webkit-progress-bar]:bg-[#315362] [&::-webkit-progress-value]:rounded-full [&::-webkit-progress-value]:bg-[#01CBE1]">
                    </progress>
                    <p class="mt-4 text-sm">With your pledge: <span id="new-total"></span> raised,
                        <span id="goal-pct" class="font-bold text-[#01CBE1]"></span>
                    </p>
                    <p id="remaining" class="mt-1 text-sm text-[#CADDE3]"></p>
                </section>

                <section class="overflow-hidden rounded-xl border border-[#DFE8EB]">
                    <p class="border-b border-[#DFE8EB] bg-[#F5F8F9] px-5 py-3 text-xs font-bold tracking-wider uppercase">
                        Preview on the partners page</p>
                    <div class="bg-[#EFFAFC] px-5 py-4">
                        <h3 id="preview-name" class="font-display text-lg font-bold text-[#002E40]">Your company</h3>
                        <p id="preview-industry" class="text-sm font-semibold text-[#007C8A]">Your industry</p>
                        <p id="preview-tagline" class="text-sm">Your tagline</p>
                    </div>
                </section>

                <p class="text-sm leading-relaxed">Only confirmed donations are counted. The partners page updates
                    weekly.</p>
            </div>
        </section>
    </main>
    </body>
    </html>
</x-app-layout>

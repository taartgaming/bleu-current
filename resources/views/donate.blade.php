<x-app-layout>
    <header class="border-b border-slate-100">
        <ul class="mx-auto grid max-w-6xl grid-cols-2 divide-y divide-slate-100 sm:grid-cols-4 sm:divide-x sm:divide-y-0">
            <li class="px-6 py-6">
                <strong class="block text-3xl font-extrabold tracking-tight text-[#00C4DF]">65M+</strong>
                <span class="mt-1 block text-xs text-slate-500">kilograms of plastic removed</span>
            </li>
            <li class="px-6 py-6">
                <strong class="block text-3xl font-extrabold tracking-tight text-[#00C4DF]">14</strong>
                <span class="mt-1 block text-xs text-slate-500">cleanup projects supported</span>
            </li>
            <li class="px-6 py-6">
                <strong class="block text-3xl font-extrabold tracking-tight text-[#00C4DF]">8</strong>
                <span class="mt-1 block text-xs text-slate-500">companies taking action</span>
            </li>
            <li class="px-6 py-6">
                <strong class="block text-3xl font-extrabold tracking-tight text-[#00C4DF]">84%</strong>
                <span class="mt-1 block text-xs text-slate-500">of our yearly goal reached</span>
            </li>
        </ul>
    </header>

    <main class="mx-auto max-w-6xl space-y-24 px-4 py-8 sm:px-6">

        <!-- Section 01: Take Action -->
        <section id="take-action"
                 class="grid gap-12 rounded-3xl bg-[#EDF5F8] p-8 md:p-14 lg:grid-cols-12 lg:items-center">

            <div class="lg:col-span-6">
                <p class="mb-4 text-[11px] font-bold uppercase tracking-[0.15em] text-[#00A8C6]">01 — Take Action</p>
                <h1 class="text-4xl font-extrabold leading-[1.08] tracking-tight text-[#062333] sm:text-5xl lg:text-[54px]">
                    Make waves with your donation.
                </h1>
                <p class="mt-6 max-w-md text-base leading-relaxed text-slate-600">
                    Every contribution moves us closer to oceans free of plastic. Choose what works for you.
                </p>

                <ul class="mt-8 flex gap-10">
                    <li class="flex flex-col">
                        <span class="text-xl font-extrabold text-[#00A8C6]">€8.4M</span>
                        <span class="text-xs text-slate-500">raised so far</span>
                    </li>
                    <li class="flex flex-col">
                        <span class="text-xl font-extrabold text-[#00A8C6]">14</span>
                        <span class="text-xs text-slate-500">cleanup projects</span>
                    </li>
                </ul>

                <hr class="my-8 border-slate-200/80">

                <aside class="flex items-start gap-3">
                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-[#00A8C6]" fill="none" viewBox="0 0 24 24"
                         stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                    <div>
                        <strong class="block text-xs font-bold text-[#062333]">Secure donation</strong>
                        <p class="mt-0.5 text-xs text-slate-500">Your details are protected with industry-standard
                            encryption.</p>
                    </div>
                </aside>
            </div>

            <form id="donation-form" action="{{ route('donations.store') }}" method="POST" class="lg:col-span-6">
                @csrf

                <h2 class="text-xl font-extrabold text-[#062333]">Choose your donation</h2>
                <p class="mt-1 text-xs text-slate-500">Select an amount and how often you would like to give.</p>

                <!-- Unified Amount + Frequency Input Box -->
                <div
                    class="mt-5 flex items-center rounded-xl border border-[#062333] bg-white px-4 py-3 shadow-sm focus-within:ring-2 focus-within:ring-[#00C4DF]">
                    <label for="donation-amount" class="sr-only">Amount (€)</label>
                    <span class="text-lg font-bold text-[#00A8C6]">€</span>
                    <input
                        type="number"
                        id="donation-amount"
                        name="amount"
                        value="{{ old('amount', 50) }}"
                        min="1"
                        step="any"
                        required
                        class="ml-2 w-full border-0 bg-transparent p-0 text-2xl font-extrabold text-[#062333] focus:outline-none focus:ring-0 [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none"
                    >

                    <div class="relative flex items-center border-l border-slate-200 pl-4">
                        <label for="donation-frequency" class="sr-only">Frequency</label>
                        <select
                            id="donation-frequency"
                            name="frequency"
                            class="cursor-pointer appearance-none border-0 bg-transparent bg-none py-0 pl-0 pr-6 text-xs font-bold text-[#062333] focus:outline-none focus:ring-0"
                        >
                            <option value="one-time" @selected(old('frequency') === 'one-time')>One-time</option>
                            <option value="weekly" @selected(old('frequency') === 'weekly')>Weekly</option>
                            <option value="monthly" @selected(old('frequency', 'monthly') === 'monthly')>Monthly
                            </option>
                            <option value="yearly" @selected(old('frequency') === 'yearly')>Yearly</option>
                        </select>
                        <svg class="pointer-events-none absolute right-0 h-4 w-4 text-[#062333]" fill="none"
                             viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </div>
                </div>
                @error('amount')
                <p class="mt-1.5 text-xs font-semibold text-red-600">{{ $message }}</p>
                @enderror

                <!-- Preset Amount Pills -->
                <fieldset class="mt-4 grid grid-cols-4 gap-2.5">
                    <legend class="sr-only">Preset amounts</legend>

                    <label class="cursor-pointer">
                        <input type="radio" name="preset_amount" value="25"
                               class="peer sr-only" @checked(old('amount', 50) == 25)>
                        <span
                            class="block rounded-full border border-slate-200 bg-white py-3 text-center text-xs font-bold text-[#062333] transition-colors hover:border-[#00C4DF] peer-checked:border-[#00C4DF] peer-checked:bg-[#00C4DF] peer-checked:font-extrabold peer-checked:shadow-sm">
                €25
            </span>
                    </label>

                    <label class="relative cursor-pointer">
                        <input type="radio" name="preset_amount" value="50"
                               class="peer sr-only" @checked(old('amount', 50) == 50)>
                        <span
                            class="block rounded-full border border-slate-200 bg-white py-3 text-center text-xs font-bold text-[#062333] transition-colors hover:border-[#00C4DF] peer-checked:border-[#00C4DF] peer-checked:bg-[#00C4DF] peer-checked:font-extrabold peer-checked:shadow-sm">
                €50
            </span>
                        <small
                            class="pointer-events-none absolute -top-2.5 left-1/2 -translate-x-1/2 whitespace-nowrap rounded-full bg-[#062333] px-2 py-0.5 text-[8px] font-bold uppercase tracking-wider text-white">
                            Most Popular
                        </small>
                    </label>

                    <label class="cursor-pointer">
                        <input type="radio" name="preset_amount" value="75"
                               class="peer sr-only" @checked(old('amount', 50) == 75)>
                        <span
                            class="block rounded-full border border-slate-200 bg-white py-3 text-center text-xs font-bold text-[#062333] transition-colors hover:border-[#00C4DF] peer-checked:border-[#00C4DF] peer-checked:bg-[#00C4DF] peer-checked:font-extrabold peer-checked:shadow-sm">
                €75
            </span>
                    </label>

                    <label class="cursor-pointer">
                        <input type="radio" name="preset_amount" value="100"
                               class="peer sr-only" @checked(old('amount', 50) == 100)>
                        <span
                            class="block rounded-full border border-slate-200 bg-white py-3 text-center text-xs font-bold text-[#062333] transition-colors hover:border-[#00C4DF] peer-checked:border-[#00C4DF] peer-checked:bg-[#00C4DF] peer-checked:font-extrabold peer-checked:shadow-sm">
                €100
            </span>
                    </label>
                </fieldset>

                <p class="mt-5 flex items-start gap-2 text-xs leading-relaxed text-[#008CA3]">
                    <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-[#00C4DF]"></span>
                    <span id="impact-description">€50 can help fund collection, research, and responsible plastic processing.</span>
                </p>

                <label class="mt-4 flex cursor-pointer items-start gap-2.5 text-xs text-slate-600">
                    <input type="checkbox" name="agree_terms" required
                           class="mt-0.5 h-3.5 w-3.5 rounded border-slate-300 text-[#00C4DF] focus:ring-[#00C4DF]">
                    <span>
            I agree to the <a href="#terms" class="text-[#00A8C6] underline hover:text-[#062333]">donation terms</a> and understand this is a <span
                            id="terms-frequency">monthly</span> contribution.
        </span>
                </label>
                @error('agree_terms')
                <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>
                @enderror

                <button type="submit"
                        class="mt-6 flex w-full items-center justify-between rounded-full bg-[#00C4DF] px-7 py-4 text-sm font-extrabold text-[#062333] shadow-sm transition hover:bg-[#00b2cc]">
                    <span>Donate</span>
                    <span class="flex items-center gap-2 text-xs font-semibold">
            <span id="submit-summary" class="uppercase tracking-wider opacity-80">€50 / month</span>
            <span class="text-base">&rarr;</span>
        </span>
                </button>

                <!-- Server Confirmation Message -->
                @if (session('success'))
                    <p role="status" class="mt-4 rounded-xl bg-[#062333] px-4 py-3 text-xs font-medium text-white">
                        {{ session('success') }}
                    </p>
                @endif
            </form>
        </section>

        <!-- Section 02: Your Impact -->
        <section id="your-impact">
            <div class="mb-10 flex flex-col justify-between gap-4 md:flex-row md:items-end">
                <div>
                    <p class="mb-3 text-[11px] font-bold uppercase tracking-[0.15em] text-[#00A8C6]">02 — Your
                        Impact</p>
                    <h2 class="text-3xl font-extrabold tracking-tight text-[#062333] sm:text-4xl">See what your gift can
                        do.</h2>
                </div>
                <p class="max-w-sm text-xs leading-relaxed text-slate-500">
                    Pick a level to fill in your donation above. Every amount helps keep plastic out of our waters.
                </p>
            </div>

            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                <article
                    class="flex flex-col justify-between rounded-2xl border border-slate-200/80 bg-white p-6 transition hover:border-[#00C4DF] hover:shadow-md">
                    <div>
                        <h3 class="text-2xl font-extrabold text-[#062333]">€25</h3>
                        <h4 class="mt-3 text-sm font-bold text-[#062333]">Clear the shoreline</h4>
                        <p class="mt-2 text-xs leading-relaxed text-slate-500">
                            Funds a crew for a day of collecting plastic waste from a vulnerable coastline.
                        </p>
                    </div>
                    <a href="#take-action" data-choose-amount="25"
                       class="mt-6 inline-block text-xs font-bold text-[#00A8C6] hover:text-[#062333]">
                        Choose €25 &rarr;
                    </a>
                </article>

                <article
                    class="flex flex-col justify-between rounded-2xl border border-slate-200/80 bg-white p-6 transition hover:border-[#00C4DF] hover:shadow-md">
                    <div>
                        <h3 class="text-2xl font-extrabold text-[#062333]">€50</h3>
                        <h4 class="mt-3 text-sm font-bold text-[#062333]">Power the research</h4>
                        <p class="mt-2 text-xs leading-relaxed text-slate-500">
                            Supports the monitoring that shows where plastic enters the ocean and how to stop it.
                        </p>
                    </div>
                    <a href="#take-action" data-choose-amount="50"
                       class="mt-6 inline-block text-xs font-bold text-[#00A8C6] hover:text-[#062333]">
                        Choose €50 &rarr;
                    </a>
                </article>

                <article
                    class="flex flex-col justify-between rounded-2xl border border-slate-200/80 bg-white p-6 transition hover:border-[#00C4DF] hover:shadow-md">
                    <div>
                        <h3 class="text-2xl font-extrabold text-[#062333]">€75</h3>
                        <h4 class="mt-3 text-sm font-bold text-[#062333]">Keep rivers clean</h4>
                        <p class="mt-2 text-xs leading-relaxed text-slate-500">
                            Helps run interceptors that catch plastic in rivers before it reaches the sea.
                        </p>
                    </div>
                    <a href="#take-action" data-choose-amount="75"
                       class="mt-6 inline-block text-xs font-bold text-[#00A8C6] hover:text-[#062333]">
                        Choose €75 &rarr;
                    </a>
                </article>

                <article
                    class="flex flex-col justify-between rounded-2xl border border-slate-200/80 bg-white p-6 transition hover:border-[#00C4DF] hover:shadow-md">
                    <div>
                        <h3 class="text-2xl font-extrabold text-[#062333]">€100</h3>
                        <h4 class="mt-3 text-sm font-bold text-[#062333]">Process responsibly</h4>
                        <p class="mt-2 text-xs leading-relaxed text-slate-500">
                            Pays for sorting and recycling so recovered plastic gets a second life.
                        </p>
                    </div>
                    <a href="#take-action" data-choose-amount="100"
                       class="mt-6 inline-block text-xs font-bold text-[#00A8C6] hover:text-[#062333]">
                        Choose €100 &rarr;
                    </a>
                </article>
            </div>
        </section>

        <!-- Sections 03 & 04: Transparency & How It Works -->
        <div class="grid gap-14 lg:grid-cols-2">

            <section id="transparency">
                <p class="mb-3 text-[11px] font-bold uppercase tracking-[0.15em] text-[#00A8C6]">03 — Transparency</p>
                <h2 class="text-3xl font-extrabold tracking-tight text-[#062333] sm:text-4xl">Where your donation
                    goes.</h2>

                <div class="mt-8 space-y-7">
                    <div>
                        <label for="progress-collection" class="flex justify-between text-xs font-bold text-[#062333]">
                            <span>Collection</span>
                            <span class="text-[#00A8C6]">50%</span>
                        </label>
                        <progress id="progress-collection" value="50" max="100"
                                  class="mt-2 block h-1.5 w-full overflow-hidden rounded-full [&::-webkit-progress-bar]:bg-slate-100 [&::-webkit-progress-value]:rounded-full [&::-webkit-progress-value]:bg-[#00C4DF] [&::-moz-progress-bar]:bg-[#00C4DF]">
                            50%
                        </progress>
                        <p class="mt-2 text-xs text-slate-500">Crews, boats and river systems that remove plastic.</p>
                    </div>

                    <div>
                        <label for="progress-research" class="flex justify-between text-xs font-bold text-[#062333]">
                            <span>Research</span>
                            <span class="text-[#00A8C6]">30%</span>
                        </label>
                        <progress id="progress-research" value="30" max="100"
                                  class="mt-2 block h-1.5 w-full overflow-hidden rounded-full [&::-webkit-progress-bar]:bg-slate-100 [&::-webkit-progress-value]:rounded-full [&::-webkit-progress-value]:bg-[#00C4DF] [&::-moz-progress-bar]:bg-[#00C4DF]">
                            30%
                        </progress>
                        <p class="mt-2 text-xs text-slate-500">Data and technology that make cleanup smarter.</p>
                    </div>

                    <div>
                        <label for="progress-processing" class="flex justify-between text-xs font-bold text-[#062333]">
                            <span>Responsible processing</span>
                            <span class="text-[#00A8C6]">20%</span>
                        </label>
                        <progress id="progress-processing" value="20" max="100"
                                  class="mt-2 block h-1.5 w-full overflow-hidden rounded-full [&::-webkit-progress-bar]:bg-slate-100 [&::-webkit-progress-value]:rounded-full [&::-webkit-progress-value]:bg-[#00C4DF] [&::-moz-progress-bar]:bg-[#00C4DF]">
                            20%
                        </progress>
                        <p class="mt-2 text-xs text-slate-500">Sorting and recycling what we recover.</p>
                    </div>
                </div>
            </section>

            <section id="how-it-works">
                <p class="mb-3 text-[11px] font-bold uppercase tracking-[0.15em] text-[#00A8C6]">04 — How It Works</p>
                <h2 class="text-3xl font-extrabold tracking-tight text-[#062333] sm:text-4xl">Three simple steps.</h2>

                <ol class="mt-8 space-y-4 [counter-reset:step]">
                    <li class="relative rounded-2xl bg-[#EDF5F8] py-5 pl-16 pr-6 [counter-increment:step] before:absolute before:left-5 before:top-5 before:flex before:h-7 before:w-7 before:items-center before:justify-center before:rounded-full before:bg-[#062333] before:text-xs before:font-bold before:text-white before:content-[counter(step)]">
                        <strong class="block text-sm font-bold text-[#062333]">Choose your gift</strong>
                        <p class="mt-1 text-xs leading-relaxed text-slate-600">Set an amount and decide whether to give
                            once
                            or every month.</p>
                    </li>
                    <li class="relative rounded-2xl bg-[#EDF5F8] py-5 pl-16 pr-6 [counter-increment:step] before:absolute before:left-5 before:top-5 before:flex before:h-7 before:w-7 before:items-center before:justify-center before:rounded-full before:bg-[#062333] before:text-xs before:font-bold before:text-white before:content-[counter(step)]">
                        <strong class="block text-sm font-bold text-[#062333]">Confirm securely</strong>
                        <p class="mt-1 text-xs leading-relaxed text-slate-600">Agree to the terms and complete your
                            donation
                            in a protected checkout.</p>
                    </li>
                    <li class="relative rounded-2xl bg-[#EDF5F8] py-5 pl-16 pr-6 [counter-increment:step] before:absolute before:left-5 before:top-5 before:flex before:h-7 before:w-7 before:items-center before:justify-center before:rounded-full before:bg-[#062333] before:text-xs before:font-bold before:text-white before:content-[counter(step)]">
                        <strong class="block text-sm font-bold text-[#062333]">Follow your impact</strong>
                        <p class="mt-1 text-xs leading-relaxed text-slate-600">See every contribution in your profile
                            under
                            your donation history.</p>
                    </li>
                </ol>
            </section>

        </div>
    </main>
</x-app-layout>

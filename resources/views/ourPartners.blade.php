
<x-app-layout>

    <main class="min-h-screen bg-white text-[#526871]">

        {{-- Hero section --}}
        <section class="bg-[#002E40] px-6 py-20 text-center text-white lg:py-28">

            <p class="mb-4 font-bold uppercase tracking-[0.2em] text-[#01CBE1]">
                Blue Current Community
            </p>

            <h1 class="font-display text-5xl font-black lg:text-7xl">
                Our Partners.
            </h1>

            <p class="mx-auto mt-6 max-w-2xl text-lg leading-relaxed text-[#CADDE3]">
                Meet the companies supporting Blue Current and our mission
                to fight ocean pollution.
            </p>

            <div class="mt-10">
                <span class="font-display text-5xl font-black text-[#01CBE1]">
                    {{ $partners->count() }}
                </span>

                <p class="mt-2 text-sm text-[#CADDE3]">
                    Confirmed partner companies
                </p>
            </div>

        </section>

        {{-- Partners section --}}
        <section class="mx-auto max-w-7xl px-6 py-16 lg:py-24">

            <div class="mb-12">
                <h2 class="font-display text-4xl font-extrabold text-[#002E40]">
                    Companies making a difference
                </h2>

                <p class="mt-3 max-w-2xl leading-relaxed">
                    These companies have joined Blue Current in supporting
                    cleaner oceans and a more sustainable future.
                </p>
            </div>

            @if ($partners->isEmpty())

                {{-- Empty state --}}
                <div class="rounded-2xl border-2 border-dashed border-[#DFE8EB] bg-[#F5FAFB] px-6 py-20 text-center">

                    <h3 class="font-display text-2xl font-bold text-[#002E40]">
                        No partners yet
                    </h3>

                    <p class="mx-auto mt-3 max-w-md">
                        Our partner community is still growing.
                        Become one of our first partners and support our mission.
                    </p>

                    <a href="{{ route('partner.index') }}"
                       class="mt-8 inline-block rounded-full bg-[#01CBE1] px-8 py-4 font-display font-bold text-[#002E40] transition hover:bg-[#007C8A] hover:text-white">
                        Become a partner →
                    </a>

                </div>

            @else

                {{-- Dynamic partner cards --}}
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">

                    @foreach ($partners as $partner)

                        <article
                            class="group rounded-2xl border border-[#DFE8EB] bg-white p-8 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-[#01CBE1] hover:shadow-lg">

                            {{-- Partner icon --}}
                            <div class="mb-6 flex size-14 items-center justify-center rounded-xl bg-[#CCF4F8]">

                                <svg xmlns="http://www.w3.org/2000/svg"
                                     width="28"
                                     height="28"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="#007C8A"
                                     stroke-width="2"
                                     stroke-linecap="round"
                                     stroke-linejoin="round">

                                    <path d="M3 21h18"/>
                                    <path d="M5 21V7l8-4v18"/>
                                    <path d="M19 21V11l-6-4"/>
                                    <path d="M9 9v.01"/>
                                    <path d="M9 12v.01"/>
                                    <path d="M9 15v.01"/>
                                    <path d="M9 18v.01"/>

                                </svg>

                            </div>

                            {{-- Company name --}}
                            <h3 class="font-display text-2xl font-extrabold text-[#002E40]">
                                {{ $partner->company }}
                            </h3>

                            {{-- Industry --}}
                            <p class="mt-2 font-semibold text-[#007C8A]">
                                {{ $partner->industry }}
                            </p>

                            {{-- Tagline --}}
                            @if ($partner->tagline)
                                <p class="mt-5 border-t border-[#DFE8EB] pt-5 text-sm leading-relaxed">
                                    "{{ $partner->tagline }}"
                                </p>
                            @endif

                            {{-- Confirmed label --}}
                            <div class="mt-6 flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-[#007C8A]">

                                <span class="size-2 rounded-full bg-[#01CBE1]"></span>

                                Blue Current Partner

                            @if (session('status'))
                                <div class="max-w-7xl mx-auto px-6 pt-6">
                                  <div class="bg-green-100 border border-green-300 text-green-800 px-6 py-4 rounded-lg">
                                    <h2 class="font-bold text-lg">Thank you for becoming a Blue Current partner!</h2>
                                          <p>Your application has been successfully submitted.</p>
                                        </div>
                                    </div>
                                @endif

                            </div>

                        </article>

                    @endforeach

                </div>

            @endif

        </section>

        {{-- Call to action --}}
        <section class="bg-[#EFFAFC] px-6 py-16 text-center lg:py-20">

            <h2 class="font-display text-3xl font-extrabold text-[#002E40] lg:text-4xl">
                Want to become a partner?
            </h2>

            <p class="mx-auto mt-4 max-w-xl">
                Join our community and help Blue Current make a difference
                for our oceans.
            </p>

            <a href="{{ route('partner.index') }}"
               class="mt-8 inline-block rounded-full bg-[#01CBE1] px-8 py-4 font-display font-bold text-[#002E40] transition hover:bg-[#007C8A] hover:text-white">
                Become a Blue Current partner →
            </a>

        </section>

    </main>

</x-app-layout>

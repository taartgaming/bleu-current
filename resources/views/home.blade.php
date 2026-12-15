<x-app-layout>

    <main class="font-['proxima-nova',sans-serif] max-w-[1280px] mx-auto px-6">

        <div
            class="relative min-h-[460px] rounded-[8px] bg-cover bg-center flex flex-col justify-center px-12 md:px-16 py-12 my-6"
            style="background-image: linear-gradient(90deg, rgba(4, 30, 52, 0.65) 0%, rgba(4, 30, 52, 0.2) 55%, rgba(4, 30, 52, 0) 100%), url('{{ asset('images/home-turtle.png') }}');">
            <h1 class="text-white text-4xl md:text-[3.5rem] font-bold leading-[1.12] max-w-[520px]">
                Together for<br>a healthier ocean
            </h1>
            <div class="mt-5 flex flex-wrap items-center gap-6">
                <p class="text-white text-base md:text-[1.05rem] leading-[1.4] max-w-[310px] font-medium">
                    We're working to protect life, restore marine habitats and inspire lasting change
                </p>
                <a href="/"
                   class="inline-flex items-center justify-center font-semibold text-white text-sm py-2 px-7 rounded-full bg-white/25 hover:bg-white/35 backdrop-blur-sm border border-white/30 transition">
                    Donate
                </a>
            </div>
            <div class="mt-4">
                <a href="/" class="text-white/85 hover:text-white text-sm font-medium transition">
                    Read more
                </a>
            </div>
        </div>

        <div class="flex flex-col md:flex-row items-center justify-between py-8 px-4 my-6 max-w-[1050px] mx-auto">
            <div class="text-center flex-1 py-4">
                <p class="text-[#2ED2E8] text-3xl md:text-[2.2rem] font-bold">Oct 2026</p>
                <p class="text-[#001B3A] text-sm font-bold mt-1">Founded in</p>
            </div>
            <div class="hidden md:block w-[2px] h-[75px] bg-[#001B3A]"></div>
            <div class="text-center flex-[1.4] py-4">
                <p class="text-[#2ED2E8] text-3xl md:text-[2.2rem] font-bold">56.1M</p>
                <p class="text-[#001B3A] text-sm font-bold mt-1">Trash removed out the oceans</p>
            </div>
            <div class="hidden md:block w-[2px] h-[75px] bg-[#001B3A]"></div>
            <div class="text-center flex-1 py-4">
                <p class="text-[#2ED2E8] text-3xl md:text-[2.2rem] font-bold">50.605</p>
                <p class="text-[#001B3A] text-sm font-bold mt-1">Investors</p>
            </div>
        </div>

        <div class="flex flex-col md:flex-row items-center gap-10 lg:gap-16 max-w-[1100px] my-14 mx-auto">
            <div class="flex-1 bg-white p-8 rounded-[16px] shadow-[0_8px_30px_rgba(0,27,58,0.06)]">
                <h2 class="text-[#001B3A] text-3xl md:text-[2.35rem] font-bold mb-4">Who are we?</h2>
                <p class="text-[#4a5568] text-[1rem] leading-[1.65] font-normal">
                    At BlueCurrent, we believe that a healthy ocean is essential
                    for a healthy planet. We are dedicated to protecting marine
                    life, restoring ocean ecosystems and raising awareness about
                    the challenges our oceans face. Through action, education and collaboration, we aim to create
                    a future where people and marine life can thrive together
                </p>
                <hr class="mt-6 border-t border-[#2ED2E8]/40">
            </div>
            <div class="flex-1">
                <img
                    class="w-full h-[270px] object-cover rounded-[16px] shadow-sm"
                    src="{{ asset('images/home-who-are-we.png') }}"
                    alt="Photo of bluecurrent that are cleaning the ocean">
            </div>
        </div>

        <div class="flex flex-col-reverse md:flex-row items-center gap-10 lg:gap-16 max-w-[1100px] my-14 mx-auto">
            <div class="flex-1">
                <img
                    class="w-full h-[270px] object-cover rounded-[16px] shadow-sm"
                    src="{{ asset('images/home-what-we-do.png') }}"
                    alt="Trash that are removing from the water">
            </div>

            <div class="flex-1 bg-white p-8 rounded-[16px] shadow-[0_8px_30px_rgba(0,27,58,0.06)]">
                <h2 class="text-[#001B3A] text-3xl md:text-[2.35rem] font-bold mb-4">What do we do?</h2>
                <p class="text-[#4a5568] text-[1rem] leading-[1.65] font-normal">
                    At BlueCurrent, we take action to make a real difference for our
                    oceans. We work to remove harmful waste from marine environments,
                    protect vulnerable marine species and restore damaged habitats.
                    Through clean-up initiatives, awareness campaigns and collaboration
                    with others, we aim to reduce ocean pollution and create a cleaner,
                    healthier ocean for future generations
                </p>

                <div class="grid grid-cols-4 gap-3 pt-6 mt-6 border-t border-[#2ED2E8]/40 text-center">
                    <div class="flex flex-col items-center">
                        <svg class="w-7 h-7 text-[#001B3A] mb-1.5" fill="none" stroke="currentColor" stroke-width="1.7"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M9 3h6l1 3h3l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6h3l1-3z"/>
                        </svg>
                        <span class="text-[0.72rem] font-semibold text-[#4a5568]">Cleanups</span>
                    </div>
                    <div class="flex flex-col items-center">
                        <svg class="w-7 h-7 text-[#001B3A] mb-1.5" fill="none" stroke="currentColor" stroke-width="1.7"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                        <span class="text-[0.72rem] font-semibold text-[#4a5568]">Education</span>
                    </div>
                    <div class="flex flex-col items-center">
                        <svg class="w-7 h-7 text-[#001B3A] mb-1.5" fill="none" stroke="currentColor" stroke-width="1.7"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                        </svg>
                        <span class="text-[0.72rem] font-semibold text-[#4a5568]">Advocacy</span>
                    </div>
                    <div class="flex flex-col items-center">
                        <svg class="w-7 h-7 text-[#001B3A] mb-1.5" fill="none" stroke="currentColor" stroke-width="1.7"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 21v-8m0 0c-3 0-5-2-5-5m5 5c3 0 5-2 5-5m-5 2V4m-3 3l3-3 3 3"/>
                        </svg>
                        <span class="text-[0.72rem] font-semibold text-[#4a5568]">Habitat Restoration</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-[#CCF3FF] border-4 border-[#1EA8E7] rounded-[16px] py-14 px-6 md:px-12 my-12 text-center">
            <p class="text-[#001B3A] text-xl md:text-[1.65rem] font-bold max-w-[760px] mx-auto mb-6 leading-[1.35]">
                Every donation brings us one step closer to cleaner oceans and a plastic-free future. Together, we can
                make a real difference
            </p>
            <a href="/"
               class="inline-block bg-[#22D3EE] hover:bg-[#06B6D4] text-[#001B3A] font-bold text-sm py-3 px-8 rounded-full shadow-sm transition mb-10">
                Donate now &rarr;
            </a>
            <div
                class="bg-[#001B3A] max-w-[540px] mx-auto mb-12 py-6 px-8 rounded-[16px] border border-[#00E5FF]/25 shadow-md font-sans">
                <p class="text-white text-base font-bold text-center mb-5">Our first partnerships</p>

                <div class="grid grid-flow-col grid-rows-3 grid-cols-2 gap-3.5 justify-items-center">
                    <div
                        class="w-full max-w-[160px] h-[44px] flex items-center justify-center bg-[#113354] text-[#CCF3FF] text-sm font-semibold px-4 py-2 rounded-[8px] border border-[#00E5FF]/20 whitespace-nowrap transition hover:border-[#00E5FF] hover:text-white">
                        ING
                    </div>
                    <div
                        class="w-full max-w-[160px] h-[44px] flex items-center justify-center bg-[#113354] text-[#CCF3FF] text-sm font-semibold px-4 py-2 rounded-[8px] border border-[#00E5FF]/20 whitespace-nowrap transition hover:border-[#00E5FF] hover:text-white">
                        Sate
                    </div>
                    <div
                        class="w-full max-w-[160px] h-[44px] flex items-center justify-center bg-[#113354] text-[#CCF3FF] text-sm font-semibold px-4 py-2 rounded-[8px] border border-[#00E5FF]/20 whitespace-nowrap transition hover:border-[#00E5FF] hover:text-white">
                        Nexoratech
                    </div>
                    <div
                        class="w-full max-w-[160px] h-[44px] flex items-center justify-center bg-[#113354] text-[#CCF3FF] text-sm font-semibold px-4 py-2 rounded-[8px] border border-[#00E5FF]/20 whitespace-nowrap transition hover:border-[#00E5FF] hover:text-white">
                        MVC
                    </div>
                    <div
                        class="w-full max-w-[160px] h-[44px] flex items-center justify-center bg-[#113354] text-[#CCF3FF] text-sm font-semibold px-4 py-2 rounded-[8px] border border-[#00E5FF]/20 whitespace-nowrap transition hover:border-[#00E5FF] hover:text-white">
                        Medicana
                    </div>
                    <div
                        class="w-full max-w-[160px] h-[44px] flex items-center justify-center bg-[#113354] text-[#CCF3FF] text-sm font-semibold px-4 py-2 rounded-[8px] border border-[#00E5FF]/20 whitespace-nowrap transition hover:border-[#00E5FF] hover:text-white">
                        Beko
                    </div>
                </div>

                <div class="mt-5">
                    <a href="{{ route('partner.index')}}"
                       class="group inline-flex items-center gap-1.5 text-[#00E5FF] hover:text-[#CCF3FF] text-sm font-semibold transition">
                        <span>see more partners</span>
                        <span class="transition-transform group-hover:translate-x-1">&rarr;</span>
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-[1050px] mx-auto">
                <div class="bg-white rounded-[16px] p-7 text-left flex flex-col justify-between shadow-sm">
                    <div>
                        <h3 class="text-[#22D3EE] text-[1.25rem] font-bold mb-3">Donate to our cause</h3>
                        <p class="text-[#001B3A] text-[0.85rem] leading-[1.55] font-semibold mb-6">
                            Every contribution empowers us to continue our innovative cleanup efforts. Together,
                            we can create a cleaner future for our oceans!
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <a href="/"
                           class="flex-1 text-center bg-[#22D3EE] hover:bg-[#06B6D4] text-[#001B3A] font-bold text-[0.8rem] py-2 px-4 rounded-full transition">
                            Donate
                        </a>
                        <a href="/"
                           class="flex-1 text-center bg-[#22D3EE] hover:bg-[#06B6D4] text-[#001B3A] font-bold text-[0.8rem] py-2 px-4 rounded-full transition">
                            Learn more
                        </a>
                    </div>
                </div>

                <div class="bg-white rounded-[16px] p-7 text-left flex flex-col justify-between shadow-sm">
                    <div>
                        <h3 class="text-[#22D3EE] text-[1.25rem] font-bold mb-3">Partner with us</h3>
                        <p class="text-[#001B3A] text-[0.85rem] leading-[1.55] font-semibold mb-6">
                            Does your company, organization or foundation want to be part of the scale-up?
                            Get in touch with us and let's explore how we can work together to make a real impact on
                            ocean
                            conservation
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <a href="/"
                           class="flex-1 text-center bg-[#22D3EE] hover:bg-[#06B6D4] text-[#001B3A] font-bold text-[0.8rem] py-2 px-4 rounded-full transition">
                            Partner with us
                        </a>
                        <a href="/"
                           class="flex-1 text-center bg-[#22D3EE] hover:bg-[#06B6D4] text-[#001B3A] font-bold text-[0.8rem] py-2 px-4 rounded-full transition">
                            Contact us
                        </a>
                    </div>
                </div>

                <div class="bg-white rounded-[16px] p-7 text-left flex flex-col justify-between shadow-sm">
                    <div>
                        <h3 class="text-[#22D3EE] text-[1.25rem] font-bold mb-3">Join the crew</h3>
                        <p class="text-[#001B3A] text-[0.85rem] leading-[1.55] font-semibold mb-6">
                            We are always looking for new bright people to join the mission. Be part of a driven group
                            of
                            experts. Who see the “impossible” as temporary
                        </p>
                    </div>
                    <div class="flex">
                        <a href="/"
                           class="bg-[#22D3EE] hover:bg-[#06B6D4] text-[#001B3A] font-bold text-[0.8rem] py-2 px-6 rounded-full transition">
                            See job openings
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </main>

</x-app-layout>

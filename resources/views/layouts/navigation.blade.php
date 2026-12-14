<nav x-data="{ open: false }" class="bg-white">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex justify-between items-center h-16">

            <!-- Logo + Navigation Links -->
            <div class="flex items-center gap-6">

                <!-- Logo -->
                <a href="{{ route('Home') }}" class="flex items-center">

                    <img src="{{ asset('images/blue-current-logo.png') }}"

                         alt="Blue Current"

                         class="h-12 w-auto">
                </a>

                <!-- Desktop Navigation -->
                <div class="hidden sm:flex items-center space-x-3">

                    <x-nav-link :href="route('Home')" :active="request()->routeIs('Home')">
                        {{ __('Home') }}
                    </x-nav-link>

                    <x-nav-link :href="route('ourMission')" :active="request()->routeIs('ourMission')">

                        {{ __('Our Mission') }}
                    </x-nav-link>

                    <x-nav-link :href="route('blog.index')" :active="request()->routeIs('blog.*')">
                        {{ __('Blog') }}
                    </x-nav-link>

                    <x-nav-link :href="route('donations.index')" :active="request()->routeIs('donations.index')">

                        {{ __('Donate') }}
                    </x-nav-link>

                    <x-nav-link :href="route('partner.index')" :active="request()->routeIs('partner.index')">
                        {{ __('Become a Partner') }}
                    </x-nav-link>

                    <x-nav-link :href="route('partners.index')" :active="request()->routeIs('partners.index')">
                        {{ __('Our Partners') }}
                    </x-nav-link>

                </div>
            </div>

            <!-- Right Navigation Actions -->
            <div class="hidden sm:flex items-center space-x-4">

                <a href="{{ route('donations.index') }}"
                   class="inline-flex items-center px-5 py-2 rounded-full bg-[#01CBE1] text-white text-sm font-semibold hover:bg-[#5bb5fa] transition duration-200">
                    {{ __('Help clean the ocean') }}
                </a>

                @guest
                    <a href="{{ route('login') }}"
                       class="inline-flex items-center px-5 py-2 rounded-full bg-[#01CBE1] text-white text-sm font-semibold hover:bg-[#5bb5fa] transition duration-200">
                        {{ __('Login') }}
                    </a>

                @endguest

                @can('access-admin')
                    <a href="{{ route('admin.blog.index') }}"
                       class="inline-flex items-center px-5 py-2 rounded-full border border-gray-200 text-gray-700 text-sm font-semibold hover:bg-gray-100 transition duration-200">
                        {{ __('Admin') }}
                    </a>
                @endcan

                @auth
                    <a href="{{ route('users.me') }}"
                       class="inline-flex items-center gap-2 pl-1 pr-5 py-1 rounded-full bg-[#75c3ff] text-white text-sm font-semibold hover:bg-[#5bb5fa] transition duration-200">
                        <img src="{{ Auth::user()->avatarUrl() }}" alt="{{ Auth::user()->name }}"
                             class="w-8 h-8 rounded-full object-cover bg-white">
                        {{ __('Profile') }}
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button type="submit"
                                class="inline-flex items-center px-5 py-2 rounded-full bg-gray-200 text-gray-700 text-sm font-semibold hover:bg-gray-300 transition duration-200">
                            {{ __('Logout') }}
                        </button>
                    </form>
                @endauth

            </div>

            <!-- Hamburger -->
            <div class="sm:hidden flex items-center">
                <button @click="open = ! open"

                        class="p-2 rounded-md text-gray-500 hover:bg-gray-100 transition">

                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': !open}"

                              class="inline-flex"

                              stroke-linecap="round"

                              stroke-linejoin="round"

                              stroke-width="2"

                              d="M4 6h16M4 12h16M4 18h16"/>

                        <path :class="{'hidden': !open, 'inline-flex': open}"

                              class="hidden"

                              stroke-linecap="round"

                              stroke-linejoin="round"

                              stroke-width="2"

                              d="M6 18L18 6M6 6l12 12"/>
                    </svg>

                </button>
            </div>

        </div>

        <!-- Responsive Navigation Menu -->
        <div :class="{'block': open, 'hidden': !open}"
             class="hidden sm:hidden bg-white border-t border-gray-200">

            <div class="pt-3 pb-3 space-y-1">

                <x-responsive-nav-link :href="route('Home')" :active="request()->routeIs('Home')">
                    {{ __('Home') }}
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('ourMission')" :active="request()->routeIs('ourMission')">
                    {{ __('Our Mission') }}
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('blog.index')" :active="request()->routeIs('blog.*')">
                    {{ __('Blog') }}
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('donations.index')" :active="request()->routeIs('donations.index')">
                    {{ __('Donate') }}
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('partner.index')" :active="request()->routeIs('partner.index')">
                    {{ __('Become a Partner') }}
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('partners.index')" :active="request()->routeIs('partners.index')">
                    {{ __('Our Partners') }}
                </x-responsive-nav-link>

                @guest
                    <div class="px-4 py-2">
                        <a href="{{ route('login') }}"
                           class="inline-flex items-center px-5 py-2 rounded-full bg-[#01cbe1] text-white text-sm font-semibold hover:bg-[#5bb5fa] transition">
                            {{ __('Login') }}
                        </a>
                    </div>
                @endguest

                @can('access-admin')
                    <x-responsive-nav-link :href="route('admin.blog.index')" :active="request()->routeIs('admin.*')">
                        {{ __('Admin') }}
                    </x-responsive-nav-link>
                @endcan

                @auth
                    <x-responsive-nav-link :href="route('profile.edit')">
                        {{ __('Profile') }}
                    </x-responsive-nav-link>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button type="submit"
                                class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                            {{ __('Logout') }}
                        </button>
                    </form>
                @endauth

            </div>
        </div>

        <!-- Divider -->
        <div class="border-t border-gray-200"></div>

    </div>

</nav>



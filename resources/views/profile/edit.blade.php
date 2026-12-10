<x-app-layout>
    <div class="max-w-[880px] mx-auto px-5 pt-14 pb-24">
        <div class="flex flex-wrap items-end justify-between gap-4 mb-10">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-[.8px] text-muted">{{ __('Account') }}</p>
                <h1 class="mt-2 text-[32px] font-bold leading-tight text-navy">{{ __('Settings') }}</h1>
                <p class="mt-1 text-sm text-muted">{{ __('Manage your subscriptions, profile and security.') }}</p>
            </div>

            <a href="{{ route('users.show', $user) }}" class="text-sm font-medium text-brand-dark hover:text-navy">
                {{ __('View public profile') }} &rarr;
            </a>
        </div>

        <div class="space-y-4">
            <div class="p-6 sm:p-8 bg-white border border-line rounded-xl">
                @include('profile.partials.manage-subscriptions')
            </div>

            <div class="p-6 sm:p-8 bg-white border border-line rounded-xl">

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Profile') }}
            </h2>

            <a href="{{ route('donations.history') }}"
               class="inline-flex items-center gap-2 rounded-full bg-[#00C4DF] px-4 py-2 text-xs font-extrabold text-[#062333] shadow-sm transition hover:bg-[#00b2cc]">
                <span>Donation History</span>
                <span aria-hidden="true">&rarr;</span>
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <section aria-labelledby="donation-history-heading"
                     class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                    <div class="max-w-xl">
                        <h3 id="donation-history-heading" class="text-lg font-medium text-gray-900 dark:text-gray-100">
                            {{ __('Your Donations') }}
                        </h3>
                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                            {{ __('View your past contributions, check your yearly impact, and download PDF receipts.') }}
                        </p>
                    </div>

                    <a href="{{ route('donations.history') }}"
                       class="inline-flex shrink-0 items-center justify-center gap-2 rounded-full bg-[#062333] px-5 py-2.5 text-xs font-extrabold text-white transition hover:bg-[#00C4DF] hover:text-[#062333]">
                        <span>View donation history</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>
            </section>

            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-6 sm:p-8 bg-white border border-line rounded-xl">
            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-6 sm:p-8 bg-white border border-red-100 rounded-xl">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

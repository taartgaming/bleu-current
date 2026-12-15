<x-app-layout>
    <div class="max-w-[880px] mx-auto px-5 pt-14 pb-24">
        <div class="flex flex-wrap items-end justify-between gap-4 mb-10">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-[.8px] text-muted">{{ __('Account') }}</p>
                <h1 class="mt-2 text-[32px] font-bold leading-tight text-navy">{{ __('Settings') }}</h1>
                <p class="mt-1 text-sm text-muted">{{ __('Manage your subscriptions, profile and security.') }}</p>
            </div>

            <div class="flex flex-wrap items-center gap-6">
                <a href="{{ route('donations.history') }}" class="text-sm font-medium text-brand-dark hover:text-navy">
                    {{ __('Donation history') }} &rarr;
                </a>
                <a href="{{ route('users.show', $user) }}" class="text-sm font-medium text-brand-dark hover:text-navy">
                    {{ __('View public profile') }} &rarr;
                </a>
            </div>
        </div>

        <div class="space-y-4">
            <div class="p-6 sm:p-8 bg-white border border-line rounded-xl">
                @include('profile.partials.manage-subscriptions')
            </div>

            <div
                class="p-6 sm:p-8 bg-white border border-line rounded-xl flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div class="max-w-xl">
                    <h2 class="text-lg font-semibold text-navy">{{ __('Donation history') }}</h2>
                    <p class="mt-1 text-sm text-muted">
                        {{ __('View your past donations, yearly impact, and download PDF receipts.') }}
                    </p>
                </div>

                <a href="{{ route('donations.history') }}"
                   class="inline-flex shrink-0 items-center justify-center gap-2 rounded-lg bg-navy px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-dark">
                    {{ __('View donations') }} &rarr;
                </a>
            </div>

            <div class="p-6 sm:p-8 bg-white border border-line rounded-xl">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-6 sm:p-8 bg-white border border-line rounded-xl">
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

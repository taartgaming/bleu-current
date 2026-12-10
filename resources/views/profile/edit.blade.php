<x-app-layout>
<<<<<<< HEAD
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
=======
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
>>>>>>> 67fcbc9518a59f0b746d930e02f0efb465d02618
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

<<<<<<< HEAD
            <div class="p-6 sm:p-8 bg-white border border-line rounded-xl">
=======
            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
>>>>>>> 67fcbc9518a59f0b746d930e02f0efb465d02618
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

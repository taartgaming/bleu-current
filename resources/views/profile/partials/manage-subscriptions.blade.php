<section>
    <header class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <h2 class="text-lg font-bold text-navy">{{ __('Subscriptions') }}</h2>
            <p class="mt-1 text-sm text-[#555]">{{ __('Pause, resume, change or cancel your recurring donations.') }}</p>
        </div>

        @if ($subscriptions->isNotEmpty())
            <a href="{{ route('donations.index') }}" class="text-sm font-medium text-brand-dark hover:text-navy">{{ __('New subscription') }} +</a>
        @endif
    </header>

    @if (session('subscription-status'))
        <p
            x-data="{ show: true }"
            x-show="show"
            x-transition
            x-init="setTimeout(() => show = false, 3000)"
            class="mt-6 px-4 py-3 rounded-xl bg-brand-tint border border-brand-light text-sm font-medium text-navy"
        >{{ session('subscription-status') }}</p>
    @endif

    @if ($subscriptions->isEmpty())
        <div class="mt-6 p-6 rounded-xl border border-dashed border-line text-center">
            <p class="text-sm text-muted">{{ __('You have no subscriptions yet.') }}</p>
            <a href="{{ route('donations.index') }}" class="mt-4 inline-flex items-center h-10 px-5 rounded-full bg-brand hover:bg-brand-hover text-sm font-semibold text-ink">
                {{ __('Start a monthly donation') }}
            </a>
        </div>
    @else
        <ul class="mt-6 space-y-3">
            @foreach ($subscriptions as $subscription)
                @php($errorBag = $errors->getBag('subscription' . $subscription->id))

                <li
                    x-data="{ editing: @js($errorBag->isNotEmpty()) }"
                    @class([
                        'p-5 sm:p-6 rounded-xl border',
                        'border-line' => ! $subscription->isCancelled(),
                        'border-line bg-[#FAFAFA] opacity-70' => $subscription->isCancelled(),
                    ])
                >
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <div class="flex flex-wrap items-center gap-3">
                                <p class="text-[11px] font-semibold uppercase tracking-[.8px] text-muted">
                                    {{ ucfirst($subscription->cycleLabel()) }} {{ __('donation') }}
                                </p>

                                @if ($subscription->isActive())
                                    <span class="inline-flex items-center gap-1.5 h-6 px-2.5 rounded-full bg-brand-light text-xs font-semibold text-navy">
                                        <span class="w-1.5 h-1.5 rounded-full bg-brand-dark"></span>{{ __('Active') }}
                                    </span>
                                @elseif ($subscription->isPaused())
                                    <span class="inline-flex items-center gap-1.5 h-6 px-2.5 rounded-full bg-amber-50 text-xs font-semibold text-amber-700">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>{{ __('Paused') }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center h-6 px-2.5 rounded-full bg-[#F2F2F2] text-xs font-semibold text-muted">{{ __('Cancelled') }}</span>
                                @endif
                            </div>

                            <p class="mt-2.5 text-2xl font-bold text-ink">
                                € {{ number_format($subscription->amount, 2, ',', '.') }}
                                <span class="text-sm font-normal text-muted">/ {{ $subscription->billing_cycle }}</span>
                            </p>

                            <p class="mt-1 text-sm text-muted">
                                {{ __('Since') }} {{ $subscription->started_at->format('j M Y') }}
                                @if ($subscription->isActive())
                                    · {{ __('Next payment') }} {{ $subscription->nextPaymentDate()->format('j M Y') }}
                                @elseif ($subscription->isPaused())
                                    · {{ __('No payments until you resume') }}
                                @endif
                                @if ($subscription->business)
                                    · {{ __('Counts for') }} {{ $subscription->business->name }}
                                @endif
                            </p>
                        </div>

                        @unless ($subscription->isCancelled())
                            <div class="flex flex-wrap items-center gap-2">
                                <x-secondary-button x-on:click="editing = ! editing" x-bind:aria-expanded="editing">
                                    {{ __('Change') }}
                                </x-secondary-button>

                                @if ($subscription->isActive())
                                    <form method="post" action="{{ route('subscriptions.pause', $subscription) }}">
                                        @csrf
                                        @method('patch')
                                        <x-secondary-button type="submit">{{ __('Pause') }}</x-secondary-button>
                                    </form>
                                @else
                                    <form method="post" action="{{ route('subscriptions.resume', $subscription) }}">
                                        @csrf
                                        @method('patch')
                                        <x-primary-button>{{ __('Resume') }}</x-primary-button>
                                    </form>
                                @endif

                                <button
                                    type="button"
                                    class="h-10 px-3 text-sm font-medium text-red-600 hover:text-red-700"
                                    x-on:click.prevent="$dispatch('open-modal', 'cancel-subscription-{{ $subscription->id }}')"
                                >{{ __('Cancel') }}</button>
                            </div>
                        @endunless
                    </div>

                    @unless ($subscription->isCancelled())
                        {{-- Change amount / frequency --}}
                        <form
                            x-show="editing"
                            x-cloak
                            x-transition
                            method="post"
                            action="{{ route('subscriptions.update', $subscription) }}"
                            class="mt-5 pt-5 border-t border-[#F2F2F2] grid gap-4 sm:grid-cols-[1fr_1fr_auto] sm:items-end"
                        >
                            @csrf
                            @method('patch')

                            <div>
                                <x-input-label for="amount-{{ $subscription->id }}" :value="__('Amount (€)')" />
                                <x-text-input
                                    id="amount-{{ $subscription->id }}"
                                    name="amount"
                                    type="number"
                                    min="1"
                                    step="0.01"
                                    class="mt-2 block w-full"
                                    :value="$errorBag->isNotEmpty() ? old('amount') : $subscription->amount"
                                    required
                                />
                                <x-input-error class="mt-2" :messages="$errorBag->get('amount')" />
                            </div>

                            <div>
                                <x-input-label for="billing-cycle-{{ $subscription->id }}" :value="__('Frequency')" />
                                <select
                                    id="billing-cycle-{{ $subscription->id }}"
                                    name="billing_cycle"
                                    class="mt-2 block w-full h-11 border-line rounded-xl text-ink focus:border-brand focus:ring-brand"
                                >
                                    @foreach (['week' => __('Weekly'), 'month' => __('Monthly'), 'year' => __('Yearly')] as $cycle => $label)
                                        <option value="{{ $cycle }}" @selected(($errorBag->isNotEmpty() ? old('billing_cycle') : $subscription->billing_cycle) == $cycle)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <x-input-error class="mt-2" :messages="$errorBag->get('billing_cycle')" />
                            </div>

                            <x-primary-button>{{ __('Save changes') }}</x-primary-button>
                        </form>

                        <x-modal name="cancel-subscription-{{ $subscription->id }}" maxWidth="md" focusable>
                            <form method="post" action="{{ route('subscriptions.cancel', $subscription) }}" class="p-6">
                                @csrf
                                @method('patch')

                                <h2 class="text-lg font-bold text-navy">{{ __('Cancel this subscription?') }}</h2>

                                <p class="mt-2 text-sm text-[#555]">
                                    {{ __('Your :cycle donation of € :amount will stop. This can not be undone — if you only want a break, pause it instead.', [
                                        'cycle' => $subscription->cycleLabel(),
                                        'amount' => number_format($subscription->amount, 2, ',', '.'),
                                    ]) }}
                                </p>

                                <div class="mt-6 flex flex-wrap justify-end gap-3">
                                    <x-secondary-button x-on:click="$dispatch('close')">{{ __('Keep it') }}</x-secondary-button>
                                    <x-danger-button>{{ __('Cancel subscription') }}</x-danger-button>
                                </div>
                            </form>
                        </x-modal>
                    @endunless
                </li>
            @endforeach
        </ul>
    @endif
</section>

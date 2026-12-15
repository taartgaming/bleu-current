<x-app-layout>
    <div
        x-data="{ selected: null }"
        @keydown.escape.window="selected = null"
        class="min-h-screen bg-[#EDF5F8] text-[#062333]"
    >
        <div class="mx-auto max-w-4xl px-4 py-14 sm:px-8">
            <header>
                <h1 class="text-4xl font-extrabold leading-[1.08] tracking-tight text-[#062333] sm:text-5xl">
                    Every drop counts.<br>
                    Your giving, in one place.
                </h1>
                <p class="mt-4 max-w-md text-sm leading-relaxed text-slate-600">
                    A clear overview of the donations you have made to a cleaner ocean. Thank you for keeping plastic
                    out of our waters.
                </p>

                <ul class="mt-10 grid grid-cols-1 divide-y divide-slate-200/80 border-y border-slate-200/80 sm:grid-cols-3 sm:divide-x sm:divide-y-0">
                    <li class="py-6 sm:pr-6">
                        <strong class="block text-3xl font-extrabold tracking-tight text-[#00C4DF]">
                            €{{ number_format($donatedThisYear, 0, ',', '.') }}
                        </strong>
                        <span class="mt-1 block text-xs text-slate-500">donated in {{ now()->year }}</span>
                    </li>
                    <li class="py-6 sm:px-6">
                        <strong class="block text-3xl font-extrabold tracking-tight text-[#00C4DF]">
                            {{ $donationsCount }}
                        </strong>
                        <span class="mt-1 block text-xs text-slate-500">donations made</span>
                    </li>
                    <li class="py-6 sm:pl-6">
                        <strong class="block text-3xl font-extrabold tracking-tight text-[#00C4DF]">
                            {{ $activeMonthlyCount }}
                        </strong>
                        <span class="mt-1 block text-xs text-slate-500">active monthly donation</span>
                    </li>
                </ul>
            </header>

            <section aria-labelledby="donations-heading" class="mt-12">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <h2 id="donations-heading" class="text-xl font-extrabold tracking-tight text-[#062333]">Your
                            donations</h2>
                        <p class="mt-1 text-xs text-slate-500">Every contribution, from first drop to steady stream.</p>
                    </div>
                    @if ($donatedThisYear > 0)
                        <a href="{{ route('donations.yearly-receipt', now()->year) }}"
                           class="inline-flex items-center gap-2 rounded-full bg-[#00C4DF] px-4 py-2 text-xs font-extrabold text-[#062333] shadow-sm transition hover:bg-[#00b2cc]">
                            <span>Download {{ now()->year }} Statement (PDF)</span>
                            <span aria-hidden="true">&darr;</span>
                        </a>
                    @endif

                    <a href="{{ route('profile.edit') }}"
                       class="inline-flex items-center gap-2 rounded-full border border-[#062333] px-4 py-2 text-xs font-bold text-[#062333] transition hover:bg-[#062333] hover:text-white">
                        <span aria-hidden="true">&lsaquo;</span>
                        Back to profile
                    </a>
                </div>


                <div class="mt-6 overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
                    <table class="w-full border-collapse text-left">
                        <thead>
                        <tr class="border-b border-slate-200/80 bg-[#F4F9FB] text-[10px] font-bold uppercase tracking-[0.12em] text-slate-500">
                            <th scope="col" class="px-6 py-3.5">Date</th>
                            <th scope="col" class="px-6 py-3.5">Amount</th>
                            <th scope="col" class="px-6 py-3.5">Type</th>
                            <th scope="col" class="px-6 py-3.5 text-right">Details</th>
                        </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse ($donations as $donation)
                            @php
                                $payload = [
                                    'id'          => $donation->id,
                                    'date'        => $donation->date->format('d M Y, H:i'),
                                    'amount'      => '€' . number_format($donation->amount, 0, ',', '.') . ',-',
                                    'frequency'   => $donation->frequency === 'one-time' ? 'Once' : ucfirst($donation->frequency),
                                    'receipt_url' => route('donations.receipt', $donation, false),
                                ];
                            @endphp
                            <tr class="transition hover:bg-slate-50/80">
                                <td class="whitespace-nowrap px-6 py-4 text-xs font-medium text-slate-500">
                                    {{ $donation->date->format('j/n') }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 font-extrabold text-[#062333]">
                                    €{{ number_format($donation->amount, 0, ',', '.') }},-
                                </td>
                                <td class="whitespace-nowrap px-6 py-4">
                                    @if ($donation->frequency === 'monthly')
                                        <span
                                            class="inline-block rounded-full bg-[#00C4DF] px-3 py-0.5 text-[11px] font-bold text-[#062333]">
                                                Monthly
                                            </span>
                                    @else
                                        <span
                                            class="inline-block rounded-full border border-slate-200 bg-white px-3 py-0.5 text-[11px] font-semibold text-slate-600">
                                                {{ $donation->frequency === 'one-time' ? 'Once' : ucfirst($donation->frequency) }}
                                            </span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-right">
                                    <button
                                        type="button"
                                        @click='selected = @json($payload)'
                                        aria-label="View details for €{{ $donation->amount }} donation"
                                        class="inline-flex h-7 w-7 items-center justify-center rounded-full text-xs font-bold text-slate-500 transition hover:bg-[#EDF5F8] hover:text-[#062333]"
                                    >
                                        &#8599;
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-10 text-center text-xs text-slate-500">
                                    You haven't made any donations yet.
                                    <a href="{{ route('donations.index') }}"
                                       class="ml-1 font-bold text-[#00A8C6] underline hover:text-[#062333]">
                                        Make your first donation &rarr;
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <!-- Donation Detail Overlay Modal -->
        <div
            x-show="selected"
            x-cloak
            x-transition.opacity
            @click.self="selected = null"
            class="fixed inset-0 z-40 flex items-center justify-center bg-[#062333]/60 p-4 backdrop-blur-xs"
        >
            <article
                x-show="selected"
                x-transition
                class="w-full max-w-md rounded-3xl bg-white p-7 shadow-2xl"
            >
                <header class="flex items-start justify-between">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-[0.15em] text-[#00A8C6]">Donation Receipt</p>
                        <h3 class="mt-1 text-2xl font-extrabold text-[#062333]" x-text="selected?.amount"></h3>
                    </div>
                    <button
                        type="button"
                        @click="selected = null"
                        aria-label="Close overlay"
                        class="rounded-full p-1.5 text-slate-400 transition hover:bg-slate-100 hover:text-[#062333]"
                    >
                        &times;
                    </button>
                </header>

                <dl class="mt-6 space-y-3 border-y border-slate-100 py-5 text-xs">
                    <div class="flex justify-between">
                        <dt class="text-slate-500">Reference</dt>
                        <dd class="font-bold text-[#062333]" x-text="'#' + selected?.id"></dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-slate-500">Date</dt>
                        <dd class="font-bold text-[#062333]" x-text="selected?.date"></dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-slate-500">Frequency</dt>
                        <dd class="font-bold text-[#062333]" x-text="selected?.frequency"></dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-slate-500">Allocation</dt>
                        <dd class="font-bold text-[#062333]">50% Collection · 30% Research · 20% Processing</dd>
                    </div>
                </dl>

                <div class="mt-6 flex items-center justify-end gap-3">
                    <button
                        type="button"
                        @click="selected = null"
                        class="rounded-full border border-slate-200 px-5 py-2.5 text-xs font-bold text-slate-600 transition hover:bg-slate-50"
                    >
                        Close
                    </button>
                    <a
                        :href="selected?.receipt_url"
                        class="inline-flex items-center gap-2 rounded-full bg-[#00C4DF] px-5 py-2.5 text-xs font-extrabold text-[#062333] transition hover:bg-[#00b2cc]"
                    >
                        Download PDF &darr;
                    </a>
                </div>
            </article>
        </div>
    </div>
</x-app-layout>

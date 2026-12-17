{{-- Partner requests from the /partner form: accept them here instead of in the database. --}}
@php
    $input = 'block rounded-[10px] border-hairline text-sm text-copy-strong focus:border-ocean-bright focus:ring-ocean-bright';
    $tabs = ['pending' => 'Pending', 'confirmed' => 'Accepted', 'all' => 'All'];
@endphp

<x-admin-layout title="Partners">
    <x-slot:breadcrumb>
        <span class="font-bold text-copy-strong">Partners</span>
    </x-slot:breadcrumb>

    <x-slot:actions>
        <a href="{{ route('our-partners') }}" target="_blank" class="text-sm text-copy hover:text-copy-strong">View Our
            partners</a>
    </x-slot:actions>

    <div class="mx-auto w-full max-w-[1122px]">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <h1 class="text-[28px] font-bold text-ocean-deep">Partners</h1>

            <nav class="flex gap-1 rounded-full border border-hairline bg-white p-1" aria-label="Filter partners">
                @foreach ($tabs as $key => $tabLabel)
                    <a href="{{ route('admin.partners.index', ['status' => $key]) }}"
                       @class([
                           'inline-flex h-8 items-center gap-2 rounded-full px-4 text-sm transition',
                           'bg-ocean-mist font-bold text-ocean' => $status === $key,
                           'text-copy hover:bg-canvas' => $status !== $key,
                       ])
                       @if ($status === $key) aria-current="page" @endif>
                        {{ $tabLabel }}
                        <span class="text-xs text-muted">{{ $counts[$key] }}</span>
                    </a>
                @endforeach
            </nav>
        </div>

        <p class="mt-2 text-sm text-muted">Fill in the amount agreed in the conversation and accept. Accepted partners
            show on the Our partners page and count toward the goal.</p>

        <section class="mt-6 overflow-hidden rounded-[14px] border border-line bg-white">
            @if ($partners->isEmpty())
                <p class="p-10 text-center text-sm text-muted">
                    {{ $status === 'pending' ? 'No open requests. Nice and tidy.' : 'No partners here yet.' }}
                </p>
            @else
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-hairline-soft bg-canvas text-xs uppercase text-muted">
                    <tr>
                        <th class="px-6 py-3 font-bold">Company</th>
                        <th class="hidden px-6 py-3 font-bold md:table-cell">Contact</th>
                        <th class="hidden px-6 py-3 font-bold lg:table-cell">Received</th>
                        <th class="px-6 py-3 font-bold">Amount</th>
                        <th class="px-6 py-3"><span class="sr-only">Actions</span></th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-hairline-soft">
                    @foreach ($partners as $item)
                        @php
                            $bag = $errors->getBag('partner'.$item->id);
                            $isConfirmed = $item->confirmed_at !== null;
                        @endphp
                        <tr class="align-top">
                            <td class="px-6 py-4">
                                <p class="font-bold text-copy-strong">{{ $item->company }}</p>
                                <p class="text-xs font-bold text-ocean">{{ $item->industry }}</p>
                                @if ($item->tagline)
                                    <p class="mt-0.5 text-xs text-copy">{{ $item->tagline }}</p>
                                @endif
                                @if ($isConfirmed)
                                    <span
                                        class="mt-1 inline-flex rounded-full bg-ocean-mist px-2.5 py-0.5 text-xs font-bold text-ocean">Accepted</span>
                                @else
                                    <span
                                        class="mt-1 inline-flex rounded-full bg-canvas px-2.5 py-0.5 text-xs font-bold text-muted">Pending</span>
                                @endif
                            </td>
                            <td class="hidden px-6 py-4 md:table-cell">
                                <p class="text-copy-strong">{{ $item->contact_name }}</p>
                                <a href="mailto:{{ $item->email }}"
                                   class="text-xs text-muted hover:text-ocean">{{ $item->email }}</a>
                            </td>
                            <td class="hidden whitespace-nowrap px-6 py-4 lg:table-cell">
                                <x-time-ago :time="$item->created_at"/>
                            </td>
                            <td class="px-6 py-4">
                                <form method="POST" action="{{ route('admin.partners.confirm', $item) }}"
                                      id="confirm-{{ $item->id }}"
                                      class="flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <label for="amount-{{ $item->id }}" class="sr-only">Amount for {{ $item->company }}
                                        in dollars</label>
                                    <span class="text-muted">$</span>
                                    <input id="amount-{{ $item->id }}" name="amount" type="number" min="1" step="1"
                                           inputmode="numeric" required
                                           value="{{ $bag->any() ? old('amount') : $item->amount }}"
                                           class="{{ $input }} h-9 w-32" placeholder="e.g. 25000">
                                </form>
                                @if ($bag->has('amount'))
                                    <p class="mt-1 text-xs text-danger">{{ $bag->first('amount') }}</p>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-4">
                                    <button type="submit" form="confirm-{{ $item->id }}"
                                            class="inline-flex h-9 items-center rounded-full bg-ocean-bright px-5 text-sm font-bold text-white transition hover:bg-ocean">
                                        {{ $isConfirmed ? 'Save' : 'Accept' }}
                                    </button>

                                    @if ($isConfirmed)
                                        <form method="POST" action="{{ route('admin.partners.unconfirm', $item) }}"
                                              data-confirm-title="Take this partner offline?"
                                              data-confirm="“{{ $item->company }}” will be removed from the Our partners page and stop counting toward the goal.">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="text-copy hover:text-copy-strong">Undo</button>
                                        </form>
                                    @endif

                                    <form method="POST" action="{{ route('admin.partners.destroy', $item) }}"
                                          data-confirm-title="Delete this request?"
                                          data-confirm="The request from “{{ $item->company }}” will be deleted. This cannot be undone.">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-danger hover:underline">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            @endif
        </section>

        <div class="mt-4">
            {{ $partners->links() }}
        </div>
    </div>
</x-admin-layout>

{{--
    Styled dropdown that replaces a native <select>. It posts its value through a hidden input,
    so it works inside a normal form. The menu is teleported to <body> so tables with
    overflow-hidden don't cut it off.

    Usage: <x-select name="role_id" :options="[1 => 'Admin', 2 => 'Supporter']" :selected="2" submit-on-change />
--}}
@props([
    'name',
    'options' => [],
    'selected' => null,
    'id' => null,
    'label' => null,
    'submitOnChange' => false,
    'buttonClass' => 'h-[41px] w-full rounded-[10px] border border-hairline bg-white px-3 text-sm text-copy-strong',
])

@php
    $items = collect($options)->map(fn ($text, $value) => ['value' => (string) $value, 'label' => (string) $text])->values();
@endphp

<div x-data="{
         open: false,
         items: @js($items),
         value: @js((string) $selected),
         active: 0,
         top: 0,
         left: 0,
         width: 0,
         get current() { return this.items.find(item => item.value === this.value) ?? this.items[0]; },
         toggle() { this.open ? this.close() : this.show(); },
         show() {
             const box = this.$refs.button.getBoundingClientRect();
             this.top = box.bottom + 6;
             this.left = box.left;
             this.width = Math.max(box.width, 160);
             this.active = Math.max(0, this.items.findIndex(item => item.value === this.value));
             this.open = true;
         },
         close(focus = true) {
             this.open = false;
             if (focus) this.$refs.button.focus();
         },
         choose(item) {
             const changed = item.value !== this.value;
             this.value = item.value;
             this.close();
             if (changed && @js((bool) $submitOnChange)) {
                 this.$nextTick(() => this.$refs.input.form.requestSubmit());
             }
         },
         move(step) {
             if (! this.open) return this.show();
             this.active = (this.active + step + this.items.length) % this.items.length;
         },
     }"
     @keydown.escape.prevent="close()"
     @scroll.window="open && close(false)"
     @resize.window="open && close(false)"
     {{ $attributes->class('relative') }}>
    <input type="hidden" name="{{ $name }}" :value="value" x-ref="input">

    <button type="button" x-ref="button" @if ($id) id="{{ $id }}" @endif
            @click="toggle()"
            @keydown.arrow-down.prevent="move(1)"
            @keydown.arrow-up.prevent="move(-1)"
            @keydown.enter.prevent="open ? choose(items[active]) : show()"
            @keydown.space.prevent="open ? choose(items[active]) : show()"
            aria-haspopup="listbox" :aria-expanded="open"
            @if ($label) aria-label="{{ $label }}" @endif
            class="{{ $buttonClass }} inline-flex items-center justify-between gap-2 text-left transition focus:outline-none focus:ring-2 focus:ring-ocean-bright/40">
        <span class="truncate" x-text="current?.label">{{ $items->firstWhere('value', (string) $selected)['label'] ?? $items->first()['label'] ?? '' }}</span>
        <svg class="h-4 w-4 shrink-0 opacity-60 transition" :class="open && 'rotate-180'" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
            <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.17l3.71-3.94a.75.75 0 1 1 1.08 1.04l-4.25 4.5a.75.75 0 0 1-1.08 0l-4.25-4.5a.75.75 0 0 1 .02-1.06Z" clip-rule="evenodd"/>
        </svg>
    </button>

    <template x-teleport="body">
        <ul x-show="open" x-cloak role="listbox"
            @click.outside="close(false)"
            x-transition:enter="transition ease-out duration-100"
            x-transition:enter-start="opacity-0 -translate-y-1"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-75"
            x-transition:leave-end="opacity-0"
            :style="`top: ${top}px; left: ${left}px; min-width: ${width}px`"
            class="fixed z-[60] max-h-64 overflow-auto rounded-[12px] border border-line bg-white p-1 shadow-lg">
            <template x-for="(item, index) in items" :key="item.value">
                <li role="option" :aria-selected="item.value === value"
                    @click="choose(item)" @mouseenter="active = index"
                    :class="index === active ? 'bg-ocean-mist text-ocean' : 'text-copy-strong'"
                    class="flex cursor-pointer items-center justify-between gap-3 rounded-[8px] px-3 py-2 text-sm">
                    <span x-text="item.label"></span>
                    <svg x-show="item.value === value" class="h-4 w-4 text-ocean-bright" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M16.7 5.3a1 1 0 0 1 0 1.4l-7.5 7.5a1 1 0 0 1-1.4 0l-3.5-3.5a1 1 0 1 1 1.4-1.4l2.8 2.8 6.8-6.8a1 1 0 0 1 1.4 0Z" clip-rule="evenodd"/>
                    </svg>
                </li>
            </template>
        </ul>
    </template>
</div>

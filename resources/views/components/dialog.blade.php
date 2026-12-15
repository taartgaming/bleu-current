{{-- Styled alert / confirm / prompt dialog, driven by resources/js/dialog.js. Include it once per page. --}}
<div x-data
     x-cloak
     x-show="$store.dialog.open"
     x-on:keydown.escape.window="$store.dialog.open && $store.dialog.close(false)"
     class="fixed inset-0 z-[60] flex items-end justify-center p-4 sm:items-center"
     role="presentation">
    <div x-show="$store.dialog.open"
         x-transition:enter="ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         x-on:click="$store.dialog.close(false)"
         class="absolute inset-0 bg-ocean-deep/40 backdrop-blur-sm"></div>

    <form x-show="$store.dialog.open"
          x-effect="$store.dialog.open && $nextTick(() => ($el.querySelector('[data-autofocus]') ?? $refs.confirm).focus())"
          x-on:submit.prevent="$store.dialog.close(true)"
          x-on:keydown.tab="
              const items = [...$el.querySelectorAll('input, button')].filter(el => el.offsetParent !== null);
              const edge = $event.shiftKey ? items[0] : items[items.length - 1];
              if (document.activeElement === edge) { $event.preventDefault(); ($event.shiftKey ? items[items.length - 1] : items[0]).focus(); }
          "
          x-transition:enter="ease-out duration-200"
          x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
          x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
          x-transition:leave="ease-in duration-150"
          x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
          x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
          class="relative w-full max-w-md rounded-[14px] bg-white p-6 shadow-2xl"
          role="dialog"
          aria-modal="true"
          aria-labelledby="dialog-title"
          aria-describedby="dialog-message">
        <div class="flex items-start gap-4">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full"
                  :class="$store.dialog.danger ? 'bg-danger/10 text-danger' : 'bg-ocean-mist text-ocean'"
                  aria-hidden="true">
                {{-- Warning triangle for destructive actions, info circle otherwise --}}
                <svg x-show="$store.dialog.danger" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z"/>
                    <path d="M12 9v4M12 17h.01"/>
                </svg>
                <svg x-show="! $store.dialog.danger" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="M12 16v-4M12 8h.01"/>
                </svg>
            </span>

            <div class="min-w-0 flex-1">
                <h2 id="dialog-title"
                    class="text-[17px] font-bold leading-6 text-copy-strong"
                    x-text="$store.dialog.title || ($store.dialog.type === 'prompt' ? 'Enter a value' : $store.dialog.type === 'confirm' ? 'Are you sure?' : 'Heads up')"></h2>
                <p id="dialog-message" class="mt-1.5 text-sm leading-5 text-copy" x-text="$store.dialog.message"></p>

                <template x-if="$store.dialog.type === 'prompt'">
                    <input type="text"
                           x-model="$store.dialog.value"
                           x-init="$nextTick(() => $el.select())"
                           data-autofocus
                           :placeholder="$store.dialog.placeholder"
                           aria-labelledby="dialog-message"
                           class="mt-4 block w-full rounded-[10px] border-hairline text-sm text-copy-strong focus:border-ocean-bright focus:ring-ocean-bright">
                </template>
            </div>
        </div>

        <div class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
            <button type="button"
                    x-show="$store.dialog.type !== 'alert'"
                    x-on:click="$store.dialog.close(false)"
                    x-text="$store.dialog.cancelLabel"
                    :data-autofocus="$store.dialog.danger ? '' : null"
                    class="inline-flex h-10 items-center justify-center rounded-full border border-hairline bg-white px-5 text-sm text-copy-strong transition hover:bg-canvas"></button>
            <button type="submit"
                    x-text="$store.dialog.confirmLabel"
                    :class="$store.dialog.danger ? 'bg-danger hover:bg-danger/90' : 'bg-ocean-bright hover:bg-ocean'"
                    x-ref="confirm"
                    class="inline-flex h-10 min-w-[96px] items-center justify-center rounded-full px-5 text-sm font-bold text-white transition focus:outline-none focus-visible:ring-2 focus-visible:ring-ocean-bright focus-visible:ring-offset-2"></button>
        </div>
    </form>
</div>

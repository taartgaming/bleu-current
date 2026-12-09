<aside
    aria-label="Ocean Impact Assistant"
    x-data="{
        open: false,
        input: '',
        loading: false,
        messages: [
            { role: 'assistant', content: 'Hi! Have questions about how your donation helps clean the ocean?' }
        ],
        async send() {
            const text = this.input.trim();
            if (!text || this.loading) return;

            this.messages.push({ role: 'user', content: text });
            this.input = '';
            this.loading = true;
            this.scrollToBottom();

            try {
                const res = await fetch('{{ route('chat.send', [], false) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                    },
                    body: JSON.stringify({ messages: this.messages })
                });

                const data = await res.json();
                this.messages.push({
                    role: 'assistant',
                    content: data.reply ?? 'Something went wrong.'
                });
            } catch (e) {
                this.messages.push({
                    role: 'assistant',
                    content: 'Could not reach the server.'
                });
            } finally {
                this.loading = false;
                this.scrollToBottom();
            }
        },
        scrollToBottom() {
            this.$nextTick(() => {
                if (this.$refs.feed) {
                    this.$refs.feed.scrollTop = this.$refs.feed.scrollHeight;
                }
            });
        }
    }"
    @keydown.escape.window="open = false"
    class="fixed bottom-6 right-6 z-50 flex flex-col items-end"
>
    <!-- Overlay Chat Panel -->
    <section
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 translate-y-2 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-2 scale-95"
        class="mb-3 flex h-[26rem] w-[calc(100vw-3rem)] max-w-sm flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl"
    >
        <!-- Header -->
        <header class="flex items-center justify-between bg-[#062333] px-4 py-3 text-white">
            <div>
                <strong class="block text-xs font-extrabold">Ocean Impact Assistant</strong>
                <span class="text-[10px] text-[#00C4DF]">Ask about donations &amp; projects</span>
            </div>
            <button
                type="button"
                @click="open = false"
                aria-label="Close chat"
                class="rounded-full p-1 text-slate-300 transition hover:bg-white/10 hover:text-white"
            >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </header>

        <!-- Message Feed -->
        <div x-ref="feed" class="flex-1 space-y-3 overflow-y-auto bg-[#EDF5F8] p-4 text-xs">
            <template x-for="(msg, index) in messages" :key="index">
                <div :class="msg.role === 'user' ? 'flex justify-end' : 'flex justify-start'">
                    <p
                        x-text="msg.content"
                        :class="msg.role === 'user'
                            ? 'max-w-[82%] rounded-2xl rounded-br-sm bg-[#062333] px-3.5 py-2.5 leading-relaxed text-white'
                            : 'max-w-[82%] rounded-2xl rounded-bl-sm bg-white px-3.5 py-2.5 leading-relaxed text-[#062333] shadow-sm'"
                    ></p>
                </div>
            </template>

            <p x-show="loading" class="text-[11px] italic text-slate-500">Thinking...</p>
        </div>

        <!-- Input Form -->
        <form @submit.prevent="send" class="flex items-center gap-2 border-t border-slate-200 bg-white p-2.5">
            <label for="chatbot-input" class="sr-only">Message</label>
            <input
                id="chatbot-input"
                type="text"
                x-model="input"
                placeholder="Ask a question..."
                class="w-full border-0 bg-transparent px-2 py-1 text-xs text-[#062333] focus:outline-none focus:ring-0"
            >
            <button
                type="submit"
                :disabled="loading"
                class="shrink-0 rounded-full bg-[#00C4DF] px-4 py-1.5 text-xs font-extrabold text-[#062333] transition hover:bg-[#00b2cc] disabled:opacity-50"
            >
                Send
            </button>
        </form>
    </section>

    <!-- Floating Trigger Button -->
    <button
        type="button"
        @click="open = !open"
        :aria-expanded="open"
        class="flex items-center gap-2.5 rounded-full bg-[#062333] px-5 py-3 text-xs font-extrabold text-white shadow-lg transition hover:bg-[#00A8C6] hover:text-[#062333]"
    >
        <span class="h-2 w-2 rounded-full bg-[#00C4DF]"></span>
        <span x-text="open ? 'Close chat' : 'Ask a question'"></span>
    </button>
</aside>

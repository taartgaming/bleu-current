{{-- Blog overview and category page (Figma: blog-category). --}}
<x-app-layout>
    @php
        $sortUrl = fn (string $value) => request()->fullUrlWithQuery(['sort' => $value === 'newest' ? null : $value, 'page' => null]);
    @endphp

    <div class="border-t border-hairline-soft">
        <div class="mx-auto max-w-[880px] px-4 pb-24 pt-[42px] sm:px-0">

            @if ($category)
                <a href="{{ route('blog.index') }}" class="text-sm text-ocean hover:underline">
                    ← All stories
                </a>
            @endif

            {{-- Header --}}
            <header class="{{ $category ? 'mt-[18px]' : '' }} relative flex flex-col gap-6 rounded-[20px] bg-ocean-mist p-6 sm:flex-row sm:items-center">
                <div class="aspect-[176/116] w-full shrink-0 overflow-hidden rounded-xl sm:w-44">
                    <img src="{{ $category ? $category->thumbnailUrl() : \App\Models\BlogPost::illustrationUrl('beach', 'thumb') }}"
                         alt="" class="h-full w-full object-cover object-[40%_50%]">
                </div>

                <div class="max-w-[420px]">
                    <p class="text-[11px] font-bold uppercase text-ocean">
                        {{ $category ? 'Category' : 'Blog' }}
                    </p>
                    <h1 class="mt-1 text-[32px] font-bold leading-tight text-ocean-deep">
                        {{ $category?->name ?? 'All stories' }}
                    </h1>
                    <p class="mt-2 text-[15px] leading-[22px] text-copy">
                        {{ $category?->description ?? 'Stories, impact reports and tips from Blue Current. See what your donations do for our beaches and the ocean.' }}
                    </p>
                </div>

                <span class="absolute right-6 top-6 rounded-full bg-white px-3 py-1 text-xs font-bold text-ocean">
                    {{ $posts->total() }} {{ Str::plural('post', $posts->total()) }}
                </span>
            </header>

            {{-- Filters + sort --}}
            <div class="mt-[22px] flex flex-wrap items-center justify-between gap-4">
                <nav aria-label="Categories" class="flex flex-wrap gap-2">
                    @php
                        $pill = 'inline-flex h-8 items-center rounded-full px-[14px] text-[13px] transition';
                        $pillIdle = $pill.' border border-hairline text-copy hover:border-ocean hover:text-ocean';
                        $pillActive = $pill.' bg-ocean-deep font-bold text-white';
                    @endphp

                    <a href="{{ route('blog.index', array_filter(['sort' => $sort === 'oldest' ? 'oldest' : null])) }}"
                       class="{{ $category ? $pillIdle : $pillActive }}"
                       @if (! $category) aria-current="page" @endif>
                        All
                    </a>

                    @foreach ($categories as $item)
                        <a href="{{ route('blog.category', array_filter(['category' => $item, 'sort' => $sort === 'oldest' ? 'oldest' : null])) }}"
                           class="{{ $category?->is($item) ? $pillActive : $pillIdle }}"
                           @if ($category?->is($item)) aria-current="page" @endif>
                            {{ $item->name }}
                        </a>
                    @endforeach
                </nav>

                <div x-data="{ open: false }" class="relative text-[13px] text-muted">
                    Sort:
                    <button type="button" @click="open = ! open" @click.outside="open = false"
                            class="font-bold text-copy-strong" :aria-expanded="open">
                        {{ $sort === 'oldest' ? 'Oldest' : 'Newest' }} ▾
                    </button>

                    <div x-show="open" x-cloak x-transition
                         class="absolute right-0 z-10 mt-2 w-32 overflow-hidden rounded-[10px] border border-hairline bg-white py-1 shadow-sm">
                        <a href="{{ $sortUrl('newest') }}" class="block px-3 py-1.5 hover:bg-ocean-mist {{ $sort === 'newest' ? 'font-bold text-copy-strong' : 'text-copy' }}">Newest</a>
                        <a href="{{ $sortUrl('oldest') }}" class="block px-3 py-1.5 hover:bg-ocean-mist {{ $sort === 'oldest' ? 'font-bold text-copy-strong' : 'text-copy' }}">Oldest</a>
                    </div>
                </div>
            </div>

            {{-- Posts --}}
            @if ($posts->isEmpty())
                <p class="mt-16 text-center text-copy">
                    No stories here yet. Check back soon.
                </p>
            @else
                <div class="mt-[26px] grid gap-x-[17px] gap-y-10 sm:grid-cols-2 md:grid-cols-3">
                    @foreach ($posts as $post)
                        <x-blog.post-card :post="$post" />
                    @endforeach
                </div>

                @if ($posts->hasPages())
                    <div class="mt-12">
                        {{ $posts->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>
</x-app-layout>

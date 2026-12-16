{{-- One blog post (Figma: blog-post-simple). --}}
<x-app-layout>
    @if ($isPreview)
        <div class="bg-warning/20 px-4 py-2 text-center text-sm text-copy-strong">
            Preview: {{ $post->isPublished() ? 'this post is live.' : 'visitors cannot see this post yet.' }}
            <a href="{{ route('admin.blog.edit', $post) }}" class="ml-2 font-bold text-ocean underline">Back to
                editor</a>
        </div>
    @endif
    <a href="{{ route('badges.index') }}" class="stat block hover:border-ocean transition">
        <p class="stat__label">Badges</p>
        <p class="stat__value sk">{{ $badges->count() }}</p>
    </a>

    {{-- Hero --}}
    <header
        class="relative flex h-[420px] items-center justify-center overflow-hidden border-t border-hairline-soft sm:h-[520px]">
        <img src="{{ $post->coverUrl('hero') }}" alt=""
             class="absolute inset-0 h-full w-full object-cover object-[40%_50%]">
        <div class="absolute inset-0 bg-ocean-deep/45"></div>

        <div class="relative mx-auto max-w-[780px] px-6 text-center">
            <a href="{{ route('blog.category', $post->category) }}"
               class="text-[13px] font-bold uppercase text-ocean-sky hover:underline">
                {{ $post->category->name }}
            </a>
            <h1 class="mt-2 text-[34px] font-bold leading-[1.2] text-white sm:text-[52px]">
                {{ $post->title }}
            </h1>
            <p class="mt-5 text-[15px] text-ocean-mist">
                {{ ($post->published_at ?? now())->format('j M Y') }} · {{ $post->readingMinutes() }} min read
                · {{ $post->author_name }}
            </p>
        </div>
    </header>

    {{-- Content --}}
    <article class="mx-auto max-w-[640px] px-4 pt-14 sm:px-0">
        <div class="blog-content">
            {!! $post->body !!}
        </div>

        <x-blog.share-buttons :post="$post" class="mt-12"/>
    </article>

    {{-- Donate banner (added below every post) --}}
    <section class="mx-auto mt-20 max-w-[880px] px-4 sm:px-0">
        <div
            class="flex flex-col gap-6 rounded-[20px] bg-ocean-deep px-12 py-10 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-[28px] font-bold text-white">Every euro counts</h2>
                <p class="mt-1 text-base text-ocean-sky">€ 5 removes 2 kg of plastic from the ocean.</p>
            </div>
            <a href="{{ route('donations.index') }}"
               class="inline-flex h-11 w-[152px] shrink-0 items-center justify-center rounded-full bg-ocean-bright text-[15px] font-bold text-white transition hover:bg-ocean">
                Donate now
            </a>
        </div>
    </section>

    {{-- Keep reading (added below every post) --}}
    @if ($related->isNotEmpty())
        <section class="mx-auto mt-16 max-w-[880px] px-4 pb-24 sm:px-0">
            <h2 class="text-[22px] font-bold text-ocean-deep">Keep reading</h2>

            <div class="mt-6 grid gap-x-[17px] gap-y-10 sm:grid-cols-2 md:grid-cols-3">
                @foreach ($related as $relatedPost)
                    <x-blog.post-card :post="$relatedPost"/>
                @endforeach
            </div>
        </section>
    @else
        <div class="pb-24"></div>
    @endif
</x-app-layout>

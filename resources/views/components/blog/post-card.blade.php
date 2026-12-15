@props(['post'])

{{-- Post card (282 × 180 picture) used in the blog grid and under "Keep reading". --}}
<article {{ $attributes->merge(['class' => 'group']) }}>
    <a href="{{ route('blog.show', $post) }}" class="block focus:outline-none">
        <div class="aspect-[47/30] overflow-hidden rounded-2xl bg-ocean-mist">
            <img src="{{ $post->coverUrl('card') }}" alt=""
                 class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.03]">
        </div>

        <p class="mt-[18px] text-xs font-bold uppercase text-ocean">
            {{ $post->category->name }}
        </p>

        <h3 class="mt-1 text-lg font-bold leading-6 text-copy-strong group-hover:text-ocean group-focus-visible:underline">
            {{ $post->title }}
        </h3>

        <p class="mt-2 text-[13px] text-muted">
            {{ $post->published_at?->format('j M Y') }} · {{ $post->readingMinutes() }} min read
        </p>
    </a>
</article>

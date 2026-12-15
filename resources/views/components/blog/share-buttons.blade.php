@props(['post'])

{{-- Share buttons below a post: WhatsApp, Facebook, X, email and Bluesky. --}}
@php
    $url = route('blog.show', $post);
    $text = $post->title;

    $links = [
        [
            'label' => 'Share on WhatsApp',
            'href' => 'https://wa.me/?text='.rawurlencode($text.' '.$url),
            'class' => 'text-[#25D366]',
            'icon' => '<path d="M3 21l1.65-3.8a9 9 0 1 1 3.4 2.9L3 21" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><path d="M9 10a.5.5 0 0 0 1 0V9a.5.5 0 0 0-1 0v1a5 5 0 0 0 5 5h1a.5.5 0 0 0 0-1h-1a.5.5 0 0 0 0 1" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
        ],
        [
            'label' => 'Share on Facebook',
            'href' => 'https://www.facebook.com/sharer/sharer.php?u='.rawurlencode($url),
            'class' => 'text-[#4267B2]',
            'icon' => '<path d="M7 10v4h3v7h4v-7h3l1-4h-4V8a1 1 0 0 1 1-1h3V3h-3a5 5 0 0 0-5 5v2H7z" fill="currentColor"/>',
        ],
        [
            'label' => 'Share on X',
            'href' => 'https://x.com/intent/post?text='.rawurlencode($text).'&url='.rawurlencode($url),
            'class' => 'text-copy-strong',
            'icon' => '<path transform="translate(3 3) scale(.75)" d="M18.901 1.153h3.68l-8.04 9.19L24 22.846h-7.406l-5.8-7.584-6.638 7.584H.474l8.6-9.83L0 1.154h7.594l5.243 6.932ZM17.61 20.644h2.039L6.486 3.24H4.298Z" fill="currentColor"/>',
        ],
        [
            'label' => 'Share by email',
            'href' => 'mailto:?subject='.rawurlencode($text).'&body='.rawurlencode($text."\n\n".$url),
            'class' => 'text-copy',
            'icon' => '<path d="M3 7a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7z" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="M3 7l9 6 9-6" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>',
        ],
        [
            'label' => 'Share on Bluesky',
            'href' => 'https://bsky.app/intent/compose?text='.rawurlencode($text.' '.$url),
            'class' => 'text-[#1185FE]',
            'icon' => '<path transform="translate(2.5 3) scale(.79)" d="M12 10.8c-1.087-2.114-4.046-6.053-6.798-7.995C2.566.944 1.561 1.266.902 1.565.139 1.908 0 3.08 0 3.768c0 .69.378 5.65.624 6.479.815 2.736 3.713 3.66 6.383 3.364-3.912.58-7.387 2.005-2.83 7.078 5.013 5.19 6.87-1.113 7.823-4.308.953 3.195 2.05 9.271 7.733 4.308 4.267-4.308 1.172-6.498-2.74-7.078 2.67.297 5.568-.628 6.383-3.364.246-.828.624-5.79.624-6.478 0-.69-.139-1.861-.902-2.206-.659-.298-1.664-.62-4.3 1.24C16.046 4.748 13.087 8.687 12 10.8Z" fill="currentColor"/>',
        ],
    ];
@endphp

<div {{ $attributes->merge(['class' => 'border-t border-hairline pt-6']) }}>
    <p class="sr-only">Share this post</p>
    <ul class="flex flex-wrap gap-3">
        @foreach ($links as $link)
            <li>
                <a href="{{ $link['href'] }}" @unless (str_starts_with($link['href'], 'mailto:')) target="_blank" rel="noopener noreferrer" @endunless
                   aria-label="{{ $link['label'] }}" title="{{ $link['label'] }}"
                   class="flex h-12 w-12 items-center justify-center rounded-full bg-[#F3F3F1] transition hover:bg-hairline {{ $link['class'] }}">
                    <svg viewBox="0 0 24 24" class="h-6 w-6" aria-hidden="true">{!! $link['icon'] !!}</svg>
                </a>
            </li>
        @endforeach
    </ul>
</div>

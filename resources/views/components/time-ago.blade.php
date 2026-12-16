{{--
    Live relative time with the exact date under it: "2 weeks ago" / "2 Dec 2026".
    The label is rendered here first (no flash on load), then resources/js/time-ago.js keeps it ticking.

    Usage: <x-time-ago :time="$user->created_at" />
--}}
@props(['time', 'align' => 'left'])

@php
    $seconds = max(0, (int) $time->diffInSeconds(now(), true));
    $label = 'just now';

    foreach ([[31536000, 'year', 'a'], [2592000, 'month', 'a'], [604800, 'week', 'a'], [86400, 'day', 'a'], [3600, 'hour', 'an'], [60, 'minute', 'a'], [1, 'second', 'a']] as [$size, $unit, $article]) {
        $count = intdiv($seconds, $size);

        if ($count >= 1) {
            $label = $count === 1 ? "{$article} {$unit} ago" : "{$count} {$unit}s ago";
            break;
        }
    }
@endphp

<time datetime="{{ $time->toIso8601String() }}"
      title="{{ $time->format('l j F Y \a\t H:i') }}"
      x-data="timeAgo(@js($time->toIso8601String()))"
      {{ $attributes->class(['flex flex-col leading-tight', 'items-end text-right' => $align === 'right']) }}>
    <span class="inline-flex items-center gap-1.5 font-medium text-copy-strong">
        <span x-show="isNew" @if ($seconds >= 86400) x-cloak @endif class="relative flex h-1.5 w-1.5" aria-hidden="true">
            <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-60"></span>
            <span class="relative inline-flex h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
        </span>
        <span x-ref="label" x-text="label" class="tabular-nums">{{ $label }}</span>
    </span>
    <span class="mt-0.5 text-xs tabular-nums text-muted">{{ $time->format('j M Y') }}</span>
</time>

@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'h-11 border-line rounded-xl text-ink placeholder:text-muted focus:border-brand focus:ring-brand']) }}>

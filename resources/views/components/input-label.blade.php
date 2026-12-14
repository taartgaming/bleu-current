@props(['value'])

<label {{ $attributes->merge(['class' => 'block text-[11px] font-semibold uppercase tracking-[.8px] text-muted']) }}>
    {{ $value ?? $slot }}
</label>

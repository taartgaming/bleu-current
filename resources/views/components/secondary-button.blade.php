<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center justify-center h-10 px-5 bg-white border border-[#E5E5E5] rounded-full font-medium text-sm text-ink hover:border-brand focus:outline-none focus:ring-2 focus:ring-brand focus:ring-offset-2 disabled:opacity-50 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>

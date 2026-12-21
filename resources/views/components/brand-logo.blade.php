@props([
    'variant' => 'auto', // 'auto' | 'on-dark' | 'on-light'
    'size' => 'md', // 'sm' | 'md' | 'lg'
    'subtitle' => null,
])

@php
    $kostColor = match ($variant) {
        'on-dark' => 'text-white',
        'on-light' => 'text-[#0B0F19]',
        default => 'text-[#0B0F19] dark:text-white',
    };

    $subColor = match ($variant) {
        'on-dark' => 'text-slate-300',
        'on-light' => 'text-slate-600',
        default => 'text-slate-600 dark:text-slate-400',
    };

    $textSize = match ($size) {
        'sm' => 'text-lg',
        'lg' => 'text-2xl sm:text-3xl',
        default => 'text-xl',
    };

    $hubSize = match ($size) {
        'sm' => 'text-base px-1.5 py-0.5 rounded-md',
        'lg' => 'text-xl sm:text-2xl px-2.5 py-0.5 rounded-lg',
        default => 'text-lg px-2 py-0.5 rounded-md',
    };
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex flex-col leading-none select-none']) }}>
    <span class="inline-flex items-center gap-1 font-extrabold tracking-tight {{ $textSize }}">
        <span class="{{ $kostColor }}">Kost</span>
        <span class="inline-flex items-center justify-center bg-[#4482EE] text-black font-extrabold leading-none {{ $hubSize }}">hub</span>
    </span>
    @if($subtitle)
        <span class="text-[11px] font-medium mt-1 {{ $subColor }}">{{ $subtitle }}</span>
    @endif
</span>

@props([
    'variant' => 'default', // 'default' | 'on-dark'
])

@php
    $btnClasses = $variant === 'on-dark'
        ? 'inline-flex items-center justify-center min-w-[44px] min-h-[44px] rounded-xl border border-slate-700 bg-slate-900/80 text-slate-200 hover:bg-slate-800 hover:text-white transition'
        : 'inline-flex items-center justify-center min-w-[44px] min-h-[44px] rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition';
@endphp

<button
    type="button"
    data-theme-toggle
    aria-pressed="false"
    aria-label="Aktifkan mode gelap"
    title="Ubah tema terang atau gelap"
    {{ $attributes->merge(['class' => $btnClasses]) }}
>
    <!-- Sun Icon (shown in dark mode) -->
    <svg data-theme-icon="sun" class="hidden w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <circle cx="12" cy="12" r="4"/>
        <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/>
    </svg>
    <!-- Moon Icon (shown in light mode) -->
    <svg data-theme-icon="moon" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/>
    </svg>
</button>

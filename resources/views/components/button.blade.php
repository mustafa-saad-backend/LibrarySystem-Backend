{{-- زر موحد يدعم الروابط وأزرار النماذج. --}}
@props(['variant' => 'primary', 'size' => 'md', 'type' => 'submit', 'href' => null])

@php
    $base = 'inline-flex cursor-pointer items-center justify-center gap-2 whitespace-nowrap font-semibold transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brass-400 focus-visible:ring-offset-2 active:translate-y-px disabled:pointer-events-none disabled:opacity-50';
    $sizes = [
        'sm' => 'rounded-lg px-3 py-2 text-xs',
        'md' => 'rounded-xl px-4 py-2.5 text-[13px]',
        'lg' => 'rounded-xl px-5 py-3 text-sm',
    ];
    $variants = [
        'primary' => 'border border-[#202427] bg-[#30373A] text-white shadow-sm hover:border-[#4B5357] hover:bg-[#252B2E] hover:shadow-md',
        'secondary' => 'border border-[#e2ded8] bg-[#fffefa] text-ink-800 shadow-sm hover:border-[#b58a5a] hover:bg-[#f7f5f1]',
        'accent' => 'border border-[#a8794c] bg-[#b58a5a] text-[#202629] shadow-sm hover:border-[#987047] hover:bg-[#c1976a]',
        'danger' => 'border border-danger-600 bg-danger-600 text-white shadow-sm hover:border-danger-700 hover:bg-danger-700',
        'danger-outline' => 'border border-danger-100 bg-white text-danger-600 hover:border-danger-200 hover:bg-danger-50',
        'ghost' => 'border border-transparent text-ink-600 hover:bg-ink-100 hover:text-ink-900',
    ];
    $classes = $base.' '.($sizes[$size] ?? $sizes['md']).' '.($variants[$variant] ?? $variants['primary']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif

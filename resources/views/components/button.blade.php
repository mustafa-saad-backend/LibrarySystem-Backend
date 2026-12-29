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
        'primary' => 'border border-[#173b32] bg-[#4d3701] text-white shadow-sm hover:border-[#285849] hover:bg-[#285849] hover:shadow-md',
        'secondary' => 'border border-[#e2ded2] bg-[#fffefa] text-ink-800 shadow-sm hover:border-[#c9b58e] hover:bg-[#faf8f2]',
        'accent' => 'border border-[#d3bd96] bg-[#d9c49e] text-[#243d32] shadow-sm hover:border-[#c8ad7e] hover:bg-[#ceb486]',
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

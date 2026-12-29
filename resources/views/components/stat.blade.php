{{-- بطاقة إحصائية صغيرة وواضحة. --}}
@props(['label', 'value', 'icon' => null, 'hint' => null])

@php
    $iconTone = match ($icon) {
        'book' => 'bg-[#e8eee8] text-[#315b49]',
        'tag' => 'bg-[#f1eadc] text-[#8a6a3e]',
        'users' => 'bg-[#ece9e3] text-[#62695d]',
        'bag' => 'bg-[#e9eeec] text-[#365f55]',
        'clock' => 'bg-[#f5eddf] text-[#9a743b]',
        'credit-card' => 'bg-[#f4e9e5] text-[#9b5a4e]',
        default => 'bg-ink-100 text-ink-700',
    };
@endphp

<article {{ $attributes->merge(['class' => 'group relative flex min-h-[126px] items-start gap-4 overflow-hidden rounded-2xl border border-[#e8e4da] bg-[#fffefa] px-5 py-5 shadow-card transition-all duration-200 hover:-translate-y-0.5 hover:border-[#d6c7a9] hover:shadow-soft']) }}>
    <span class="absolute inset-x-5 top-0 h-[2px] rounded-b-full bg-gradient-to-r from-brass-300 via-brass-500 to-transparent opacity-70"></span>
    @if ($icon)
        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl {{ $iconTone }} transition-transform duration-200 group-hover:scale-105">
            <x-icon :name="$icon" class="h-[19px] w-[19px]" />
        </div>
    @endif
    <div class="min-w-0 flex-1 pt-0.5">
        <p class="truncate text-xs font-semibold text-ink-600">{{ $label }}</p>
        <p class="mt-2 text-[27px] font-bold leading-none tracking-tight text-ink-900 tabular-nums">{{ $value }}</p>
        @if ($hint)
            <p class="mt-2 text-[11px] text-ink-500">{{ $hint }}</p>
        @endif
    </div>
</article>

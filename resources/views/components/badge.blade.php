{{-- شارة حالة ناعمة بنقطة لونية. --}}
@props(['variant' => 'neutral'])

@php
    [$classes, $dot] = match ($variant) {
        'success' => ['bg-success-50 text-success-700 ring-success-100', 'bg-success-500'],
        'warning' => ['bg-warning-50 text-warning-700 ring-warning-100', 'bg-warning-500'],
        'danger' => ['bg-danger-50 text-danger-700 ring-danger-100', 'bg-danger-500'],
        'dark' => ['bg-ink-900 text-white ring-ink-900', 'bg-brass-300'],
        'info' => ['bg-[#edf2ef] text-[#365d4c] ring-[#dce7df]', 'bg-[#6b967c]'],
        default => ['bg-ink-100 text-ink-700 ring-ink-200', 'bg-ink-400'],
    };
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-semibold ring-1 ring-inset '.$classes]) }}>
    <span class="h-1.5 w-1.5 rounded-full {{ $dot }}"></span>
    {{ $slot }}
</span>

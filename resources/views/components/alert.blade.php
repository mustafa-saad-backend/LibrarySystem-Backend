{{-- تنبيه رسائل الجلسة بشكل واضح وغير مزعج. --}}
@props(['type' => 'success'])

@php
    $message = session($type);
    $styles = [
        'success' => ['bg-success-50 text-success-700 ring-success-100', 'check'],
        'error' => ['bg-danger-50 text-danger-700 ring-danger-100', 'alert-triangle'],
    ];
    [$classes, $icon] = $styles[$type] ?? $styles['success'];
@endphp

@if ($message)
    <div {{ $attributes->merge(['class' => 'flex items-start gap-3 rounded-xl px-4 py-3.5 text-sm shadow-card ring-1 ring-inset '.$classes]) }} role="alert">
        <x-icon :name="$icon" class="mt-0.5 h-4 w-4 shrink-0" />
        <p class="leading-6">{{ $message }}</p>
    </div>
@endif

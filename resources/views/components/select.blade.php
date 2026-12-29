{{--
    قائمة اختيار موحدة (الخيارات تُمرَّر عبر الـ slot).
    الاستخدام:
    <x-select name="category_id" :label="__('app.category')">
        <option value="">...</option>
    </x-select>
--}}
@props(['name', 'label' => null, 'hint' => null])

@php
    $hasError = $errors->has($name);

    $inputClasses = 'block w-full rounded-md border bg-white px-3 py-2 text-sm text-ink-900 '
        .'focus:outline-none focus:ring-2 transition-colors '
        .($hasError
            ? 'border-danger-500 focus:border-danger-500 focus:ring-danger-500/15'
            : 'border-ink-200 focus:border-ink-400 focus:ring-ink-900/10');
@endphp

<div {{ $attributes->except(['name', 'label', 'hint'])->merge(['class' => 'space-y-1.5']) }}>
    @if ($label)
        <label for="{{ $name }}" class="block text-[13px] font-medium text-ink-700">
            {{ $label }}
        </label>
    @endif

    <select name="{{ $name }}" id="{{ $name }}"
            {{ $attributes->only(['required'])->merge(['class' => $inputClasses]) }}>
        {{ $slot }}
    </select>

    @if ($hint && ! $hasError)
        <p class="text-xs text-ink-500">{{ $hint }}</p>
    @endif

    @error($name)
        <p class="flex items-center gap-1 text-xs text-danger-600">
            <x-icon name="alert-circle" class="h-3.5 w-3.5" />{{ $message }}
        </p>
    @enderror
</div>

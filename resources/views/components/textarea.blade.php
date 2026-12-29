{{--
    منطقة نص موحدة.
    الاستخدام: <x-textarea name="description" :label="__('app.description')" rows="3">{{ old('description') }}</x-textarea>
--}}
@props(['name', 'label' => null, 'rows' => 3, 'hint' => null])

@php
    $hasError = $errors->has($name);

    $inputClasses = 'block w-full rounded-md border bg-white px-3 py-2 text-sm text-ink-900 '
        .'placeholder:text-ink-400 focus:outline-none focus:ring-2 transition-colors resize-y '
        .($hasError
            ? 'border-danger-500 focus:border-danger-500 focus:ring-danger-500/15'
            : 'border-ink-200 focus:border-ink-400 focus:ring-ink-900/10');
@endphp

<div {{ $attributes->except(['name', 'label', 'rows', 'hint'])->merge(['class' => 'space-y-1.5']) }}>
    @if ($label)
        <label for="{{ $name }}" class="block text-[13px] font-medium text-ink-700">
            {{ $label }}
        </label>
    @endif

    <textarea name="{{ $name }}" id="{{ $name }}" rows="{{ $rows }}"
              {{ $attributes->only(['placeholder'])->merge(['class' => $inputClasses]) }}>{{ $slot }}</textarea>

    @if ($hint && ! $hasError)
        <p class="text-xs text-ink-500">{{ $hint }}</p>
    @endif

    @error($name)
        <p class="flex items-center gap-1 text-xs text-danger-600">
            <x-icon name="alert-circle" class="h-3.5 w-3.5" />{{ $message }}
        </p>
    @enderror
</div>

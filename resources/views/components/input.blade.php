{{--
    حقل نموذج موحد: عنوان + إدخال + رسالة خطأ + نص مساعدة.
    الاستخدام:
    <x-input name="title" :label="__('app.book_title')" :value="old('title')" required />
    <x-input name="price" type="number" :label="__('app.price')" :value="old('price')" step="0.01" />
--}}
@props(['name', 'label' => null, 'type' => 'text', 'value' => null, 'hint' => null, 'dir' => null])

@php
    $hasError = $errors->has($name);

    $inputClasses = 'block w-full rounded-md border bg-white px-3 py-2 text-sm text-ink-900 '
        .'placeholder:text-ink-400 focus:outline-none focus:ring-2 transition-colors '
        .($hasError
            ? 'border-danger-500 focus:border-danger-500 focus:ring-danger-500/15'
            : 'border-ink-200 focus:border-ink-400 focus:ring-ink-900/10');
@endphp

<div {{ $attributes->except(['name', 'label', 'type', 'value', 'hint', 'dir'])->merge(['class' => 'space-y-1.5']) }}>
    @if ($label)
        <label for="{{ $name }}" class="block text-[13px] font-medium text-ink-700">
            {{ $label }}
        </label>
    @endif

    <input type="{{ $type }}"
           name="{{ $name }}"
           id="{{ $name }}"
           value="{{ $value }}"
           @if ($dir) dir="{{ $dir }}" @endif
           {{ $attributes->only(['placeholder', 'required', 'autofocus', 'min', 'max', 'step', 'accept', 'autocomplete'])->merge(['class' => $inputClasses]) }}>

    @if ($hint && ! $hasError)
        <p class="text-xs text-ink-500">{{ $hint }}</p>
    @endif

    @error($name)
        <p class="flex items-center gap-1 text-xs text-danger-600">
            <x-icon name="alert-circle" class="h-3.5 w-3.5" />{{ $message }}
        </p>
    @enderror
</div>

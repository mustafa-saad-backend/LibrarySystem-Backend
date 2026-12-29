{{-- حالة فارغة موحدة للجداول والقوائم. --}}
@props(['message' => null, 'icon' => 'inbox'])

<div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center gap-3 px-6 py-14 text-center']) }}>
    <div class="flex h-12 w-12 items-center justify-center rounded-2xl border border-[#e6e2d8] bg-[#f6f4ed] text-ink-400">
        <x-icon :name="$icon" class="h-5 w-5" />
    </div>
    <p class="max-w-sm text-[13px] leading-6 text-ink-500">{{ $message ?? __('app.no_data') }}</p>
</div>

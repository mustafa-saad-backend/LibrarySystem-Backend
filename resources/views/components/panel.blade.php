{{-- حاوية محتوى موحدة للبطاقات والجداول والفلاتر. --}}
@props(['title' => null, 'subtitle' => null, 'flush' => false, 'footer' => null])

<section {{ $attributes->merge(['class' => 'overflow-hidden rounded-2xl border border-[#e6e2d8] bg-[#fffefa] shadow-card']) }}>
    @if ($title || isset($actions))
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#eeebe3] px-5 py-4 sm:px-6">
            <div class="min-w-0">
                @if ($title)
                    <h2 class="text-sm font-bold text-ink-900">{{ $title }}</h2>
                @endif
                @if ($subtitle)
                    <p class="mt-1 text-xs leading-5 text-ink-500">{{ $subtitle }}</p>
                @endif
            </div>
            @isset($actions)
                <div class="flex shrink-0 items-center gap-2">{{ $actions }}</div>
            @endisset
        </div>
    @endif

    <div class="{{ $flush ? '' : 'p-5 sm:p-6' }}">
        {{ $slot }}
    </div>

    @isset($footer)
        @if ($footer->isNotEmpty())
            <div class="border-t border-[#eeebe3] bg-[#fbfaf6] px-5 py-3.5 sm:px-6">
                {{ $footer }}
            </div>
        @endif
    @endisset
</section>

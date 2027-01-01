{{-- ترويسة صفحة موحدة مع مسار تنقّل تلقائي. --}}
@props(['title', 'subtitle' => null])

@php
    $parents = match (true) {
        request()->routeIs('admin.books.*') => [route('admin.books.index'), __('app.nav_books')],
        request()->routeIs('admin.categories.*') => [route('admin.categories.index'), __('app.nav_categories')],
        request()->routeIs('admin.orders.*') => [route('admin.orders.index'), __('app.nav_orders')],
        request()->routeIs('admin.users.*') => [route('admin.users.index'), __('app.nav_users')],
        request()->routeIs('admin.employees.*') => [route('admin.employees.index'), __('app.nav_employees')],
        request()->routeIs('admin.reports.*') => [route('admin.reports.index'), __('app.nav_reports')],
        request()->routeIs('admin.notifications.*') => [route('admin.notifications.index'), __('app.nav_notifications')],
        default => null,
    };
@endphp

<div class="mb-6">
    @if ($parents)
        <nav class="mb-3 flex flex-wrap items-center gap-2 text-[11px] font-medium text-ink-500" aria-label="breadcrumb">
            <a href="{{ route('admin.dashboard') }}" class="transition-colors hover:text-ink-900">{{ __('app.dashboard') }}</a>
            <x-icon name="chevron-left" class="h-3 w-3 rotate-180 text-brass-500 rtl:rotate-0" />
            <a href="{{ $parents[0] }}" class="transition-colors hover:text-ink-900">{{ $parents[1] }}</a>
            <x-icon name="chevron-left" class="h-3 w-3 rotate-180 text-brass-500 rtl:rotate-0" />
            <span class="font-semibold text-ink-800">{{ $title }}</span>
        </nav>
    @endif

    <div class="flex flex-wrap items-end justify-between gap-4">
        <div class="min-w-0">
            <span class="mb-2 block h-[3px] w-9 rounded-full bg-brass-400"></span>
            <h1 class="text-[22px] font-bold tracking-tight text-ink-900 sm:text-[25px]">{{ $title }}</h1>
            @if ($subtitle)
                <p class="mt-1.5 text-[13px] leading-6 text-ink-500">{{ $subtitle }}</p>
            @endif
        </div>
        @isset($actions)
            <div class="flex flex-wrap items-center gap-2">{{ $actions }}</div>
        @endisset
    </div>
</div>

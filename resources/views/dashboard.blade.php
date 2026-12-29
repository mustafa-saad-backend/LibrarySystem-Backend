@extends('layouts.app')

@section('title', __('app.dashboard'))

@section('content')

    {{-- واجهة الترحيب والإجراءات السريعة --}}
    <section
        class="relative isolate overflow-hidden rounded-[26px] bg-gradient-to-br from-[#4d3701] via-[#795908] to-[#4d3701] px-6 py-7 text-white shadow-soft sm:px-8 sm:py-8">
        <div class="mb-4 rounded-[26px] border border-amber-200 bg-amber-50 p-5">

            <div class="flex items-center gap-3">

                <div class="text-3xl">👨‍💻</div>

                <div>
                    <h3 class="font-bold text-gray-800">
                        رسالة اليوم
                    </h3>

                    <p class="mt-1 text-md text-gray-600">
                        {{ \App\Support\DailyMessage::get() }}
                    </p>
                </div>

            </div>

        </div>
        <div class="pointer-events-none absolute -end-16 -top-24 h-72 w-72 rounded-full border border-white/[0.10]"></div>
        <div class="pointer-events-none absolute -end-5 -top-14 h-52 w-52 rounded-full border border-white/[0.08]"></div>
        <div
            class="pointer-events-none absolute bottom-[-105px] start-[35%] h-56 w-56 rounded-full border border-[#d7c19a]/15">
        </div>
        <div class="relative flex flex-col justify-between gap-7 xl:flex-row xl:items-end">
            <div class="max-w-2xl">
                <div
                    class="mb-4 inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/[0.08] px-3 py-1.5 text-[10px] font-semibold tracking-wide text-white">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#d7c19a]"></span>
                    {{ __('app.admin_panel') }}
                </div>
                <h1 class="text-2xl font-bold tracking-tight text-white sm:text-[30px]">{{ __('app.dashboard') }}</h1>
                <p class="mt-2 max-w-xl text-[13px] leading-7 text-[#d4ded7]">{{ __('app.welcome_back') }}</p>
            </div>

            <div class="flex flex-wrap gap-2.5">
                @if (auth()->user()->hasPermission('categories'))
                    <x-button :href="route('admin.categories.create')" variant="secondary" size="md">
                        <x-icon name="tag" class="h-4 w-4" />{{ __('app.add_category') }}
                    </x-button>
                @endif

                @if (auth()->user()->hasPermission('books'))
                    <x-button :href="route('admin.books.create')" variant="accent" size="md">
                        <x-icon name="plus" class="h-4 w-4" />{{ __('app.add_book') }}
                    </x-button>
                @endif

                @if (auth()->user()->isAdmin())
                    <x-button :href="route('admin.employees.create')" variant="secondary" size="md">
                        <x-icon name="users" class="h-4 w-4" />{{ __('app.add_employee') }}
                    </x-button>
                @endif
            </div>
        </div>
    </section>

    {{-- مؤشرات الأداء --}}
    @if ($canManageBooks || $canManageCategories || $canManageOrders || auth()->user()->isAdmin())
        <section aria-label="{{ __('app.dashboard') }}" class="space-y-3">
            <div class="flex items-center justify-between gap-3 px-1">
                <h2 class="text-sm font-bold text-ink-900">{{ __('app.dashboard') }}</h2>
                <span class="text-[10px] font-medium text-ink-500">{{ __('app.app_name') }}</span>
            </div>
            <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2 xl:grid-cols-4">
                @if ($canManageBooks)
                    <x-stat :label="__('app.total_books')" :value="number_format($booksCount)" icon="book" />
                @endif

                @if ($canManageCategories)
                    <x-stat :label="__('app.total_categories')" :value="number_format($categoriesCount)" icon="tag" />
                @endif

                @if (auth()->user()->isAdmin())
                    <x-stat :label="__('app.total_customers')" :value="number_format($customersCount)" icon="users" />
                    <x-stat :label="__('app.total_employees')" :value="number_format($employeesCount)" icon="users" />
                @endif

                @if ($canManageOrders)
                    <x-stat :label="__('app.total_orders')" :value="number_format($ordersCount)" icon="bag" />
                    <x-stat :label="__('app.pending_orders')" :value="number_format($pendingOrdersCount)" icon="clock" />
                    <x-stat :label="__('app.unpaid_orders')" :value="number_format($unpaidOrdersCount)" icon="credit-card" />
                @endif
            </div>
        </section>
    @endif

    {{-- آخر العمليات والتنبيهات التشغيلية --}}
    @if ($canManageOrders || $canManageBooks)
        <section @class([
            'grid grid-cols-1 gap-5',
            'xl:grid-cols-[minmax(0,1.45fr)_minmax(300px,1fr)]' =>
                $canManageOrders && $canManageBooks,
        ])>
            @if ($canManageOrders)
                <x-panel :title="__('app.latest_orders')" :flush="true">
                    <x-slot:actions>
                        <x-button :href="route('admin.orders.index')" variant="ghost" size="sm">
                            {{ __('app.view_all') }}
                            <x-icon name="chevron-left" class="h-3.5 w-3.5 rtl:rotate-0 ltr:rotate-180" />
                        </x-button>
                    </x-slot:actions>

                    @if ($latestOrders->isEmpty())
                        <x-empty :message="__('app.no_data')" icon="bag" />
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full min-w-[590px] text-sm">
                                <thead>
                                    <tr
                                        class="border-b border-[#eeebe3] bg-[#faf9f5] text-[11px] font-semibold text-ink-500">
                                        <th class="px-5 py-3 text-start">#</th>
                                        <th class="px-5 py-3 text-start">{{ __('app.customer') }}</th>
                                        <th class="px-5 py-3 text-start">{{ __('app.status') }}</th>
                                        <th class="px-5 py-3 text-start">{{ __('app.total') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-[#f0ede5]">
                                    @foreach ($latestOrders as $order)
                                        <tr class="transition-colors hover:bg-[#faf9f5]">
                                            <td class="px-5 py-4">
                                                <a href="{{ route('admin.orders.show', $order) }}"
                                                    class="font-bold text-ink-800 transition-colors hover:text-brass-700">#{{ $order->id }}</a>
                                            </td>
                                            <td class="px-5 py-4">
                                                <span
                                                    class="block max-w-[180px] truncate text-[13px] font-medium text-ink-800">{{ $order->user->name }}</span>
                                            </td>
                                            <td class="px-5 py-4">
                                                @php
                                                    $variant = match ($order->status) {
                                                        'pending' => 'warning',
                                                        'sent' => 'info',
                                                        default => 'success',
                                                    };
                                                @endphp
                                                <x-badge
                                                    :variant="$variant">{{ __('app.status_' . $order->status) }}</x-badge>
                                            </td>
                                            <td class="px-5 py-4 text-[13px] font-semibold text-ink-900 tabular-nums">
                                                {{ number_format((float) $order->total_price, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </x-panel>
            @endif

            @if ($canManageBooks)
                <x-panel :title="__('app.low_stock_books')" :flush="true">
                    <x-slot:actions>
                        <x-button :href="route('admin.books.index')" variant="ghost" size="sm">
                            {{ __('app.view_all') }}
                            <x-icon name="chevron-left" class="h-3.5 w-3.5 rtl:rotate-0 ltr:rotate-180" />
                        </x-button>
                    </x-slot:actions>

                    @if ($lowStockBooks->isEmpty())
                        <x-empty :message="__('app.no_data')" icon="book" />
                    @else
                        <ul class="divide-y divide-[#f0ede5]">
                            @foreach ($lowStockBooks as $book)
                                <li
                                    class="flex items-center justify-between gap-3 px-5 py-4 transition-colors hover:bg-[#faf9f5]">
                                    <div class="min-w-0">
                                        <a href="{{ route('admin.books.edit', $book) }}"
                                            class="block truncate text-[13px] font-semibold text-ink-800 transition-colors hover:text-brass-700">{{ $book->title }}</a>
                                        <p class="mt-1 truncate text-[11px] text-ink-500">{{ $book->category->name }}</p>
                                    </div>
                                    <x-badge :variant="$book->quantity == 0 ? 'danger' : 'warning'">{{ $book->quantity }}</x-badge>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </x-panel>
            @endif
        </section>
    @endif

    @if (!$canManageBooks && !$canManageCategories && !$canManageOrders && !auth()->user()->isAdmin())
        <x-panel>
            <p class="text-sm leading-7 text-ink-600">{{ __('app.employee_no_permissions_yet') }}</p>
        </x-panel>
    @endif

@endsection

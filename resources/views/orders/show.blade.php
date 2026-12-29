@extends('layouts.app')

@section('title', __('app.order_number').$order->id)

@section('content')

<x-page-header :title="__('app.order_number').$order->id" :subtitle="$order->user->name">
    <x-slot:actions>
        <x-button :href="route('admin.orders.index')" variant="secondary">
            <x-icon name="chevron-left" class="h-4 w-4 rtl:rotate-0 ltr:rotate-180" />{{ __('app.orders') }}
        </x-button>
    </x-slot:actions>
</x-page-header>

<div class="grid grid-cols-1 gap-5 lg:grid-cols-3">

    {{-- ===== تفاصيل الطلب والكتب ===== --}}
    <div class="space-y-5 lg:col-span-2">

        <x-panel :title="__('app.order_details')">
            <dl class="grid grid-cols-1 gap-x-6 gap-y-5 text-sm sm:grid-cols-2">
                <div>
                    <dt class="text-xs font-medium text-ink-500">{{ __('app.status') }}</dt>
                    <dd class="mt-1.5">
                        @php
                            $variant = match ($order->status) {
                                'pending' => 'warning',
                                'sent'    => 'info',
                                default   => 'success',
                            };
                        @endphp
                        <x-badge :variant="$variant">{{ __('app.status_'.$order->status) }}</x-badge>
                    </dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-ink-500">{{ __('app.payment_status') }}</dt>
                    <dd class="mt-1.5">
                        <x-badge :variant="$order->isPaid() ? 'success' : 'danger'">
                            {{ __('app.payment_'.$order->payment_status) }}
                        </x-badge>
                    </dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-ink-500">{{ __('app.location') }}</dt>
                    <dd class="mt-1 font-medium text-ink-900">{{ $order->location }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-ink-500">{{ __('app.payment_info') }}</dt>
                    <dd class="mt-1 font-medium text-ink-900">{{ $order->payment_info }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-ink-500">{{ __('app.date') }}</dt>
                    <dd class="mt-1 font-medium text-ink-900 tabular-nums">{{ $order->created_at->toDateTimeString() }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-ink-500">{{ __('app.total_price') }}</dt>
                    <dd class="mt-1 text-lg font-semibold text-ink-900 tabular-nums">{{ number_format((float) $order->total_price, 2) }}</dd>
                </div>
            </dl>
        </x-panel>

        <x-panel :title="__('app.order_books')" :flush="true">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-ink-100 bg-[#faf9f5] text-xs font-medium text-ink-500">
                            <th class="px-5 py-2.5 text-start">{{ __('app.book_title') }}</th>
                            <th class="px-5 py-2.5 text-start">{{ __('app.price') }}</th>
                            <th class="px-5 py-2.5 text-start">{{ __('app.return_date') }}</th>
                            <th class="px-5 py-2.5 text-start">{{ __('app.days_left') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-ink-100">
                        @foreach ($order->items as $item)
                            <tr class="transition-colors hover:bg-[#faf9f5]">
                                <td class="px-5 py-3 font-medium text-ink-900">{{ $item->book_title }}</td>
                                <td class="px-5 py-3 text-ink-700 tabular-nums">{{ number_format((float) $item->price, 2) }}</td>
                                <td class="px-5 py-3 text-ink-700 tabular-nums">{{ $item->return_date->toDateString() }}</td>
                                <td class="px-5 py-3">
                                    @php $days = $item->daysLeft(); @endphp
                                    <x-badge :variant="$days < 0 ? 'danger' : ($days <= 2 ? 'warning' : 'neutral')">
                                        {{ $days }} {{ __('app.day') }}
                                    </x-badge>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-panel>
    </div>

    {{-- ===== الزبون + الإجراءات ===== --}}
    <div class="space-y-5">

        <x-panel :title="__('app.customer')">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-ink-100 text-sm font-semibold text-ink-700">
                    {{ mb_substr($order->user->name, 0, 1) }}
                </div>
                <div class="min-w-0">
                    <p class="truncate font-medium text-ink-900">{{ $order->user->name }}</p>
                    <p class="truncate text-xs text-ink-500" dir="ltr">{{ $order->user->phone }}</p>
                </div>
            </div>
            @if ($order->user->email)
                <p class="mt-3 border-t border-ink-100 pt-3 text-xs text-ink-500" dir="ltr">{{ $order->user->email }}</p>
            @endif
        </x-panel>

        <x-panel :title="__('app.actions')">
            <div class="space-y-3">

                {{-- تأكيد الإرسال: يظهر فقط لطلب قيد التحضير (ينقص المخزون تلقائياً) --}}
                @if ($order->canBeMarkedAsSent())
                    <form method="POST" action="{{ route('admin.orders.status', $order) }}">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="sent">
                        <x-button type="submit" size="lg" class="w-full">
                            <x-icon name="send" class="h-4 w-4" />{{ __('app.mark_sent') }}
                        </x-button>
                    </form>
                @endif

                {{-- تأكيد الاستلام: يظهر فقط لطلب تم إرساله --}}
                @if ($order->canBeMarkedAsReceived())
                    <form method="POST" action="{{ route('admin.orders.status', $order) }}">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="received">
                        <x-button type="submit" variant="secondary" size="lg" class="w-full">
                            <x-icon name="check" class="h-4 w-4 text-success-600" />{{ __('app.mark_received') }}
                        </x-button>
                    </form>
                @endif

                {{-- تبديل حالة الدفع --}}
                <form method="POST" action="{{ route('admin.orders.payment', $order) }}">
                    @csrf
                    @method('PATCH')
                    @if ($order->isPaid())
                        <input type="hidden" name="payment_status" value="unpaid">
                        <x-button type="submit" variant="secondary" size="lg" class="w-full">
                            <x-icon name="credit-card" class="h-4 w-4" />{{ __('app.mark_unpaid') }}
                        </x-button>
                    @else
                        <input type="hidden" name="payment_status" value="paid">
                        <x-button type="submit" variant="secondary" size="lg" class="w-full">
                            <x-icon name="credit-card" class="h-4 w-4" />{{ __('app.mark_paid') }}
                        </x-button>
                    @endif
                </form>
            </div>
        </x-panel>
    </div>
</div>

@endsection

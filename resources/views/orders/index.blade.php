@extends('layouts.app')

@section('title', __('app.orders'))

@section('content')

<x-page-header :title="__('app.orders')" />

{{--  الفلاتر  --}}
<x-panel :flush="true">
    <form method="GET" action="{{ route('admin.orders.index') }}" class="flex flex-wrap items-end gap-3 p-4">
        <div>
            <label for="status" class="block text-[13px] font-medium text-ink-700">{{ __('app.status') }}</label>
            <select name="status" id="status"
                    class="mt-1.5 block w-full rounded-md border border-ink-200 bg-white px-3 py-2 text-sm text-ink-900 focus:border-ink-400 focus:outline-none focus:ring-2 focus:ring-ink-900/10">
                <option value="">{{ __('app.all') }}</option>
                @foreach (['pending', 'sent', 'received'] as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>
                        {{ __('app.status_'.$status) }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="payment_status" class="block text-[13px] font-medium text-ink-700">{{ __('app.payment_status') }}</label>
            <select name="payment_status" id="payment_status"
                    class="mt-1.5 block w-full rounded-md border border-ink-200 bg-white px-3 py-2 text-sm text-ink-900 focus:border-ink-400 focus:outline-none focus:ring-2 focus:ring-ink-900/10">
                <option value="">{{ __('app.all') }}</option>
                @foreach (['unpaid', 'paid'] as $ps)
                    <option value="{{ $ps }}" @selected(request('payment_status') === $ps)>
                        {{ __('app.payment_'.$ps) }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="from" class="block text-[13px] font-medium text-ink-700">{{ __('app.from') }}</label>
            <input type="date" name="from" lang="en" dir="ltr" id="from" value="{{ request('from') }}"
                   class="mt-1.5 block w-full rounded-md border border-ink-200 bg-white px-3 py-2 text-sm text-ink-900 focus:border-ink-400 focus:outline-none focus:ring-2 focus:ring-ink-900/10">
        </div>

        <div>
            <label for="to" class="block text-[13px] font-medium text-ink-700">{{ __('app.to') }}</label>
            <input type="date" name="to" lang="en" dir="ltr" id="to" value="{{ request('to') }}"
                   class="mt-1.5 block w-full rounded-md border border-ink-200 bg-white px-3 py-2 text-sm text-ink-900 focus:border-ink-400 focus:outline-none focus:ring-2 focus:ring-ink-900/10">
        </div>

        <div class="flex items-center gap-2">
            <x-button type="submit">
                <x-icon name="filter" class="h-4 w-4" />{{ __('app.filter') }}
            </x-button>
            @if (request('status') || request('payment_status') || request('from') || request('to'))
                <x-button :href="route('admin.orders.index')" variant="secondary">
                    {{ __('app.clear_filters') }}
                </x-button>
            @endif
        </div>
    </form>
</x-panel>

{{--  جدول الطلبات  --}}
<x-panel :flush="true">
    <div class="overflow-x-auto">
        <table class="w-full text-sm min-w-[760px]">
            <thead>
                <tr class="border-b border-[#eeebe3] bg-[#faf9f5] text-xs font-medium text-ink-900">
                    <th class="px-5 py-2.5 text-start">#</th>
                    <th class="px-5 py-2.5 text-start">{{ __('app.customer') }}</th>
                    <th class="px-5 py-2.5 text-start">{{ __('app.status') }}</th>
                    <th class="px-5 py-2.5 text-start">{{ __('app.payment') }}</th>
                    <th class="px-5 py-2.5 text-start">{{ __('app.total') }}</th>
                    <th class="px-5 py-2.5 text-start">{{ __('app.date') }}</th>
                    <th class="px-5 py-2.5 text-start">{{ __('app.actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#f0ede5]">
                @forelse ($orders as $order)
                    <tr class="transition-colors hover:bg-[#f5f3ec]">
                        <td class="px-5 py-3 font-semibold text-ink-900 tabular-nums">#{{ $order->id }}</td>
                        <td class="px-5 py-3">
                            <div class="font-medium text-ink-900">{{ $order->user->name }}</div>
                            <div class="text-xs text-ink-900" dir="ltr">{{ $order->user->phone }}</div>
                        </td>
                        <td class="px-5 py-3">
                            @php
                                $variant = match ($order->status) {
                                    'pending' => 'warning',
                                    'sent'    => 'info',
                                    default   => 'success',
                                };
                            @endphp
                            <x-badge :variant="$variant">{{ __('app.status_'.$order->status) }}</x-badge>
                        </td>
                        <td class="px-5 py-3">
                            <x-badge :variant="$order->isPaid() ? 'success' : 'danger'">
                                {{ __('app.payment_'.$order->payment_status) }}
                            </x-badge>
                        </td>
                        <td class="px-5 py-3 font-medium text-ink-900 tabular-nums">{{ number_format((float) $order->total_price, 2) }}</td>
                        <td class="px-5 py-3 text-ink-500 tabular-nums">{{ $order->created_at->toDateString() }}</td>
                        <td class="px-5 py-3">
                            <x-button :href="route('admin.orders.show', $order)" variant="secondary" size="sm">
                                <x-icon name="eye" class="h-4 w-4" />{{ __('app.view') }}
                            </x-button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            <x-empty :message="__('app.no_data')" icon="bag" />
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <x-slot:footer>
        {{ $orders->links() }}
    </x-slot:footer>
</x-panel>

@endsection

@extends('layouts.app')

@section('title', __('app.notifications'))

@section('content')

    <x-page-header :title="__('app.notifications')">
        <x-slot:actions>
            @if ($notifications->isNotEmpty())
                <form method="POST" action="{{ route('admin.notifications.read-all') }}">
                    @csrf
                    <x-button type="submit" variant="secondary">
                        <x-icon name="check" class="h-4 w-4" />{{ __('app.mark_all_read') }}
                    </x-button>
                </form>
            @endif
        </x-slot:actions>
    </x-page-header>

    <x-panel :flush="true">
        @php
            $icons = [
                'new_order' => 'bag',
                'return_reminder' => 'clock',
            ];
        @endphp

        @forelse ($notifications as $notification)
            <div
                class="flex items-start gap-3 border-b border-[#eeebe3] px-5 py-4 transition-colors last:border-b-0
                    {{ $notification->read_at ? '' : 'bg-ink-50/70' }}">
                <div
                    class="flex h-8 w-8 shrink-0 items-center justify-center rounded-md
                        {{ $notification->read_at ? 'bg-ink-100 text-ink-500' : 'bg-ink-900 text-white' }}">
                    <x-icon :name="$icons[$notification->data['type'] ?? ''] ?? 'bell'" class="h-4 w-4" />
                </div>

                <div class="min-w-0 flex-1">
                    <p class="text-sm {{ $notification->read_at ? 'text-ink-600' : 'font-semibold text-ink-900' }}">
                        @php
                            $data = $notification->data;

                            $message = match ($data['type'] ?? '') {
                                'new_order' => __('app.notification_new_order', [
                                    'name' => $data['customer_name'] ?? '',
                                    'id' => $data['order_id'] ?? '',
                                ]),

                                'order_status' => __('app.notification_order_status', [
                                    'id' => $data['order_id'] ?? '',
                                    'status' => __('app.status_' . ($data['status'] ?? 'pending')),
                                ]),

                                'return_reminder' => __('app.notification_return_reminder', [
                                    'title' => $data['book_title'] ?? '',
                                    'days' => $data['days_left'] ?? '',
                                ]),

                                default => $data['message'] ?? '',
                            };
                        @endphp

                        {{ $message }}
                    </p>
                    <p class="mt-1 flex items-center gap-1.5 text-xs text-ink-400">
                        <x-icon name="clock" class="h-3 w-3" />
                        {{ $notification->created_at->diffForHumans() }}
                    </p>
                </div>

                @unless ($notification->read_at)
                    <span class="mt-2 h-2 w-2 shrink-0 rounded-full bg-danger-600" title="{{ __('app.unread') }}"></span>
                @endunless
            </div>
        @empty
            <x-empty :message="__('app.no_notifications')" icon="bell" />
        @endforelse

        <x-slot:footer>
            {{ $notifications->links() }}
        </x-slot:footer>
    </x-panel>

@endsection

@extends('layouts.app')

@section('title', __('app.users'))

@section('content')

<x-page-header :title="__('app.users')" />

{{--  البحث  --}}
<x-panel :flush="true">
    <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-wrap items-end gap-3 p-4">
        <div class="min-w-[220px] flex-1">
            <label for="search" class="block text-[13px] font-medium text-ink-700">{{ __('app.search') }}</label>
            <div class="relative mt-1.5">
                <span class="pointer-events-none absolute inset-y-0 start-3 flex items-center text-ink-400">
                    <x-icon name="search" class="h-4 w-4" />
                </span>
                <input type="text" name="search" id="search" value="{{ request('search') }}"
                       placeholder="{{ __('app.search_placeholder') }}"
                       class="block w-full rounded-md border border-ink-200 bg-white py-2 ps-9 pe-3 text-sm text-ink-900 placeholder:text-ink-400 focus:border-ink-400 focus:outline-none focus:ring-2 focus:ring-ink-900/10">
            </div>
        </div>

        <div class="flex items-center gap-2">
            <x-button type="submit">
                <x-icon name="search" class="h-4 w-4" />{{ __('app.search') }}
            </x-button>
            @if (request('search'))
                <x-button :href="route('admin.users.index')" variant="secondary">
                    {{ __('app.clear_filters') }}
                </x-button>
            @endif
        </div>
    </form>
</x-panel>

{{--   المستخدمين  --}}
<x-panel :flush="true">
    <div class="overflow-x-auto">
        <table class="w-full text-sm min-w-[760px]">
            <thead>
                <tr class="border-b border-[#eeebe3] bg-[#faf9f5] text-xs font-medium text-ink-900">
                    <th class="px-5 py-2.5 text-start">#</th>
                    <th class="px-5 py-2.5 text-start">{{ __('app.user_name') }}</th>
                    <th class="px-5 py-2.5 text-start">{{ __('app.phone') }}</th>
                    <th class="px-5 py-2.5 text-start">{{ __('app.role') }}</th>
                    <th class="px-5 py-2.5 text-start">{{ __('app.orders_count') }}</th>
                    <th class="px-5 py-2.5 text-start">{{ __('app.status') }}</th>
                    <th class="px-5 py-2.5 text-start">{{ __('app.actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#f0ede5]">
                @forelse ($users as $user)
                    <tr class="transition-colors hover:bg-[#faf9f5]">
                        <td class="px-5 py-3 text-ink-500 tabular-nums">{{ $user->id }}</td>
                        <td class="px-5 py-3 font-medium text-ink-900">{{ $user->name }}</td>
                        <td class="px-5 py-3 text-ink-900 tabular-nums" dir="ltr">{{ $user->phone }}</td>
                        <td class="px-5 py-3">
                            <x-badge :variant="$user->isAdmin() ? 'dark' : 'neutral'">
                                {{ $user->isAdmin() ? __('app.role_admin') : __('app.role_customer') }}
                            </x-badge>
                        </td>
                        <td class="px-5 py-3 text-ink-900 tabular-nums">{{ $user->orders_count }}</td>
                        <td class="px-5 py-3">
                            <x-badge :variant="$user->is_active ? 'success' : 'danger'">
                                {{ $user->is_active ? __('app.active') : __('app.inactive') }}
                            </x-badge>
                        </td>
                        <td class="px-5 py-3">
                            @if (! $user->isAdmin())
                                <div class="flex items-center gap-1">
                                    <form method="POST" action="{{ route('admin.users.toggle-active', $user) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="rounded-md border border-ink-200 bg-white px-3 py-1.5 text-xs font-medium text-ink-700 transition-colors hover:bg-ink-50">
                                            {{ $user->is_active ? __('app.deactivate') : __('app.activate') }}
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                          onsubmit="return confirm('{{ __('app.confirm_delete') }}')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="{{ __('app.delete') }}"
                                                class="rounded-md p-2 text-ink-900 transition-colors hover:bg-danger-50 hover:text-danger-600">
                                            <x-icon name="trash" class="h-4 w-4" />
                                        </button>
                                    </form>
                                </div>
                            @else
                                <span class="text-xs text-ink-400">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            <x-empty :message="__('app.no_data')" icon="users" />
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <x-slot:footer>
        {{ $users->links() }}
    </x-slot:footer>
</x-panel>

@endsection

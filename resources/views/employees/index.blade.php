@extends('layouts.app')

@section('title', __('app.employees'))

@section('content')

<x-page-header :title="__('app.employees')" :subtitle="__('app.employees_description')">
    <x-slot:actions>
        <x-button :href="route('admin.employees.create')">
            <x-icon name="plus" class="h-4 w-4" />{{ __('app.add_employee') }}
        </x-button>
    </x-slot:actions>
</x-page-header>

<x-panel :flush="true">
    <form method="GET" action="{{ route('admin.employees.index') }}" class="flex flex-wrap items-end gap-3 p-4">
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
            <x-button type="submit"><x-icon name="search" class="h-4 w-4" />{{ __('app.search') }}</x-button>
            @if (request('search'))
                <x-button :href="route('admin.employees.index')" variant="secondary">{{ __('app.clear_filters') }}</x-button>
            @endif
        </div>
    </form>
</x-panel>

<x-panel :flush="true">
    <div class="overflow-x-auto">
        <table class="w-full min-w-[850px] text-sm">
            <thead>
                <tr class="border-b border-[#eeebe3] bg-[#faf9f5] text-xs font-medium text-ink-900">
                    <th class="px-5 py-2.5 text-start">#</th>
                    <th class="px-5 py-2.5 text-start">{{ __('app.user_name') }}</th>
                    <th class="px-5 py-2.5 text-start">{{ __('app.phone') }}</th>
                    <th class="px-5 py-2.5 text-start">{{ __('app.employee_permissions') }}</th>
                    <th class="px-5 py-2.5 text-start">{{ __('app.status') }}</th>
                    <th class="px-5 py-2.5 text-start">{{ __('app.actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#f0ede5]">
                @forelse ($employees as $employee)
                    <tr class="transition-colors hover:bg-[#faf9f5]">
                        <td class="px-5 py-3 text-ink-500 tabular-nums">{{ $employee->id }}</td>
                        <td class="px-5 py-3">
                            <p class="font-medium text-ink-900">{{ $employee->name }}</p>
                            <p class="text-xs text-ink-500">{{ $employee->email }}</p>
                        </td>
                        <td class="px-5 py-3 text-ink-900 tabular-nums" dir="ltr">{{ $employee->phone }}</td>
                        <td class="px-5 py-3">
                            <div class="flex flex-wrap gap-1.5">
                                @forelse ($employee->permissionKeys() as $permission)
                                    <x-badge variant="neutral">{{ __('app.permission_'.$permission) }}</x-badge>
                                @empty
                                    <span class="text-xs text-ink-400">{{ __('app.no_permissions') }}</span>
                                @endforelse
                            </div>
                        </td>
                        <td class="px-5 py-3">
                            <x-badge :variant="$employee->is_active ? 'success' : 'danger'">
                                {{ $employee->is_active ? __('app.active') : __('app.inactive') }}
                            </x-badge>
                        </td>
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-1.5">
                                <x-button :href="route('admin.employees.edit', $employee)" variant="secondary" size="sm">
                                    <x-icon name="pencil" class="h-3.5 w-3.5" />{{ __('app.edit') }}
                                </x-button>
                                <form method="POST" action="{{ route('admin.employees.toggle-active', $employee) }}"
                                      onsubmit="return confirm('{{ __('app.confirm_employee_status') }}')">
                                    @csrf
                                    @method('PATCH')
                                    <x-button type="submit" variant="{{ $employee->is_active ? 'danger-outline' : 'secondary' }}" size="sm">
                                        {{ $employee->is_active ? __('app.deactivate') : __('app.activate') }}
                                    </x-button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6"><x-empty :message="__('app.no_employees')" icon="users" /></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <x-slot:footer>{{ $employees->links() }}</x-slot:footer>
</x-panel>

@endsection

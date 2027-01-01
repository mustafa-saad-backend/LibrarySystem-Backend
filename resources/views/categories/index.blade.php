@extends('layouts.app')

@section('title', __('app.categories'))

@section('content')

<x-page-header :title="__('app.categories')">
    <x-slot:actions>
        <x-button :href="route('admin.categories.create')">
            <x-icon name="plus" class="h-4 w-4" />{{ __('app.add_category') }}
        </x-button>
    </x-slot:actions>
</x-page-header>

<x-panel :flush="true">
    <div class="overflow-x-auto">
        <table class="w-full text-sm min-w-[720px]">
            <thead>
                <tr class="border-b border-[#eeebe3] bg-[#faf9f5] text-xs font-medium text-ink-900">
                    <th class="px-5 py-2.5 text-start">#</th>
                    <th class="px-5 py-2.5 text-start">{{ __('app.name_ar') }}</th>
                    <th class="px-5 py-2.5 text-start">{{ __('app.name_en') }}</th>
                    <th class="px-5 py-2.5 text-start">{{ __('app.description') }}</th>
                    <th class="px-5 py-2.5 text-start">{{ __('app.books_count') }}</th>
                    <th class="px-5 py-2.5 text-start">{{ __('app.actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#f0ede5]">
                @forelse ($categories as $category)
                    <tr class="transition-colors hover:bg-[#faf9f5]">
                        <td class="px-5 py-3 text-ink-900 tabular-nums">{{ $category->id }}</td>
                        <td class="px-5 py-3 font-medium text-ink-900">{{ $category->name_ar }}</td>
                        <td class="px-5 py-3 text-ink-900" dir="ltr">{{ $category->name_en }}</td>
                        <td class="px-5 py-3 text-ink-900">{{ $category->description ?: '—' }}</td>
                        <td class="px-5 py-3">
                            <x-badge variant="neutral">{{ $category->books_count }}</x-badge>
                        </td>
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-1">
                                <a href="{{ route('admin.categories.edit', $category) }}"
                                   title="{{ __('app.edit') }}"
                                   class="rounded-md p-2 text-ink-500 transition-colors hover:bg-ink-100 hover:text-ink-900">
                                    <x-icon name="pencil" class="h-4 w-4" />
                                </a>
                                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}"
                                      onsubmit="return confirm('{{ __('app.confirm_delete') }}')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="{{ __('app.delete') }}"
                                            class="rounded-md p-2 text-ink-500 transition-colors hover:bg-danger-50 hover:text-danger-600">
                                        <x-icon name="trash" class="h-4 w-4" />
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <x-empty :message="__('app.no_data')" icon="tag" />
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <x-slot:footer>
        {{ $categories->links() }}
    </x-slot:footer>
</x-panel>

@endsection

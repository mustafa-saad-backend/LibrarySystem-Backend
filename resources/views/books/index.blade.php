@extends('layouts.app')

@section('title', __('app.books'))

@section('content')

<x-page-header :title="__('app.books')">
    <x-slot:actions>
        <x-button :href="route('admin.books.create')">
            <x-icon name="plus" class="h-4 w-4" />{{ __('app.add_book') }}
        </x-button>
    </x-slot:actions>
</x-page-header>

{{-- ===== البحث والفلترة ===== --}}
<x-panel :flush="true">
    <form method="GET" action="{{ route('admin.books.index') }}" class="flex flex-wrap items-end gap-3 p-4">
        <div class="min-w-[200px] flex-1">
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

        <div class="min-w-[180px]">
            <label for="category_id" class="block text-[13px] font-medium text-ink-700">{{ __('app.category') }}</label>
            <select name="category_id" id="category_id"
                    class="mt-1.5 block w-full rounded-md border border-ink-200 bg-white px-3 py-2 text-sm text-ink-900 focus:border-ink-400 focus:outline-none focus:ring-2 focus:ring-ink-900/10">
                <option value="">{{ __('app.all_categories') }}</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="flex items-center gap-2">
            <x-button type="submit" variant="primary" size="md">
                <x-icon name="search" class="h-4 w-4" />{{ __('app.search') }}
            </x-button>
            @if (request('search') || request('category_id'))
                <x-button :href="route('admin.books.index')" variant="secondary" size="md">
                    {{ __('app.clear_filters') }}
                </x-button>
            @endif
        </div>
    </form>
</x-panel>

{{-- ===== جدول الكتب ===== --}}
<x-panel :flush="true">
    <div class="overflow-x-auto">
        <table class="w-full text-sm min-w-[820px]">
            <thead>
                <tr class="border-b border-[#eeebe3] bg-[#faf9f5] text-xs font-medium text-ink-900">
                    <th class="px-5 py-2.5 text-start">{{ __('app.image') }}</th>
                    <th class="px-5 py-2.5 text-start">{{ __('app.book_title') }}</th>
                    <th class="px-5 py-2.5 text-start">{{ __('app.author') }}</th>
                    <th class="px-5 py-2.5 text-start">{{ __('app.category') }}</th>
                    <th class="px-5 py-2.5 text-start">{{ __('app.price') }}</th>
                    <th class="px-5 py-2.5 text-start">{{ __('app.quantity') }}</th>
                    <th class="px-5 py-2.5 text-start">{{ __('app.status') }}</th>
                    <th class="px-5 py-2.5 text-start">{{ __('app.actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#f0ede5]">
                @forelse ($books as $book)
                    <tr class="transition-colors hover:bg-[#faf9f5]">
                        <td class="px-5 py-3">
                            @if ($book->image)
                                <img src="{{ str_starts_with($book->image, 'http') ? $book->image : asset('storage/'.$book->image) }}" alt="{{ $book->title }}" class="h-12 w-10 rounded object-cover ring-1 ring-ink-200">
                            @else
                                <div class="flex h-12 w-10 items-center justify-center rounded bg-ink-100 text-ink-400 ring-1 ring-ink-200">
                                    <x-icon name="book" class="h-4 w-4" />
                                </div>
                            @endif
                        </td>
                        <td class="px-5 py-3 font-medium text-ink-900">{{ $book->title }}</td>
                        <td class="px-5 py-3 text-ink-900">{{ $book->author }}</td>
                        <td class="px-5 py-3 text-ink-900">{{ $book->category->name }}</td>
                        <td class="px-5 py-3 text-ink-900 tabular-nums">{{ number_format((float) $book->price, 2) }}</td>
                        <td class="px-5 py-3">
                            <span class="font-medium tabular-nums {{ $book->quantity == 0 ? 'text-danger-600' : 'text-ink-700' }}">
                                {{ $book->quantity }}
                            </span>
                        </td>
                        <td class="px-5 py-3">
                            @if ($book->isAvailable())
                                <x-badge variant="success">{{ __('app.available') }}</x-badge>
                            @else
                                <x-badge variant="danger">{{ __('app.not_available') }}</x-badge>
                            @endif
                        </td>
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-1">
                                <a href="{{ route('admin.books.edit', $book) }}"
                                   title="{{ __('app.edit') }}"
                                   class="rounded-md p-2 text-ink-500 transition-colors hover:bg-ink-100 hover:text-ink-900">
                                    <x-icon name="pencil" class="h-4 w-4" />
                                </a>
                                <form method="POST" action="{{ route('admin.books.destroy', $book) }}"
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
                        <td colspan="8">
                            <x-empty :message="__('app.no_data')" icon="book" />
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <x-slot:footer>
        {{ $books->links() }}
    </x-slot:footer>
</x-panel>

@endsection

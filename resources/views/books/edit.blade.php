@extends('layouts.app')

@section('title', __('app.edit_book'))

@section('content')

<x-page-header :title="__('app.edit_book')" :subtitle="$book->title">
    <x-slot:actions>
        <x-button :href="route('admin.books.index')" variant="secondary">
            <x-icon name="chevron-left" class="h-4 w-4 rtl:rotate-0 ltr:rotate-180" />{{ __('app.cancel') }}
        </x-button>
    </x-slot:actions>
</x-page-header>

<x-panel :title="__('app.book_details')">
    <form method="POST" action="{{ route('admin.books.update', $book) }}" enctype="multipart/form-data" class="space-y-5">
        @csrf
        @method('PUT')

        <x-input name="title" :label="__('app.book_title')" :value="old('title', $book->title)" required />

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <x-input name="author" :label="__('app.author')" :value="old('author', $book->author)" required />

            <x-select name="category_id" :label="__('app.category')" required>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $book->category_id) == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </x-select>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <x-input name="price" type="number" :label="__('app.price')" :value="old('price', $book->price)"
                     step="0.01" min="0" required />

            <x-input name="quantity" type="number" :label="__('app.quantity')" :value="old('quantity', $book->quantity)"
                     min="0" required />
        </div>

        <x-textarea name="description" :label="__('app.description')" rows="3">{{ old('description', $book->description) }}</x-textarea>

        <div>
            @if ($book->image)
                <div class="mb-3 flex items-center gap-3">
                    <img src="{{ str_starts_with($book->image, 'http') ? $book->image : asset('storage/'.$book->image) }}" alt="{{ $book->title }}" class="h-[4.5rem] w-14 rounded object-cover ring-1 ring-ink-200">
                    <span class="text-xs text-ink-500">{{ __('app.current_image') }}</span>
                </div>
            @endif
            <x-input name="image" type="file" :label="__('app.image')" accept="image/*" />
        </div>

        <div class="flex items-center gap-3 border-t border-ink-100 pt-5">
            <x-button type="submit">
                <x-icon name="check" class="h-4 w-4" />{{ __('app.save') }}
            </x-button>
            <x-button :href="route('admin.books.index')" variant="secondary">
                {{ __('app.cancel') }}
            </x-button>
        </div>
    </form>
</x-panel>

@endsection

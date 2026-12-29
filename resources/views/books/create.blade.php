@extends('layouts.app')

@section('title', __('app.add_book'))

@section('content')

<x-page-header :title="__('app.add_book')" :subtitle="__('app.books')">
    <x-slot:actions>
        <x-button :href="route('admin.books.index')" variant="secondary">
            <x-icon name="chevron-left" class="h-4 w-4 rtl:rotate-0 ltr:rotate-180" />{{ __('app.cancel') }}
        </x-button>
    </x-slot:actions>
</x-page-header>

<x-panel :title="__('app.book_details')">
    <form method="POST" action="{{ route('admin.books.store') }}" enctype="multipart/form-data" class="space-y-5">
        @csrf

        <x-input name="title" :label="__('app.book_title')" :value="old('title')" required />

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <x-input name="author" :label="__('app.author')" :value="old('author')" required />

            <x-select name="category_id" :label="__('app.category')" required>
                <option value="">{{ __('app.category') }}...</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </x-select>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <x-input name="price" type="number" :label="__('app.price')" :value="old('price')"
                     step="0.01" min="0" required />

            <x-input name="quantity" type="number" :label="__('app.quantity')" :value="old('quantity', 0)"
                     min="0" required />
        </div>

        <x-textarea name="description" :label="__('app.description')" rows="3">{{ old('description') }}</x-textarea>

        <x-input name="image" type="file" :label="__('app.image')" accept="image/*" />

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

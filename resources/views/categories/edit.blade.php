@extends('layouts.app')

@section('title', __('app.edit_category'))

@section('content')

<x-page-header :title="__('app.edit_category')" :subtitle="$category->name_ar">
    <x-slot:actions>
        <x-button :href="route('admin.categories.index')" variant="secondary">
            <x-icon name="chevron-left" class="h-4 w-4 rtl:rotate-0 ltr:rotate-180" />{{ __('app.cancel') }}
        </x-button>
    </x-slot:actions>
</x-page-header>

<x-panel :title="__('app.category_details')">
    <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="space-y-5">
        @csrf
        @method('PUT')

        <x-input name="name_ar" :label="__('app.name_ar')" :value="old('name_ar', $category->name_ar)" required />

        <x-input name="name_en" :label="__('app.name_en')" :value="old('name_en', $category->name_en)" dir="ltr" required />

        <x-input name="description" :label="__('app.description')" :value="old('description', $category->description)" />

        <div class="flex items-center gap-3 border-t border-ink-100 pt-5">
            <x-button type="submit">
                <x-icon name="check" class="h-4 w-4" />{{ __('app.save') }}
            </x-button>
            <x-button :href="route('admin.categories.index')" variant="secondary">
                {{ __('app.cancel') }}
            </x-button>
        </div>
    </form>
</x-panel>

@endsection

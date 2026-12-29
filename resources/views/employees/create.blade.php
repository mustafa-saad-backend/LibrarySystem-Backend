@extends('layouts.app')

@section('title', __('app.add_employee'))

@section('content')

<x-page-header :title="__('app.add_employee')" :subtitle="__('app.employees')">
    <x-slot:actions>
        <x-button :href="route('admin.employees.index')" variant="secondary">
            <x-icon name="chevron-left" class="h-4 w-4 rtl:rotate-0 ltr:rotate-180" />{{ __('app.cancel') }}
        </x-button>
    </x-slot:actions>
</x-page-header>

<x-panel :title="__('app.employee_details')">
    <form method="POST" action="{{ route('admin.employees.store') }}" class="space-y-5">
        @csrf
        @include('employees._form')
    </form>
</x-panel>

@endsection

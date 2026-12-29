@php
    $selectedPermissions = old('permissions', isset($employee) ? $employee->permissionKeys() : []);

    $permissionOptions = [
        'books' => __('app.permission_books'),
        'categories' => __('app.permission_categories'),
        'orders' => __('app.permission_orders'),
    ];
@endphp

<x-input name="name" :label="__('app.user_name')" :value="old('name', $employee->name ?? '')" required />

<div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
    <x-input name="phone" :label="__('app.phone')" :value="old('phone', $employee->phone ?? '')" dir="ltr" required />
    <x-input name="email" type="email" :label="__('app.email')" :value="old('email', $employee->email ?? '')" dir="ltr" />
</div>

<div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
    <x-input name="password" type="password" :label="__('app.password')"
             :hint="isset($employee) ? __('app.password_optional_hint') : __('app.password_minimum_hint')"
             :required="! isset($employee)" autocomplete="new-password" />
    <x-input name="password_confirmation" type="password" :label="__('app.password_confirmation')"
             :required="! isset($employee)" autocomplete="new-password" />
</div>

<div class="space-y-3 rounded-md border border-ink-200 bg-[#FBFAF7] p-4">
    <div>
        <h3 class="text-sm font-semibold text-ink-900">{{ __('app.employee_permissions') }}</h3>
        <p class="mt-1 text-xs text-ink-500">{{ __('app.employee_permissions_hint') }}</p>
    </div>

    <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
        @foreach ($permissionOptions as $key => $label)
            <label class="flex cursor-pointer items-start gap-2.5 rounded-md border border-ink-200 bg-white p-3 hover:bg-ink-50">
                <input type="checkbox" name="permissions[]" value="{{ $key }}"
                       @checked(in_array($key, $selectedPermissions, true))
                       class="mt-0.5 rounded border-ink-300 text-[#183A37] focus:ring-[#183A37]">
                <span class="text-sm font-medium text-ink-800">{{ $label }}</span>
            </label>
        @endforeach
    </div>

    @error('permissions')
        <p class="text-xs text-danger-600">{{ $message }}</p>
    @enderror
    @error('permissions.*')
        <p class="text-xs text-danger-600">{{ $message }}</p>
    @enderror
</div>

<div class="flex items-center gap-3 border-t border-ink-100 pt-5">
    <x-button type="submit"><x-icon name="check" class="h-4 w-4" />{{ __('app.save') }}</x-button>
    <x-button :href="route('admin.employees.index')" variant="secondary">{{ __('app.cancel') }}</x-button>
</div>

<?php

namespace App\Services;

use App\Models\EmployeePermission;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class EmployeeService
{
    public function create(array $data): User
    {
        return DB::transaction(function () use ($data): User {
            $employee = User::create([
                'name' => $data['name'],
                'phone' => $data['phone'],
                'email' => $data['email'] ?? null,
                'password' => $data['password'],
                'role' => User::ROLE_EMPLOYEE,
                'locale' => app()->getLocale(),
                'is_active' => true,
            ]);

            $employee->employeePermissions()->create(
                $this->permissionValues($data['permissions'] ?? [])
            );

            return $employee;
        });
    }

    public function update(User $employee, array $data): void
    {
        DB::transaction(function () use ($employee, $data): void {
            $employeeData = Arr::only($data, ['name', 'phone', 'email']);

            if (! empty($data['password'])) {
                $employeeData['password'] = $data['password'];
            }

            $employee->update($employeeData);

            $employee->employeePermissions()->updateOrCreate([],
                $this->permissionValues($data['permissions'] ?? [])
            );
        });
    }

    public function toggleActive(User $employee): void
    {
        $employee->update([
            'is_active' => ! $employee->is_active,
        ]);
    }

    /** @param array<int, string> $selectedPermissions
     *  @return array<string, bool>
     */
    private function permissionValues(array $selectedPermissions): array
    {
        $values = [];

        foreach (EmployeePermission::AVAILABLE as $key => $column) {
            $values[$column] = in_array($key, $selectedPermissions, true);
        }

        return $values;
    }
}

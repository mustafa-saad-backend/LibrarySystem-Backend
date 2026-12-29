<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Database\QueryException;
use Tests\TestCase;

class EmployeePermissionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_employee_can_open_only_the_sections_granted_by_the_owner(): void
    {
        $employee = User::create([
            'name' => 'Library Employee',
            'phone' => '0990000001',
            'email' => 'employee@example.test',
            'password' => 'password123',
            'role' => User::ROLE_EMPLOYEE,
            'is_active' => true,
        ]);

        $employee->employeePermissions()->create([
            'can_manage_books' => true,
            'can_manage_categories' => false,
            'can_manage_orders' => false,
        ]);

        $this->actingAs($employee)
            ->get('/admin/books')
            ->assertOk();

        $this->actingAs($employee)
            ->get('/admin/categories')
            ->assertForbidden();

        $this->actingAs($employee)
            ->get('/admin/orders')
            ->assertForbidden();

        $this->actingAs($employee)
            ->get('/admin/employees')
            ->assertForbidden();
    }

    public function test_only_the_owner_can_open_employee_management(): void
    {
        $owner = User::create([
            'name' => 'Library Owner',
            'phone' => '0990000002',
            'email' => 'owner@example.test',
            'password' => 'password123',
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        $this->actingAs($owner)
            ->get('/admin/employees')
            ->assertOk();
    }

    public function test_disabled_employee_cannot_open_the_dashboard(): void
    {
        $employee = User::create([
            'name' => 'Disabled Employee',
            'phone' => '0990000003',
            'email' => 'disabled@example.test',
            'password' => 'password123',
            'role' => User::ROLE_EMPLOYEE,
            'is_active' => false,
        ]);

        $this->actingAs($employee)
            ->get('/admin')
            ->assertForbidden();
    }
    public function test_database_rejects_a_second_owner_account(): void
    {
        User::create([
            'name' => 'First Owner',
            'phone' => '0990000004',
            'password' => 'password123',
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        $this->expectException(QueryException::class);

        User::create([
            'name' => 'Second Owner',
            'phone' => '0990000005',
            'password' => 'password123',
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);
    }

}

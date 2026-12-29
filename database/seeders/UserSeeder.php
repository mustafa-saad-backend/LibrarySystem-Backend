<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {

        $owner = User::where('role', User::ROLE_ADMIN)->orderBy('id')->first();

        if (! $owner) {
            User::updateOrCreate(
                ['phone' => '0999999999'],
                [
                    'name' => 'Mustafa',
                    'email' => 'admin@library1',
                    'password' => 'password',
                    'role' => User::ROLE_ADMIN,
                    'locale' => 'en',
                    'is_active' => true,
                ]
            );
        } else {
            $owner->save();
        }

        $employee = User::updateOrCreate(
            ['phone' => '0997715828'],
            [
                'name' => 'Omar',
                'email' => 'employee@library.test',
                'password' => 'password2',
                'role' => User::ROLE_EMPLOYEE,
                'locale' => 'en',
                'is_active' => true,
            ]
        );
         $employee = User::updateOrCreate(
            ['phone' => '0982737801'],
            [
                'name' => 'Yaman',
                'email' => 'employee1@library.test',
                'password' => 'password1',
                'role' => User::ROLE_EMPLOYEE,
                'locale' => 'en',
                'is_active' => true,
            ]
        );

        $employee->employeePermissions()->updateOrCreate([], [
            'can_manage_books' => true,
            'can_manage_categories' => true,
            'can_manage_orders' => true,
        ]);

        User::updateOrCreate(
            ['phone' => '0988888888'],
            [
                'name' => 'Ali',
                'email' => 'customer@library.test',
                'password' => 'password',
                'role' => User::ROLE_CUSTOMER,
                'locale' => 'ar',
                'is_active' => true,
            ]
        );
    }
}

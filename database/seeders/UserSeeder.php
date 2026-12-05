<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['phone' => '0999999999'],
            [
                'name' => 'Mustafa',
                'email' => 'admin@library.test',
                'password' => 'password',
                'role' => User::ROLE_ADMIN,
                'locale' => 'en',
            ]
        );
        User::updateOrCreate(
            ['phone' => '0988888888'],
            [
                'name' => 'Ali',
                'email' => 'customer@library.test',
                'password' => 'password',
                'role' => User::ROLE_CUSTOMER,
                'locale' => 'ar',
            ]
        );
    }
}

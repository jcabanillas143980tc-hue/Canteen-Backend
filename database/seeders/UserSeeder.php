<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;


class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name'      => 'Admin User',
            'email'     => 'admin@canteen.com',
            'password'  => Hash::make('password'),
            'role'      => 'admin',
            'is_active' => true,
        ]);

        // Cashiers
        User::create([
            'name'      => 'Cashier One',
            'email'     => 'cashier@canteen.com',
            'password'  => Hash::make('password'),
            'role'      => 'cashier',
            'is_active' => true,
        ]);

        User::create([
            'name'      => 'Cashier Two',
            'email'     => 'cashier2@canteen.com',
            'password'  => Hash::make('password'),
            'role'      => 'cashier',
            'is_active' => true,
        ]);

        // Customers (students)
        for ($i = 1; $i <= 20; $i++) {
            User::create([
                'name'      => "Student {$i}",
                'email'     => "student{$i}@canteen.com",
                'password'  => Hash::make('password'),
                'role'      => 'customer',
                'is_active' => true,
            ]);
        }
    }
}
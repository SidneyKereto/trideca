<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Buyer', 'Seller', 'Verification Officer', 'Super Admin'] as $name) {
            Role::create(['name' => $name]);
        }

        $accounts = [
            ['Admin', 'admin@trideca.test', 'Super Admin'],
            ['Mary Njeri', 'officer@trideca.test', 'Verification Officer'],
            ['Peter Kamau', 'seller@trideca.test', 'Seller'],
            ['Jane Wanjiru', 'buyer@trideca.test', 'Buyer'],
        ];

        foreach ($accounts as [$name, $email, $role]) {
            User::create([
                'name' => $name,
                'email' => $email,
                'password' => Hash::make('password'),
                'role_id' => Role::where('name', $role)->value('id'),
                'phone' => '0700000000',
                'status' => 'Active',
            ]);
        }
    }
}

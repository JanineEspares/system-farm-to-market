<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminRole = Role::where('role_name', 'admin')->first();

        User::create([
            'username' => 'admin',
            'email' => 'admin@farmtomarket.com',
            'password' => Hash::make('password123'), // Change this!
            'role_id' => $adminRole->role_id,
            'is_verified' => true,
            'status' => 'active',
        ]);
    }
}

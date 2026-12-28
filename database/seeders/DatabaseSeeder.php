<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $userRole = Role::firstOrCreate(['name' => 'user']);
        $vendorRole = Role::firstOrCreate(['name' => 'vendor']);

        User::updateOrCreate(
            ['email' => 'admin@ecom.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('Admin@12345'),
                'role_id' => $adminRole->id,
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@ecom.com'],
            [
                'name' => 'Shopper',
                'password' => Hash::make('User@12345'),
                'role_id' => $userRole->id,
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'vendor@ecom.com'],
            [
                'name' => 'Vendor',
                'password' => Hash::make('Vendor@12345'),
                'role_id' => $vendorRole->id,
                'email_verified_at' => now(),
            ]
        );
    }
}

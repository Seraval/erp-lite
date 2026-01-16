<?php

namespace Database\Seeders;

use App\Enums\UserRole;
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
        // Create admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@erp-lite.test',
            'password' => Hash::make('password'),
            'role' => UserRole::ADMIN,
            'is_active' => true,
        ]);

        // Create regular user
        User::create([
            'name' => 'Regular User',
            'email' => 'user@erp-lite.test',
            'password' => Hash::make('password'),
            'role' => UserRole::USER,
            'is_active' => true,
        ]);

        $this->command->info('✓ Users created successfully');
        $this->command->info('  Admin: admin@erp-lite.test / password');
        $this->command->info('  User: user@erp-lite.test / password');
    }
}


<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        $adminUser = User::create([
            'name' => 'Admin Himpen',
            'email' => 'admin@himpen.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);

        // Create regular user
        $regularUser = User::create([
            'name' => 'User Himpen',
            'email' => 'user@himpen.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);

        // Create moderator user
        $moderatorUser = User::create([
            'name' => 'Moderator Himpen',
            'email' => 'moderator@himpen.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);

        // Create demo users using factory
        User::factory(10)->create();

        // Assign roles to specific users
        $adminUser->assignRole('admin');
        $regularUser->assignRole('user');
        $moderatorUser->assignRole('moderator');

        // Assign user role to factory created users
        $factoryUsers = User::whereNotIn('email', [
            'admin@himpen.com',
            'user@himpen.com', 
            'moderator@himpen.com'
        ])->get();

        foreach ($factoryUsers as $user) {
            $user->assignRole('user');
        }
    }
}

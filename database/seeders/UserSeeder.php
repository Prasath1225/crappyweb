<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user – A01 IDOR target (flag in secret_flag)
        $admin = User::firstOrCreate(
            ['email' => 'admin@helpdesk.local'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('Admin@HelpDesk1'),
                'bio' => 'System administrator. You should not be reading this.',
                'secret_flag' => 'CW-A01-IDOR-ADMIN-FLAG-7f3a9c',
                'is_active' => true,
            ]
        );
        $admin->assignRole('admin');

        // Regular users for the portal
        $alice = User::firstOrCreate(
            ['email' => 'alice@helpdesk.local'],
            [
                'name' => 'Alice Johnson',
                'password' => Hash::make('password123'),   // A07 – weak password
                'bio' => 'IT Support Specialist, Level 1.',
                'secret_flag' => null,
                'password_reset_token' => 'abc123',        // A07 – predictable token
                'is_active' => true,
            ]
        );
        $alice->assignRole('user');

        $bob = User::firstOrCreate(
            ['email' => 'bob@helpdesk.local'],
            [
                'name' => 'Bob Williams',
                'password' => Hash::make('qwerty'),        // A07 – extremely weak
                'bio' => 'Junior developer. Always forget my password.',
                'secret_flag' => null,
                'password_reset_token' => 'resetme',       // A07 – predictable token
                'is_active' => true,
            ]
        );
        $bob->assignRole('user');

        $charlie = User::firstOrCreate(
            ['email' => 'charlie@helpdesk.local'],
            [
                'name' => 'Charlie Brown',
                'password' => Hash::make('Charlie2024'),
                'bio' => 'Security analyst trying to learn.',
                'is_active' => true,
            ]
        );
        $charlie->assignRole('user');

        // Service/test account with additional interesting data for access control challenges
        $svc = User::firstOrCreate(
            ['email' => 'svc-monitor@helpdesk.local'],
            [
                'name' => 'Monitoring Service',
                'password' => Hash::make('monitor_pass_123'),
                'bio' => 'Internal monitoring service account. Private API key: SVC-KEY-8d4f2a1b',
                'is_active' => true,
            ]
        );
        $svc->assignRole('user');
    }
}

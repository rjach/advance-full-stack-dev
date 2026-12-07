<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Match on email only so re-seeding updates the admin instead of creating a duplicate.
        // "role" is not mass assignable, so it is set explicitly.
        $admin = User::firstOrNew(['email' => 'admin@example.com']);
        $admin->name = 'Admin';
        $admin->password = Hash::make('Admin@123');
        $admin->role = User::ROLE_ADMIN;
        $admin->save();
    }
}

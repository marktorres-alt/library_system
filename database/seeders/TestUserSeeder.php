<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class TestUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create test users for each role
        User::create([
            'name' => 'Test Librarian',
            'email' => 'librarian@test.com',
            'password' => Hash::make('password'),
            'role' => 'librarian',
            'phone' => '09123456789',
            'address' => 'Test Address',
            'membership_date' => now(),
            'membership_expiry' => now()->addYear(),
            'is_active' => true,
            'membership_id' => 'DESTINY-LIB-0001',
        ]);

        User::create([
            'name' => 'Test Assistant',
            'email' => 'assistant@test.com',
            'password' => Hash::make('password'),
            'role' => 'assistant',
            'phone' => '09123456788',
            'address' => 'Test Address',
            'membership_date' => now(),
            'membership_expiry' => now()->addYear(),
            'is_active' => true,
            'membership_id' => 'DESTINY-AST-0001',
        ]);

        User::create([
            'name' => 'Test Borrower',
            'email' => 'borrower@test.com',
            'password' => Hash::make('password'),
            'role' => 'borrower',
            'phone' => '09123456787',
            'address' => 'Test Address',
            'membership_date' => now(),
            'membership_expiry' => now()->addYear(),
            'is_active' => true,
            'membership_id' => 'DESTINY-BOR-0001',
        ]);
    }
}

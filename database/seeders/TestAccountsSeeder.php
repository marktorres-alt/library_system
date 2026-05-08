<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class TestAccountsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Assistant Librarian Accounts
        $librarians = [
            [
                'name' => 'Sarah Johnson',
                'email' => 'sarah.librarian@library.com',
                'password' => Hash::make('password123'),
                'role' => 'assistant_librarian',
                'membership_id' => 'LIB2026001',
                'phone' => '555-0101',
                'address' => '123 Library Lane, Book City, BC 12345',
                'membership_expiry' => Carbon::now()->addYears(2),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Michael Chen',
                'email' => 'michael.librarian@library.com',
                'password' => Hash::make('password123'),
                'role' => 'assistant_librarian',
                'membership_id' => 'LIB2026002',
                'phone' => '555-0102',
                'address' => '456 Catalog Avenue, Book City, BC 12345',
                'membership_expiry' => Carbon::now()->addYears(2),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Emily Rodriguez',
                'email' => 'emily.librarian@library.com',
                'password' => Hash::make('password123'),
                'role' => 'assistant_librarian',
                'membership_id' => 'LIB2026003',
                'phone' => '555-0103',
                'address' => '789 Circulation Boulevard, Book City, BC 12345',
                'membership_expiry' => Carbon::now()->addYears(2),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // Borrower/Student Accounts
        $borrowers = [
            // Active students with current borrowings
            [
                'name' => 'John Smith',
                'email' => 'john.smith@student.edu',
                'password' => Hash::make('password123'),
                'role' => 'borrower',
                'membership_id' => 'STU2026001',
                'phone' => '555-0201',
                'address' => '101 Campus Drive, Student Town, ST 11111',
                'membership_expiry' => Carbon::now()->addMonths(6),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Jane Doe',
                'email' => 'jane.doe@student.edu',
                'password' => Hash::make('password123'),
                'role' => 'borrower',
                'membership_id' => 'STU2026002',
                'phone' => '555-0202',
                'address' => '202 Dorm Road, Student Town, ST 11111',
                'membership_expiry' => Carbon::now()->addMonths(8),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Robert Johnson',
                'email' => 'robert.johnson@student.edu',
                'password' => Hash::make('password123'),
                'role' => 'borrower',
                'membership_id' => 'STU2026003',
                'phone' => '555-0203',
                'address' => '303 College Avenue, Student Town, ST 11111',
                'membership_expiry' => Carbon::now()->addMonths(4),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            
            // Students with overdue books
            [
                'name' => 'Alice Williams',
                'email' => 'alice.williams@student.edu',
                'password' => Hash::make('password123'),
                'role' => 'borrower',
                'membership_id' => 'STU2026004',
                'phone' => '555-0204',
                'address' => '404 Library Lane, Student Town, ST 11111',
                'membership_expiry' => Carbon::now()->addMonths(3),
                'created_at' => now()->subMonths(2),
                'updated_at' => now(),
            ],
            [
                'name' => 'David Brown',
                'email' => 'david.brown@student.edu',
                'password' => Hash::make('password123'),
                'role' => 'borrower',
                'membership_id' => 'STU2026005',
                'phone' => '555-0205',
                'address' => '505 Study Hall, Student Town, ST 11111',
                'membership_expiry' => Carbon::now()->addMonths(5),
                'created_at' => now()->subMonths(3),
                'updated_at' => now(),
            ],
            
            // Expired membership accounts
            [
                'name' => 'Jennifer Martinez',
                'email' => 'jennifer.martinez@student.edu',
                'password' => Hash::make('password123'),
                'role' => 'borrower',
                'membership_id' => 'STU2026006',
                'phone' => '555-0206',
                'address' => '606 Alumni Drive, Student Town, ST 11111',
                'membership_expiry' => Carbon::now()->subMonths(1),
                'created_at' => now()->subMonths(6),
                'updated_at' => now(),
            ],
            [
                'name' => 'William Davis',
                'email' => 'william.davis@student.edu',
                'password' => Hash::make('password123'),
                'role' => 'borrower',
                'membership_id' => 'STU2026007',
                'phone' => '555-0207',
                'address' => '707 Graduate Court, Student Town, ST 11111',
                'membership_expiry' => Carbon::now()->subMonths(2),
                'created_at' => now()->subMonths(8),
                'updated_at' => now(),
            ],
            
            // New students (recently registered)
            [
                'name' => 'Sophia Taylor',
                'email' => 'sophia.taylor@student.edu',
                'password' => Hash::make('password123'),
                'role' => 'borrower',
                'membership_id' => 'STU2026008',
                'phone' => '555-0208',
                'address' => '808 Freshman Hall, Student Town, ST 11111',
                'membership_expiry' => Carbon::now()->addYear(),
                'created_at' => now()->subDays(5),
                'updated_at' => now(),
            ],
            [
                'name' => 'James Anderson',
                'email' => 'james.anderson@student.edu',
                'password' => Hash::make('password123'),
                'role' => 'borrower',
                'membership_id' => 'STU2026009',
                'phone' => '555-0209',
                'address' => '909 New Student Plaza, Student Town, ST 11111',
                'membership_expiry' => Carbon::now()->addYear(),
                'created_at' => now()->subDays(2),
                'updated_at' => now(),
            ],
            
            // Faculty members (borrowers with extended privileges)
            [
                'name' => 'Dr. Patricia Wilson',
                'email' => 'patricia.wilson@faculty.edu',
                'password' => Hash::make('password123'),
                'role' => 'borrower',
                'membership_id' => 'FAC2026001',
                'phone' => '555-0301',
                'address' => '101 Faculty Building, University Campus, UC 22222',
                'membership_expiry' => Carbon::now()->addYears(3),
                'created_at' => now()->subMonths(12),
                'updated_at' => now(),
            ],
            [
                'name' => 'Prof. Thomas Moore',
                'email' => 'thomas.moore@faculty.edu',
                'password' => Hash::make('password123'),
                'role' => 'borrower',
                'membership_id' => 'FAC2026002',
                'phone' => '555-0302',
                'address' => '202 Research Hall, University Campus, UC 22222',
                'membership_expiry' => Carbon::now()->addYears(3),
                'created_at' => now()->subMonths(10),
                'updated_at' => now(),
            ],
        ];

        // Insert librarians
        foreach ($librarians as $librarian) {
            User::create($librarian);
        }

        // Insert borrowers
        foreach ($borrowers as $borrower) {
            User::create($borrower);
        }

        $this->command->info('Test accounts created successfully!');
        $this->command->info('Librarians: 3 accounts');
        $this->command->info('Borrowers: 11 accounts');
        $this->command->info('Default password for all accounts: password123');
    }
}

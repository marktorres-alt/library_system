<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Book;
use App\Models\Member;
use App\Models\Borrowing;
use App\Models\Fine;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create users
        User::firstOrCreate([
            'email' => 'admin@library.com',
        ], [
            'name' => 'System Administrator',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::firstOrCreate([
            'email' => 'librarian@destiny.library',
        ], [
            'name' => 'Head Librarian',
            'password' => Hash::make('librarian123'),
            'role' => 'librarian',
        ]);

        User::firstOrCreate([
            'email' => 'borrower@destiny.library',
        ], [
            'name' => 'Student Borrower',
            'password' => Hash::make('borrower123'),
            'role' => 'borrower',
        ]);

        // Create books
        $books = [
            [
                'title' => 'The Great Gatsby',
                'author' => 'F. Scott Fitzgerald',
                'isbn' => '978-0-7432-7356-3',
                'publisher' => 'Scribner',
                'year' => 1925,
                'genre' => 'Fiction',
                'quantity' => 5,
                'available_quantity' => 5,
                'shelf_location' => 'A1-101',
            ],
            [
                'title' => 'To Kill a Mockingbird',
                'author' => 'Harper Lee',
                'isbn' => '978-0-06-112008-4',
                'publisher' => 'J.B. Lippincott & Co.',
                'year' => 1960,
                'genre' => 'Fiction',
                'quantity' => 3,
                'available_quantity' => 3,
                'shelf_location' => 'A1-102',
            ],
            [
                'title' => '1984',
                'author' => 'George Orwell',
                'isbn' => '978-0-452-28423-4',
                'publisher' => 'Secker & Warburg',
                'year' => 1949,
                'genre' => 'Science Fiction',
                'quantity' => 4,
                'available_quantity' => 4,
                'shelf_location' => 'B2-201',
            ],
            [
                'title' => 'Pride and Prejudice',
                'author' => 'Jane Austen',
                'isbn' => '978-0-14-143951-8',
                'publisher' => 'T. Egerton',
                'year' => 2013,
                'genre' => 'Romance',
                'quantity' => 2,
                'available_quantity' => 2,
                'shelf_location' => 'A1-103',
            ],
            [
                'title' => 'The Catcher in the Rye',
                'author' => 'J.D. Salinger',
                'isbn' => '978-0-316-76948-7',
                'publisher' => 'Little, Brown and Company',
                'year' => 1951,
                'genre' => 'Fiction',
                'quantity' => 6,
                'available_quantity' => 6,
                'shelf_location' => 'B2-202',
            ],
        ];

        foreach ($books as $book) {
            Book::firstOrCreate(['isbn' => $book['isbn']], $book);
        }

        // Create members
        $members = [
            [
                'membership_id' => 'LIB20260001',
                'name' => 'John Smith',
                'email' => 'john.smith@email.com',
                'phone' => '+1234567890',
                'address' => '123 Main St, Anytown, USA',
                'membership_date' => Carbon::now()->subMonths(6),
                'expiry_date' => Carbon::now()->addMonths(6),
                'is_active' => true,
            ],
            [
                'membership_id' => 'LIB20260002',
                'name' => 'Jane Doe',
                'email' => 'jane.doe@email.com',
                'phone' => '+1234567891',
                'address' => '456 Oak Ave, Anytown, USA',
                'membership_date' => Carbon::now()->subMonths(3),
                'expiry_date' => Carbon::now()->addMonths(9),
                'is_active' => true,
            ],
            [
                'membership_id' => 'LIB20260003',
                'name' => 'Bob Johnson',
                'email' => 'bob.johnson@email.com',
                'phone' => '+1234567892',
                'address' => '789 Pine St, Anytown, USA',
                'membership_date' => Carbon::now()->subYear(),
                'expiry_date' => Carbon::now()->subMonth(),
                'is_active' => false,
            ],
        ];

        foreach ($members as $member) {
            Member::firstOrCreate(['email' => $member['email']], $member);
        }
    }
}

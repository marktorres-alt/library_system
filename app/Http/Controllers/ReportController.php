<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Member;
use App\Models\Borrowing;
use App\Models\Fine;
use Carbon\Carbon;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    /**
     * Display main reports dashboard
     */
    public function index()
    {
        $statistics = [
            'total_books' => Book::count(),
            'total_members' => Member::count(),
            'total_borrowings' => Borrowing::count(),
            'total_fines' => Fine::sum('amount'),
            'active_borrowings' => Borrowing::where('status', 'borrowed')->count(),
            'overdue_books' => Borrowing::where('status', 'borrowed')->where('due_date', '<', now())->count(),
            'unpaid_fines' => Fine::where('is_paid', false)->sum('amount'),
            'paid_fines' => Fine::where('is_paid', true)->sum('amount'),
        ];

        return view('reports.index', array_merge($statistics, [
            'totalBooks' => $statistics['total_books'],
            'totalMembers' => $statistics['total_members'],
            'totalBorrowings' => $statistics['total_borrowings'],
            'totalFines' => $statistics['total_fines'],
            'activeBorrowings' => $statistics['active_borrowings'],
            'overdueBooks' => $statistics['overdue_books'],
            'unpaidFines' => $statistics['unpaid_fines'],
            'paidFines' => $statistics['paid_fines'],
        ]));
    }

    /**
     * Generate books report with CSV export
     */
    public function books(Request $request)
    {
        $query = Book::query();

        // Filters
        if ($request->filled('genre')) {
            $query->where('genre', $request->genre);
        }
        if ($request->filled('availability')) {
            if ($request->availability === 'available') {
                $query->where('available_quantity', '>', 0);
            } elseif ($request->availability === 'unavailable') {
                $query->where('available_quantity', '=', 0);
            }
        }

        $books = $query->get();
        $genres = Book::distinct()->pluck('genre');

        // CSV Export
        if ($request->has('export')) {
            return $this->exportBooksCSV($books);
        }

        return view('reports.books', compact('books', 'genres'));
    }

    /**
     * Generate members report with CSV export
     */
    public function members(Request $request)
    {
        $query = Member::with(['borrowings', 'fines']);

        // Filters
        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true)->where('expiry_date', '>', now());
            } elseif ($request->status === 'inactive') {
                $query->where(function($q) {
                    $q->where('is_active', false)->orWhere('expiry_date', '<=', now());
                });
            }
        }

        $members = $query->get();

        // CSV Export
        if ($request->has('export')) {
            return $this->exportMembersCSV($members);
        }

        return view('reports.members', compact('members'));
    }

    /**
     * Generate borrowings report with CSV export
     */
    public function borrowings(Request $request)
    {
        $query = Borrowing::with(['member', 'book']);

        // Filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('start_date')) {
            $query->whereDate('borrow_date', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('borrow_date', '<=', $request->end_date);
        }

        $borrowings = $query->get();

        // CSV Export
        if ($request->has('export')) {
            return $this->exportBorrowingsCSV($borrowings);
        }

        return view('reports.borrowings', compact('borrowings'));
    }

    /**
     * Generate fines report with CSV export
     */
    public function fines(Request $request)
    {
        $query = Fine::with(['member', 'borrowing.book']);

        // Filters
        if ($request->filled('status')) {
            if ($request->status === 'paid') {
                $query->where('is_paid', true);
            } elseif ($request->status === 'unpaid') {
                $query->where('is_paid', false);
            }
        }
        if ($request->filled('start_date')) {
            $query->whereDate('fine_date', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('fine_date', '<=', $request->end_date);
        }

        $fines = $query->get();

        // CSV Export
        if ($request->has('export')) {
            return $this->exportFinesCSV($fines);
        }

        $totalFines = $fines->sum('amount');
        $paidFines = $fines->where('is_paid', true)->sum('amount');
        $unpaidFines = $fines->where('is_paid', false)->sum('amount');

        return view('reports.fines', compact('fines', 'totalFines', 'paidFines', 'unpaidFines'));
    }

    /**
     * Export books to CSV
     */
    private function exportBooksCSV($books)
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="books_report_' . date('Y-m-d') . '.csv"',
        ];

        $callback = function() use ($books) {
            $file = fopen('php://output', 'w');
            
            // CSV Header
            fputcsv($file, [
                'Title', 'Author', 'ISBN', 'Publisher', 'Year', 
                'Genre', 'Total Quantity', 'Available Quantity', 
                'Borrowed Count', 'Shelf Location'
            ]);

            // CSV Data
            foreach ($books as $book) {
                fputcsv($file, [
                    $book->title,
                    $book->author,
                    $book->isbn,
                    $book->publisher,
                    $book->year,
                    $book->genre,
                    $book->quantity,
                    $book->available_quantity,
                    $book->borrowed_count,
                    $book->shelf_location
                ]);
            }

            fclose($file);
        };

        return new StreamedResponse($callback, 200, $headers);
    }

    /**
     * Export members to CSV
     */
    private function exportMembersCSV($members)
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="members_report_' . date('Y-m-d') . '.csv"',
        ];

        $callback = function() use ($members) {
            $file = fopen('php://output', 'w');
            
            // CSV Header
            fputcsv($file, [
                'Membership ID', 'Name', 'Email', 'Phone', 'Address',
                'Membership Date', 'Expiry Date', 'Status', 
                'Total Borrowings', 'Unpaid Fines'
            ]);

            // CSV Data
            foreach ($members as $member) {
                fputcsv($file, [
                    $member->membership_id,
                    $member->name,
                    $member->email,
                    $member->phone,
                    $member->address,
                    $member->membership_date->format('Y-m-d'),
                    $member->expiry_date->format('Y-m-d'),
                    $member->isActive() ? 'Active' : 'Inactive',
                    $member->borrowings->count(),
                    '₱' . number_format($member->total_unpaid_fines, 2)
                ]);
            }

            fclose($file);
        };

        return new StreamedResponse($callback, 200, $headers);
    }

    /**
     * Export borrowings to CSV
     */
    private function exportBorrowingsCSV($borrowings)
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="borrowings_report_' . date('Y-m-d') . '.csv"',
        ];

        $callback = function() use ($borrowings) {
            $file = fopen('php://output', 'w');
            
            // CSV Header
            fputcsv($file, [
                'Member Name', 'Book Title', 'Author', 'Borrow Date',
                'Due Date', 'Return Date', 'Status', 'Overdue Days'
            ]);

            // CSV Data
            foreach ($borrowings as $borrowing) {
                fputcsv($file, [
                    $borrowing->member->name,
                    $borrowing->book->title,
                    $borrowing->book->author,
                    $borrowing->borrow_date->format('Y-m-d'),
                    $borrowing->due_date->format('Y-m-d'),
                    $borrowing->return_date ? $borrowing->return_date->format('Y-m-d') : 'Not returned',
                    ucfirst($borrowing->status),
                    $borrowing->overdue_days
                ]);
            }

            fclose($file);
        };

        return new StreamedResponse($callback, 200, $headers);
    }

    /**
     * Export fines to CSV
     */
    private function exportFinesCSV($fines)
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="fines_report_' . date('Y-m-d') . '.csv"',
        ];

        $callback = function() use ($fines) {
            $file = fopen('php://output', 'w');
            
            // CSV Header
            fputcsv($file, [
                'Member Name', 'Book Title', 'Fine Amount', 'Overdue Days',
                'Daily Rate', 'Fine Date', 'Status', 'Paid Date'
            ]);

            // CSV Data
            foreach ($fines as $fine) {
                fputcsv($file, [
                    $fine->member->name,
                    $fine->borrowing->book->title,
                    '₱' . number_format($fine->amount, 2),
                    $fine->overdue_days,
                    '₱' . number_format($fine->daily_rate, 2),
                    $fine->fine_date->format('Y-m-d'),
                    $fine->is_paid ? 'Paid' : 'Unpaid',
                    $fine->paid_date ? $fine->paid_date->format('Y-m-d') : 'Not paid'
                ]);
            }

            fclose($file);
        };

        return new StreamedResponse($callback, 200, $headers);
    }
}

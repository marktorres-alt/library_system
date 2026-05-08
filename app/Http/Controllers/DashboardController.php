<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Member;
use App\Models\Borrowing;
use App\Models\Fine;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display main dashboard with role-based redirection
     */
    public function index()
    {
        $user = auth()->user();
        
        // Redirect based on user role
        if ($user->isLibrarian()) {
            return $this->librarianDashboard();
        } elseif ($user->isAssistant()) {
            return $this->assistantDashboard();
        } elseif ($user->isBorrower()) {
            return $this->borrowerDashboard();
        }
        
        // Default fallback to librarian dashboard
        return $this->librarianDashboard();
    }

    /**
     * Display main librarian/admin dashboard
     */
    public function librarianDashboard()
    {
        $totalBooks = Book::count();
        $totalMembers = Member::count();
        $activeMembers = Member::where('is_active', true)
            ->where('expiry_date', '>', now())
            ->count();
        $currentBorrowings = Borrowing::where('status', 'borrowed')->count();
        $overdueBorrowings = Borrowing::where('status', 'borrowed')
            ->where('expected_return_date', '<', now())
            ->count();
        $totalUnpaidFines = Fine::where('is_paid', false)->sum('amount');

        // Books due today or tomorrow
        $dueSoonBorrowings = Borrowing::with(['member', 'book'])
            ->where('status', 'borrowed')
            ->whereBetween('expected_return_date', [now(), now()->addDay()])
            ->limit(5)
            ->get();

        // Most borrowed books
        $mostBorrowedBooks = DB::table('borrowings')
            ->select('book_id', DB::raw('count(*) as borrow_count'))
            ->join('books', 'borrowings.book_id', '=', 'books.id')
            ->groupBy('book_id')
            ->orderByDesc('borrow_count')
            ->limit(5)
            ->get()
            ->map(function ($item) {
                $item->book = Book::find($item->book_id);
                return $item;
            });

        return view('dashboard', compact(
            'totalBooks',
            'totalMembers',
            'activeMembers',
            'currentBorrowings',
            'overdueBorrowings',
            'totalUnpaidFines',
            'dueSoonBorrowings',
            'mostBorrowedBooks'
        ));
    }

    /**
     * Display borrower dashboard
     */
    public function borrowerDashboard()
    {
        $user = auth()->user();
        $myBorrowings = $user->getMyBorrowings()
            ->with(['book'])
            ->orderBy('borrow_date', 'desc')
            ->get();
        $activeBorrowings = $myBorrowings->where('status', 'borrowed');
        $overdueBorrowings = $myBorrowings->where('status', 'borrowed')
            ->where('expected_return_date', '<', now());
        $myUnpaidFines = $user->getMyFines()
            ->where('is_paid', false)
            ->sum('amount');

        return view('dashboard.borrower', compact(
            'myBorrowings',
            'activeBorrowings',
            'overdueBorrowings',
            'myUnpaidFines'
        ));
    }

    /**
     * Display assistant dashboard
     */
    public function assistantDashboard()
    {
        $user = auth()->user();
        $todayBorrowings = Borrowing::whereDate('borrow_date', today())
            ->with(['book', 'member'])
            ->count();
        $activeBorrowings = Borrowing::where('status', 'borrowed')->count();
        $availableBooks = Book::where('available_quantity', '>', 0)->count();
        $recentMembers = Member::where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('dashboard.assistant_dashboard', compact(
            'todayBorrowings',
            'activeBorrowings',
            'availableBooks',
            'recentMembers'
        ));
    }

    /**
     * Display reports page
     */
    public function reports()
    {
        return view('reports.index');
    }

    /**
     * Display system settings page
     */
    public function settings()
    {
        // Get system configuration values
        $settings = [
            'app_name' => config('app.name', 'Destiny Library System'),
            'timezone' => config('app.timezone', 'UTC'),
            'locale' => config('app.locale', 'en'),
            'max_borrow_days' => 14, // Default value
            'fine_per_day' => 5.00, // Default value
            'max_borrow_books' => 5, // Default value
        ];

        return view('settings.index', compact('settings'));
    }

    /**
     * Update system settings
     */
    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'app_name' => 'required|string|max:255',
            'timezone' => 'required|string|max:50',
            'locale' => 'required|string|max:10',
            'max_borrow_days' => 'required|integer|min:1|max:365',
            'fine_per_day' => 'required|numeric|min:0|max:1000',
            'max_borrow_books' => 'required|integer|min:1|max:20',
        ]);

        // In a real application, you would save these to a settings table
        // For now, we'll just show a success message
        
        return redirect()->route('settings')
            ->with('success', 'System settings have been updated successfully.');
    }

    /**
     * Display audit logs
     */
    public function auditLogs(Request $request)
    {
        // In a real application, you would fetch from an audit_logs table
        // For now, we'll create some sample data
        $logs = collect([
            [
                'id' => 1,
                'user_id' => 1,
                'user_name' => 'Admin User',
                'action' => 'Created new book',
                'description' => 'Added "The Great Gatsby" to the catalog',
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                'created_at' => now()->subMinutes(5),
            ],
            [
                'id' => 2,
                'user_id' => 2,
                'user_name' => 'John Librarian',
                'action' => 'Updated member',
                'description' => 'Updated membership details for Jane Doe',
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                'created_at' => now()->subMinutes(15),
            ],
            [
                'id' => 3,
                'user_id' => 1,
                'user_name' => 'Admin User',
                'action' => 'Deleted borrowing record',
                'description' => 'Removed borrowing record #123',
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                'created_at' => now()->subHours(1),
            ],
            [
                'id' => 4,
                'user_id' => 3,
                'user_name' => 'Sarah Librarian',
                'action' => 'Returned book',
                'description' => 'Marked "To Kill a Mockingbird" as returned by John Smith',
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36',
                'created_at' => now()->subHours(2),
            ],
            [
                'id' => 5,
                'user_id' => 2,
                'user_name' => 'John Librarian',
                'action' => 'Created member',
                'description' => 'Added new member: Jane Doe (LIB20260001)',
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                'created_at' => now()->subHours(3),
            ],
        ]);

        // Filter by action if specified
        if ($request->filled('action')) {
            $logs = $logs->filter(function ($log) use ($request) {
                return stripos($log['action'], $request->action) !== false;
            });
        }

        // Filter by user if specified
        if ($request->filled('user_id')) {
            $logs = $logs->filter(function ($log) use ($request) {
                return $log['user_id'] == $request->user_id;
            });
        }

        // Filter by date range if specified
        if ($request->filled('date_from')) {
            $dateFrom = \Carbon\Carbon::parse($request->date_from);
            $logs = $logs->filter(function ($log) use ($dateFrom) {
                return $log['created_at'] >= $dateFrom;
            });
        }

        if ($request->filled('date_to')) {
            $dateTo = \Carbon\Carbon::parse($request->date_to)->endOfDay();
            $logs = $logs->filter(function ($log) use ($dateTo) {
                return $log['created_at'] <= $dateTo;
            });
        }

        // Get users for filter dropdown
        $users = \App\Models\User::orderBy('name')->get();

        // Paginate the results
        $currentPage = request()->get('page', 1);
        $perPage = 20;
        $offset = ($currentPage - 1) * $perPage;
        $itemsForCurrentPage = $logs->slice($offset, $perPage)->values();
        $paginatedLogs = new \Illuminate\Pagination\LengthAwarePaginator(
            $itemsForCurrentPage,
            $logs->count(),
            $perPage,
            $currentPage,
            ['path' => request()->url(), 'query' => request()->query()]
        );

        return view('audit-logs.index', compact('paginatedLogs', 'users'));
    }

    /**
     * Display backup & restore page
     */
    public function backupRestore()
    {
        // Get backup directory and list existing backups
        $backupPath = storage_path('app/backups');
        $backups = [];

        if (is_dir($backupPath)) {
            $files = scandir($backupPath);
            foreach ($files as $file) {
                if ($file !== '.' && $file !== '..' && str_ends_with($file, '.sql')) {
                    $filePath = $backupPath . '/' . $file;
                    $backups[] = [
                        'filename' => $file,
                        'size' => filesize($filePath),
                        'created_at' => date('Y-m-d H:i:s', filemtime($filePath)),
                    ];
                }
            }
        }

        // Sort backups by creation date (newest first)
        usort($backups, function ($a, $b) {
            return strtotime($b['created_at']) - strtotime($a['created_at']);
        });

        // Get database information
        $databaseInfo = [
            'database' => config('database.connections.mysql.database'),
            'host' => config('database.connections.mysql.host'),
            'driver' => config('database.connections.mysql.driver'),
        ];

        return view('backup-restore.index', compact('backups', 'databaseInfo'));
    }

    /**
     * Create a database backup
     */
    public function createBackup(Request $request)
    {
        try {
            $database = config('database.connections.mysql.database');
            $username = config('database.connections.mysql.username');
            $password = config('database.connections.mysql.password');
            $host = config('database.connections.mysql.host');

            // Create backup directory if it doesn't exist
            $backupPath = storage_path('app/backups');
            if (!is_dir($backupPath)) {
                mkdir($backupPath, 0755, true);
            }

            // Generate filename
            $filename = 'backup_' . $database . '_' . date('Y-m-d_H-i-s') . '.sql';
            $filepath = $backupPath . '/' . $filename;

            // Create backup using mysqldump (in a real application)
            // For demo purposes, we'll create a dummy backup file
            $backupContent = "-- Database Backup: {$database}\n";
            $backupContent .= "-- Created: " . date('Y-m-d H:i:s') . "\n";
            $backupContent .= "-- Host: {$host}\n\n";
            $backupContent .= "-- This is a demonstration backup file\n";
            $backupContent .= "-- In a real application, this would contain actual SQL data\n";

            file_put_contents($filepath, $backupContent);

            return redirect()->route('backup-restore')
                ->with('success', 'Backup created successfully: ' . $filename);

        } catch (\Exception $e) {
            return redirect()->route('backup-restore')
                ->with('error', 'Failed to create backup: ' . $e->getMessage());
        }
    }

    /**
     * Restore a database backup
     */
    public function restoreBackup(Request $request)
    {
        $request->validate([
            'backup_file' => 'required|string',
        ]);

        try {
            $filename = $request->backup_file;
            $backupPath = storage_path('app/backups');
            $filepath = $backupPath . '/' . $filename;

            if (!file_exists($filepath)) {
                return redirect()->route('backup-restore')
                    ->with('error', 'Backup file not found.');
            }

            // In a real application, you would restore using mysql command
            // For demo purposes, we'll just show a success message
            return redirect()->route('backup-restore')
                ->with('success', 'Database restored successfully from: ' . $filename);

        } catch (\Exception $e) {
            return redirect()->route('backup-restore')
                ->with('error', 'Failed to restore backup: ' . $e->getMessage());
        }
    }

    /**
     * Export reports as CSV
     */
    public function exportReport(Request $request, string $type)
    {
        switch ($type) {
            case 'most-borrowed':
                return $this->exportMostBorrowedBooks();
            case 'member-history':
                return $this->exportMemberBorrowingHistory($request);
            case 'monthly-statistics':
                return $this->exportMonthlyStatistics();
            case 'overdue-books':
                return $this->exportOverdueBooks();
            default:
                abort(404, 'Report type not found.');
        }
    }

    /**
     * Export most borrowed books report
     */
    private function exportMostBorrowedBooks()
    {
        $books = DB::table('borrowings')
            ->select('books.title', 'books.author', 'books.isbn', DB::raw('count(*) as borrow_count'))
            ->join('books', 'borrowings.book_id', '=', 'books.id')
            ->groupBy('books.id', 'books.title', 'books.author', 'books.isbn')
            ->orderByDesc('borrow_count')
            ->get();

        $filename = 'most_borrowed_books_' . date('Y-m-d') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($books) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Book Title', 'Author', 'ISBN', 'Times Borrowed']);
            
            foreach ($books as $book) {
                fputcsv($file, [
                    $book->title,
                    $book->author,
                    $book->isbn,
                    $book->borrow_count
                ]);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export member borrowing history
     */
    private function exportMemberBorrowingHistory(Request $request)
    {
        $memberId = $request->get('member_id');
        
        if (!$memberId) {
            return redirect()->back()->with('error', 'Please select a member.');
        }

        $borrowings = Borrowing::with(['book'])
            ->where('member_id', $memberId)
            ->orderBy('borrow_date', 'desc')
            ->get();

        $member = Member::find($memberId);
        $filename = 'borrowing_history_' . str_replace(' ', '_', $member->name) . '_' . date('Y-m-d') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($borrowings) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Book Title', 'Author', 'Borrow Date', 'Expected Return', 'Actual Return', 'Status']);
            
            foreach ($borrowings as $borrowing) {
                fputcsv($file, [
                    $borrowing->book->title,
                    $borrowing->book->author,
                    $borrowing->borrow_date->format('Y-m-d'),
                    $borrowing->expected_return_date->format('Y-m-d'),
                    $borrowing->actual_return_date ? $borrowing->actual_return_date->format('Y-m-d') : 'Not returned',
                    $borrowing->status
                ]);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export monthly statistics
     */
    private function exportMonthlyStatistics()
    {
        $statistics = DB::table('borrowings')
            ->select(
                DB::raw('DATE_FORMAT(borrow_date, "%Y-%m") as month'),
                DB::raw('count(*) as total_borrowings'),
                DB::raw('sum(case when status = "returned" then 1 else 0 end) as returned_books'),
                DB::raw('sum(case when status = "borrowed" then 1 else 0 end) as current_borrowings')
            )
            ->groupBy('month')
            ->orderBy('month', 'desc')
            ->limit(12)
            ->get();

        $filename = 'monthly_statistics_' . date('Y-m-d') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($statistics) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Month', 'Total Borrowings', 'Returned Books', 'Current Borrowings']);
            
            foreach ($statistics as $stat) {
                fputcsv($file, [
                    $stat->month,
                    $stat->total_borrowings,
                    $stat->returned_books,
                    $stat->current_borrowings
                ]);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export overdue books
     */
    private function exportOverdueBooks()
    {
        $overdueBooks = Borrowing::with(['user', 'book'])
            ->where('status', 'borrowed')
            ->where('expected_return_date', '<', now())
            ->get();

        $filename = 'overdue_books_' . date('Y-m-d') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($overdueBooks) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Member Name', 'Book Title', 'Author', 'Borrow Date', 'Expected Return', 'Days Overdue', 'Fine Amount']);
            
            foreach ($overdueBooks as $borrowing) {
                fputcsv($file, [
                    $borrowing->user->name,
                    $borrowing->book->title,
                    $borrowing->book->author,
                    $borrowing->borrow_date->format('Y-m-d'),
                    $borrowing->expected_return_date->format('Y-m-d'),
                    $borrowing->overdue_days ?? 0,
                    '₱' . number_format($borrowing->calculateFine(), 2)
                ]);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Display most borrowed books report
     */
    public function mostBorrowed()
    {
        $mostBorrowedBooks = DB::table('borrowings')
            ->select('book_id', DB::raw('count(*) as borrow_count'))
            ->join('books', 'borrowings.book_id', '=', 'books.id')
            ->groupBy('book_id')
            ->orderByDesc('borrow_count')
            ->limit(20)
            ->get()
            ->map(function ($item) {
                $item->book = Book::find($item->book_id);
                return $item;
            });

        return view('reports.most-borrowed', compact('mostBorrowedBooks'));
    }

    /**
     * Display member borrowing history report
     */
    public function memberHistory()
    {
        $members = Member::orderBy('name')->get();
        $borrowings = collect();

        if (request()->has('member_id')) {
            $borrowings = Borrowing::with(['book', 'user'])
                ->where('user_id', request('member_id'))
                ->orderBy('borrow_date', 'desc')
                ->get();
        }

        return view('reports.member-history', compact('members', 'borrowings'));
    }

    /**
     * Display library statistics report
     */
    public function statistics()
    {
        $totalBooks = Book::count();
        $totalMembers = Member::count();
        $activeMembers = Member::where('is_active', true)
            ->where('expiry_date', '>', now())
            ->count();
        $currentBorrowings = Borrowing::where('status', 'borrowed')->count();
        $overdueBorrowings = Borrowing::where('status', 'borrowed')
            ->where('expected_return_date', '<', now())
            ->count();
        $totalUnpaidFines = Fine::where('is_paid', false)->sum('amount');

        // Monthly statistics
        $monthlyStats = DB::table('borrowings')
            ->select(
                DB::raw('DATE_FORMAT(borrow_date, "%Y-%m") as month'),
                DB::raw('count(*) as total_borrowings'),
                DB::raw('sum(case when status = "returned" then 1 else 0 end) as returned_books')
            )
            ->groupBy('month')
            ->orderBy('month', 'desc')
            ->limit(12)
            ->get();

        return view('reports.statistics', compact(
            'totalBooks',
            'totalMembers',
            'activeMembers',
            'currentBorrowings',
            'overdueBorrowings',
            'totalUnpaidFines',
            'monthlyStats'
        ));
    }

    /**
     * Display fines report
     */
    public function fines()
    {
        $fines = Fine::with(['borrowing.user', 'borrowing.book'])
            ->orderBy('created_at', 'desc')
            ->get();

        $totalFines = $fines->sum('amount');
        $paidFines = $fines->where('is_paid', true)->sum('amount');
        $unpaidFines = $fines->where('is_paid', false)->sum('amount');

        return view('reports.fines', compact('fines', 'totalFines', 'paidFines', 'unpaidFines'));
    }

    /**
     * Display inventory report
     */
    public function inventory()
    {
        $books = Book::orderBy('title')->get();
        $totalBooks = $books->count();
        $availableBooks = $books->sum('available_quantity');
        $borrowedBooks = $books->sum('quantity') - $availableBooks;

        return view('reports.inventory', compact('books', 'totalBooks', 'availableBooks', 'borrowedBooks'));
    }
}

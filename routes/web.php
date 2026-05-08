<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\BorrowerController;

// Landing page
Route::get('/', function () {
    return view('welcome');
});

// Public Catalog Routes
Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog');
Route::get('/catalog/search', [CatalogController::class, 'search'])->name('catalog.search');
Route::get('/catalog/{book}', [CatalogController::class, 'show'])->name('catalog.show');

// Test authentication route
Route::get('/test-auth', function () {
    return view('test_auth');
});

// Authentication routes (handled by Fortify)
require __DIR__.'/auth.php';

// Protected routes
Route::middleware(['auth'])->group(function () {
    // Main Dashboard Route - handles role-based redirection
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Librarian/Admin Routes - Full Access
    Route::middleware(['auth', 'role:librarian'])->group(function () {
        // User Management - Librarian only
        Route::resource('users', UserController::class);

        // Additional user management routes
        Route::patch('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])
            ->name('users.toggle-status');

        Route::post('/users/{user}/reset-password', [UserController::class, 'resetPassword'])
            ->name('users.reset-password');

        // Books Management - Librarian and Admin
        Route::resource('books', BookController::class);

        // Members Management - Librarian and Admin
        Route::resource('members', MemberController::class);

        // Borrowing & Returning - Librarian and Admin
        Route::resource('borrowings', BorrowingController::class);

        // Additional borrowing routes
        Route::post('/borrowings/{borrowing}/return', [BorrowingController::class, 'returnBook'])
            ->name('borrowings.return');

        Route::get('/borrowings/overdue', [BorrowingController::class, 'overdue'])
            ->name('borrowings.overdue');

        // Reports - Librarian and Admin
        Route::get('/reports', [DashboardController::class, 'reports'])->name('reports');

        // System Settings - Librarian only
        Route::get('/settings', [DashboardController::class, 'settings'])->name('settings');

        Route::put('/settings', [DashboardController::class, 'updateSettings'])->name('settings.update');
    });

    // Assistant Routes - Limited Access
    Route::middleware(['auth', 'role:assistant'])->group(function () {
        // Borrowing & Returning - Assistant can borrow/return
        Route::resource('borrowings', BorrowingController::class)->only(['index', 'create', 'store']);

        // View books and members (read-only)
        Route::get('/books', [BookController::class, 'index'])->name('assistant.books.index');
        Route::get('/books/{book}', [BookController::class, 'show'])->name('assistant.books.show');
        Route::get('/members', [MemberController::class, 'index'])->name('assistant.members.index');
        Route::get('/members/{member}', [MemberController::class, 'show'])->name('assistant.members.show');
    });

    // Borrower Routes - Limited Access
    Route::middleware(['auth', 'role:borrower'])->group(function () {
        // View catalog and own borrowings
        Route::get('/borrowings/my', [BorrowingController::class, 'myBorrowings'])->name('borrower.borrowings');
        Route::get('/catalog', [CatalogController::class, 'index'])->name('borrower.catalog');
        Route::get('/catalog/{book}', [CatalogController::class, 'show'])->name('borrower.catalog.show');
    });

    // Audit Logs - Librarian only
    Route::get('/audit-logs', [DashboardController::class, 'auditLogs'])->name('audit-logs')
        ->middleware('role:librarian');

    // Backup & Restore - Librarian only
    Route::get('/backup-restore', [DashboardController::class, 'backupRestore'])->name('backup-restore')
        ->middleware('role:librarian');

    Route::post('/backup', [DashboardController::class, 'createBackup'])->name('backup.create')
        ->middleware('role:librarian');

    Route::post('/restore', [DashboardController::class, 'restoreBackup'])->name('backup.restore')
        ->middleware('role:librarian');

    Route::get('/reports/export/{type}', [DashboardController::class, 'exportReport'])
        ->name('reports.export')
        ->middleware('role:librarian');

    // Individual report routes
    Route::get('/reports/most-borrowed', [DashboardController::class, 'mostBorrowed'])->name('reports.most-borrowed')
        ->middleware('role:librarian');

    Route::get('/reports/member-history', [DashboardController::class, 'memberHistory'])->name('reports.member-history')
        ->middleware('role:librarian');

    Route::get('/reports/statistics', [DashboardController::class, 'statistics'])->name('reports.statistics')
        ->middleware('role:librarian');

    Route::get('/reports/fines', [DashboardController::class, 'fines'])->name('reports.fines')
        ->middleware('role:librarian');

    Route::get('/reports/inventory', [DashboardController::class, 'inventory'])->name('reports.inventory')
        ->middleware('role:librarian');

    
    // Assistant Routes - Limited access
    Route::middleware(['auth', 'role:assistant'])->group(function () {
        Route::get('/assistant/dashboard', function () {
            return view('dashboard.assistant');
        })->name('assistant.dashboard');
        
        // Assistant can view books catalog
        Route::get('/assistant/catalog', [CatalogController::class, 'index'])->name('assistant.catalog');
        Route::get('/assistant/catalog/search', [CatalogController::class, 'search'])->name('assistant.catalog.search');
        
        // Assistant can borrow books
        Route::get('/assistant/borrow', [BorrowingController::class, 'create'])->name('assistant.borrow.create');
        Route::post('/assistant/borrow', [BorrowingController::class, 'store'])->name('assistant.borrow.store');
        
        // Assistant can return books
        Route::post('/assistant/return/{borrowing}', [BorrowingController::class, 'returnBook'])->name('assistant.return');
        Route::get('/assistant/returns', [BorrowingController::class, 'index'])->name('assistant.returns');
    });

    // Librarian Routes - Full access
    Route::middleware(['auth', 'role:librarian'])->group(function () {
        Route::get('/dashboard', function () {
            return view('dashboard.librarian');
        })->name('dashboard');

        // Book Catalog Routes
        Route::resource('books', BookController::class);
        
        // Members CRUD Routes
        Route::resource('members', MemberController::class);
        
        // Borrowing Routes
        Route::resource('borrowings', BorrowingController::class);
        Route::post('/borrowings/{borrowing}/return', [BorrowingController::class, 'returnBook'])->name('borrowings.return');
        Route::get('/borrowings/overdue', [BorrowingController::class, 'overdue'])->name('borrowings.overdue');

        // Fine Management Routes
        Route::resource('fines', FineController::class);
        Route::get('/fines/overdue', [FineController::class, 'overdue'])->name('fines.overdue');
        Route::post('/fines/{fine}/mark-paid', [FineController::class, 'markAsPaid'])->name('fines.mark-paid');
        Route::get('/fines/report', [FineController::class, 'report'])->name('fines.report');

        // Reports Routes with CSV Export
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/books', [ReportController::class, 'books'])->name('reports.books');
        Route::get('/reports/members', [ReportController::class, 'members'])->name('reports.members');
        Route::get('/reports/borrowings', [ReportController::class, 'borrowings'])->name('reports.borrowings');
        Route::get('/reports/fines', [ReportController::class, 'fines'])->name('reports.fines');
    });
});

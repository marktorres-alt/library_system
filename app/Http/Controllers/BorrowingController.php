<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Borrowing;
use App\Models\Book;
use App\Models\Member;
use App\Models\Fine;
use Carbon\Carbon;

class BorrowingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Borrowing::with(['member', 'book']);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search by member name or book title
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('member', function ($memberQuery) use ($search) {
                    $memberQuery->where('name', 'like', "%{$search}%");
                })
                ->orWhereHas('book', function ($bookQuery) use ($search) {
                    $bookQuery->where('title', 'like', "%{$search}%");
                });
            });
        }

        $borrowings = $query->paginate(10);

        return view('borrowings.index', compact('borrowings'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $members = Member::where('is_active', true)
            ->where('expiry_date', '>', now())
            ->get();
        $books = Book::where('available_quantity', '>', 0)->get();

        return view('borrowings.create', compact('members', 'books'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'book_id' => 'required|exists:books,id',
        ]);

        $book = Book::findOrFail($validated['book_id']);
        $member = Member::findOrFail($validated['member_id']);

        // Check if book is available
        if ($book->available_quantity <= 0) {
            return redirect()->back()
                ->with('error', 'Book is not available for borrowing.');
        }

        // Check if member is active
        if (!$member->isActive()) {
            return redirect()->back()
                ->with('error', 'Member is not active or membership has expired.');
        }

        // Create borrowing record
        $borrowing = Borrowing::create([
            'member_id' => $validated['member_id'],
            'book_id' => $validated['book_id'],
            'borrow_date' => now(),
            'due_date' => now()->addDays(7),
            'status' => 'borrowed',
        ]);

        // Update book available quantity
        $book->decrement('available_quantity');

        return redirect()->route('borrowings.index')
            ->with('success', 'Book borrowed successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Borrowing $borrowing)
    {
        $borrowing->load(['member', 'book', 'fines']);
        return view('borrowings.show', compact('borrowing'));
    }

    /**
     * Return a borrowed book
     */
    public function returnBook(Borrowing $borrowing)
    {
        if ($borrowing->status !== 'borrowed') {
            return redirect()->back()
                ->with('error', 'This book has already been returned.');
        }

        // Calculate overdue days and fine
        $daysOverdue = Carbon::parse($borrowing->due_date)->diffInDays(now());
        $fine = $daysOverdue * 10;
        
        // Only apply fine if overdue
        $fineAmount = $daysOverdue > 0 ? $fine : 0;

        // Update borrowing record
        $borrowing->update([
            'return_date' => now(),
            'fine_amount' => $fineAmount,
            'status' => $daysOverdue > 0 ? 'overdue' : 'returned',
        ]);

        // Update book available quantity
        $borrowing->book->increment('available_quantity');

        // Create fine record if overdue
        if ($fineAmount > 0) {
            Fine::create([
                'borrowing_id' => $borrowing->id,
                'member_id' => $borrowing->member_id,
                'amount' => $fineAmount,
                'overdue_days' => abs($daysOverdue),
                'daily_rate' => 10.00,
                'fine_date' => now(),
                'is_paid' => false,
            ]);

            return redirect()->route('borrowings.index')
                ->with('success', 'Book returned successfully. Fine of ₱' . number_format($fineAmount, 2) . ' has been applied for ' . abs($daysOverdue) . ' overdue days.');
        }

        return redirect()->route('borrowings.index')
            ->with('success', 'Book returned successfully.');
    }

    /**
     * Show overdue borrowings
     */
    public function overdue()
    {
        $overdueBorrowings = Borrowing::with(['member', 'book'])
            ->where('status', 'borrowed')
            ->where('due_date', '<', now())
            ->paginate(10);

        return view('borrowings.overdue', compact('overdueBorrowings'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // Borrowings should not be editable once created
        abort(403, 'Borrowing records cannot be edited.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Borrowings should not be editable once created
        abort(403, 'Borrowing records cannot be edited.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Borrowings should not be deleted once created
        abort(403, 'Borrowing records cannot be deleted.');
    }
}

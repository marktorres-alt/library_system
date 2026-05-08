<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Fine;
use App\Models\Borrowing;
use App\Models\Member;
use Carbon\Carbon;

class FineController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Fine::with(['member', 'borrowing.book']);

        // Filter by payment status
        if ($request->filled('status')) {
            if ($request->status === 'paid') {
                $query->where('is_paid', true);
            } elseif ($request->status === 'unpaid') {
                $query->where('is_paid', false);
            }
        }

        // Search by member name or book title
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('member', function ($memberQuery) use ($search) {
                    $memberQuery->where('name', 'like', "%{$search}%");
                })
                ->orWhereHas('borrowing.book', function ($bookQuery) use ($search) {
                    $bookQuery->where('title', 'like', "%{$search}%");
                });
            });
        }

        $fines = $query->paginate(10);
        $totalUnpaid = Fine::where('is_paid', false)->sum('amount');
        $totalPaid = Fine::where('is_paid', true)->sum('amount');

        return view('fines.index', compact('fines', 'totalUnpaid', 'totalPaid'));
    }

    /**
     * Display overdue books
     */
    public function overdue()
    {
        $overdueBorrowings = Borrowing::with(['member', 'book'])
            ->where('status', 'borrowed')
            ->where('due_date', '<', now())
            ->paginate(10);

        return view('fines.overdue', compact('overdueBorrowings'));
    }

    /**
     * Mark fine as paid
     */
    public function markAsPaid(Fine $fine)
    {
        if ($fine->is_paid) {
            return redirect()->back()
                ->with('error', 'This fine has already been paid.');
        }

        $fine->markAsPaid();

        return redirect()->route('fines.index')
            ->with('success', 'Fine marked as paid successfully.');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Fines are created automatically when books are returned overdue
        abort(403, 'Manual fine creation is not allowed.');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Fines are created automatically when books are returned overdue
        abort(403, 'Manual fine creation is not allowed.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Fine $fine)
    {
        $fine->load(['member', 'borrowing.book']);
        return view('fines.show', compact('fine'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Fine $fine)
    {
        // Only allow editing of notes and payment status
        if ($fine->is_paid) {
            abort(403, 'Paid fines cannot be edited.');
        }

        $fine->load(['member', 'borrowing.book']);
        return view('fines.edit', compact('fine'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Fine $fine)
    {
        if ($fine->is_paid) {
            abort(403, 'Paid fines cannot be edited.');
        }

        $validated = $request->validate([
            'notes' => 'nullable|string|max:255',
        ]);

        $fine->update($validated);

        return redirect()->route('fines.index')
            ->with('success', 'Fine updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Fine $fine)
    {
        // Only allow deletion of unpaid fines with admin approval
        if ($fine->is_paid) {
            abort(403, 'Paid fines cannot be deleted.');
        }

        $fine->delete();

        return redirect()->route('fines.index')
            ->with('success', 'Fine deleted successfully.');
    }

    /**
     * Generate fine report
     */
    public function report(Request $request)
    {
        $query = Fine::with(['member', 'borrowing.book']);

        // Filter by date range
        if ($request->filled('start_date')) {
            $query->whereDate('fine_date', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('fine_date', '<=', $request->end_date);
        }

        // Filter by payment status
        if ($request->filled('status')) {
            if ($request->status === 'paid') {
                $query->where('is_paid', true);
            } elseif ($request->status === 'unpaid') {
                $query->where('is_paid', false);
            }
        }

        $fines = $query->orderBy('fine_date', 'desc')->get();
        
        $statistics = [
            'total_fines' => $fines->count(),
            'total_amount' => $fines->sum('amount'),
            'paid_amount' => $fines->where('is_paid', true)->sum('amount'),
            'unpaid_amount' => $fines->where('is_paid', false)->sum('amount'),
            'paid_count' => $fines->where('is_paid', true)->count(),
            'unpaid_count' => $fines->where('is_paid', false)->count(),
        ];

        return view('fines.report', compact('fines', 'statistics'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class BorrowerController extends Controller
{
    /**
     * Display the borrower's dashboard.
     */
    public function dashboard()
    {
        $user = Auth::user();
        
        // Get borrower statistics
        $currentBorrowings = $user->borrowings()->where('status', 'borrowed')->count();
        $totalBorrowings = $user->borrowings()->count();
        $overdueBooks = $user->borrowings()
            ->where('status', 'borrowed')
            ->where('expected_return_date', '<', now())
            ->count();
        
        // Get recent borrowings
        $recentBorrowings = $user->borrowings()
            ->with('book')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Get current borrowings with due dates
        $currentBorrowingsList = $user->borrowings()
            ->with('book')
            ->where('status', 'borrowed')
            ->orderBy('expected_return_date', 'asc')
            ->get();

        // Get recommendations based on borrowing history
        $recommendations = $this->getRecommendations($user);

        return view('borrower.dashboard', compact(
            'currentBorrowings',
            'totalBorrowings', 
            'overdueBooks',
            'recentBorrowings',
            'currentBorrowingsList',
            'recommendations'
        ));
    }

    /**
     * Display the borrower's profile.
     */
    public function profile()
    {
        $user = Auth::user();
        return view('borrower.profile', compact('user'));
    }

    /**
     * Update the borrower's profile.
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
        ]);

        $user->update([
            'name' => $request->name,
            'phone' => $request->phone,
            'address' => $request->address,
        ]);

        return redirect()->route('borrower.profile')
            ->with('success', 'Profile updated successfully.');
    }

    /**
     * Display the borrower's borrowing history.
     */
    public function borrowings()
    {
        $user = Auth::user();
        
        $borrowings = $user->borrowings()
            ->with('book')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('borrower.borrowings', compact('borrowings'));
    }

    /**
     * Display the borrower's holds.
     */
    public function holds()
    {
        $user = Auth::user();
        
        // For now, we'll simulate holds with borrowings that have 'hold' status
        // In a real system, you'd have a separate holds table
        $holds = $user->borrowings()
            ->with('book')
            ->where('status', 'hold')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('borrower.holds', compact('holds'));
    }

    /**
     * Place a hold on a book.
     */
    public function placeHold(Book $book)
    {
        $user = Auth::user();

        // Check if user already has this book borrowed or on hold
        $existingBorrowing = $user->borrowings()
            ->where('book_id', $book->id)
            ->whereIn('status', ['borrowed', 'hold'])
            ->first();

        if ($existingBorrowing) {
            return redirect()->back()
                ->with('error', 'You already have this book or it\'s on hold.');
        }

        // Check if user has overdue books
        $hasOverdue = $user->borrowings()
            ->where('status', 'borrowed')
            ->where('expected_return_date', '<', now())
            ->exists();

        if ($hasOverdue) {
            return redirect()->back()
                ->with('error', 'You cannot place holds while you have overdue books.');
        }

        // Create a hold record
        Borrowing::create([
            'user_id' => $user->id,
            'book_id' => $book->id,
            'borrow_date' => now(),
            'expected_return_date' => now()->addDays(14),
            'status' => 'hold',
        ]);

        return redirect()->route('borrower.holds')
            ->with('success', 'Hold placed successfully.');
    }

    /**
     * Cancel a hold.
     */
    public function cancelHold(Borrowing $hold)
    {
        $user = Auth::user();

        // Ensure the hold belongs to the current user
        if ($hold->user_id !== $user->id || $hold->status !== 'hold') {
            abort(403, 'Unauthorized action.');
        }

        $hold->delete();

        return redirect()->route('borrower.holds')
            ->with('success', 'Hold cancelled successfully.');
    }

    /**
     * Renew a borrowed book.
     */
    public function renewBook(Borrowing $borrowing)
    {
        $user = Auth::user();

        // Ensure the borrowing belongs to the current user
        if ($borrowing->user_id !== $user->id || $borrowing->status !== 'borrowed') {
            abort(403, 'Unauthorized action.');
        }

        // Check if already renewed (you might want to track renewal count)
        $borrowing->expected_return_date = $borrowing->expected_return_date->addDays(14);
        $borrowing->save();

        return redirect()->route('borrower.borrowings')
            ->with('success', 'Book renewed successfully. New due date: ' . $borrowing->expected_return_date->format('M d, Y'));
    }

    /**
     * Get personalized book recommendations for the user.
     */
    private function getRecommendations($user)
    {
        // Get user's borrowing history to analyze preferences
        $borrowedBooks = $user->borrowings()
            ->with('book')
            ->where('status', 'returned')
            ->get();

        // Extract genres and authors from user's history
        $preferredGenres = $borrowedBooks->pluck('book.genre')->filter()->unique()->values();
        $preferredAuthors = $borrowedBooks->pluck('book.author')->filter()->unique()->values();

        // Get books the user hasn't borrowed yet
        $borrowedBookIds = $borrowedBooks->pluck('book_id');
        
        // Get recommendations based on preferred genres
        $genreRecommendations = \App\Models\Book::whereIn('genre', $preferredGenres)
            ->whereNotIn('id', $borrowedBookIds)
            ->where('quantity', '>', 0)
            ->take(3)
            ->get();

        // Get recommendations based on preferred authors
        $authorRecommendations = \App\Models\Book::whereIn('author', $preferredAuthors)
            ->whereNotIn('id', $borrowedBookIds)
            ->where('quantity', '>', 0)
            ->whereNotIn('id', $genreRecommendations->pluck('id'))
            ->take(3)
            ->get();

        // Get popular books the user hasn't read
        $popularRecommendations = \App\Models\Book::whereNotIn('id', $borrowedBookIds)
            ->whereNotIn('id', $genreRecommendations->pluck('id'))
            ->whereNotIn('id', $authorRecommendations->pluck('id'))
            ->where('quantity', '>', 0)
            ->orderBy('year', 'desc')
            ->take(2)
            ->get();

        // Combine all recommendations
        $allRecommendations = collect()
            ->merge($genreRecommendations)
            ->merge($authorRecommendations)
            ->merge($popularRecommendations)
            ->take(8);

        return $allRecommendations;
    }

    /**
     * Refresh recommendations for the user.
     */
    public function refreshRecommendations()
    {
        $user = Auth::user();
        
        // Clear any cached recommendations and regenerate
        $recommendations = $this->getRecommendations($user);
        
        return response()->json([
            'success' => true,
            'recommendations' => $recommendations,
            'message' => 'Recommendations refreshed successfully!'
        ]);
    }
}

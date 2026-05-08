<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    /**
     * Display the public catalog.
     */
    public function index(Request $request)
    {
        $query = Book::query();

        // Search functionality
        if ($request->has('search') && $request->search) {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('title', 'like', "%{$searchTerm}%")
                  ->orWhere('author', 'like', "%{$searchTerm}%")
                  ->orWhere('isbn', 'like', "%{$searchTerm}%")
                  ->orWhere('publisher', 'like', "%{$searchTerm}%")
                  ->orWhere('genre', 'like', "%{$searchTerm}%");
            });
        }

        // Filter by genre
        if ($request->has('genre') && $request->genre) {
            $query->where('genre', $request->genre);
        }

        // Filter by availability
        if ($request->has('available') && $request->available !== '') {
            if ($request->available == '1') {
                $query->where('quantity', '>', 0);
            } else {
                $query->where('quantity', '=', 0);
            }
        }

        // Sort options
        $sortBy = $request->get('sort', 'title');
        $sortDirection = $request->get('direction', 'asc');

        $allowedSorts = ['title', 'author', 'year', 'genre', 'publisher'];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortDirection);
        }

        $books = $query->paginate(12);
        $genres = Book::distinct()->pluck('genre')->filter();

        return view('catalog.index', compact('books', 'genres'));
    }

    /**
     * Search the catalog.
     */
    public function search(Request $request)
    {
        return $this->index($request);
    }

    /**
     * Display the specified book details.
     */
    public function show(Book $book)
    {
        // Load related data
        $book->load(['borrowings' => function ($query) {
            $query->with('user')
                  ->where('status', 'borrowed')
                  ->orderBy('borrow_date', 'desc');
        }]);

        // Calculate availability
        $currentBorrowings = $book->borrowings()->where('status', 'borrowed')->count();
        $availableCopies = $book->quantity - $currentBorrowings;

        // Get similar books by genre or author
        $similarBooks = Book::where('id', '!=', $book->id)
            ->where(function ($query) use ($book) {
                $query->where('genre', $book->genre)
                      ->orWhere('author', $book->author);
            })
            ->limit(4)
            ->get();

        return view('catalog.show', compact('book', 'availableCopies', 'similarBooks'));
    }

    /**
     * API endpoint for AJAX search suggestions.
     */
    public function searchSuggestions(Request $request)
    {
        $searchTerm = $request->get('q');
        
        if (strlen($searchTerm) < 2) {
            return response()->json([]);
        }

        $books = Book::where('title', 'like', "%{$searchTerm}%")
                     ->orWhere('author', 'like', "%{$searchTerm}%")
                     ->limit(10)
                     ->get(['id', 'title', 'author', 'isbn']);

        return response()->json($books);
    }
}

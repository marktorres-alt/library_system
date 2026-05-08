@extends('layouts.app')

@section('title', 'Library Catalog - Destiny Library')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Catalog Header -->
    <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-lg shadow-lg p-6 mb-6 text-white">
        <div class="text-center">
            <h1 class="text-3xl font-bold mb-2">📚 Library Catalog</h1>
            <p class="text-blue-100">Search and discover books, journals, and resources</p>
        </div>
    </div>

    <!-- Search Bar -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <form action="{{ route('catalog.search') }}" method="GET" class="space-y-4">
            <div class="flex flex-col md:flex-row gap-4">
                <div class="flex-1">
                    <input type="text" 
                           name="search" 
                           value="{{ request('search') }}"
                           placeholder="Search by title, author, ISBN, publisher, or genre..."
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg transition-colors">
                    <i class="fas fa-search mr-2"></i>
                    Search
                </button>
            </div>
            
            <!-- Advanced Filters -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Genre</label>
                    <select name="genre" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="">All Genres</option>
                        @foreach($genres as $genre)
                            <option value="{{ $genre }}" {{ request('genre') == $genre ? 'selected' : '' }}>
                                {{ $genre }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Availability</label>
                    <select name="available" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="">All Books</option>
                        <option value="1" {{ request('available') == '1' ? 'selected' : '' }}>Available Only</option>
                        <option value="0" {{ request('available') == '0' ? 'selected' : '' }}>Unavailable Only</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Sort By</label>
                    <select name="sort" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="title" {{ request('sort') == 'title' ? 'selected' : '' }}>Title</option>
                        <option value="author" {{ request('sort') == 'author' ? 'selected' : '' }}>Author</option>
                        <option value="year" {{ request('sort') == 'year' ? 'selected' : '' }}>Year</option>
                        <option value="genre" {{ request('sort') == 'genre' ? 'selected' : '' }}>Genre</option>
                        <option value="publisher" {{ request('sort') == 'publisher' ? 'selected' : '' }}>Publisher</option>
                    </select>
                </div>
            </div>
            
            @if(request()->hasAny(['search', 'genre', 'available', 'sort']))
                <a href="{{ route('catalog') }}" class="text-blue-600 hover:text-blue-800 text-sm">
                    <i class="fas fa-times mr-1"></i>
                    Clear Filters
                </a>
            @endif
        </form>
    </div>

    <!-- Search Results -->
    @if(request()->has('search') || request()->hasAny(['genre', 'available', 'sort']))
        <div class="mb-4">
            <p class="text-gray-600">
                Found {{ $books->total() }} result{{ $books->total() != 1 ? 's' : '' }}
                @if(request('search'))
                    for "{{ request('search') }}"
                @endif
            </p>
        </div>
    @endif

    <!-- Book Grid -->
    @if($books->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mb-8">
            @foreach($books as $book)
                <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition-shadow overflow-hidden">
                    <!-- Book Cover Placeholder -->
                    <div class="h-48 bg-gradient-to-br from-blue-100 to-purple-100 flex items-center justify-center">
                        <div class="text-center">
                            <div class="text-4xl mb-2">📚</div>
                            <div class="text-xs text-gray-600 px-2">{{ $book->genre }}</div>
                        </div>
                    </div>
                    
                    <!-- Book Info -->
                    <div class="p-4">
                        <h3 class="font-semibold text-gray-900 mb-1 line-clamp-2">{{ $book->title }}</h3>
                        <p class="text-sm text-gray-600 mb-2">{{ $book->author }}</p>
                        
                        <div class="space-y-1 text-xs text-gray-500 mb-3">
                            <div><i class="fas fa-calendar mr-1"></i>{{ $book->year }}</div>
                            <div><i class="fas fa-building mr-1"></i>{{ $book->publisher }}</div>
                            <div><i class="fas fa-barcode mr-1"></i>{{ $book->isbn }}</div>
                        </div>
                        
                        <!-- Availability Status -->
                        <div class="mb-3">
                            @php
                                $currentBorrowings = $book->borrowings()->where('status', 'borrowed')->count();
                                $availableCopies = $book->quantity - $currentBorrowings;
                            @endphp
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-medium {{ $availableCopies > 0 ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $availableCopies > 0 ? '✓ Available' : '✗ Unavailable' }}
                                </span>
                                <span class="text-xs text-gray-500">
                                    {{ $availableCopies }} of {{ $book->quantity }} copies
                                </span>
                            </div>
                        </div>
                        
                        <!-- Action Buttons -->
                        <div class="flex space-x-2">
                            <a href="{{ route('catalog.show', $book) }}" 
                               class="flex-1 bg-blue-600 hover:bg-blue-700 text-white text-center py-2 px-3 rounded text-sm transition-colors">
                                <i class="fas fa-eye mr-1"></i>
                                View Details
                            </a>
                            
                            @auth
                                @if(Auth::user()->isBorrower() && $availableCopies > 0)
                                    <form action="{{ route('borrower.place-hold', $book) }}" method="POST" class="flex-1">
                                        @csrf
                                        <button type="submit" class="w-full bg-purple-600 hover:bg-purple-700 text-white py-2 px-3 rounded text-sm transition-colors">
                                            <i class="fas fa-bookmark mr-1"></i>
                                            Place Hold
                                        </button>
                                    </form>
                                @endif
                            @endauth
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="flex justify-center">
            {{ $books->links() }}
        </div>
    @else
        <div class="bg-white rounded-lg shadow-md p-12 text-center">
            <div class="text-6xl mb-4">📚</div>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">No books found</h3>
            <p class="text-gray-600 mb-6">
                @if(request()->has('search'))
                    No books match your search criteria "{{ request('search') }}".
                @else
                    No books available in the catalog.
                @endif
            </p>
            <div class="space-x-4">
                <a href="{{ route('catalog') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors">
                    <i class="fas fa-redo mr-2"></i>
                    Browse All Books
                </a>
                @auth
                    @if(Auth::user()->isBorrower())
                        <a href="{{ route('borrower.dashboard') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg transition-colors">
                            <i class="fas fa-home mr-2"></i>
                            My Dashboard
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    @endif
</div>
@endsection

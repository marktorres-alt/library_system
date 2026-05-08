@extends('layouts.app')

@section('title', $book->title . ' - Destiny Library')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Back Button -->
    <div class="mb-6">
        <a href="{{ request()->header('referer') ?: route('catalog') }}" 
           class="text-purple-600 hover:text-purple-800 font-medium">
            <i class="fas fa-arrow-left mr-2"></i>
            Back to Catalog
        </a>
    </div>

    <!-- Book Details -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Book Header -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-start space-x-6">
                    <!-- Book Cover -->
                    <div class="flex-shrink-0">
                        <div class="w-32 h-48 bg-gradient-to-br from-purple-100 to-blue-100 rounded-lg flex items-center justify-center">
                            <div class="text-center">
                                <div class="text-4xl mb-2">📚</div>
                                <div class="text-xs text-gray-600 px-2">{{ $book->genre }}</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Book Info -->
                    <div class="flex-1">
                        <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $book->title }}</h1>
                        <p class="text-xl text-gray-600 mb-4">{{ $book->author }}</p>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                            <div>
                                <span class="text-sm text-gray-500">ISBN:</span>
                                <div class="font-medium">{{ $book->isbn }}</div>
                            </div>
                            <div>
                                <span class="text-sm text-gray-500">Publisher:</span>
                                <div class="font-medium">{{ $book->publisher }}</div>
                            </div>
                            <div>
                                <span class="text-sm text-gray-500">Year:</span>
                                <div class="font-medium">{{ $book->year }}</div>
                            </div>
                            <div>
                                <span class="text-sm text-gray-500">Genre:</span>
                                <div class="font-medium">{{ $book->genre }}</div>
                            </div>
                            <div>
                                <span class="text-sm text-gray-500">Location:</span>
                                <div class="font-medium">{{ $book->shelf_location }}</div>
                            </div>
                            <div>
                                <span class="text-sm text-gray-500">Total Copies:</span>
                                <div class="font-medium">{{ $book->quantity }}</div>
                            </div>
                        </div>

                        <!-- Availability Status -->
                        <div class="mb-6">
                            @php
                                $currentBorrowings = $book->borrowings()->where('status', 'borrowed')->count();
                                $availableCopies = $book->quantity - $currentBorrowings;
                            @endphp
                            <div class="flex items-center space-x-4">
                                <div class="flex items-center">
                                    <span class="text-lg font-semibold {{ $availableCopies > 0 ? 'text-green-600' : 'text-red-600' }}">
                                        {{ $availableCopies > 0 ? '✓ Available' : '✗ Unavailable' }}
                                    </span>
                                    <span class="text-sm text-gray-500">
                                        ({{ $availableCopies }} of {{ $book->quantity }} copies available)
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        @auth
                            @if(Auth::user()->isBorrower())
                                @if($availableCopies > 0)
                                    <form action="{{ route('borrower.place-hold', $book) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-3 rounded-lg font-medium transition-colors">
                                            <i class="fas fa-bookmark mr-2"></i>
                                            Place Hold
                                        </button>
                                    </form>
                                @else
                                    <button disabled class="bg-gray-400 text-gray-200 px-6 py-3 rounded-lg font-medium cursor-not-allowed">
                                        <i class="fas fa-bookmark mr-2"></i>
                                        Currently Unavailable
                                    </button>
                                @endif
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-3 rounded-lg font-medium transition-colors">
                                <i class="fas fa-sign-in-alt mr-2"></i>
                                Login to Place Hold
                            </a>
                        @endauth
                    </div>
                </div>
            </div>

            <!-- Description -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">About This Book</h2>
                <div class="prose max-w-none">
                    <p class="text-gray-600">
                        This is a comprehensive resource available in our library collection. 
                        The book offers valuable insights and knowledge for readers interested in 
                        {{ $book->genre }} literature.
                    </p>
                </div>
            </div>

            <!-- Similar Books -->
            @if($similarBooks->count() > 0)
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Similar Books</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($similarBooks as $similarBook)
                            <div class="border rounded-lg p-4 hover:shadow-md transition-shadow cursor-pointer">
                                <div class="flex items-center space-x-4">
                                    <div class="w-12 h-16 bg-gradient-to-br from-purple-100 to-blue-100 rounded flex items-center justify-center">
                                        <div class="text-2xl">📚</div>
                                    </div>
                                    <div class="flex-1">
                                        <h4 class="font-medium text-gray-900">{{ $similarBook->title }}</h4>
                                        <p class="text-sm text-gray-600">{{ $similarBook->author }}</p>
                                        <a href="{{ route('catalog.show', $similarBook) }}" 
                                           class="text-purple-600 hover:text-purple-800 text-sm font-medium">
                                            View Details →
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Availability Info -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Availability</h3>
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">Total Copies</span>
                        <span class="font-medium">{{ $book->quantity }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">Available</span>
                        <span class="font-medium text-green-600">{{ $availableCopies }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">Borrowed</span>
                        <span class="font-medium text-blue-600">{{ $currentBorrowings }}</span>
                    </div>
                </div>
                
                @if($availableCopies > 0)
                    <div class="mt-4 p-3 bg-green-50 rounded-lg">
                        <div class="text-sm text-green-800">
                            <i class="fas fa-check-circle mr-1"></i>
                            Available for borrowing
                        </div>
                    </div>
                @else
                    <div class="mt-4 p-3 bg-red-50 rounded-lg">
                        <div class="text-sm text-red-800">
                            <i class="fas fa-times-circle mr-1"></i>
                            Currently unavailable
                        </div>
                    </div>
                @endif
            </div>

            <!-- Library Info -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Library Information</h3>
                <div class="space-y-3">
                    <div class="flex items-center text-sm text-gray-600">
                        <i class="fas fa-map-marker-alt mr-2 text-purple-600"></i>
                        <span>Shelf: {{ $book->shelf_location }}</span>
                    </div>
                    <div class="flex items-center text-sm text-gray-600">
                        <i class="fas fa-clock mr-2 text-purple-600"></i>
                        <span>Loan Period: 14 days</span>
                    </div>
                    <div class="flex items-center text-sm text-gray-600">
                        <i class="fas fa-redo mr-2 text-purple-600"></i>
                        <span>Renewals: 2 times allowed</span>
                    </div>
                    <div class="flex items-center text-sm text-gray-600">
                        <i class="fas fa-dollar-sign mr-2 text-purple-600"></i>
                        <span>Late Fee: $5.00/day</span>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h3>
                <div class="space-y-3">
                    <a href="{{ route('catalog') }}" 
                       class="block w-full bg-purple-600 hover:bg-purple-700 text-white text-center py-2 px-4 rounded-lg transition-colors">
                        <i class="fas fa-search mr-2"></i>
                        Back to Catalog
                    </a>
                    @auth
                        @if(Auth::user()->isBorrower())
                            <a href="{{ route('borrower.holds') }}" 
                               class="block w-full bg-blue-600 hover:bg-blue-700 text-white text-center py-2 px-4 rounded-lg transition-colors">
                                <i class="fas fa-bookmark mr-2"></i>
                                My Holds
                            </a>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

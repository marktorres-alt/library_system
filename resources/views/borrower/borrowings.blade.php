@extends('layouts.app')

@section('title', 'My Borrowings - Destiny Library')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Header -->
    <div class="bg-gradient-to-r from-purple-600 to-blue-600 rounded-lg shadow-lg p-6 mb-6 text-white">
        <div class="flex items-center">
            <h1 class="text-3xl font-bold mb-2">📖 My Borrowings</h1>
            <p class="text-purple-100">View your borrowing history and current loans</p>
        </div>
    </div>

    <!-- Current Borrowings -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4 pb-2 border-b">Current Borrowings</h2>
        
        @php
            $currentBorrowings = Auth::user()->borrowings()->where('status', 'borrowed')->get();
        @endphp
        
        @if($currentBorrowings->count() > 0)
            <div class="space-y-4">
                @foreach($currentBorrowings as $borrowing)
                    <div class="border rounded-lg p-4 hover:shadow-md transition-shadow {{ $borrowing->expected_return_date->isPast() ? 'border-red-300 bg-red-50' : 'border-gray-200' }}">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <h3 class="font-semibold text-gray-900">{{ $borrowing->book->title }}</h3>
                                <p class="text-sm text-gray-600">{{ $borrowing->book->author }}</p>
                                <div class="mt-2 flex items-center space-x-4 text-sm">
                                    <span class="text-gray-500">
                                        <i class="fas fa-calendar-alt mr-1"></i>
                                        Borrowed: {{ $borrowing->borrow_date->format('M d, Y') }}
                                    </span>
                                    <span class="{{ $borrowing->expected_return_date->isPast() ? 'text-red-600 font-semibold' : 'text-gray-500' }}">
                                        <i class="fas fa-clock mr-1"></i>
                                        Due: {{ $borrowing->expected_return_date->format('M d, Y') }}
                                    </span>
                                </div>
                                @if($borrowing->expected_return_date->isPast())
                                    <div class="mt-2 text-red-600 text-sm font-medium">
                                        <i class="fas fa-exclamation-triangle mr-1"></i>
                                        OVERDUE by {{ $borrowing->expected_return_date->diffInDays(now()) }} days
                                    </div>
                                @endif
                            </div>
                            <div class="flex flex-col space-y-2">
                                @if(!$borrowing->expected_return_date->isPast())
                                    <form action="{{ route('borrower.renew-book', $borrowing) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm">
                                            <i class="fas fa-redo mr-1"></i>
                                            Renew
                                        </button>
                                    </form>
                                @endif
                                <div class="text-center">
                                    <span class="inline-block px-2 py-1 rounded text-xs font-medium {{ $borrowing->expected_return_date->isPast() ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                                        {{ $borrowing->expected_return_date->isPast() ? 'Overdue' : 'Active' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-8 text-gray-500">
                <i class="fas fa-book-open text-4xl mb-3"></i>
                <p class="text-lg font-medium">No current borrowings</p>
                <p class="text-sm mt-2">
                    <a href="{{ route('catalog') }}" class="text-purple-600 hover:text-purple-800 font-medium">
                        Browse the catalog to borrow books →
                    </a>
                </p>
            </div>
        @endif
    </div>

    <!-- Borrowing History -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4 pb-2 border-b">Borrowing History</h2>
        
        <div class="space-y-3">
            @forelse($borrowings as $borrowing)
                <div class="flex items-center justify-between p-4 bg-gray-50 rounded hover:bg-gray-100 transition-colors">
                    <div class="flex-1">
                        <h4 class="font-medium text-gray-900">{{ $borrowing->book->title }}</h4>
                        <p class="text-sm text-gray-600">{{ $borrowing->book->author }}</p>
                        <div class="text-xs text-gray-500 mt-1">
                            <span>Borrowed: {{ $borrowing->borrow_date->format('M d, Y') }}</span>
                            @if($borrowing->actual_return_date)
                                <span class="ml-4">Returned: {{ $borrowing->actual_return_date->format('M d, Y') }}</span>
                            @endif
                        </div>
                    </div>
                    <div class="ml-4">
                        <span class="inline-block px-2 py-1 rounded text-xs font-medium 
                            {{ $borrowing->status === 'borrowed' ? 'bg-blue-100 text-blue-800' : 
                               ($borrowing->status === 'hold' ? 'bg-purple-100 text-purple-800' : 'bg-gray-100 text-gray-800') }}">
                            {{ ucfirst($borrowing->status) }}
                        </span>
                    </div>
                </div>
            @empty
                <div class="text-center py-8 text-gray-500">
                    <i class="fas fa-history text-4xl mb-3"></i>
                    <p class="text-lg font-medium">No borrowing history</p>
                    <p class="text-sm mt-2">
                        Start borrowing books to see your history here
                    </p>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($borrowings->hasPages())
            <div class="mt-6 pt-6 border-t border-gray-200">
                {{ $borrowings->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

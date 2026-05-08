@extends('layouts.app')

@section('title', 'Borrower Dashboard - Destiny Library')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Header Section -->
    <div class="bg-gradient-to-r from-green-600 to-green-700 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold">Welcome, Borrower</h1>
                    <p class="mt-2 text-green-100">Manage your library activities and view your borrowing history</p>
                </div>
                <div class="text-right">
                    <div class="text-sm text-green-100">{{ now()->format('l, F j, Y') }}</div>
                    <div class="text-2xl font-semibold">{{ auth()->user()->name }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats Section -->
    <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12 py-10">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- My Active Borrowings -->
            <div class="bg-white rounded-xl shadow-lg p-8 border-l-4 border-blue-500 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-16 h-16 bg-blue-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-book-reader text-blue-600 text-2xl"></i>
                        </div>
                    </div>
                    <div class="ml-6 flex-1">
                        <p class="text-base font-semibold text-gray-600 mb-1">Active Borrowings</p>
                        <p class="text-3xl font-bold text-gray-900">{{ $myBorrowings->where('status', 'borrowed')->count() ?? 0 }}</p>
                    </div>
                </div>
            </div>

            <!-- Overdue Books -->
            <div class="bg-white rounded-xl shadow-lg p-8 border-l-4 border-red-500 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-16 h-16 bg-red-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-exclamation-triangle text-red-600 text-2xl"></i>
                        </div>
                    </div>
                    <div class="ml-6 flex-1">
                        <p class="text-base font-semibold text-gray-600 mb-1">Overdue Books</p>
                        <p class="text-3xl font-bold text-gray-900">{{ $myBorrowings->where('status', 'borrowed')->where('expected_return_date', '<', now())->count() ?? 0 }}</p>
                    </div>
                </div>
            </div>

            <!-- My Unpaid Fines -->
            <div class="bg-white rounded-xl shadow-lg p-8 border-l-4 border-amber-500 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-16 h-16 bg-amber-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-dollar-sign text-amber-600 text-2xl"></i>
                        </div>
                    </div>
                    <div class="ml-6 flex-1">
                        <p class="text-base font-semibold text-gray-600 mb-1">Unpaid Fines</p>
                        <p class="text-3xl font-bold text-gray-900">₱{{ number_format($myUnpaidFines ?? 0, 2) }}</p>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white rounded-xl shadow-lg p-8 border-l-4 border-purple-500 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="text-center">
                    <div class="w-16 h-16 bg-purple-100 rounded-xl flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-bolt text-purple-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-6">Quick Actions</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <a href="{{ route('borrower.dashboard') }}" 
                           class="block w-full text-left px-5 py-3 bg-green-600 text-white rounded-xl hover:bg-green-700 transition-colors duration-200 text-base font-medium">
                            <i class="fas fa-search mr-3"></i>Browse Catalog
                        </a>
                        <a href="{{ route('borrower.borrowings') }}" 
                           class="block w-full text-left px-5 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition-colors duration-200 text-base font-medium">
                            <i class="fas fa-list mr-3"></i>My Borrowings
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12 pb-12">
        <div class="bg-white rounded-xl shadow-lg p-8">
            <div class="mb-6">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">Recent Activity</h2>
            </div>
            
            @if($myBorrowings->count() > 0)
                <div class="space-y-4">
                    @foreach($myBorrowings->take(5) as $borrowing)
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                            <div class="flex items-center">
                                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-book text-blue-600"></i>
                                </div>
                                <div class="ml-4">
                                    <p class="font-semibold text-gray-900">{{ $borrowing->book->title }}</p>
                                    <p class="text-sm text-gray-600">Borrowed: {{ $borrowing->borrow_date->format('M d, Y') }}</p>
                                    <p class="text-sm text-gray-600">Due: {{ $borrowing->expected_return_date->format('M d, Y') }}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                @if($borrowing->status === 'borrowed')
                                    <span class="px-3 py-1 bg-yellow-100 text-yellow-800 text-xs font-medium rounded-full">
                                        Borrowed
                                    </span>
                                @elseif($borrowing->status === 'returned')
                                    <span class="px-3 py-1 bg-green-100 text-green-800 text-xs font-medium rounded-full">
                                        Returned
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8">
                    <i class="fas fa-book-open text-6xl text-gray-300 mb-4"></i>
                    <p class="text-lg text-gray-600">You haven't borrowed any books yet.</p>
                    <p class="text-gray-500">Start by browsing our catalog and request your first book!</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

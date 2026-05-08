@extends('layouts.app')

@section('title', 'Overdue Books - Destiny Library System')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Top Controls Section -->
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between mb-6">
            <h2 class="text-xl font-semibold text-gray-800 mb-4 lg:mb-0">Overdue Books</h2>
            <div class="flex space-x-3">
                <a href="{{ route('fines.index') }}" class="action-btn bg-blue-600 text-white px-6 py-3 rounded-lg font-medium hover:bg-blue-700 inline-flex items-center">
                    <i class="fas fa-backward mr-2"></i>Back to Fines
                </a>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center mr-4">
                        <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-red-600 font-medium">Total Overdue</p>
                        <p class="text-2xl font-bold text-red-900">{{ $overdueBorrowings->total() }}</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-orange-50 border border-orange-200 rounded-lg p-4">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center mr-4">
                        <i class="fas fa-calendar-times text-orange-600 text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-orange-600 font-medium">Avg Overdue Days</p>
                        <p class="text-2xl font-bold text-orange-900">
                            {{ $overdueBorrowings->isNotEmpty() ? round($overdueBorrowings->avg(function($b) { return now()->diffInDays($b->due_date); }), 1) : 0 }}
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center mr-4">
                        <i class="fas fa-coins text-yellow-600 text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-yellow-600 font-medium">Potential Fines</p>
                        <p class="text-2xl font-bold text-yellow-900">
                            ₱{{ number_format($overdueBorrowings->sum(function($b) { return now()->diffInDays($b->due_date) * 10; }), 2) }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Overdue Books Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800">Overdue Borrowings</h3>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Member</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Book</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Borrow Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Due Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Days Overdue</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Potential Fine</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($overdueBorrowings as $borrowing)
                        <tr class="transaction-row bg-red-50 hover:bg-red-100">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $borrowing->member->name }}</div>
                                <div class="text-sm text-gray-500">{{ $borrowing->member->membership_id }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $borrowing->book->title }}</div>
                                <div class="text-sm text-gray-500">{{ $borrowing->book->author }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $borrowing->borrow_date->format('M d, Y') }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-red-600">{{ $borrowing->due_date->format('M d, Y') }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-bold text-red-600">
                                    {{ now()->diffInDays($borrowing->due_date) }} days
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-bold text-orange-600">
                                    ₱{{ number_format(now()->diffInDays($borrowing->due_date) * 10, 2) }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex space-x-2">
                                    <a href="{{ route('borrowings.show', $borrowing) }}" class="action-btn text-blue-600 hover:text-blue-800 p-2 rounded hover:bg-blue-50" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <form action="{{ route('borrowings.return', $borrowing) }}" method="POST" class="inline" onsubmit="return confirm('Return this overdue book? Fine will be calculated automatically.')">
                                        @csrf
                                        <button type="submit" class="action-btn text-green-600 hover:text-green-800 p-2 rounded hover:bg-green-50" title="Return Book">
                                            <i class="fas fa-undo"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <div class="text-gray-500">
                                    <i class="fas fa-check-circle text-4xl mb-4 text-green-500"></i>
                                    <p class="text-lg">No overdue books</p>
                                    <p class="text-sm mt-2">All books have been returned on time!</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    @if ($overdueBorrowings->hasPages())
        <div class="bg-white rounded-lg shadow px-6 py-4 mt-6">
            {{ $overdueBorrowings->links() }}
        </div>
    @endif
</div>

<style>
    .transaction-row { transition: all 0.3s ease; }
    .transaction-row:hover { transform: translateX(2px); }
    .action-btn { transition: all 0.3s ease; }
    .action-btn:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15); }
</style>
@endsection

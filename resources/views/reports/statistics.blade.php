@extends('layouts.app')

@section('title', 'Library Statistics - Destiny Library')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Header -->
    <div class="bg-gradient-to-r from-purple-600 to-indigo-600 rounded-lg shadow-lg p-6 mb-6 text-white">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold mb-2">📊 Library Statistics</h1>
                <p class="text-purple-100">Overall library statistics and metrics</p>
            </div>
            <div>
                <a href="{{ route('reports') }}" class="bg-white text-purple-600 hover:bg-purple-50 px-4 py-2 rounded-lg font-medium transition-colors">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Back to Reports
                </a>
            </div>
        </div>
    </div>

    <!-- Overview Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 bg-blue-100 rounded-full">
                    <i class="fas fa-book text-blue-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <div class="text-2xl font-bold text-gray-900">{{ $totalBooks }}</div>
                    <div class="text-gray-600">Total Books</div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 bg-green-100 rounded-full">
                    <i class="fas fa-users text-green-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <div class="text-2xl font-bold text-gray-900">{{ $totalMembers }}</div>
                    <div class="text-gray-600">Total Members</div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 bg-purple-100 rounded-full">
                    <i class="fas fa-user-check text-purple-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <div class="text-2xl font-bold text-gray-900">{{ $activeMembers }}</div>
                    <div class="text-gray-600">Active Members</div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 bg-red-100 rounded-full">
                    <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <div class="text-2xl font-bold text-gray-900">{{ $overdueBorrowings }}</div>
                    <div class="text-gray-600">Overdue Books</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Detailed Statistics -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Current Status -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Current Status</h2>
            <div class="space-y-4">
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Currently Borrowed Books</span>
                    <span class="font-semibold text-blue-600">{{ $currentBorrowings }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Overdue Books</span>
                    <span class="font-semibold text-red-600">{{ $overdueBorrowings }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Total Unpaid Fines</span>
                    <span class="font-semibold text-yellow-600">₱{{ number_format($totalUnpaidFines, 2) }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Active Members</span>
                    <span class="font-semibold text-green-600">{{ $activeMembers }}</span>
                </div>
            </div>
        </div>

        <!-- Monthly Statistics -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Monthly Borrowing Statistics</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Month</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Returned</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($monthlyStats as $stat)
                            <tr>
                                <td class="px-4 py-2 text-sm text-gray-900">{{ $stat->month }}</td>
                                <td class="px-4 py-2 text-sm text-gray-900">{{ $stat->total_borrowings }}</td>
                                <td class="px-4 py-2 text-sm text-gray-900">{{ $stat->returned_books }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-4 py-4 text-center text-gray-500">
                                    No monthly data available
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Export Button -->
    <div class="mt-6 text-center">
        <form action="{{ route('reports.export', 'monthly-statistics') }}" method="POST" class="inline">
            @csrf
            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg font-medium transition-colors">
                <i class="fas fa-download mr-2"></i>
                Export Statistics as CSV
            </button>
        </form>
    </div>
</div>
@endsection

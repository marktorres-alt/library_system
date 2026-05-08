@extends('layouts.app')

@section('title', 'Member History - Destiny Library')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Header -->
    <div class="bg-gradient-to-r from-green-600 to-blue-600 rounded-lg shadow-lg p-6 mb-6 text-white">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold mb-2">👥 Member Borrowing History</h1>
                <p class="text-green-100">View borrowing history for library members</p>
            </div>
            <div>
                <a href="{{ route('reports') }}" class="bg-white text-green-600 hover:bg-green-50 px-4 py-2 rounded-lg font-medium transition-colors">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Back to Reports
                </a>
            </div>
        </div>
    </div>

    <!-- Member Selection -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <form method="GET" action="{{ route('reports.member-history') }}" class="space-y-4">
            <div class="flex items-end space-x-4">
                <div class="flex-1">
                    <label for="member_id" class="block text-sm font-medium text-gray-700 mb-1">Select Member</label>
                    <select name="member_id" id="member_id" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-green-500 focus:border-green-500">
                        <option value="">Choose a member...</option>
                        @foreach($members as $member)
                            <option value="{{ $member->id }}" {{ request('member_id') == $member->id ? 'selected' : '' }}>
                                {{ $member->name }} ({{ $member->membership_id }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition-colors">
                        <i class="fas fa-search mr-2"></i>
                        View History
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Borrowing History -->
    @if(request()->has('member_id') && $borrowings->count() > 0)
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-800">
                    Borrowing History - {{ $members->find(request('member_id'))->name }}
                </h2>
            </div>
            
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Book</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Borrow Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Expected Return</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actual Return</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($borrowings as $borrowing)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ $borrowing->book->title }}</div>
                                    <div class="text-sm text-gray-500">{{ $borrowing->book->author }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $borrowing->borrow_date->format('M d, Y') }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $borrowing->expected_return_date->format('M d, Y') }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($borrowing->actual_return_date)
                                        <div class="text-sm text-gray-900">{{ $borrowing->actual_return_date->format('M d, Y') }}</div>
                                    @else
                                        <div class="text-sm text-gray-500">Not returned</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @switch($borrowing->status)
                                        @case('borrowed')
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                                Borrowed
                                            </span>
                                            @break
                                        @case('returned')
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                Returned
                                            </span>
                                            @break
                                        @case('overdue')
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                                Overdue
                                            </span>
                                            @break
                                    @endswitch
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center">
                                    <div class="text-gray-500">
                                        <i class="fas fa-book-open text-4xl mb-4"></i>
                                        <p class="text-lg font-medium">No borrowing history found</p>
                                        <p class="text-sm mt-2">This member hasn't borrowed any books yet.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Export Button -->
        <div class="mt-6 text-center">
            <form action="{{ route('reports.export', 'member-history') }}" method="POST" class="inline">
                @csrf
                <input type="hidden" name="member_id" value="{{ request('member_id') }}">
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg font-medium transition-colors">
                    <i class="fas fa-download mr-2"></i>
                    Export as CSV
                </button>
            </form>
        </div>
    @elseif(request()->has('member_id'))
        <div class="bg-white rounded-lg shadow-md p-12 text-center">
            <div class="text-gray-500">
                <i class="fas fa-book-open text-4xl mb-4"></i>
                <p class="text-lg font-medium">No borrowing history found</p>
                <p class="text-sm mt-2">This member hasn't borrowed any books yet.</p>
            </div>
        </div>
    @endif
</div>
@endsection

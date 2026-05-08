@extends('layouts.app')

@section('title', 'Fine Details - Destiny Library System')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Back Navigation -->
    <div class="mb-6">
        <a href="{{ route('fines.index') }}" class="inline-flex items-center text-gray-600 hover:text-gray-900">
            <i class="fas fa-arrow-left mr-2"></i>
            Back to Fines
        </a>
    </div>

    <!-- Fine Details Card -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-red-50 to-orange-50">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-800">Fine Details</h3>
                <div class="flex items-center space-x-2">
                    @if ($fine->is_paid)
                        <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                            <i class="fas fa-check-circle mr-1"></i>Paid
                        </span>
                    @else
                        <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                            <i class="fas fa-exclamation-circle mr-1"></i>Unpaid
                        </span>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="p-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Member Information -->
                <div class="space-y-4">
                    <h4 class="text-lg font-medium text-gray-900 border-b pb-2">Member Information</h4>
                    <div class="bg-gray-50 rounded-lg p-4">
                        <div class="space-y-2">
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-600">Name:</span>
                                <span class="text-sm font-medium text-gray-900">{{ $fine->member->name }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-600">Membership ID:</span>
                                <span class="text-sm font-medium text-gray-900">{{ $fine->member->membership_id }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-600">Email:</span>
                                <span class="text-sm font-medium text-gray-900">{{ $fine->member->email }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-600">Phone:</span>
                                <span class="text-sm font-medium text-gray-900">{{ $fine->member->phone }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Book Information -->
                <div class="space-y-4">
                    <h4 class="text-lg font-medium text-gray-900 border-b pb-2">Book Information</h4>
                    <div class="bg-gray-50 rounded-lg p-4">
                        <div class="space-y-2">
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-600">Title:</span>
                                <span class="text-sm font-medium text-gray-900">{{ $fine->borrowing->book->title }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-600">Author:</span>
                                <span class="text-sm font-medium text-gray-900">{{ $fine->borrowing->book->author }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-600">ISBN:</span>
                                <span class="text-sm font-medium text-gray-900">{{ $fine->borrowing->book->isbn }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-600">Shelf Location:</span>
                                <span class="text-sm font-medium text-gray-900">{{ $fine->borrowing->book->shelf_location }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Fine Details -->
            <div class="mt-6 space-y-4">
                <h4 class="text-lg font-medium text-gray-900 border-b pb-2">Fine Details</h4>
                <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                        <div class="text-center">
                            <p class="text-sm text-gray-600">Fine Amount</p>
                            <p class="text-2xl font-bold text-red-600">₱{{ number_format($fine->amount, 2) }}</p>
                        </div>
                        <div class="text-center">
                            <p class="text-sm text-gray-600">Overdue Days</p>
                            <p class="text-2xl font-bold text-orange-600">{{ $fine->overdue_days }}</p>
                        </div>
                        <div class="text-center">
                            <p class="text-sm text-gray-600">Daily Rate</p>
                            <p class="text-2xl font-bold text-blue-600">₱{{ number_format($fine->daily_rate, 2) }}</p>
                        </div>
                        <div class="text-center">
                            <p class="text-sm text-gray-600">Fine Date</p>
                            <p class="text-lg font-bold text-gray-900">{{ $fine->fine_date->format('M d, Y') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment Information -->
            @if ($fine->is_paid)
                <div class="mt-6 space-y-4">
                    <h4 class="text-lg font-medium text-gray-900 border-b pb-2">Payment Information</h4>
                    <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm text-gray-600">Payment Status:</p>
                                <p class="text-lg font-bold text-green-600">Paid</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Payment Date:</p>
                                <p class="text-lg font-bold text-green-600">{{ $fine->paid_date->format('M d, Y') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Notes -->
            @if ($fine->notes)
                <div class="mt-6 space-y-4">
                    <h4 class="text-lg font-medium text-gray-900 border-b pb-2">Notes</h4>
                    <div class="bg-gray-50 rounded-lg p-4">
                        <p class="text-sm text-gray-700">{{ $fine->notes }}</p>
                    </div>
                </div>
            @endif

            <!-- Actions -->
            <div class="mt-6 flex space-x-3">
                <a href="{{ route('fines.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                    <i class="fas fa-list mr-2"></i>
                    Back to List
                </a>
                
                @if (!$fine->is_paid)
                    <form action="{{ route('fines.mark-paid', $fine) }}" method="POST" class="inline" onsubmit="return confirm('Mark this fine as paid?')">
                        @csrf
                        <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700">
                            <i class="fas fa-check mr-2"></i>
                            Mark as Paid
                        </button>
                    </form>
                    
                    <a href="{{ route('fines.edit', $fine) }}" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-yellow-600 hover:bg-yellow-700">
                        <i class="fas fa-edit mr-2"></i>
                        Edit Fine
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

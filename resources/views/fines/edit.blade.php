@extends('layouts.app')

@section('title', 'Edit Fine - Destiny Library System')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Back Navigation -->
    <div class="mb-6">
        <a href="{{ route('fines.index') }}" class="inline-flex items-center text-gray-600 hover:text-gray-900">
            <i class="fas fa-arrow-left mr-2"></i>
            Back to Fines
        </a>
    </div>

    <!-- Edit Fine Form -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 bg-yellow-50">
            <div class="flex items-center">
                <i class="fas fa-edit text-yellow-600 text-xl mr-3"></i>
                <h3 class="text-lg font-semibold text-gray-800">Edit Fine</h3>
            </div>
        </div>
        
        <div class="p-6">
            <!-- Fine Information Display -->
            <div class="bg-gray-50 rounded-lg p-4 mb-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div>
                        <p class="text-sm text-gray-600">Member:</p>
                        <p class="font-medium text-gray-900">{{ $fine->member->name }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Book:</p>
                        <p class="font-medium text-gray-900">{{ $fine->borrowing->book->title }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Fine Amount:</p>
                        <p class="font-bold text-red-600">₱{{ number_format($fine->amount, 2) }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Overdue Days:</p>
                        <p class="font-bold text-orange-600">{{ $fine->overdue_days }} days</p>
                    </div>
                </div>
            </div>

            <!-- Edit Form -->
            <form method="POST" action="{{ route('fines.update', $fine) }}" class="space-y-6">
                @csrf
                @method('PUT')
                
                <div>
                    <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">Notes</label>
                    <textarea id="notes" name="notes" rows="4" 
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"
                              placeholder="Add any notes about this fine...">{{ $fine->notes ?? '' }}</textarea>
                    <p class="mt-1 text-sm text-gray-500">Optional: Add any additional information about this fine.</p>
                </div>
                
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                    <div class="flex items-center">
                        <i class="fas fa-info-circle text-yellow-600 mr-2"></i>
                        <div>
                            <p class="text-sm text-yellow-800">
                                <strong>Note:</strong> Only notes can be edited for unpaid fines. Payment status and amount are automatically calculated.
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="flex justify-end space-x-3">
                    <a href="{{ route('fines.show', $fine) }}" 
                       class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                        Cancel
                    </a>
                    <button type="submit" 
                            class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700">
                        <i class="fas fa-save mr-2"></i>
                        Update Fine
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

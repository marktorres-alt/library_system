@extends('layouts.app')

@section('title', 'My Holds - Destiny Library')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Header -->
    <div class="bg-gradient-to-r from-purple-600 to-blue-600 rounded-lg shadow-lg p-6 mb-6 text-white">
        <div class="flex items-center">
            <h1 class="text-3xl font-bold mb-2">🔖 My Holds</h1>
            <p class="text-purple-100">Manage your book holds and reservations</p>
        </div>
    </div>

    <!-- Current Holds -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4 pb-2 border-b">Active Holds</h2>
        
        @if($holds->count() > 0)
            <div class="space-y-4">
                @foreach($holds as $hold)
                    <div class="border rounded-lg p-4 hover:shadow-md transition-shadow border-purple-200 bg-purple-50">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <h3 class="font-semibold text-gray-900">{{ $hold->book->title }}</h3>
                                <p class="text-sm text-gray-600">{{ $hold->book->author }}</p>
                                <div class="mt-2 flex items-center space-x-4 text-sm">
                                    <span class="text-purple-600">
                                        <i class="fas fa-bookmark mr-1"></i>
                                        Hold Placed: {{ $hold->borrow_date->format('M d, Y') }}
                                    </span>
                                    <span class="text-gray-500">
                                        <i class="fas fa-clock mr-1"></i>
                                        Expires: {{ $hold->expected_return_date->format('M d, Y') }}
                                    </span>
                                </div>
                                <div class="mt-2 text-sm text-purple-600">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    You'll be notified when this book becomes available
                                </div>
                            </div>
                            <div class="flex flex-col space-y-2">
                                <form action="{{ route('borrower.cancel-hold', $hold) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm"
                                            onclick="return confirm('Are you sure you want to cancel this hold?')">
                                        <i class="fas fa-times mr-1"></i>
                                        Cancel
                                    </button>
                                </form>
                                <div class="text-center">
                                    <span class="inline-block px-2 py-1 rounded text-xs font-medium bg-purple-100 text-purple-800">
                                        On Hold
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-8 text-gray-500">
                <i class="fas fa-bookmark text-4xl mb-3"></i>
                <p class="text-lg font-medium">No active holds</p>
                <p class="text-sm mt-2">
                    <a href="{{ route('catalog') }}" class="text-purple-600 hover:text-purple-800 font-medium">
                        Browse the catalog to place holds on books →
                    </a>
                </p>
            </div>
        @endif
    </div>

    <!-- How Holds Work -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4 pb-2 border-b">How Holds Work</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="text-center">
                <div class="text-3xl mb-3">🔖</div>
                <h3 class="font-medium text-gray-900 mb-2">Place a Hold</h3>
                <p class="text-sm text-gray-600">
                    Find a book you want and place a hold if it's currently unavailable
                </p>
            </div>
            <div class="text-center">
                <div class="text-3xl mb-3">📧</div>
                <h3 class="font-medium text-gray-900 mb-2">Get Notified</h3>
                <p class="text-sm text-gray-600">
                    We'll notify you when the book becomes available for pickup
                </p>
            </div>
            <div class="text-center">
                <div class="text-3xl mb-3">📚</div>
                <h3 class="font-medium text-gray-900 mb-2">Pick Up</h3>
                <p class="text-sm text-gray-600">
                    Visit the library to pick up your held book within the notification period
                </p>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    @if($holds->hasPages())
        <div class="mt-6">
            {{ $holds->links() }}
        </div>
    @endif
</div>
@endsection

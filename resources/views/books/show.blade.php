@extends('layouts.app')

@section('title', $book->title)

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="md:flex md:items-center md:justify-between mb-6">
        <div class="flex-1 min-w-0">
            <h1 class="text-2xl font-bold text-gray-900">{{ $book->title }}</h1>
            <p class="mt-1 text-sm text-gray-500">by {{ $book->author }}</p>
        </div>
        <div class="mt-4 flex md:mt-0 md:ml-4 space-x-3">
            <a href="{{ route('books.index') }}" 
               class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                ← Back to Books
            </a>
            <a href="{{ route('books.edit', $book) }}" 
               class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                ✏️ Edit Book
            </a>
        </div>
    </div>

    <div class="bg-white shadow rounded-lg overflow-hidden">
        <div class="grid grid-cols-1 lg:grid-cols-3">
            <!-- Book Cover -->
            <div class="lg:col-span-1 p-6 bg-gray-50">
                <div class="aspect-w-3 aspect-h-4">
                    <img src="{{ $book->cover_image ? asset('storage/covers/' . $book->cover_image) : 'https://via.placeholder.com/300x400?text=No+Cover' }}" 
                         alt="{{ $book->title }}" 
                         class="w-full h-96 object-cover rounded-lg shadow-lg">
                </div>
                
                <!-- Quick Stats -->
                <div class="mt-6 space-y-3">
                    <div class="flex justify-between items-center p-3 bg-white rounded-lg">
                        <span class="text-sm text-gray-500">Total Quantity</span>
                        <span class="font-semibold text-gray-900">{{ $book->quantity }}</span>
                    </div>
                    <div class="flex justify-between items-center p-3 bg-white rounded-lg">
                        <span class="text-sm text-gray-500">Available</span>
                        <span class="font-semibold text-green-600">{{ $book->available_quantity }}</span>
                    </div>
                    <div class="flex justify-between items-center p-3 bg-white rounded-lg">
                        <span class="text-sm text-gray-500">Borrowed</span>
                        <span class="font-semibold text-blue-600">{{ $book->borrowed_count }}</span>
                    </div>
                </div>
                
                <!-- Status Badge -->
                <div class="mt-4">
                    <span class="inline-flex items-center px-3 py-2 rounded-full text-sm font-medium w-full justify-center {{ $book->isAvailable() ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        <i class="fas {{ $book->isAvailable() ? 'fa-check-circle' : 'fa-times-circle' }} mr-2"></i>
                        {{ $book->isAvailable() ? 'Available' : 'Unavailable' }}
                    </span>
                </div>
            </div>

            <!-- Book Details -->
            <div class="lg:col-span-2 p-6">
                <div class="space-y-6">
                    <!-- Basic Information -->
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900 mb-4">Book Information</h2>
                        <dl class="grid grid-cols-1 gap-x-4 gap-y-3 sm:grid-cols-2">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Title</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $book->title }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Author</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $book->author }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">ISBN</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $book->isbn }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Publisher</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $book->publisher }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Publication Year</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $book->year }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Genre</dt>
                                <dd class="mt-1 text-sm text-gray-900">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        {{ $book->genre }}
                                    </span>
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Shelf Location</dt>
                                <dd class="mt-1 text-sm text-gray-900">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                        📍 {{ $book->shelf_location }}
                                    </span>
                                </dd>
                            </div>
                        </dl>
                    </div>

                    <!-- Borrowing Statistics -->
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900 mb-4">Borrowing Statistics</h2>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div class="bg-blue-50 p-4 rounded-lg text-center">
                                <div class="text-2xl font-bold text-blue-600">{{ $book->borrowings()->count() }}</div>
                                <div class="text-sm text-blue-900">Total Borrowings</div>
                            </div>
                            <div class="bg-green-50 p-4 rounded-lg text-center">
                                <div class="text-2xl font-bold text-green-600">{{ $book->available_quantity }}</div>
                                <div class="text-sm text-green-900">Available Now</div>
                            </div>
                            <div class="bg-orange-50 p-4 rounded-lg text-center">
                                <div class="text-2xl font-bold text-orange-600">{{ $book->borrowed_count }}</div>
                                <div class="text-sm text-orange-900">Currently Borrowed</div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Borrowings -->
                    @if ($book->borrowings()->count() > 0)
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900 mb-4">Recent Borrowings</h2>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Member</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Borrowed Date</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Due Date</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach ($book->borrowings()->latest()->take(5)->get() as $borrowing)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ $borrowing->user ? $borrowing->user->name : 'Unknown' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $borrowing->borrowed_at ? $borrowing->borrowed_at->format('M d, Y') : 'N/A' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $borrowing->due_date ? $borrowing->due_date->format('M d, Y') : 'N/A' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $borrowing->status === 'borrowed' ? 'bg-orange-100 text-orange-800' : 'bg-green-100 text-green-800' }}">
                                                {{ ucfirst($borrowing->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @if ($book->borrowings()->count() > 5)
                        <div class="mt-3 text-center">
                            <a href="#" class="text-sm text-blue-600 hover:text-blue-500">View all borrowings</a>
                        </div>
                        @endif
                    </div>
                    @endif

                    <!-- Actions -->
                    <div class="border-t pt-6">
                        <div class="flex justify-between">
                            <div>
                                @if ($book->isAvailable())
                                    <button class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                                        📚 Borrow Book
                                    </button>
                                @else
                                    <button disabled class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-500 bg-gray-100 cursor-not-allowed">
                                        📚 Not Available
                                    </button>
                                @endif
                            </div>
                            <div class="space-x-3">
                                <form action="{{ route('books.destroy', $book) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this book?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="inline-flex items-center px-4 py-2 border border-red-300 rounded-md shadow-sm text-sm font-medium text-red-700 bg-red-50 hover:bg-red-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                        🗑️ Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

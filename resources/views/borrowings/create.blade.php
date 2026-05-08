@extends('layouts.app')

@section('title', 'New Borrowing')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="md:flex md:items-center md:justify-between mb-6">
        <div class="flex-1 min-w-0">
            <h1 class="text-2xl font-bold text-gray-900">New Book Borrowing</h1>
        </div>
        <div class="mt-4 flex md:mt-0 md:ml-4">
            <a href="{{ route('borrowings.index') }}" 
               class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                ← Back to Borrowings
            </a>
        </div>
    </div>

    <div class="bg-white shadow rounded-lg">
        <form class="space-y-6" method="POST" action="{{ route('borrowings.store') }}">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="member_id" class="block text-sm font-medium text-gray-700">Member *</label>
                    <div class="mt-1">
                        <select id="member_id" name="member_id" required
                                class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                            <option value="">Select Member</option>
                            @foreach($members as $member)
                                <option value="{{ $member->id }}" {{ old('member_id') == $member->id ? 'selected' : '' }}>
                                    {{ $member->name }} ({{ $member->membership_id }})
                                    @if(!$member->isActive())
                                        - INACTIVE
                                    @endif
                                </option>
                            @endforeach
                        </select>
                        @error('member_id')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="book_id" class="block text-sm font-medium text-gray-700">Book *</label>
                    <div class="mt-1">
                        <select id="book_id" name="book_id" required
                                class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                            <option value="">Select Book</option>
                            @foreach($books as $book)
                                <option value="{{ $book->id }}" {{ old('book_id') == $book->id ? 'selected' : '' }}>
                                    {{ $book->title }} by {{ $book->author }}
                                    ({{ $book->available_quantity }}/{{ $book->quantity }} available)
                                </option>
                            @endforeach
                        </select>
                        @error('book_id')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="md:col-span-2">
                    <label for="expected_return_date" class="block text-sm font-medium text-gray-700">Expected Return Date *</label>
                    <div class="mt-1">
                        <input id="expected_return_date" name="expected_return_date" type="date" required
                               min="{{ now()->addDay()->format('Y-m-d') }}"
                               class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                               value="{{ old('expected_return_date') }}">
                        @error('expected_return_date')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-xs text-gray-500">Must be at least 1 day from today</p>
                    </div>
                </div>
            </div>

            <div class="flex justify-end pt-6">
                <button type="submit"
                        class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    📖 Borrow Book
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

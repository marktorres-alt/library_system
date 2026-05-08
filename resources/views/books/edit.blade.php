@extends('layouts.app')

@section('title', 'Edit Book')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="md:flex md:items-center md:justify-between mb-6">
        <div class="flex-1 min-w-0">
            <h1 class="text-2xl font-bold text-gray-900">Edit Book</h1>
            <p class="mt-1 text-sm text-gray-500">Update book information</p>
        </div>
        <div class="mt-4 flex md:mt-0 md:ml-4">
            <a href="{{ route('books.index') }}" 
               class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                ← Back to Books
            </a>
        </div>
    </div>

    <div class="bg-white shadow rounded-lg">
        <form class="space-y-6" method="POST" action="{{ route('books.update', $book) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700">Title *</label>
                    <div class="mt-1">
                        <input id="title" name="title" type="text" required
                               class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                               value="{{ old('title', $book->title) }}">
                        @error('title')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="author" class="block text-sm font-medium text-gray-700">Author *</label>
                    <div class="mt-1">
                        <input id="author" name="author" type="text" required
                               class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                               value="{{ old('author', $book->author) }}">
                        @error('author')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="isbn" class="block text-sm font-medium text-gray-700">ISBN *</label>
                    <div class="mt-1">
                        <input id="isbn" name="isbn" type="text" required
                               class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                               value="{{ old('isbn', $book->isbn) }}">
                        @error('isbn')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="publisher" class="block text-sm font-medium text-gray-700">Publisher *</label>
                    <div class="mt-1">
                        <input id="publisher" name="publisher" type="text" required
                               class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                               value="{{ old('publisher', $book->publisher) }}">
                        @error('publisher')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="year" class="block text-sm font-medium text-gray-700">Publication Year *</label>
                    <div class="mt-1">
                        <input id="year" name="year" type="number" min="1900" max="{{ date('Y') }}" required
                               class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                               value="{{ old('year', $book->year) }}">
                        @error('year')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="genre" class="block text-sm font-medium text-gray-700">Genre *</label>
                    <div class="mt-1">
                        <input id="genre" name="genre" type="text" required
                               class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                               value="{{ old('genre', $book->genre) }}"
                               placeholder="e.g., Fiction, Non-Fiction, Science, History">
                        @error('genre')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="quantity" class="block text-sm font-medium text-gray-700">Total Quantity *</label>
                    <div class="mt-1">
                        <input id="quantity" name="quantity" type="number" min="1" required
                               class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                               value="{{ old('quantity', $book->quantity) }}">
                        @error('quantity')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="shelf_location" class="block text-sm font-medium text-gray-700">Shelf Location *</label>
                    <div class="mt-1">
                        <input id="shelf_location" name="shelf_location" type="text" required
                               class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                               value="{{ old('shelf_location', $book->shelf_location) }}"
                               placeholder="e.g., A1-101, B2-205">
                        @error('shelf_location')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div>
                <label for="cover_image" class="block text-sm font-medium text-gray-700">Cover Image</label>
                <div class="mt-1 flex items-center space-x-4">
                    <div class="flex-shrink-0">
                        <img id="preview" class="h-16 w-12 object-cover rounded" 
                             src="{{ $book->cover_image ? asset('storage/covers/' . $book->cover_image) : 'https://via.placeholder.com/48x64?text=Cover' }}" 
                             alt="Cover preview">
                    </div>
                    <div class="flex-1">
                        <input id="cover_image" name="cover_image" type="file" accept="image/*"
                               class="block w-full text-sm text-gray-900 border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                               onchange="document.getElementById('preview').src = window.URL.createObjectURL(this.files[0])">
                        @error('cover_image')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-xs text-gray-500">JPEG, PNG, JPG, GIF up to 2MB. Leave empty to keep current image.</p>
                    </div>
                </div>
            </div>

            <!-- Book Statistics -->
            <div class="bg-gray-50 p-4 rounded-lg">
                <h3 class="text-sm font-medium text-gray-900 mb-2">Current Status</h3>
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <span class="text-gray-500">Total Quantity:</span>
                        <span class="font-medium text-gray-900 ml-2">{{ $book->quantity }}</span>
                    </div>
                    <div>
                        <span class="text-gray-500">Available:</span>
                        <span class="font-medium text-green-600 ml-2">{{ $book->available_quantity }}</span>
                    </div>
                    <div>
                        <span class="text-gray-500">Borrowed:</span>
                        <span class="font-medium text-blue-600 ml-2">{{ $book->borrowed_count }}</span>
                    </div>
                    <div>
                        <span class="text-gray-500">Status:</span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ml-2 {{ $book->isAvailable() ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $book->isAvailable() ? 'Available' : 'Unavailable' }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="flex justify-between pt-6">
                <a href="{{ route('books.show', $book) }}" 
                   class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    View Book
                </a>
                <div class="space-x-3">
                    <button type="submit"
                            class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        💾 Update Book
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

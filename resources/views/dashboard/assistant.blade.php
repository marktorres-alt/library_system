@extends('layouts.app')

@section('title', 'Assistant Dashboard - Destiny Library')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Header Section -->
    <div class="bg-gradient-to-r from-blue-800 to-blue-600 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold">Welcome, Assistant Librarian</h1>
                    <p class="mt-2 text-blue-100">Manage daily library operations efficiently</p>
                </div>
                <div class="text-right">
                    <div class="text-sm text-blue-100">{{ now()->format('l, F j, Y') }}</div>
                    <div class="text-2xl font-semibold">{{ auth()->user()->name }}</div>
                    <div class="text-sm text-blue-200">{{ now()->format('g:i A') }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Summary -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <div class="bg-blue-50 border-l-4 border-blue-400 p-4 rounded-lg">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-info-circle text-blue-400 text-xl"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-blue-700">
                        <strong>Today's Summary:</strong> You have access to book catalog viewing, borrowing operations, and returns processing. Focus on providing excellent service to library members.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Simple Stat Cards -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Available Books -->
            <div class="bg-white rounded-lg shadow-lg p-6 border-l-4 border-green-500 hover:shadow-xl transition-shadow duration-300">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-book text-green-600 text-xl"></i>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Available Books</p>
                        <p class="text-2xl font-bold text-gray-900">{{ App\Models\Book::where('available_quantity', '>', 0)->count() }}</p>
                    </div>
                </div>
            </div>

            <!-- Borrowed Today -->
            <div class="bg-white rounded-lg shadow-lg p-6 border-l-4 border-blue-500 hover:shadow-xl transition-shadow duration-300">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-hand-holding text-blue-600 text-xl"></i>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Borrowed Today</p>
                        <p class="text-2xl font-bold text-gray-900">{{ App\Models\Borrowing::whereDate('borrowed_at', today())->count() }}</p>
                    </div>
                </div>
            </div>

            <!-- Returned Today -->
            <div class="bg-white rounded-lg shadow-lg p-6 border-l-4 border-amber-500 hover:shadow-xl transition-shadow duration-300">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 bg-amber-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-undo text-amber-600 text-xl"></i>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Returned Today</p>
                        <p class="text-2xl font-bold text-gray-900">{{ App\Models\Borrowing::whereDate('returned_at', today())->count() }}</p>
                    </div>
                </div>
            </div>

            <!-- Overdue Books -->
            <div class="bg-white rounded-lg shadow-lg p-6 border-l-4 border-red-500 hover:shadow-xl transition-shadow duration-300">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                        </div>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-500">Overdue Books</p>
                        <p class="text-2xl font-bold text-gray-900">{{ App\Models\Borrowing::where('status', 'overdue')->count() }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Allowed Modules Only -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            
            <!-- View Books Module -->
            <div class="bg-white rounded-lg shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 border border-gray-200">
                <div class="p-6">
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-book-open text-blue-600"></i>
                        </div>
                        <h3 class="ml-3 text-lg font-semibold text-gray-900">View Books</h3>
                    </div>
                    
                    <p class="text-gray-600 mb-6">Search and browse the library catalog to check book availability</p>
                    
                    <div class="space-y-3">
                        <a href="{{ route('assistant.catalog') }}" 
                           class="block w-full text-left px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200">
                            <i class="fas fa-search mr-2"></i>Browse Catalog
                        </a>
                        <a href="{{ route('assistant.catalog.search') }}" 
                           class="block w-full text-left px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors duration-200">
                            <i class="fas fa-filter mr-2"></i>Search Books
                        </a>
                    </div>
                    
                    <div class="mt-4 p-3 bg-blue-50 rounded-lg">
                        <p class="text-xs text-blue-700">
                            <i class="fas fa-info-circle mr-1"></i>
                            You can search books and view availability but cannot edit or delete.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Borrow Book Module -->
            <div class="bg-white rounded-lg shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 border border-gray-200">
                <div class="p-6">
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-hand-holding text-green-600"></i>
                        </div>
                        <h3 class="ml-3 text-lg font-semibold text-gray-900">Borrow Book</h3>
                    </div>
                    
                    <p class="text-gray-600 mb-6">Process book borrowing for library members</p>
                    
                    <div class="space-y-3">
                        <a href="{{ route('assistant.borrow.create') }}" 
                           class="block w-full text-left px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors duration-200">
                            <i class="fas fa-plus mr-2"></i>New Borrowing
                        </a>
                        <a href="{{ route('assistant.returns') }}" 
                           class="block w-full text-left px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors duration-200">
                            <i class="fas fa-list mr-2"></i>View Borrowings
                        </a>
                    </div>
                    
                    <div class="mt-4 p-3 bg-green-50 rounded-lg">
                        <p class="text-xs text-green-700">
                            <i class="fas fa-info-circle mr-1"></i>
                            Select member and book to process borrowing transactions.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Return Book Module -->
            <div class="bg-white rounded-lg shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 border border-gray-200">
                <div class="p-6">
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 bg-amber-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-undo text-amber-600"></i>
                        </div>
                        <h3 class="ml-3 text-lg font-semibold text-gray-900">Return Book</h3>
                    </div>
                    
                    <p class="text-gray-600 mb-6">Process book returns and check overdue status</p>
                    
                    <div class="space-y-3">
                        <a href="{{ route('assistant.returns') }}" 
                           class="block w-full text-left px-4 py-2 bg-amber-600 text-white rounded-lg hover:bg-amber-700 transition-colors duration-200">
                            <i class="fas fa-undo mr-2"></i>Process Returns
                        </a>
                        <a href="{{ route('assistant.returns') }}" 
                           class="block w-full text-left px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors duration-200">
                            <i class="fas fa-exclamation-triangle mr-2"></i>Check Overdue
                        </a>
                    </div>
                    
                    <div class="mt-4 p-3 bg-amber-50 rounded-lg">
                        <p class="text-xs text-amber-700">
                            <i class="fas fa-info-circle mr-1"></i>
                            Process returns and see fine calculations for overdue books.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Restricted Features Notice -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-8">
        <div class="bg-gray-100 rounded-lg p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">
                <i class="fas fa-lock text-gray-600 mr-2"></i>
                Assistant Role Limitations
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="flex items-center text-red-600">
                    <i class="fas fa-times-circle mr-2"></i>
                    <span class="text-sm">No User Management</span>
                </div>
                <div class="flex items-center text-red-600">
                    <i class="fas fa-times-circle mr-2"></i>
                    <span class="text-sm">No Reports & Analytics</span>
                </div>
                <div class="flex items-center text-red-600">
                    <i class="fas fa-times-circle mr-2"></i>
                    <span class="text-sm">No System Settings</span>
                </div>
                <div class="flex items-center text-red-600">
                    <i class="fas fa-times-circle mr-2"></i>
                    <span class="text-sm">No Full CRUD Controls</span>
                </div>
            </div>
            <p class="mt-4 text-sm text-gray-600">
                For advanced features, please contact your librarian administrator.
            </p>
        </div>
    </div>
</div>

<style>
    .hover-lift {
        transition: all 0.3s ease;
    }
    .hover-lift:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }
</style>
@endsection

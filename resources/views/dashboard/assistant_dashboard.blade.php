@extends('layouts.app')

@section('title', 'Assistant Dashboard - Destiny Library')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Header Section -->
    <div class="bg-gradient-to-r from-purple-600 to-purple-800 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold">Welcome, Assistant</h1>
                    <p class="mt-2 text-purple-100">Help manage daily library operations efficiently</p>
                </div>
                <div class="text-right">
                    <div class="text-sm text-purple-100">{{ now()->format('l, F j, Y') }}</div>
                    <div class="text-2xl font-semibold">{{ auth()->user()->name }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats Section -->
    <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12 py-10">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Today's Borrowings -->
            <div class="bg-white rounded-xl shadow-lg p-8 border-l-4 border-blue-500 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-16 h-16 bg-blue-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-handshake text-blue-600 text-2xl"></i>
                        </div>
                    </div>
                    <div class="ml-6 flex-1">
                        <p class="text-base font-semibold text-gray-600 mb-1">Today's Borrowings</p>
                        <p class="text-3xl font-bold text-gray-900">{{ $todayBorrowings ?? 0 }}</p>
                    </div>
                </div>
            </div>

            <!-- Active Borrowings -->
            <div class="bg-white rounded-xl shadow-lg p-8 border-l-4 border-green-500 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-16 h-16 bg-green-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-book-reader text-green-600 text-2xl"></i>
                        </div>
                    </div>
                    <div class="ml-6 flex-1">
                        <p class="text-base font-semibold text-gray-600 mb-1">Active Borrowings</p>
                        <p class="text-3xl font-bold text-gray-900">{{ $activeBorrowings ?? 0 }}</p>
                    </div>
                </div>
            </div>

            <!-- Available Books -->
            <div class="bg-white rounded-xl shadow-lg p-8 border-l-4 border-yellow-500 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-16 h-16 bg-yellow-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-books text-yellow-600 text-2xl"></i>
                        </div>
                    </div>
                    <div class="ml-6 flex-1">
                        <p class="text-base font-semibold text-gray-600 mb-1">Available Books</p>
                        <p class="text-3xl font-bold text-gray-900">{{ $availableBooks ?? 0 }}</p>
                    </div>
                </div>
            </div>

            <!-- Recent Members -->
            <div class="bg-white rounded-xl shadow-lg p-8 border-l-4 border-purple-500 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-16 h-16 bg-purple-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-users text-purple-600 text-2xl"></i>
                        </div>
                    </div>
                    <div class="ml-6 flex-1">
                        <p class="text-base font-semibold text-gray-600 mb-1">Recent Members</p>
                        <p class="text-3xl font-bold text-gray-900">{{ $recentMembers->count() ?? 0 }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions Section -->
    <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12 pb-12">
        <div class="bg-white rounded-xl shadow-lg p-8">
            <div class="text-center mb-6">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">Quick Actions</h2>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <a href="{{ route('assistant.dashboard') }}" 
                   class="block w-full text-left px-5 py-3 bg-purple-600 text-white rounded-xl hover:bg-purple-700 transition-colors duration-200 text-base font-medium">
                    <i class="fas fa-book mr-3"></i>View Books
                </a>
                <a href="{{ route('assistant.members.index') }}" 
                   class="block w-full text-left px-5 py-3 bg-green-600 text-white rounded-xl hover:bg-green-700 transition-colors duration-200 text-base font-medium">
                    <i class="fas fa-users mr-3"></i>View Members
                </a>
                <a href="{{ route('borrowings.create') }}" 
                   class="block w-full text-left px-5 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition-colors duration-200 text-base font-medium">
                    <i class="fas fa-plus mr-3"></i>New Borrowing
                </a>
                <a href="{{ route('borrowings.index') }}" 
                   class="block w-full text-left px-5 py-3 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-colors duration-200 text-base font-medium">
                    <i class="fas fa-list mr-3"></i>View All Borrowings
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

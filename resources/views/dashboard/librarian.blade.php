@extends('layouts.app')

@section('title', 'Librarian Dashboard - Destiny Library')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Header Section -->
    <div class="bg-gradient-to-r from-blue-900 to-blue-700 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold">Welcome, Librarian</h1>
                    <p class="mt-2 text-blue-100">Manage your library efficiently with powerful tools</p>
                </div>
                <div class="text-right">
                    <div class="text-sm text-blue-100">{{ now()->format('l, F j, Y') }}</div>
                    <div class="text-2xl font-semibold">{{ auth()->user()->name }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats Section -->
    <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12 py-12">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6">
            <!-- Total Books -->
            <div class="bg-white rounded-xl shadow-lg p-8 border-l-4 border-blue-500 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-16 h-16 bg-blue-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-book text-blue-600 text-2xl"></i>
                        </div>
                    </div>
                    <div class="ml-6 flex-1">
                        <p class="text-base font-semibold text-gray-600 mb-1">Total Books</p>
                        <p class="text-3xl font-bold text-gray-900">{{ App\Models\Book::count() }}</p>
                    </div>
                </div>
            </div>

            <!-- Total Members -->
            <div class="bg-white rounded-xl shadow-lg p-8 border-l-4 border-green-500 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-16 h-16 bg-green-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-users text-green-600 text-2xl"></i>
                        </div>
                    </div>
                    <div class="ml-6 flex-1">
                        <p class="text-base font-semibold text-gray-600 mb-1">Total Members</p>
                        <p class="text-3xl font-bold text-gray-900">{{ App\Models\Member::count() }}</p>
                    </div>
                </div>
            </div>

            <!-- Active Borrows -->
            <div class="bg-white rounded-xl shadow-lg p-8 border-l-4 border-yellow-500 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-16 h-16 bg-yellow-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-exchange-alt text-yellow-600 text-2xl"></i>
                        </div>
                    </div>
                    <div class="ml-6 flex-1">
                        <p class="text-base font-semibold text-gray-600 mb-1">Active Borrows</p>
                        <p class="text-3xl font-bold text-gray-900">{{ App\Models\Borrowing::where('status', 'borrowed')->count() }}</p>
                    </div>
                </div>
            </div>

            <!-- Overdue Books -->
            <div class="bg-white rounded-xl shadow-lg p-8 border-l-4 border-red-500 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-16 h-16 bg-red-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-exclamation-triangle text-red-600 text-2xl"></i>
                        </div>
                    </div>
                    <div class="ml-6 flex-1">
                        <p class="text-base font-semibold text-gray-600 mb-1">Overdue Books</p>
                        <p class="text-3xl font-bold text-gray-900">{{ App\Models\Borrowing::where('status', 'overdue')->count() }}</p>
                    </div>
                </div>
            </div>

            <!-- Total Fines -->
            <div class="bg-white rounded-xl shadow-lg p-8 border-l-4 border-amber-500 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-16 h-16 bg-amber-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-dollar-sign text-amber-600 text-2xl"></i>
                        </div>
                    </div>
                    <div class="ml-6 flex-1">
                        <p class="text-base font-semibold text-gray-600 mb-1">Total Fines</p>
                        <p class="text-3xl font-bold text-gray-900">₱{{ number_format(App\Models\Fine::sum('amount'), 2) }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Module Navigation Cards -->
    <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12 pb-12">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            
            <!-- Book Management Card -->
            <div class="bg-white rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 border border-gray-200">
                <div class="p-8">
                    <div class="flex items-center mb-6">
                        <div class="w-16 h-16 bg-blue-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-book text-blue-600 text-2xl"></i>
                        </div>
                        <h3 class="ml-4 text-xl font-semibold text-gray-900">Book Management</h3>
                    </div>
                    
                    <p class="text-gray-600 mb-8 text-base leading-relaxed">Add, edit, and manage your library's book collection</p>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <a href="{{ route('books.create') }}" 
                           class="block w-full text-left px-5 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition-colors duration-200 text-base font-medium">
                            <i class="fas fa-plus mr-3"></i>Add Book
                        </a>
                        <a href="{{ route('books.index') }}" 
                           class="block w-full text-left px-5 py-3 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-colors duration-200 text-base font-medium">
                            <i class="fas fa-list mr-3"></i>View Books
                        </a>
                        <a href="{{ route('books.index') }}" 
                           class="block w-full text-left px-5 py-3 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-colors duration-200 text-base font-medium">
                            <i class="fas fa-edit mr-3"></i>Edit/Delete
                        </a>
                    </div>
                    </div>
                </div>
            </div>

            <!-- Member Management Card -->
            <div class="bg-white rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 border border-gray-200">
                <div class="p-8">
                    <div class="flex items-center mb-6">
                        <div class="w-16 h-16 bg-green-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-users text-green-600 text-2xl"></i>
                        </div>
                        <h3 class="ml-4 text-xl font-semibold text-gray-900">Member Management</h3>
                    </div>
                    
                    <p class="text-gray-600 mb-8 text-base leading-relaxed">Manage library members and track their borrowing history</p>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <a href="{{ route('members.create') }}" 
                           class="block w-full text-left px-5 py-3 bg-green-600 text-white rounded-xl hover:bg-green-700 transition-colors duration-200 text-base font-medium">
                            <i class="fas fa-user-plus mr-3"></i>Add Member
                        </a>
                        <a href="{{ route('members.index') }}" 
                           class="block w-full text-left px-5 py-3 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-colors duration-200 text-base font-medium">
                            <i class="fas fa-users mr-3"></i>View Members
                        </a>
                    </div>
                </div>
            </div>

            <!-- Borrowing System Card -->
            <div class="bg-white rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 border border-gray-200">
                <div class="p-8">
                    <div class="flex items-center mb-6">
                        <div class="w-16 h-16 bg-yellow-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-exchange-alt text-yellow-600 text-2xl"></i>
                        </div>
                        <h3 class="ml-4 text-xl font-semibold text-gray-900">Borrowing System</h3>
                    </div>
                    
                    <p class="text-gray-600 mb-8 text-base leading-relaxed">Process book loans and returns efficiently</p>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <a href="{{ route('borrowings.create') }}" 
                           class="block w-full text-left px-5 py-3 bg-yellow-600 text-white rounded-xl hover:bg-yellow-700 transition-colors duration-200 text-base font-medium">
                            <i class="fas fa-plus mr-3"></i>New Borrowing
                        </a>
                        <a href="{{ route('borrowings.index') }}" 
                           class="block w-full text-left px-5 py-3 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-colors duration-200 text-base font-medium">
                            <i class="fas fa-list mr-3"></i>View Borrowings
                        </a>
                        <a href="{{ route('borrowings.index') }}" 
                           class="block w-full text-left px-5 py-3 bg-amber-100 text-amber-700 rounded-xl hover:bg-amber-200 transition-colors duration-200 text-base font-medium">
                            <i class="fas fa-undo mr-3"></i>Return Book
                        </a>
                    </div>
                </div>
            </div>

            <!-- Overdue & Fines Card -->
            <div class="bg-white rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 border border-gray-200">
                <div class="p-8">
                    <div class="flex items-center mb-6">
                        <div class="w-16 h-16 bg-amber-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-dollar-sign text-amber-600 text-2xl"></i>
                        </div>
                        <h3 class="ml-4 text-xl font-semibold text-gray-900">Overdue & Fines</h3>
                    </div>
                    
                    <p class="text-gray-600 mb-8 text-base leading-relaxed">Monitor overdue books and manage fine payments</p>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <a href="{{ route('borrowings.overdue') }}" 
                           class="block w-full text-left px-5 py-3 bg-red-600 text-white rounded-xl hover:bg-red-700 transition-colors duration-200 text-base font-medium">
                            <i class="fas fa-exclamation-triangle mr-3"></i>Overdue Books
                        </a>
                        <a href="{{ route('fines.index') }}" 
                           class="block w-full text-left px-5 py-3 bg-amber-600 text-white rounded-xl hover:bg-amber-700 transition-colors duration-200 text-base font-medium">
                            <i class="fas fa-calculator mr-3"></i>Fine Management
                        </a>
                        <a href="{{ route('reports.fines') }}" 
                           class="block w-full text-left px-5 py-3 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-colors duration-200 text-base font-medium">
                            <i class="fas fa-chart-line mr-3"></i>Fine Reports
                        </a>
                    </div>
                </div>
            </div>

            <!-- Reports Card -->
            <div class="bg-white rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 border border-gray-200">
                <div class="p-8">
                    <div class="flex items-center mb-6">
                        <div class="w-16 h-16 bg-purple-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-chart-bar text-purple-600 text-2xl"></i>
                        </div>
                        <h3 class="ml-4 text-xl font-semibold text-gray-900">Reports</h3>
                    </div>
                    
                    <p class="text-gray-600 mb-8 text-base leading-relaxed">Generate comprehensive reports with CSV export</p>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <a href="{{ route('reports.index') }}" 
                           class="block w-full text-left px-5 py-3 bg-purple-600 text-white rounded-xl hover:bg-purple-700 transition-colors duration-200 text-base font-medium">
                            <i class="fas fa-chart-line mr-3"></i>Dashboard
                        </a>
                        <a href="{{ route('reports.books') }}" 
                           class="block w-full text-left px-5 py-3 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-colors duration-200 text-base font-medium">
                            <i class="fas fa-book mr-3"></i>Books Report
                        </a>
                        <a href="{{ route('reports.members') }}" 
                           class="block w-full text-left px-5 py-3 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-colors duration-200 text-base font-medium">
                            <i class="fas fa-users mr-3"></i>Members Report
                        </a>
                        <a href="{{ route('reports.borrowings') }}" 
                           class="block w-full text-left px-5 py-3 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-colors duration-200 text-base font-medium">
                            <i class="fas fa-exchange-alt mr-3"></i>Borrowings Report
                        </a>
                        <a href="{{ route('reports.fines') }}" 
                           class="block w-full text-left px-5 py-3 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-colors duration-200 text-base font-medium">
                            <i class="fas fa-dollar-sign mr-3"></i>Fines Report
                        </a>
                    </div>
            <!-- User Management Card -->
            <div class="bg-white rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 border border-gray-200">
                <div class="p-8">
                    <div class="flex items-center mb-6">
                        <div class="w-16 h-16 bg-indigo-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-users-cog text-indigo-600 text-2xl"></i>
                        </div>
                        <h3 class="ml-4 text-xl font-semibold text-gray-900">User Management</h3>
                    </div>
                    
                    <p class="text-gray-600 mb-8 text-base leading-relaxed">Manage system users and permissions</p>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <a href="{{ route('users.index') }}" 
                           class="block w-full text-left px-5 py-3 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 transition-colors duration-200 text-base font-medium">
                            <i class="fas fa-users-cog mr-3"></i>Manage Users
                        </a>
                        <a href="{{ route('users.create') }}" 
                           class="block w-full text-left px-5 py-3 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-colors duration-200 text-base font-medium">
                            <i class="fas fa-user-plus mr-3"></i>Add User
                        </a>
                    </div>
                        <a href="{{ route('users.index') }}" 
                           class="block w-full text-left px-5 py-3 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-colors duration-200 text-base font-medium">
                            <i class="fas fa-user-shield mr-3"></i>Permissions
                        </a>
                    </div>
                </div>
            </div>

            <!-- Module Navigation Cards -->
            <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12 pb-12">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    
                    <!-- Book Management Card -->
                    <div class="bg-white rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 border border-gray-200">
                        <div class="p-8">
                            <div class="flex items-center mb-6">
                                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                                    <i class="fas fa-book text-blue-600 text-xl"></i>
                                </div>
                                <h3 class="ml-4 text-xl font-semibold text-gray-900">Book Management</h3>
                            </div>
                            
                            <p class="text-gray-600 mb-8 text-base leading-relaxed">Process book loans and returns efficiently</p>
                            
                            <div class="space-y-4">
                                <a href="{{ route('borrowings.create') }}" 
                                   class="block w-full text-left px-5 py-3 bg-yellow-600 text-white rounded-xl hover:bg-yellow-700 transition-colors duration-200 text-base font-medium">
                                    <i class="fas fa-plus mr-3"></i>New Borrowing
                                </a>
                                <a href="{{ route('borrowings.index') }}" 
                                   class="block w-full text-left px-5 py-3 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-colors duration-200 text-base font-medium">
                                    <i class="fas fa-list mr-3"></i>View Borrowings
                                </a>
                                <a href="{{ route('borrowings.index') }}" 
                                   class="block w-full text-left px-5 py-3 bg-amber-100 text-amber-700 rounded-xl hover:bg-amber-200 transition-colors duration-200 text-base font-medium">
                                    <i class="fas fa-undo mr-3"></i>Return Book
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Member Management Card -->
                    <div class="bg-white rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 border border-gray-200">
                        <div class="p-8">
                            <div class="flex items-center mb-6">
                                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                                    <i class="fas fa-users text-green-600 text-xl"></i>
                                </div>
                                <h3 class="ml-4 text-xl font-semibold text-gray-900">Member Management</h3>
                            </div>
                            
                            <p class="text-gray-600 mb-8 text-base leading-relaxed">Manage library members and track their borrowing history</p>
                            
                            <div class="space-y-4">
                                <a href="{{ route('members.create') }}" 
                                   class="block w-full text-left px-5 py-3 bg-green-600 text-white rounded-xl hover:bg-green-700 transition-colors duration-200 text-base font-medium">
                                    <i class="fas fa-user-plus mr-3"></i>Add Member
                                </a>
                                <a href="{{ route('members.index') }}" 
                                   class="block w-full text-left px-5 py-3 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-colors duration-200 text-base font-medium">
                                    <i class="fas fa-users mr-3"></i>View Members
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Borrowing System Card -->
                    <div class="bg-white rounded-lg shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 border border-gray-200">
                        <div class="p-6">
                            <div class="flex items-center mb-4">
                                <div class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-exchange-alt text-yellow-600"></i>
                                </div>
                                <h3 class="ml-3 text-lg font-semibold text-gray-900">Borrowing System</h3>
                            </div>
                            
                            <p class="text-gray-600 mb-6">Handle book borrowing and returns</p>
                            
                            <div class="space-y-3">
                                <a href="{{ route('borrowings.create') }}" 
                                   class="block w-full text-left px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 transition-colors duration-200">
                                    <i class="fas fa-hand-holding mr-2"></i>Borrow Book
                                </a>
                                <a href="{{ route('borrowings.index') }}" 
                                   class="block w-full text-left px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors duration-200">
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Overdue & Fines Card -->
                    <div class="bg-white rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 border border-gray-200">
                        <div class="p-8">
                            <div class="flex items-center mb-6">
                                <div class="w-16 h-16 bg-amber-100 rounded-xl flex items-center justify-center">
                                    <i class="fas fa-dollar-sign text-amber-600 text-2xl"></i>
                                </div>
                                <h3 class="ml-4 text-xl font-semibold text-gray-900">Overdue & Fines</h3>
                            </div>
                            
                            <p class="text-gray-600 mb-8 text-base leading-relaxed">Monitor overdue books and manage fine payments</p>
                            
                            <div class="space-y-4">
                                <a href="{{ route('borrowings.overdue') }}" 
                                   class="block w-full text-left px-5 py-3 bg-red-600 text-white rounded-xl hover:bg-red-700 transition-colors duration-200 text-base font-medium">
                                    <i class="fas fa-exclamation-triangle mr-3"></i>Overdue Books
                                </a>
                                <a href="{{ route('fines.index') }}" 
                                   class="block w-full text-left px-5 py-3 bg-amber-600 text-white rounded-xl hover:bg-amber-700 transition-colors duration-200 text-base font-medium">
                                    <i class="fas fa-calculator mr-3"></i>Fine Management
                                </a>
                                <a href="{{ route('fines.report') }}" 
                                   class="block w-full text-left px-5 py-3 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-colors duration-200 text-base font-medium">
                                    <i class="fas fa-chart-line mr-3"></i>Fine Reports
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Reports Card -->
                    <div class="bg-white rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 border border-gray-200">
                        <div class="p-8">
                            <div class="flex items-center mb-6">
                                <div class="w-16 h-16 bg-purple-100 rounded-xl flex items-center justify-center">
                                    <i class="fas fa-chart-bar text-purple-600 text-2xl"></i>
                                </div>
                                <h3 class="ml-4 text-xl font-semibold text-gray-900">Reports</h3>
                            </div>
                            
                            <p class="text-gray-600 mb-8 text-base leading-relaxed">Generate comprehensive reports with CSV export</p>
                            
                            <div class="space-y-4">
                                <a href="{{ route('reports.index') }}" 
                                   class="block w-full text-left px-5 py-3 bg-purple-600 text-white rounded-xl hover:bg-purple-700 transition-colors duration-200 text-base font-medium">
                                    <i class="fas fa-chart-line mr-3"></i>Dashboard
                                </a>
                                <a href="{{ route('reports.books') }}" 
                                   class="block w-full text-left px-5 py-3 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-colors duration-200 text-base font-medium">
                                    <i class="fas fa-book mr-3"></i>Books Report
                                </a>
                                <a href="{{ route('reports.members') }}" 
                                   class="block w-full text-left px-5 py-3 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-colors duration-200 text-base font-medium">
                                    <i class="fas fa-users mr-3"></i>Members Report
                                </a>
                                <a href="{{ route('reports.borrowings') }}" 
                                   class="block w-full text-left px-5 py-3 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-colors duration-200 text-base font-medium">
                                    <i class="fas fa-exchange-alt mr-3"></i>Borrowings Report
                                </a>
                                <a href="{{ route('reports.fines') }}" 
                                   class="block w-full text-left px-5 py-3 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-colors duration-200 text-base font-medium">
                                    <i class="fas fa-dollar-sign mr-3"></i>Fines Report
                                </a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection

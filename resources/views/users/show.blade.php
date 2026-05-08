@extends('layouts.app')

@section('title', 'User Details - Destiny Library')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-lg shadow-lg p-6 mb-6 text-white">
        <div class="flex justify-between items-center">
            <div class="flex items-center">
                <a href="{{ route('users.index') }}" class="text-white hover:text-blue-200 mr-4">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Back to Users
                </a>
                <div>
                    <h1 class="text-3xl font-bold mb-2">{{ $user->name }}</h1>
                    <p class="text-blue-100">{{ $user->membership_id ?? 'No Membership ID' }}</p>
                </div>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('users.edit', $user) }}" 
                   class="bg-white text-blue-600 hover:bg-blue-50 px-4 py-2 rounded-lg font-medium transition-colors">
                    <i class="fas fa-edit mr-2"></i>
                    Edit User
                </a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- User Information -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Personal Details -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4 pb-2 border-b">Personal Information</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <div class="text-sm text-gray-500">Full Name</div>
                        <div class="font-medium">{{ $user->name }}</div>
                    </div>
                    <div>
                        <div class="text-sm text-gray-500">Email Address</div>
                        <div class="font-medium">{{ $user->email }}</div>
                    </div>
                    <div>
                        <div class="text-sm text-gray-500">Phone Number</div>
                        <div class="font-medium">{{ $user->phone ?? 'N/A' }}</div>
                    </div>
                    <div>
                        <div class="text-sm text-gray-500">Address</div>
                        <div class="font-medium">{{ $user->address ?? 'N/A' }}</div>
                    </div>
                </div>
            </div>

            <!-- Account Information -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4 pb-2 border-b">Account Information</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <div class="text-sm text-gray-500">Role</div>
                        <div class="font-medium">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                {{ $user->role === 'admin' ? 'bg-red-100 text-red-800' : 
                                   $user->role === 'librarian' ? 'bg-green-100 text-green-800' : 
                                   'bg-purple-100 text-purple-800' }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </div>
                    </div>
                    <div>
                        <div class="text-sm text-gray-500">Status</div>
                        <div class="font-medium">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                {{ $user->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $user->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                    </div>
                    <div>
                        <div class="text-sm text-gray-500">Member Since</div>
                        <div class="font-medium">{{ $user->membership_date?->format('M d, Y') ?? 'N/A' }}</div>
                    </div>
                    <div>
                        <div class="text-sm text-gray-500">Membership Expires</div>
                        <div class="font-medium">{{ $user->membership_expiry?->format('M d, Y') ?? 'N/A' }}</div>
                    </div>
                    <div>
                        <div class="text-sm text-gray-500">Account Created</div>
                        <div class="font-medium">{{ $user->created_at->format('M d, Y') }}</div>
                    </div>
                    <div>
                        <div class="text-sm text-gray-500">Last Updated</div>
                        <div class="font-medium">{{ $user->updated_at->format('M d, Y') }}</div>
                    </div>
                </div>
            </div>

            <!-- Borrowing Activity -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4 pb-2 border-b">Borrowing Activity</h2>
                <div class="space-y-3">
                    @php
                        $recentBorrowings = $user->borrowings()->with('book')->orderBy('created_at', 'desc')->limit(5)->get();
                    @endphp
                    @if($recentBorrowings->count() > 0)
                        @foreach($recentBorrowings as $borrowing)
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded">
                                <div class="flex-1">
                                    <div class="font-medium">{{ $borrowing->book->title }}</div>
                                    <div class="text-sm text-gray-600">{{ $borrowing->book->author }}</div>
                                    <div class="text-xs text-gray-500 mt-1">
                                        {{ $borrowing->borrow_date->format('M d, Y') }} - 
                                        <span class="font-medium {{ $borrowing->status === 'borrowed' ? 'text-blue-600' : 'text-gray-600' }}">
                                            {{ ucfirst($borrowing->status) }}
                                        </span>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <span class="inline-block px-2 py-1 rounded text-xs font-medium 
                                        {{ $borrowing->status === 'borrowed' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800' }}">
                                        {{ $borrowing->status === 'borrowed' ? 'Out' : 'Returned' }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                        <div class="mt-4 text-center">
                            <a href="#" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                View Full History →
                            </a>
                        </div>
                    @else
                        <div class="text-center py-8 text-gray-500">
                            <i class="fas fa-book-open text-4xl mb-3"></i>
                            <p>No borrowing history</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Quick Stats -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Statistics</h3>
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">Total Borrowings</span>
                        <span class="font-semibold">{{ $user->borrowings()->count() }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">Currently Borrowed</span>
                        <span class="font-semibold text-blue-600">{{ $user->borrowings()->where('status', 'borrowed')->count() }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">Returned Books</span>
                        <span class="font-semibold text-green-600">{{ $user->borrowings()->where('status', 'returned')->count() }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">Active Holds</span>
                        <span class="font-semibold text-purple-600">{{ $user->borrowings()->where('status', 'hold')->count() }}</span>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h3>
                <div class="space-y-3">
                    <a href="{{ route('users.edit', $user) }}" 
                       class="block w-full bg-blue-600 hover:bg-blue-700 text-white text-center py-2 px-4 rounded-lg transition-colors">
                        <i class="fas fa-edit mr-2"></i>
                        Edit User
                    </a>
                    <form action="{{ route('users.toggle-status', $user) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" 
                                class="w-full {{ $user->is_active ? 'bg-yellow-600 hover:bg-yellow-700' : 'bg-green-600 hover:bg-green-700' }} text-white py-2 px-4 rounded-lg transition-colors">
                            <i class="fas fa-toggle-on mr-2"></i>
                            {{ $user->is_active ? 'Deactivate User' : 'Activate User' }}
                        </button>
                    </form>
                    @if($user->id !== auth()->id())
                        <form action="{{ route('users.destroy', $user) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="w-full bg-red-600 hover:bg-red-700 text-white py-2 px-4 rounded-lg transition-colors"
                                    onclick="return confirm('Are you sure you want to delete this user?')">
                                <i class="fas fa-trash mr-2"></i>
                                Delete User
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            <!-- Role Information -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Role Information</h3>
                <div class="text-center">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full 
                        {{ $user->role === 'admin' ? 'bg-red-100' : 
                           $user->role === 'librarian' ? 'bg-green-100' : 
                           'bg-purple-100' }} mb-4">
                        <i class="fas {{ $user->role === 'admin' ? 'fa-crown text-red-600' : 
                                      $user->role === 'librarian' ? 'fa-book text-green-600' : 
                                      'fa-user text-purple-600' }} text-2xl"></i>
                    </div>
                    <div class="text-lg font-semibold text-gray-900">{{ ucfirst($user->role) }}</div>
                    <div class="text-sm text-gray-500">Account Role</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

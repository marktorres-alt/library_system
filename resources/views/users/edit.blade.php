@extends('layouts.app')

@section('title', 'Edit User - Destiny Library')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-lg shadow-lg p-6 mb-6 text-white">
        <div class="flex items-center">
            <a href="{{ route('users.index') }}" class="text-white hover:text-blue-200 mr-4">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Users
            </a>
            <div>
                <h1 class="text-3xl font-bold mb-2">Edit User</h1>
                <p class="text-blue-100">Update user information for {{ $user->name }}</p>
            </div>
        </div>
    </div>

    <!-- Form -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <form action="{{ route('users.update', $user) }}" method="POST">
            @csrf
            @method('PUT')
            
            @if ($errors->any())
                <div class="mb-6 bg-red-50 border border-red-200 rounded-md p-4">
                    <div class="text-red-700">
                        <div class="font-medium mb-2">Please fix the following errors:</div>
                        <ul class="list-disc list-inside space-y-1 text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Personal Information -->
                <div class="space-y-6">
                    <div>
                        <h3 class="text-lg font-medium text-gray-900 mb-4 pb-2 border-b">Personal Information</h3>
                        
                        <div class="space-y-4">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Full Name *</label>
                                <input id="name" name="name" type="text" required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                                       value="{{ old('name', $user->name) }}" placeholder="Enter user's full name">
                            </div>

                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address *</label>
                                <input id="email" name="email" type="email" required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                                       value="{{ old('email', $user->email) }}" placeholder="user@example.com">
                            </div>

                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                                <input id="phone" name="phone" type="tel"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                                       value="{{ old('phone', $user->phone) }}" placeholder="+1234567890">
                            </div>

                            <div>
                                <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Address</label>
                                <textarea id="address" name="address" rows="3"
                                          class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                                          placeholder="Street address, city, state, zip code">{{ old('address', $user->address) }}</textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Account Details -->
                    <div>
                        <h3 class="text-lg font-medium text-gray-900 mb-4 pb-2 border-b">Account Details</h3>
                        
                        <div class="space-y-4">
                            <div>
                                <label for="role" class="block text-sm font-medium text-gray-700 mb-1">Role *</label>
                                <select id="role" name="role" required
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                                    <option value="">Select Role</option>
                                    <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Administrator</option>
                                    <option value="librarian" {{ old('role', $user->role) == 'librarian' ? 'selected' : '' }}>Librarian</option>
                                    <option value="borrower" {{ old('role', $user->role) == 'borrower' ? 'selected' : '' }}>Borrower</option>
                                </select>
                            </div>

                            <div>
                                <label for="membership_id" class="block text-sm font-medium text-gray-700 mb-1">Membership ID</label>
                                <input id="membership_id" name="membership_id" type="text"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                                       value="{{ old('membership_id', $user->membership_id) }}" placeholder="DESTINY-USER-001">
                            </div>

                            <div>
                                <label for="membership_date" class="block text-sm font-medium text-gray-700 mb-1">Membership Date</label>
                                <input id="membership_date" name="membership_date" type="date"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                                       value="{{ old('membership_date', $user->membership_date?->format('Y-m-d')) }}">
                            </div>

                            <div>
                                <label for="membership_expiry" class="block text-sm font-medium text-gray-700 mb-1">Expiry Date</label>
                                <input id="membership_expiry" name="membership_expiry" type="date"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"
                                       value="{{ old('membership_expiry', $user->membership_expiry?->format('Y-m-d')) }}">
                            </div>

                            <div class="flex items-center">
                                <input id="is_active" name="is_active" type="checkbox" value="1"
                                       class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                                       {{ old('is_active', $user->is_active) ? 'checked' : '' }}>
                                <label for="is_active" class="ml-2 block text-sm text-gray-700">
                                    Active Account
                                </label>
                            </div>

                            @if($user->id === auth()->id())
                                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3">
                                    <div class="text-sm text-yellow-800">
                                        <i class="fas fa-exclamation-triangle mr-1"></i>
                                        You cannot deactivate your own account
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Password Reset Section -->
            <div class="mt-6 p-4 bg-gray-50 rounded-lg">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Password Reset</h3>
                <div class="text-sm text-gray-600 mb-3">
                    To reset the user's password, use the password reset option in the user details page.
                </div>
                <a href="{{ route('users.show', $user) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                    Go to User Details →
                </a>
            </div>

            <!-- Current Status -->
            <div class="mt-6 p-4 bg-gray-50 rounded-lg">
                <h3 class="text-sm font-medium text-gray-900 mb-2">Current Status</h3>
                <div class="text-sm text-gray-600">
                    <span class="px-2 py-1 text-xs font-semibold rounded-full 
                        {{ $user->role === 'admin' ? 'bg-red-100 text-red-800' : 
                           $user->role === 'librarian' ? 'bg-green-100 text-green-800' : 
                           'bg-purple-100 text-purple-800' }}">
                        {{ ucfirst($user->role) }}
                    </span>
                    <span class="ml-3">
                        Total Borrowings: {{ $user->borrowings()->count() }}
                    </span>
                    <span class="ml-3">
                        Currently Borrowed: {{ $user->borrowings()->where('status', 'borrowed')->count() }}
                    </span>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="mt-8 pt-6 border-t border-gray-200">
                <div class="flex justify-between">
                    <div>
                        @if($user->borrowings()->where('status', 'borrowed')->count() > 0)
                            <div class="text-sm text-yellow-600">
                                <i class="fas fa-exclamation-triangle mr-1"></i>
                                User has {{ $user->borrowings()->where('status', 'borrowed')->count() }} borrowed books
                            </div>
                        @endif
                    </div>
                    <div class="flex space-x-4">
                        <a href="{{ route('users.show', $user) }}" 
                           class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-6 py-2 rounded-md transition-colors">
                            Cancel
                        </a>
                        <button type="submit"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-md transition-colors">
                            <i class="fas fa-save mr-2"></i>
                            Update User
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Edit Member - Destiny Library')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Header -->
    <div class="bg-gradient-to-r from-green-600 to-blue-600 rounded-lg shadow-lg p-6 mb-6 text-white">
        <div class="flex items-center">
            <a href="{{ route('members.index') }}" class="text-white hover:text-green-200 mr-4">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Members
            </a>
            <div>
                <h1 class="text-3xl font-bold mb-2">Edit Member</h1>
                <p class="text-green-100">Update member information for {{ $member->name }}</p>
            </div>
        </div>
    </div>

    <!-- Form -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <form action="{{ route('members.update', $member) }}" method="POST">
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
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-green-500 focus:border-green-500"
                                       value="{{ old('name', $member->name) }}" placeholder="Enter member's full name">
                            </div>

                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address *</label>
                                <input id="email" name="email" type="email" required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-green-500 focus:border-green-500"
                                       value="{{ old('email', $member->email) }}" placeholder="member@example.com">
                            </div>

                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                                <input id="phone" name="phone" type="tel"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-green-500 focus:border-green-500"
                                       value="{{ old('phone', $member->phone) }}" placeholder="+1234567890">
                            </div>

                            <div>
                                <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Address</label>
                                <textarea id="address" name="address" rows="3"
                                          class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-green-500 focus:border-green-500"
                                          placeholder="Street address, city, state, zip code">{{ old('address', $member->address) }}</textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Membership Details -->
                    <div>
                        <h3 class="text-lg font-medium text-gray-900 mb-4 pb-2 border-b">Membership Details</h3>
                        
                        <div class="space-y-4">
                            <div>
                                <label for="membership_id" class="block text-sm font-medium text-gray-700 mb-1">Membership ID</label>
                                <input id="membership_id" name="membership_id" type="text"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-green-500 focus:border-green-500"
                                       value="{{ old('membership_id', $member->membership_id) }}" placeholder="LIB20260001">
                            </div>

                            <div>
                                <label for="membership_date" class="block text-sm font-medium text-gray-700 mb-1">Membership Date</label>
                                <input id="membership_date" name="membership_date" type="date"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-green-500 focus:border-green-500"
                                       value="{{ old('membership_date', $member->membership_date->format('Y-m-d')) }}">
                            </div>

                            <div>
                                <label for="expiry_date" class="block text-sm font-medium text-gray-700 mb-1">Expiry Date</label>
                                <input id="expiry_date" name="expiry_date" type="date"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-green-500 focus:border-green-500"
                                       value="{{ old('expiry_date', $member->expiry_date->format('Y-m-d')) }}">
                            </div>

                            <div class="flex items-center">
                                <input id="is_active" name="is_active" type="checkbox" value="1"
                                       class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded"
                                       {{ old('is_active', $member->is_active) ? 'checked' : '' }}>
                                <label for="is_active" class="ml-2 block text-sm text-gray-700">
                                    Active Member
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Current Status -->
            <div class="mt-6 p-4 bg-gray-50 rounded-lg">
                <h3 class="text-sm font-medium text-gray-900 mb-2">Current Status</h3>
                <div class="text-sm text-gray-600">
                    @php
                        $status = 'Active';
                        $statusColor = 'green';
                        if (!$member->is_active) {
                            $status = 'Inactive';
                            $statusColor = 'red';
                        } elseif ($member->expiry_date->isPast()) {
                            $status = 'Expired';
                            $statusColor = 'red';
                        }
                    @endphp
                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-{{ $statusColor }}-100 text-{{ $statusColor }}-800">
                        {{ $status }}
                    </span>
                    <span class="ml-3">
                        Member Since: {{ $member->membership_date->format('M Y') }}
                    </span>
                    <span class="ml-3">
                        Expires: {{ $member->expiry_date->format('M d, Y') }}
                    </span>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="mt-8 pt-6 border-t border-gray-200">
                <div class="flex justify-between">
                    <div>
                        @if(!$member->is_active)
                            <div class="text-sm text-red-600">
                                <i class="fas fa-exclamation-triangle mr-1"></i>
                                Member is currently inactive
                            </div>
                        @elseif($member->expiry_date->isPast())
                            <div class="text-sm text-red-600">
                                <i class="fas fa-exclamation-triangle mr-1"></i>
                                Membership has expired
                            </div>
                        @endif
                    </div>
                    <div class="flex space-x-4">
                        <a href="{{ route('members.show', $member) }}" 
                           class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-6 py-2 rounded-md transition-colors">
                            Cancel
                        </a>
                        <button type="submit"
                                class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-md transition-colors">
                            <i class="fas fa-save mr-2"></i>
                            Update Member
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

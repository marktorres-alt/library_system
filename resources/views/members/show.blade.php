@extends('layouts.app')

@section('title', 'Member Details - Destiny Library')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Header -->
    <div class="bg-gradient-to-r from-green-600 to-blue-600 rounded-lg shadow-lg p-6 mb-6 text-white">
        <div class="flex justify-between items-center">
            <div class="flex items-center">
                <a href="{{ route('members.index') }}" class="text-white hover:text-green-200 mr-4">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Back to Members
                </a>
                <div>
                    <h1 class="text-3xl font-bold mb-2">{{ $member->name }}</h1>
                    <p class="text-green-100">Member ID: {{ $member->membership_id }}</p>
                </div>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('members.edit', $member) }}" 
                   class="bg-white text-green-600 hover:bg-green-50 px-4 py-2 rounded-lg font-medium transition-colors">
                    <i class="fas fa-edit mr-2"></i>
                    Edit Member
                </a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Member Information -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Personal Details -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4 pb-2 border-b">Personal Information</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <div class="text-sm text-gray-500">Full Name</div>
                        <div class="font-medium">{{ $member->name }}</div>
                    </div>
                    <div>
                        <div class="text-sm text-gray-500">Email Address</div>
                        <div class="font-medium">{{ $member->email }}</div>
                    </div>
                    <div>
                        <div class="text-sm text-gray-500">Phone Number</div>
                        <div class="font-medium">{{ $member->phone ?? 'N/A' }}</div>
                    </div>
                    <div>
                        <div class="text-sm text-gray-500">Address</div>
                        <div class="font-medium">{{ $member->address ?? 'N/A' }}</div>
                    </div>
                </div>
            </div>

            <!-- Membership Information -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4 pb-2 border-b">Membership Information</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <div class="text-sm text-gray-500">Membership Date</div>
                        <div class="font-medium">{{ $member->membership_date->format('M d, Y') }}</div>
                    </div>
                    <div>
                        <div class="text-sm text-gray-500">Expiry Date</div>
                        <div class="font-medium">{{ $member->expiry_date->format('M d, Y') }}</div>
                    </div>
                    <div>
                        <div class="text-sm text-gray-500">Status</div>
                        <div class="font-medium">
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
                        </div>
                    </div>
                    <div>
                        <div class="text-sm text-gray-500">Days Until Expiry</div>
                        <div class="font-medium">
                            @if($member->expiry_date->isFuture())
                                {{ $member->expiry_date->diffInDays(now()) }} days
                            @else
                                Expired
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Member Notes -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4 pb-2 border-b">Member Information</h2>
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Membership Status:</span>
                        <span class="font-medium {{ $member->is_active ? 'text-green-600' : 'text-red-600' }}">
                            {{ $member->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Member Since:</span>
                        <span class="font-medium">{{ $member->membership_date->format('M d, Y') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Membership Expires:</span>
                        <span class="font-medium {{ $member->expiry_date->isPast() ? 'text-red-600' : 'text-green-600' }}">
                            {{ $member->expiry_date->format('M d, Y') }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Membership Details -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Membership Details</h3>
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">Member ID</span>
                        <span class="font-semibold">{{ $member->membership_id }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">Member Since</span>
                        <span class="font-semibold">{{ $member->membership_date->format('M Y') }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">Membership Status</span>
                        <span class="font-semibold {{ $member->is_active ? 'text-green-600' : 'text-red-600' }}">
                            {{ $member->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">Days Until Expiry</span>
                        <span class="font-semibold {{ $member->expiry_date->isPast() ? 'text-red-600' : 'text-green-600' }}">
                            {{ $member->expiry_date->isFuture() ? $member->expiry_date->diffInDays(now()) . ' days' : 'Expired' }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h3>
                <div class="space-y-3">
                    <a href="{{ route('borrowings.create', ['member_id' => $member->id]) }}" 
                       class="block w-full bg-green-600 hover:bg-green-700 text-white text-center py-2 px-4 rounded-lg transition-colors">
                        <i class="fas fa-book-open mr-2"></i>
                        New Borrowing
                    </a>
                    <a href="#" 
                       class="block w-full bg-blue-600 hover:bg-blue-700 text-white text-center py-2 px-4 rounded-lg transition-colors">
                        <i class="fas fa-history mr-2"></i>
                        View History
                    </a>
                    <a href="{{ route('members.edit', $member) }}" 
                       class="block w-full bg-gray-600 hover:bg-gray-700 text-white text-center py-2 px-4 rounded-lg transition-colors">
                        <i class="fas fa-edit mr-2"></i>
                        Edit Member
                    </a>
                </div>
            </div>

            <!-- Status Badge -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="text-center">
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
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-{{ $statusColor }}-100 mb-4">
                        <i class="fas fa-user text-2xl text-{{ $statusColor }}-600"></i>
                    </div>
                    <div class="text-lg font-semibold text-gray-900">{{ $status }}</div>
                    <div class="text-sm text-gray-500">Member Status</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

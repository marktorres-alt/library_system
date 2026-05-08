@extends('layouts.app')

@section('title', 'My Dashboard - Destiny Library')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Welcome Header -->
    <div class="bg-gradient-to-r from-purple-600 to-blue-600 rounded-lg shadow-lg p-6 mb-6 text-white">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold mb-2">Welcome back, {{ Auth::user()->name }}!</h1>
                <p class="text-purple-100">Manage your library account and discover new books</p>
            </div>
            <div class="text-right">
                <div class="text-sm text-purple-100">Member ID</div>
                <div class="text-xl font-semibold">{{ Auth::user()->membership_id }}</div>
                <div class="mt-2">
                    <span class="px-3 py-1 rounded-full text-xs font-semibold {{ Auth::user()->isMembershipValid() ? 'bg-green-500' : 'bg-red-500' }}">
                        {{ Auth::user()->getMembershipStatus() }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="text-3xl text-blue-500">📚</div>
                </div>
                <div class="ml-4">
                    <div class="text-sm text-gray-500">Current Borrowings</div>
                    <div class="text-2xl font-bold text-gray-900">{{ $currentBorrowings }}</div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="text-3xl text-green-500">📖</div>
                </div>
                <div class="ml-4">
                    <div class="text-sm text-gray-500">Total Borrowed</div>
                    <div class="text-2xl font-bold text-gray-900">{{ $totalBorrowings }}</div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-red-500">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="text-3xl text-red-500">⚠️</div>
                </div>
                <div class="ml-4">
                    <div class="text-sm text-gray-500">Overdue Books</div>
                    <div class="text-2xl font-bold text-gray-900">{{ $overdueBooks }}</div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-purple-500">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="text-3xl text-purple-500">📅</div>
                </div>
                <div class="ml-4">
                    <div class="text-sm text-gray-500">Membership</div>
                    <div class="text-lg font-bold text-gray-900">
                        {{ Auth::user()->membership_expiry ? Auth::user()->membership_expiry->format('M d, Y') : 'Lifetime' }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Current Borrowings -->
    @if($currentBorrowingsList->count() > 0)
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-semibold text-gray-800">📚 Current Borrowings</h2>
                <a href="{{ route('borrower.borrowings') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                    View All →
                </a>
            </div>
            <div class="grid gap-4">
                @foreach($currentBorrowingsList as $borrowing)
                    <div class="border rounded-lg p-4 hover:shadow-md transition-shadow {{ $borrowing->expected_return_date->isPast() ? 'border-red-300 bg-red-50' : 'border-gray-200' }}">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <h3 class="font-semibold text-gray-900">{{ $borrowing->book->title }}</h3>
                                <p class="text-sm text-gray-600">{{ $borrowing->book->author }}</p>
                                <div class="mt-2 flex items-center space-x-4 text-sm">
                                    <span class="text-gray-500">
                                        <i class="fas fa-calendar-alt mr-1"></i>
                                        Borrowed: {{ $borrowing->borrow_date->format('M d, Y') }}
                                    </span>
                                    <span class="{{ $borrowing->expected_return_date->isPast() ? 'text-red-600 font-semibold' : 'text-gray-500' }}">
                                        <i class="fas fa-clock mr-1"></i>
                                        Due: {{ $borrowing->expected_return_date->format('M d, Y') }}
                                    </span>
                                </div>
                                @if($borrowing->expected_return_date->isPast())
                                    <div class="mt-2 text-red-600 text-sm font-medium">
                                        <i class="fas fa-exclamation-triangle mr-1"></i>
                                        OVERDUE by {{ $borrowing->expected_return_date->diffInDays(now()) }} days
                                    </div>
                                @endif
                            </div>
                            <div class="flex flex-col space-y-2">
                                @if(!$borrowing->expected_return_date->isPast())
                                    <form action="{{ route('borrower.renew-book', $borrowing) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm">
                                            <i class="fas fa-redo mr-1"></i>
                                            Renew
                                        </button>
                                    </form>
                                @endif
                                <div class="text-center">
                                    <span class="inline-block px-2 py-1 rounded text-xs font-medium {{ $borrowing->expected_return_date->isPast() ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                                        {{ $borrowing->expected_return_date->isPast() ? 'Overdue' : 'Active' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Quick Actions & Recent Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Quick Actions -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">🚀 Quick Actions</h2>
            <div class="space-y-3">
                <a href="{{ route('catalog') }}" class="block w-full bg-blue-500 hover:bg-blue-600 text-white text-center py-3 px-4 rounded-lg transition-colors">
                    <i class="fas fa-search mr-2"></i>
                    Search Catalog
                </a>
                <a href="{{ route('borrower.holds') }}" class="block w-full bg-purple-500 hover:bg-purple-600 text-white text-center py-3 px-4 rounded-lg transition-colors">
                    <i class="fas fa-bookmark mr-2"></i>
                    View My Holds
                </a>
                <a href="{{ route('borrower.profile') }}" class="block w-full bg-gray-500 hover:bg-gray-600 text-white text-center py-3 px-4 rounded-lg transition-colors">
                    <i class="fas fa-user mr-2"></i>
                    Update Profile
                </a>
                            </div>
        </div>

        <!-- Quick Links -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-semibold text-gray-800">� Quick Links</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <a href="{{ route('borrower.borrowings') }}" class="flex items-center p-4 bg-blue-50 hover:bg-blue-100 rounded-lg transition-colors">
                    <i class="fas fa-list text-blue-600 mr-3"></i>
                    <div>
                        <div class="font-medium text-gray-900">Borrowing History</div>
                        <div class="text-sm text-gray-600">View all your past and current borrowings</div>
                    </div>
                </a>
                <a href="{{ route('catalog') }}" class="flex items-center p-4 bg-purple-50 hover:bg-purple-100 rounded-lg transition-colors">
                    <i class="fas fa-search text-purple-600 mr-3"></i>
                    <div>
                        <div class="font-medium text-gray-900">Browse Catalog</div>
                        <div class="text-sm text-gray-600">Search and discover new books</div>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <!-- Recommendations Section -->
    @if($recommendations->count() > 0)
        <div class="bg-white rounded-lg shadow-md p-6 mt-8">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-semibold text-gray-800">🌟 Recommended for You</h2>
                <div class="flex items-center space-x-3">
                    <button onclick="refreshRecommendations()" 
                        class="bg-purple-500 hover:bg-purple-600 text-white px-4 py-2 rounded-lg text-sm transition-colors flex items-center">
                        <i class="fas fa-sync-alt mr-2" id="refresh-icon"></i>
                        <span id="refresh-text">Refresh</span>
                    </button>
                    <a href="{{ route('catalog') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                        Browse All Books →
                    </a>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach($recommendations as $book)
                    <div class="border rounded-lg p-4 hover:shadow-md transition-shadow cursor-pointer">
                        <div class="text-center">
                            @if($book->cover_image)
                                <img src="{{ asset('storage/' . $book->cover_image) }}" 
                                     alt="{{ $book->title }}" 
                                     class="w-full h-32 object-cover rounded mb-3">
                            @else
                                <div class="text-4xl mb-2">📚</div>
                            @endif
                            <h4 class="font-medium text-gray-900 text-sm mb-1">{{ Str::limit($book->title, 30) }}</h4>
                            <p class="text-xs text-gray-600 mb-2">{{ $book->author }}</p>
                            @if($book->genre)
                                <span class="inline-block px-2 py-1 bg-purple-100 text-purple-800 text-xs rounded-full">
                                    {{ $book->genre }}
                                </span>
                            @endif
                            <div class="mt-3 space-y-2">
                                <div class="flex justify-between items-center text-xs text-gray-500">
                                    <span>{{ $book->year }}</span>
                                    <span class="font-medium {{ $book->quantity > 0 ? 'text-green-600' : 'text-red-600' }}">
                                        {{ $book->quantity > 0 ? 'Available' : 'Out of Stock' }}
                                    </span>
                                </div>
                                @if($book->quantity > 0)
                                    <form action="{{ route('borrower.place-hold', $book) }}" method="POST" class="mt-2">
                                        @csrf
                                        <button type="submit" 
                                                class="w-full bg-purple-500 hover:bg-purple-600 text-white py-2 px-3 rounded text-xs transition-colors">
                                            <i class="fas fa-bookmark mr-1"></i>
                                            Place Hold
                                        </button>
                                    </form>
                                @else
                                    <button disabled 
                                            class="w-full bg-gray-300 text-gray-500 py-2 px-3 rounded text-xs cursor-not-allowed">
                                        <i class="fas fa-times-circle mr-1"></i>
                                        Unavailable
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @else
        <div class="bg-white rounded-lg shadow-md p-6 mt-8">
            <div class="text-center">
                <div class="text-4xl mb-3">📚</div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No Recommendations Yet</h3>
                <p class="text-gray-600 mb-4">Start borrowing books to get personalized recommendations based on your reading history!</p>
                <a href="{{ route('catalog') }}" 
                   class="inline-flex items-center bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-lg transition-colors">
                    <i class="fas fa-search mr-2"></i>
                    Browse Catalog
                </a>
            </div>
        </div>
    @endif
</div>

<script>
function refreshRecommendations() {
    const button = event.target;
    const icon = document.getElementById('refresh-icon');
    const text = document.getElementById('refresh-text');
    
    // Show loading state
    button.disabled = true;
    icon.className = 'fas fa-spinner fa-spin mr-2';
    text.textContent = 'Refreshing...';
    
    // Make AJAX request to refresh recommendations
    fetch('{{ route("borrower.refresh-recommendations") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Show success message
            showNotification('Recommendations refreshed successfully!', 'success');
            
            // Reload the page to show updated recommendations
            setTimeout(() => {
                window.location.reload();
            }, 1000);
        } else {
            showNotification('Failed to refresh recommendations', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('An error occurred while refreshing', 'error');
    })
    .finally(() => {
        // Reset button state
        button.disabled = false;
        icon.className = 'fas fa-sync-alt mr-2';
        text.textContent = 'Refresh';
    });
}

function showNotification(message, type) {
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 p-4 rounded-lg shadow-lg z-50 ${
        type === 'success' ? 'bg-green-500 text-white' : 'bg-red-500 text-white'
    }`;
    notification.innerHTML = `
        <div class="flex items-center">
            <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'} mr-2"></i>
            <span>${message}</span>
        </div>
    `;
    
    // Add to page
    document.body.appendChild(notification);
    
    // Remove after 3 seconds
    setTimeout(() => {
        notification.remove();
    }, 3000);
}
</script>
@endsection

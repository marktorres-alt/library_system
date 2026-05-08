<!-- Borrower Sidebar -->
<aside class="w-64 bg-gray-900 text-white h-screen fixed left-0 top-0 overflow-y-auto sidebar-scroll lg:relative lg:translate-x-0 -translate-x-full sidebar-mobile z-50">
    <div class="p-4 h-full flex flex-col">
        <div class="mb-6">
            <h3 class="text-lg font-semibold mb-2">Borrower Portal</h3>
            <div class="text-xs text-gray-400">Personal Library Access</div>
        </div>
        
        <ul class="space-y-2 sidebar-nav flex-1 overflow-y-auto">
            <!-- Dashboard -->
            <li>
                <a href="{{ route('borrower.dashboard') }}" class="block py-3 px-4 rounded-lg hover:bg-gray-800 transition-colors {{ request()->routeIs('borrower.dashboard') ? 'bg-gray-800 border-l-4 border-green-500' : '' }}">
                    <i class="fas fa-tachometer-alt w-5 mr-3"></i>
                    My Dashboard
                </a>
            </li>
            
            <!-- My Borrowings -->
            <li>
                <a href="{{ route('borrower.borrowings') }}" class="block py-3 px-4 rounded-lg hover:bg-gray-800 transition-colors {{ request()->routeIs('borrower.borrowings') ? 'bg-gray-800 border-l-4 border-green-500' : '' }}">
                    <i class="fas fa-book-reader w-5 mr-3"></i>
                    My Borrowings
                </a>
            </li>
            
            <!-- Browse Catalog -->
            <li>
                <a href="{{ route('borrower.catalog') }}" class="block py-3 px-4 rounded-lg hover:bg-gray-800 transition-colors {{ request()->routeIs('borrower.catalog') ? 'bg-gray-800 border-l-4 border-green-500' : '' }}">
                    <i class="fas fa-search w-5 mr-3"></i>
                    Browse Catalog
                </a>
            </li>
            
            <!-- Search Books -->
            <li>
                <a href="{{ route('borrower.catalog') }}" class="block py-3 px-4 rounded-lg hover:bg-gray-800 transition-colors">
                    <i class="fas fa-search w-5 mr-3"></i>
                    Search Books
                </a>
            </li>
        </ul>
        
        <!-- Quick Stats -->
        <div class="mt-auto p-4 bg-gray-800 rounded-lg">
            <h4 class="text-sm font-semibold mb-3">Quick Stats</h4>
            <div class="space-y-2 text-xs">
                <div class="flex justify-between">
                    <span class="text-gray-400">Active Borrowings:</span>
                    <span class="font-medium">{{ auth()->user()->borrowings()->where('status', 'borrowed')->count() ?? 0 }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-400">Unpaid Fines:</span>
                    <span class="font-medium">₱{{ number_format(auth()->user()->fines()->where('is_paid', false)->sum('amount'), 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-400">Member Since:</span>
                    <span class="font-medium">{{ auth()->user()->membership_date?->format('M d, Y') }}</span>
                </div>
            </div>
        </div>
    </div>
</aside>

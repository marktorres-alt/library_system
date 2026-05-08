<!-- Assistant Sidebar -->
<aside class="w-64 bg-gray-900 text-white h-screen fixed left-0 top-0 overflow-y-auto sidebar-scroll lg:relative lg:translate-x-0 -translate-x-full sidebar-mobile z-50">
    <div class="p-4 h-full flex flex-col">
        <div class="mb-6">
            <h3 class="text-lg font-semibold mb-2">Assistant Portal</h3>
            <div class="text-xs text-gray-400">Library Operations Support</div>
        </div>
        
        <ul class="space-y-2 sidebar-nav flex-1 overflow-y-auto">
            <!-- Dashboard -->
            <li>
                <a href="{{ route('assistant.dashboard') }}" class="block py-3 px-4 rounded-lg hover:bg-gray-800 transition-colors {{ request()->routeIs('assistant.dashboard') ? 'bg-gray-800 border-l-4 border-purple-500' : '' }}">
                    <i class="fas fa-tachometer-alt w-5 mr-3"></i>
                    Assistant Dashboard
                </a>
            </li>
            
            <!-- Book Management (Read Only) -->
            <li>
                <a href="{{ route('assistant.books.index') }}" class="block py-3 px-4 rounded-lg hover:bg-gray-800 transition-colors {{ request()->routeIs('assistant.books.index') ? 'bg-gray-800 border-l-4 border-purple-500' : '' }}">
                    <i class="fas fa-book w-5 mr-3"></i>
                    View Books
                </a>
            </li>
            
            <!-- Member Management (Read Only) -->
            <li>
                <a href="{{ route('assistant.members.index') }}" class="block py-3 px-4 rounded-lg hover:bg-gray-800 transition-colors {{ request()->routeIs('assistant.members.index') ? 'bg-gray-800 border-l-4 border-purple-500' : '' }}">
                    <i class="fas fa-users w-5 mr-3"></i>
                    View Members
                </a>
            </li>
            
            <!-- Borrowing Management -->
            <li>
                <a href="{{ route('borrowings.create') }}" class="block py-3 px-4 rounded-lg hover:bg-gray-800 transition-colors {{ request()->routeIs('borrowings.create') ? 'bg-gray-800 border-l-4 border-purple-500' : '' }}">
                    <i class="fas fa-plus w-5 mr-3"></i>
                    New Borrowing
                </a>
            </li>
            
            <!-- View All Borrowings -->
            <li>
                <a href="{{ route('borrowings.index') }}" class="block py-3 px-4 rounded-lg hover:bg-gray-800 transition-colors {{ request()->routeIs('borrowings.index') ? 'bg-gray-800 border-l-4 border-purple-500' : '' }}">
                    <i class="fas fa-list w-5 mr-3"></i>
                    View All Borrowings
                </a>
            </li>
            
            <!-- Reports (Read Only) -->
            <li>
                <a href="{{ route('reports.index') }}" class="block py-3 px-4 rounded-lg hover:bg-gray-800 transition-colors {{ request()->routeIs('reports.index') ? 'bg-gray-800 border-l-4 border-purple-500' : '' }}">
                    <i class="fas fa-chart-bar w-5 mr-3"></i>
                    View Reports
                </a>
            </li>
        </ul>
        
        <!-- Quick Stats -->
        <div class="mt-auto p-4 bg-gray-800 rounded-lg">
            <h4 class="text-sm font-semibold mb-3">Quick Stats</h4>
            <div class="space-y-2 text-xs">
                <div class="flex justify-between">
                    <span class="text-gray-400">Today's Tasks:</span>
                    <span class="font-medium">{{ Borrowing::whereDate('borrow_date', today())->count() ?? 0 }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-400">Active Borrowings:</span>
                    <span class="font-medium">{{ Borrowing::where('status', 'borrowed')->count() ?? 0 }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-400">Available Books:</span>
                    <span class="font-medium">{{ Book::where('available_quantity', '>', 0)->count() ?? 0 }}</span>
                </div>
            </div>
        </div>
    </div>
</aside>

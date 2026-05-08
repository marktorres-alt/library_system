<!-- Librarian Sidebar -->
<aside class="w-64 bg-gray-900 text-white min-h-screen sidebar-scroll">
    <div class="p-4">
        <div class="mb-6">
            <h3 class="text-lg font-semibold mb-2">Librarian Portal</h3>
            <div class="text-xs text-gray-400">Library Operations</div>
        </div>
        
        <ul class="space-y-2">
            <!-- Dashboard -->
            <li>
                <a href="{{ route('dashboard') }}" class="block py-3 px-4 rounded-lg hover:bg-gray-800 transition-colors {{ request()->routeIs('dashboard') ? 'bg-gray-800 border-l-4 border-green-500' : '' }}">
                    <i class="fas fa-tachometer-alt w-5 mr-3"></i>
                    Library Dashboard
                </a>
            </li>
            
            <!-- Catalog Management -->
            <li>
                <a href="{{ route('books.index') }}" class="block py-3 px-4 rounded-lg hover:bg-gray-800 transition-colors {{ request()->routeIs('books.*') ? 'bg-gray-800 border-l-4 border-green-500' : '' }}">
                    <i class="fas fa-books w-5 mr-3"></i>
                    Catalog Management
                </a>
            </li>
            
            <!-- Member Management -->
            <li>
                <a href="{{ route('members.index') }}" class="block py-3 px-4 rounded-lg hover:bg-gray-800 transition-colors {{ request()->routeIs('members.*') ? 'bg-gray-800 border-l-4 border-green-500' : '' }}">
                    <i class="fas fa-users w-5 mr-3"></i>
                    Member Services
                </a>
            </li>
            
            <!-- Circulation -->
            <li>
                <a href="{{ route('borrowings.index') }}" class="block py-3 px-4 rounded-lg hover:bg-gray-800 transition-colors {{ request()->routeIs('borrowings.*') ? 'bg-gray-800 border-l-4 border-green-500' : '' }}">
                    <i class="fas fa-book-reader w-5 mr-3"></i>
                    Circulation Desk
                </a>
            </li>
            
            <!-- Reports -->
            <li>
                <a href="{{ route('reports') }}" class="block py-3 px-4 rounded-lg hover:bg-gray-800 transition-colors {{ request()->routeIs('reports') ? 'bg-gray-800 border-l-4 border-green-500' : '' }}">
                    <i class="fas fa-chart-line w-5 mr-3"></i>
                    Reports & Statistics
                </a>
            </li>
            
            <!-- Advanced Features -->
            <li class="pt-4 border-t border-gray-700">
                <div class="text-xs text-gray-400 uppercase tracking-wider mb-3">Advanced Features</div>
            </li>
            
            <!-- Inventory Management -->
            <li>
                <a href="#" class="block py-3 px-4 rounded-lg hover:bg-gray-800 transition-colors">
                    <i class="fas fa-clipboard-check w-5 mr-3"></i>
                    Inventory Control
                </a>
            </li>
            
            <!-- Acquisitions -->
            <li>
                <a href="#" class="block py-3 px-4 rounded-lg hover:bg-gray-800 transition-colors">
                    <i class="fas fa-shopping-cart w-5 mr-3"></i>
                    Acquisitions
                </a>
            </li>
            
            <!-- Serials Management -->
            <li>
                <a href="#" class="block py-3 px-4 rounded-lg hover:bg-gray-800 transition-colors">
                    <i class="fas fa-newspaper w-5 mr-3"></i>
                    Serials Management
                </a>
            </li>
            
            <!-- Interlibrary Loan -->
            <li>
                <a href="#" class="block py-3 px-4 rounded-lg hover:bg-gray-800 transition-colors">
                    <i class="fas fa-exchange-alt w-5 mr-3"></i>
                    Interlibrary Loan
                </a>
            </li>
            
            <!-- Tools -->
            <li class="pt-4 border-t border-gray-700">
                <div class="text-xs text-gray-400 uppercase tracking-wider mb-3">Tools & Utilities</div>
            </li>
            
            <!-- Barcode Generator -->
            <li>
                <a href="#" class="block py-3 px-4 rounded-lg hover:bg-gray-800 transition-colors">
                    <i class="fas fa-barcode w-5 mr-3"></i>
                    Barcode Generator
                </a>
            </li>
            
            <!-- Label Printer -->
            <li>
                <a href="#" class="block py-3 px-4 rounded-lg hover:bg-gray-800 transition-colors">
                    <i class="fas fa-print w-5 mr-3"></i>
                    Label Printer
                </a>
            </li>
            
            <!-- MARC Editor -->
            <li>
                <a href="#" class="block py-3 px-4 rounded-lg hover:bg-gray-800 transition-colors">
                    <i class="fas fa-edit w-5 mr-3"></i>
                    MARC Editor
                </a>
            </li>
        </ul>
        
        <!-- Today's Summary -->
        <div class="mt-8 p-4 bg-gray-800 rounded-lg">
            <h4 class="text-sm font-semibold mb-3">Today's Summary</h4>
            <div class="space-y-2 text-xs">
                <div class="flex justify-between">
                    <span class="text-gray-400">Checkouts:</span>
                    <span class="font-medium">{{ App\Models\Borrowing::whereDate('created_at', now())->count() }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-400">Returns:</span>
                    <span class="font-medium">{{ App\Models\Borrowing::whereDate('updated_at', now())->where('status', 'returned')->count() }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-400">New Members:</span>
                    <span class="font-medium">{{ App\Models\User::whereDate('created_at', now())->where('role', 'borrower')->count() }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-400">Overdues:</span>
                    <span class="font-medium text-red-400">{{ App\Models\Borrowing::where('status', 'borrowed')->where('expected_return_date', '<', now())->count() }}</span>
                </div>
            </div>
        </div>
    </div>
</aside>

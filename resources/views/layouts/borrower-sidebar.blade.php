<!-- Borrower Sidebar -->
<aside class="w-64 bg-gray-900 text-white min-h-screen sidebar-scroll">
    <div class="p-4">
        <div class="mb-6">
            <h3 class="text-lg font-semibold mb-2">My Library Portal</h3>
            <div class="text-xs text-gray-400">Personal Account</div>
        </div>
        
        <ul class="space-y-2 sidebar-nav">
            <!-- Dashboard -->
            <li>
                <a href="{{ route('borrower.dashboard') }}" class="block py-3 px-4 rounded-lg hover:bg-gray-800 transition-colors {{ request()->routeIs('borrower.dashboard') ? 'bg-gray-800 border-l-4 border-purple-500' : '' }}">
                    <i class="fas fa-home w-5 mr-3"></i>
                    My Dashboard
                </a>
            </li>
            
            <!-- Catalog Search -->
            <li>
                <a href="{{ route('catalog') }}" class="block py-3 px-4 rounded-lg hover:bg-gray-800 transition-colors {{ request()->routeIs('catalog*') ? 'bg-gray-800 border-l-4 border-purple-500' : '' }}">
                    <i class="fas fa-search w-5 mr-3"></i>
                    Search Catalog
                </a>
            </li>
            
            <!-- My Borrowings -->
            <li>
                <a href="{{ route('borrower.borrowings') }}" class="block py-3 px-4 rounded-lg hover:bg-gray-800 transition-colors {{ request()->routeIs('borrower.borrowings') ? 'bg-gray-800 border-l-4 border-purple-500' : '' }}">
                    <i class="fas fa-book w-5 mr-3"></i>
                    My Borrowings
                </a>
            </li>
            
            <!-- My Holds -->
            <li>
                <a href="{{ route('borrower.holds') }}" class="block py-3 px-4 rounded-lg hover:bg-gray-800 transition-colors {{ request()->routeIs('borrower.holds') ? 'bg-gray-800 border-l-4 border-purple-500' : '' }}">
                    <i class="fas fa-bookmark w-5 mr-3"></i>
                    My Holds
                </a>
            </li>
            
            <!-- Profile -->
            <li>
                <a href="{{ route('borrower.profile') }}" class="block py-3 px-4 rounded-lg hover:bg-gray-800 transition-colors {{ request()->routeIs('borrower.profile') ? 'bg-gray-800 border-l-4 border-purple-500' : '' }}">
                    <i class="fas fa-user w-5 mr-3"></i>
                    My Profile
                </a>
            </li>
            
            <!-- Reading History -->
            <li class="pt-4 border-t border-gray-700">
                <a href="#" class="block py-3 px-4 rounded-lg hover:bg-gray-800 transition-colors">
                    <i class="fas fa-history w-5 mr-3"></i>
                    Reading History
                </a>
            </li>
            
            <!-- Recommendations -->
            <li>
                <a href="#" class="block py-3 px-4 rounded-lg hover:bg-gray-800 transition-colors">
                    <i class="fas fa-star w-5 mr-3"></i>
                    Recommendations
                </a>
            </li>
            
            <!-- Reading Lists -->
            <li>
                <a href="#" class="block py-3 px-4 rounded-lg hover:bg-gray-800 transition-colors">
                    <i class="fas fa-list w-5 mr-3"></i>
                    Reading Lists
                </a>
            </li>
            
            <!-- Fines & Fees -->
            <li class="pt-4 border-t border-gray-700">
                <a href="#" class="block py-3 px-4 rounded-lg hover:bg-gray-800 transition-colors">
                    <i class="fas fa-dollar-sign w-5 mr-3"></i>
                    Fines & Fees
                </a>
            </li>
            
            <!-- Messages -->
            <li>
                <a href="#" class="block py-3 px-4 rounded-lg hover:bg-gray-800 transition-colors">
                    <i class="fas fa-envelope w-5 mr-3"></i>
                    Messages
                    <span class="ml-auto bg-red-500 text-white text-xs px-2 py-1 rounded-full">3</span>
                </a>
            </li>
            
            <!-- Help & Support -->
            <li class="pt-4 border-t border-gray-700">
                <div class="text-xs text-gray-400 uppercase tracking-wider mb-3">Help & Support</div>
            </li>
            
            <!-- Library Hours -->
            <li>
                <a href="#" class="block py-3 px-4 rounded-lg hover:bg-gray-800 transition-colors">
                    <i class="fas fa-clock w-5 mr-3"></i>
                    Library Hours
                </a>
            </li>
            
            <!-- Contact Us -->
            <li>
                <a href="#" class="block py-3 px-4 rounded-lg hover:bg-gray-800 transition-colors">
                    <i class="fas fa-phone w-5 mr-3"></i>
                    Contact Us
                </a>
            </li>
            
            <!-- FAQ -->
            <li>
                <a href="#" class="block py-3 px-4 rounded-lg hover:bg-gray-800 transition-colors">
                    <i class="fas fa-question-circle w-5 mr-3"></i>
                    FAQ
                </a>
            </li>
        </ul>
        
        <!-- Account Status -->
        <div class="mt-8 p-4 bg-gray-800 rounded-lg">
            <h4 class="text-sm font-semibold mb-3">Account Status</h4>
            <div class="space-y-2 text-xs">
                <div class="flex justify-between">
                    <span class="text-gray-400">Member ID:</span>
                    <span class="font-medium">{{ Auth::user()->membership_id }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-400">Status:</span>
                    <span class="font-medium {{ Auth::user()->isMembershipValid() ? 'text-green-400' : 'text-red-400' }}">
                        {{ Auth::user()->getMembershipStatus() }}
                    </span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-400">Expires:</span>
                    <span class="font-medium">{{ Auth::user()->membership_expiry ? Auth::user()->membership_expiry->format('M d, Y') : 'Never' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-400">Items Out:</span>
                    <span class="font-medium">{{ Auth::user()->borrowings()->where('status', 'borrowed')->count() }}</span>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="mt-4 p-4 bg-purple-900 rounded-lg">
            <h4 class="text-sm font-semibold mb-3">Quick Actions</h4>
            <div class="space-y-2">
                <a href="{{ route('catalog') }}" class="block w-full text-center bg-purple-700 hover:bg-purple-600 py-2 px-3 rounded text-xs transition-colors">
                    <i class="fas fa-search mr-2"></i>
                    Search Catalog
                </a>
                <a href="{{ route('borrower.holds') }}" class="block w-full text-center bg-purple-700 hover:bg-purple-600 py-2 px-3 rounded text-xs transition-colors">
                    <i class="fas fa-bookmark mr-2"></i>
                    View Holds
                </a>
                <a href="{{ route('borrower.profile') }}" class="block w-full text-center bg-purple-700 hover:bg-purple-600 py-2 px-3 rounded text-xs transition-colors">
                    <i class="fas fa-user mr-2"></i>
                    Update Profile
                </a>
            </div>
        </div>
    </div>
</aside>

<!-- Admin Sidebar -->
<aside id="sidebar" class="w-64 bg-gray-900 text-white h-screen fixed left-0 top-0 overflow-y-auto sidebar-scroll lg:relative lg:translate-x-0 -translate-x-full sidebar-mobile z-50">
    <div class="p-4 h-full flex flex-col">
        <div class="mb-6">
            <h3 class="text-lg font-semibold mb-2">Admin Portal</h3>
            <div class="text-xs text-gray-400">System Administration</div>
        </div>
        
        <ul class="space-y-2 sidebar-nav flex-1 overflow-y-auto">
            <!-- Dashboard -->
            <li>
                <a href="{{ route('dashboard') }}" class="block py-3 px-4 rounded-lg hover:bg-gray-800 transition-colors {{ request()->routeIs('dashboard') ? 'bg-gray-800 border-l-4 border-blue-500' : '' }}">
                    <i class="fas fa-tachometer-alt w-5 mr-3"></i>
                    System Dashboard
                </a>
            </li>
            
            <!-- User Management -->
            <li>
                <a href="{{ route('users.index') }}" class="block py-3 px-4 rounded-lg hover:bg-gray-800 transition-colors {{ request()->routeIs('users.*') ? 'bg-gray-800 border-l-4 border-blue-500' : '' }}">
                    <i class="fas fa-users-cog w-5 mr-3"></i>
                    User Management
                </a>
            </li>
            
            <!-- Books Management -->
            <li>
                <a href="{{ route('books.index') }}" class="block py-3 px-4 rounded-lg hover:bg-gray-800 transition-colors {{ request()->routeIs('books.*') ? 'bg-gray-800 border-l-4 border-blue-500' : '' }}">
                    <i class="fas fa-book w-5 mr-3"></i>
                    Catalog Management
                </a>
            </li>
            
            <!-- Members Management -->
            <li>
                <a href="{{ route('members.index') }}" class="block py-3 px-4 rounded-lg hover:bg-gray-800 transition-colors {{ request()->routeIs('members.*') ? 'bg-gray-800 border-l-4 border-blue-500' : '' }}">
                    <i class="fas fa-user-friends w-5 mr-3"></i>
                    Member Management
                </a>
            </li>
            
            <!-- Circulation -->
            <li>
                <a href="{{ route('borrowings.index') }}" class="block py-3 px-4 rounded-lg hover:bg-gray-800 transition-colors {{ request()->routeIs('borrowings.*') ? 'bg-gray-800 border-l-4 border-blue-500' : '' }}">
                    <i class="fas fa-exchange-alt w-5 mr-3"></i>
                    Circulation
                </a>
            </li>
            
            <!-- Reports -->
            <li>
                <a href="{{ route('reports.index') }}" class="block py-3 px-4 rounded-lg hover:bg-gray-800 transition-colors {{ request()->routeIs('reports.index') ? 'bg-gray-800 border-l-4 border-blue-500' : '' }}">
                    <i class="fas fa-chart-bar w-5 mr-3"></i>
                    Reports & Analytics
                </a>
            </li>
            
            <!-- System Settings -->
            <li class="pt-4 border-t border-gray-700">
                <a href="{{ route('settings') }}" class="block py-3 px-4 rounded-lg hover:bg-gray-800 transition-colors {{ request()->routeIs('settings') ? 'bg-gray-800 border-l-4 border-blue-500' : '' }}">
                    <i class="fas fa-cogs w-5 mr-3"></i>
                    System Settings
                </a>
            </li>
            
            <!-- Audit Logs -->
            <li>
                <a href="{{ route('audit-logs') }}" class="block py-3 px-4 rounded-lg hover:bg-gray-800 transition-colors {{ request()->routeIs('audit-logs') ? 'bg-gray-800 border-l-4 border-blue-500' : '' }}">
                    <i class="fas fa-history w-5 mr-3"></i>
                    Audit Logs
                </a>
            </li>
            
            <!-- Backup & Restore -->
            <li>
                <a href="{{ route('backup-restore') }}" class="block py-3 px-4 rounded-lg hover:bg-gray-800 transition-colors {{ request()->routeIs('backup-restore') ? 'bg-gray-800 border-l-4 border-blue-500' : '' }}">
                    <i class="fas fa-database w-5 mr-3"></i>
                    Backup & Restore
                </a>
            </li>
        </ul>
        
        <!-- Quick Stats -->
        <div class="mt-auto p-4 bg-gray-800 rounded-lg">
            <h4 class="text-sm font-semibold mb-3">Quick Stats</h4>
            <div class="space-y-2 text-xs">
                <div class="flex justify-between">
                    <span class="text-gray-400">Total Users:</span>
                    <span class="font-medium">{{ App\Models\User::count() }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-400">Active Borrowings:</span>
                    <span class="font-medium">{{ App\Models\Borrowing::where('status', 'borrowed')->count() }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-400">System Uptime:</span>
                    <span class="font-medium">99.9%</span>
                </div>
            </div>
        </div>
    </div>
</aside>

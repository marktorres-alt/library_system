<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Destiny Library System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        * { font-family: 'Inter', sans-serif; }
        
        :root {
            --primary: #1e3a8a;
            --secondary: #f59e0b;
            --accent: #3b82f6;
            --dark: #111827;
            --light: #f9fafb;
        }
        
        .sidebar { background: linear-gradient(135deg, var(--primary) 0%, #2563eb 100%); }
        .sidebar-item { transition: all 0.3s ease; }
        .sidebar-item:hover { background: rgba(255,255,255,0.1); transform: translateX(5px); }
        .sidebar-item.active { background: rgba(255,255,255,0.2); border-left: 4px solid var(--secondary); }
        .stat-card { transition: all 0.3s ease; }
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1); }
        .quick-action { transition: all 0.3s ease; }
        .quick-action:hover { transform: translateY(-2px); box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1); }
        
        @media (max-width: 768px) {
            .sidebar { position: fixed; z-index: 50; transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .sidebar-overlay { display: block; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 40; }
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Mobile Sidebar Overlay -->
    <div id="sidebarOverlay" class="hidden fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden" onclick="closeSidebar()"></div>
    
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside id="sidebar" class="sidebar w-64 flex-shrink-0 transition-all duration-300 fixed lg:relative lg:translate-x-0 -translate-x-full z-50 lg:z-auto">
            <div class="h-full px-3 py-4 overflow-y-auto">
                <div class="flex items-center mb-8">
                    <div class="w-10 h-10 bg-yellow-400 rounded-lg flex items-center justify-center">
                        <i class="fas fa-book-open text-white"></i>
                    </div>
                    <span class="ml-3 text-white font-bold text-xl">Destiny Library</span>
                </div>
                
                <nav class="space-y-2">
                    <a href="#" class="sidebar-item active flex items-center px-4 py-3 text-white rounded-lg">
                        <i class="fas fa-home w-5"></i>
                        <span class="ml-3">Dashboard</span>
                    </a>
                    <a href="#" class="sidebar-item flex items-center px-4 py-3 text-white rounded-lg">
                        <i class="fas fa-books w-5"></i>
                        <span class="ml-3">Books Management</span>
                    </a>
                    <a href="#" class="sidebar-item flex items-center px-4 py-3 text-white rounded-lg">
                        <i class="fas fa-users w-5"></i>
                        <span class="ml-3">Members</span>
                    </a>
                    <a href="#" class="sidebar-item flex items-center px-4 py-3 text-white rounded-lg">
                        <i class="fas fa-exchange-alt w-5"></i>
                        <span class="ml-3">Borrow & Return</span>
                    </a>
                    <a href="#" class="sidebar-item flex items-center px-4 py-3 text-white rounded-lg">
                        <i class="fas fa-exclamation-triangle w-5"></i>
                        <span class="ml-3">Overdue & Fines</span>
                    </a>
                    <a href="#" class="sidebar-item flex items-center px-4 py-3 text-white rounded-lg">
                        <i class="fas fa-chart-bar w-5"></i>
                        <span class="ml-3">Reports</span>
                    </a>
                    <a href="#" class="sidebar-item flex items-center px-4 py-3 text-white rounded-lg">
                        <i class="fas fa-cog w-5"></i>
                        <span class="ml-3">Settings</span>
                    </a>
                    <a href="#" class="sidebar-item flex items-center px-4 py-3 text-white rounded-lg">
                        <i class="fas fa-sign-out-alt w-5"></i>
                        <span class="ml-3">Logout</span>
                    </a>
                </nav>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Top Navigation -->
            <header class="bg-white shadow-sm border-b border-gray-200">
                <div class="flex items-center justify-between px-6 py-4">
                    <div class="flex items-center">
                        <button onclick="toggleSidebar()" class="text-gray-500 hover:text-gray-600 focus:outline-none">
                            <i class="fas fa-bars text-xl"></i>
                        </button>
                        <h1 class="ml-4 text-2xl font-bold text-gray-800">Dashboard</h1>
                    </div>
                    
                    <div class="flex items-center space-x-4">
                        <div class="relative">
                            <input type="text" placeholder="Search..." class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
                            <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                        </div>
                        
                        <div class="relative">
                            <button class="relative p-2 text-gray-600 hover:text-gray-800">
                                <i class="fas fa-bell text-xl"></i>
                                <span class="absolute top-0 right-0 w-2 h-2 bg-red-500 rounded-full"></span>
                            </button>
                        </div>
                        
                        <div class="relative">
                            <button onclick="toggleDropdown()" class="flex items-center space-x-3 p-2 rounded-lg hover:bg-gray-100">
                                <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center">
                                    <span class="text-white font-semibold">JD</span>
                                </div>
                                <span class="text-gray-700 font-medium">John Doe</span>
                                <i class="fas fa-chevron-down text-gray-500"></i>
                            </button>
                            
                            <div id="userDropdown" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200">
                                <a href="#" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Profile</a>
                                <a href="#" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Settings</a>
                                <hr class="my-1">
                                <a href="#" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Logout</a>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main Content Area -->
            <main class="flex-1 overflow-y-auto p-6">
                <!-- Welcome Section -->
                <div class="mb-8">
                    <h2 class="text-3xl font-bold text-gray-800">Welcome back, John!</h2>
                    <p class="text-gray-600 mt-2">Here's what's happening with your library today.</p>
                </div>

                <!-- Quick Actions -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
                    <button class="quick-action bg-blue-600 text-white px-6 py-3 rounded-lg font-medium">
                        <i class="fas fa-plus mr-2"></i>Add Book
                    </button>
                    <button class="quick-action bg-green-600 text-white px-6 py-3 rounded-lg font-medium">
                        <i class="fas fa-user-plus mr-2"></i>Add Member
                    </button>
                    <button class="quick-action bg-yellow-500 text-white px-6 py-3 rounded-lg font-medium">
                        <i class="fas fa-hand-holding mr-2"></i>Borrow Book
                    </button>
                </div>

                <!-- Statistics Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <div class="stat-card bg-white rounded-lg shadow p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm">Total Books</p>
                                <p class="text-3xl font-bold text-gray-800">2,847</p>
                                <p class="text-green-500 text-sm mt-2">+12% from last month</p>
                            </div>
                            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-books text-blue-600 text-xl"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="stat-card bg-white rounded-lg shadow p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm">Total Members</p>
                                <p class="text-3xl font-bold text-gray-800">1,234</p>
                                <p class="text-green-500 text-sm mt-2">+8% from last month</p>
                            </div>
                            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-users text-green-600 text-xl"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="stat-card bg-white rounded-lg shadow p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm">Borrowed Books</p>
                                <p class="text-3xl font-bold text-gray-800">342</p>
                                <p class="text-yellow-500 text-sm mt-2">+5% from last week</p>
                            </div>
                            <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-hand-holding text-yellow-600 text-xl"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="stat-card bg-white rounded-lg shadow p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm">Overdue Books</p>
                                <p class="text-3xl font-bold text-red-600">23</p>
                                <p class="text-red-500 text-sm mt-2">Requires attention</p>
                            </div>
                            <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity Table -->
                <div class="bg-white rounded-lg shadow mb-8">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-800">Recent Activity</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Transaction ID</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Book Title</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Member</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">#B001</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">The Great Gatsby</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Alice Johnson</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-green-600">Borrow</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2024-01-15</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Active</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">#B002</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">To Kill a Mockingbird</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Bob Smith</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-blue-600">Return</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2024-01-14</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">Completed</span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Additional Sections -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Recently Added Books -->
                    <div class="bg-white rounded-lg shadow">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-800">Recently Added Books</h3>
                        </div>
                        <div class="p-6">
                            <div class="space-y-4">
                                <div class="flex items-center space-x-4 p-3 hover:bg-gray-50 rounded-lg transition">
                                    <div class="w-12 h-16 bg-blue-100 rounded flex items-center justify-center">
                                        <i class="fas fa-book text-blue-600"></i>
                                    </div>
                                    <div class="flex-1">
                                        <h4 class="font-medium text-gray-900">Digital Marketing Strategies</h4>
                                        <p class="text-sm text-gray-500">John Smith</p>
                                        <p class="text-xs text-gray-400">Added 2 hours ago</p>
                                    </div>
                                </div>
                                <div class="flex items-center space-x-4 p-3 hover:bg-gray-50 rounded-lg transition">
                                    <div class="w-12 h-16 bg-green-100 rounded flex items-center justify-center">
                                        <i class="fas fa-book text-green-600"></i>
                                    </div>
                                    <div class="flex-1">
                                        <h4 class="font-medium text-gray-900">Advanced Physics</h4>
                                        <p class="text-sm text-gray-500">Dr. Sarah Johnson</p>
                                        <p class="text-xs text-gray-400">Added 5 hours ago</p>
                                    </div>
                                </div>
                                <div class="flex items-center space-x-4 p-3 hover:bg-gray-50 rounded-lg transition">
                                    <div class="w-12 h-16 bg-yellow-100 rounded flex items-center justify-center">
                                        <i class="fas fa-book text-yellow-600"></i>
                                    </div>
                                    <div class="flex-1">
                                        <h4 class="font-medium text-gray-900">Modern Web Development</h4>
                                        <p class="text-sm text-gray-500">Mike Wilson</p>
                                        <p class="text-xs text-gray-400">Added 1 day ago</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Overdue Alerts Panel -->
                    <div class="bg-white rounded-lg shadow">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <div class="flex items-center justify-between">
                                <h3 class="text-lg font-semibold text-gray-800">Overdue Alerts</h3>
                                <span class="px-2 py-1 bg-red-100 text-red-800 text-xs font-semibold rounded-full">23 Overdue</span>
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="space-y-4">
                                <div class="p-3 bg-red-50 border border-red-200 rounded-lg">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <h4 class="font-medium text-gray-900">The Great Gatsby</h4>
                                            <p class="text-sm text-gray-600">Alice Johnson</p>
                                            <p class="text-xs text-red-600 font-semibold">5 days overdue</p>
                                        </div>
                                        <button class="px-3 py-1 bg-red-600 text-white text-sm rounded hover:bg-red-700 transition">
                                            Notify
                                        </button>
                                    </div>
                                </div>
                                <div class="p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <h4 class="font-medium text-gray-900">Programming Fundamentals</h4>
                                            <p class="text-sm text-gray-600">Bob Smith</p>
                                            <p class="text-xs text-yellow-600 font-semibold">2 days overdue</p>
                                        </div>
                                        <button class="px-3 py-1 bg-yellow-600 text-white text-sm rounded hover:bg-yellow-700 transition">
                                            Notify
                                        </button>
                                    </div>
                                </div>
                                <div class="p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <h4 class="font-medium text-gray-900">Data Science Basics</h4>
                                            <p class="text-sm text-gray-600">Carol White</p>
                                            <p class="text-xs text-yellow-600 font-semibold">1 day overdue</p>
                                        </div>
                                        <button class="px-3 py-1 bg-yellow-600 text-white text-sm rounded hover:bg-yellow-700 transition">
                                            Notify
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Monthly Statistics Chart -->
                <div class="bg-white rounded-lg shadow mt-6">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-800">Monthly Borrowing Statistics</h3>
                    </div>
                    <div class="p-6">
                        <div class="h-64 flex items-end justify-between space-x-2">
                            <div class="flex-1 flex flex-col items-center">
                                <div class="w-full bg-blue-500 rounded-t hover:bg-blue-600 transition" style="height: 60%"></div>
                                <span class="text-xs text-gray-600 mt-2">Jan</span>
                            </div>
                            <div class="flex-1 flex flex-col items-center">
                                <div class="w-full bg-blue-500 rounded-t hover:bg-blue-600 transition" style="height: 80%"></div>
                                <span class="text-xs text-gray-600 mt-2">Feb</span>
                            </div>
                            <div class="flex-1 flex flex-col items-center">
                                <div class="w-full bg-blue-500 rounded-t hover:bg-blue-600 transition" style="height: 70%"></div>
                                <span class="text-xs text-gray-600 mt-2">Mar</span>
                            </div>
                            <div class="flex-1 flex flex-col items-center">
                                <div class="w-full bg-blue-500 rounded-t hover:bg-blue-600 transition" style="height: 90%"></div>
                                <span class="text-xs text-gray-600 mt-2">Apr</span>
                            </div>
                            <div class="flex-1 flex flex-col items-center">
                                <div class="w-full bg-blue-500 rounded-t hover:bg-blue-600 transition" style="height: 85%"></div>
                                <span class="text-xs text-gray-600 mt-2">May</span>
                            </div>
                            <div class="flex-1 flex flex-col items-center">
                                <div class="w-full bg-blue-500 rounded-t hover:bg-blue-600 transition" style="height: 75%"></div>
                                <span class="text-xs text-gray-600 mt-2">Jun</span>
                            </div>
                        </div>
                        <div class="flex justify-center mt-4 space-x-6 text-sm">
                            <div class="flex items-center">
                                <div class="w-3 h-3 bg-blue-500 rounded mr-2"></div>
                                <span class="text-gray-600">Borrowed Books</span>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }
        
        function closeSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
        }
        
        function toggleDropdown() {
            const dropdown = document.getElementById('userDropdown');
            dropdown.classList.toggle('hidden');
        }
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const dropdown = document.getElementById('userDropdown');
            const button = event.target.closest('button');
            
            if (!button || !button.onclick || button.onclick.toString().indexOf('toggleDropdown') === -1) {
                dropdown.classList.add('hidden');
            }
        });
        
        // Handle window resize
        window.addEventListener('resize', function() {
            if (window.innerWidth >= 1024) {
                closeSidebar();
            }
        });
    </script>
</body>
</html>

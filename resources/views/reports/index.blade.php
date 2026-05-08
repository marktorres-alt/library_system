<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports & Analytics Dashboard - Destiny Library System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
        .chart-card { transition: all 0.3s ease; }
        .chart-card:hover { transform: translateY(-2px); box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1); }
        .export-btn { transition: all 0.3s ease; }
        .export-btn:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15); }
        .table-row { transition: all 0.3s ease; }
        .table-row:hover { background: #f8fafc; transform: translateX(2px); }
        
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
                    <a href="#" class="sidebar-item flex items-center px-4 py-3 text-white rounded-lg">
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
                    <a href="#" class="sidebar-item active flex items-center px-4 py-3 text-white rounded-lg">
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
                        <h1 class="ml-4 text-2xl font-bold text-gray-800">Reports & Analytics Dashboard</h1>
                    </div>
                    
                    <div class="flex items-center space-x-4">
                        <!-- Export Controls -->
                        <div class="flex items-center space-x-2">
                            <button class="export-btn bg-white border border-gray-300 text-gray-700 px-4 py-2 rounded-lg font-medium hover:bg-gray-50 flex items-center">
                                <i class="fas fa-file-csv mr-2"></i>CSV
                            </button>
                            <button class="export-btn bg-white border border-gray-300 text-gray-700 px-4 py-2 rounded-lg font-medium hover:bg-gray-50 flex items-center">
                                <i class="fas fa-file-pdf mr-2"></i>PDF
                            </button>
                            <button class="export-btn bg-white border border-gray-300 text-gray-700 px-4 py-2 rounded-lg font-medium hover:bg-gray-50 flex items-center">
                                <i class="fas fa-file-excel mr-2"></i>Excel
                            </button>
                        </div>
                        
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
                <!-- Summary Statistics Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-8">
                    <div class="stat-card bg-white rounded-lg shadow p-6">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-book text-blue-600 text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Total Books Borrowed</p>
                                <p class="text-2xl font-bold text-gray-900">1,247</p>
                                <p class="text-xs text-green-600 mt-1 flex items-center">
                                    <i class="fas fa-arrow-up mr-1"></i>+12% from last month
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="stat-card bg-white rounded-lg shadow p-6">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-users text-green-600 text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Active Members</p>
                                <p class="text-2xl font-bold text-gray-900">892</p>
                                <p class="text-xs text-green-600 mt-1 flex items-center">
                                    <i class="fas fa-arrow-up mr-1"></i>+8% from last month
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="stat-card bg-white rounded-lg shadow p-6">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Overdue Books</p>
                                <p class="text-2xl font-bold text-gray-900">23</p>
                                <p class="text-xs text-red-600 mt-1 flex items-center">
                                    <i class="fas fa-arrow-up mr-1"></i>+5 from last week
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="stat-card bg-white rounded-lg shadow p-6">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-money-bill-wave text-yellow-600 text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Total Fines Collected</p>
                                <p class="text-2xl font-bold text-gray-900">₱12,450</p>
                                <p class="text-xs text-green-600 mt-1 flex items-center">
                                    <i class="fas fa-arrow-up mr-1"></i>+₱850 this month
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="stat-card bg-white rounded-lg shadow p-6">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-chart-line text-purple-600 text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Monthly Borrow Growth</p>
                                <p class="text-2xl font-bold text-gray-900">15.3%</p>
                                <p class="text-xs text-green-600 mt-1 flex items-center">
                                    <i class="fas fa-arrow-up mr-1"></i>+3.2% increase
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Charts Section -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                    <!-- Monthly Borrowing Statistics -->
                    <div class="chart-card bg-white rounded-lg shadow p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-gray-800">Monthly Borrowing Statistics</h3>
                            <select class="text-sm border border-gray-300 rounded px-3 py-1">
                                <option>Last 6 Months</option>
                                <option>Last Year</option>
                                <option>All Time</option>
                            </select>
                        </div>
                        <div class="h-64">
                            <canvas id="monthlyBorrowChart"></canvas>
                        </div>
                    </div>

                    <!-- Most Borrowed Books -->
                    <div class="chart-card bg-white rounded-lg shadow p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-gray-800">Most Borrowed Books</h3>
                            <button class="text-sm text-blue-600 hover:text-blue-800">View All</button>
                        </div>
                        <div class="h-64">
                            <canvas id="mostBorrowedChart"></canvas>
                        </div>
                    </div>

                    <!-- Member Borrowing Activity -->
                    <div class="chart-card bg-white rounded-lg shadow p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-gray-800">Member Borrowing Activity</h3>
                            <button class="text-sm text-blue-600 hover:text-blue-800">Details</button>
                        </div>
                        <div class="h-64">
                            <canvas id="memberActivityChart"></canvas>
                        </div>
                    </div>

                    <!-- Overdue Reports Overview -->
                    <div class="chart-card bg-white rounded-lg shadow p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-gray-800">Overdue Reports Overview</h3>
                            <button class="text-sm text-red-600 hover:text-red-800">Manage</button>
                        </div>
                        <div class="h-64">
                            <canvas id="overdueChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Fine Collection Summary -->
                <div class="chart-card bg-white rounded-lg shadow p-6 mb-8">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-800">Fine Collection Summary</h3>
                        <div class="flex items-center space-x-4">
                            <div class="text-sm">
                                <span class="text-gray-500">Total Collected:</span>
                                <span class="font-bold text-green-600">₱12,450</span>
                            </div>
                            <div class="text-sm">
                                <span class="text-gray-500">Pending:</span>
                                <span class="font-bold text-yellow-600">₱3,250</span>
                            </div>
                        </div>
                    </div>
                    <div class="h-64">
                        <canvas id="fineCollectionChart"></canvas>
                    </div>
                </div>

                <!-- Tables Section -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Most Borrowed Books Table -->
                    <div class="bg-white rounded-lg shadow overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-800">Most Borrowed Books</h3>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Book Title</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Author</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Borrows</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr class="table-row">
                                        <td class="px-4 py-2 text-sm text-gray-900">The Great Gatsby</td>
                                        <td class="px-4 py-2 text-sm text-gray-500">F. Scott Fitzgerald</td>
                                        <td class="px-4 py-2 text-sm font-medium text-blue-600">47</td>
                                    </tr>
                                    <tr class="table-row">
                                        <td class="px-4 py-2 text-sm text-gray-900">To Kill a Mockingbird</td>
                                        <td class="px-4 py-2 text-sm text-gray-500">Harper Lee</td>
                                        <td class="px-4 py-2 text-sm font-medium text-blue-600">42</td>
                                    </tr>
                                    <tr class="table-row">
                                        <td class="px-4 py-2 text-sm text-gray-900">1984</td>
                                        <td class="px-4 py-2 text-sm text-gray-500">George Orwell</td>
                                        <td class="px-4 py-2 text-sm font-medium text-blue-600">38</td>
                                    </tr>
                                    <tr class="table-row">
                                        <td class="px-4 py-2 text-sm text-gray-900">Pride and Prejudice</td>
                                        <td class="px-4 py-2 text-sm text-gray-500">Jane Austen</td>
                                        <td class="px-4 py-2 text-sm font-medium text-blue-600">35</td>
                                    </tr>
                                    <tr class="table-row">
                                        <td class="px-4 py-2 text-sm text-gray-900">The Catcher in the Rye</td>
                                        <td class="px-4 py-2 text-sm text-gray-500">J.D. Salinger</td>
                                        <td class="px-4 py-2 text-sm font-medium text-blue-600">32</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Member Borrowing Activity Table -->
                    <div class="bg-white rounded-lg shadow overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-800">Member Activity</h3>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Member Name</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Books</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Last Activity</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr class="table-row">
                                        <td class="px-4 py-2 text-sm text-gray-900">Alice Johnson</td>
                                        <td class="px-4 py-2 text-sm font-medium text-green-600">24</td>
                                        <td class="px-4 py-2 text-sm text-gray-500">2 days ago</td>
                                    </tr>
                                    <tr class="table-row">
                                        <td class="px-4 py-2 text-sm text-gray-900">Bob Smith</td>
                                        <td class="px-4 py-2 text-sm font-medium text-green-600">18</td>
                                        <td class="px-4 py-2 text-sm text-gray-500">1 week ago</td>
                                    </tr>
                                    <tr class="table-row">
                                        <td class="px-4 py-2 text-sm text-gray-900">Carol White</td>
                                        <td class="px-4 py-2 text-sm font-medium text-green-600">15</td>
                                        <td class="px-4 py-2 text-sm text-gray-500">3 days ago</td>
                                    </tr>
                                    <tr class="table-row">
                                        <td class="px-4 py-2 text-sm text-gray-900">David Brown</td>
                                        <td class="px-4 py-2 text-sm font-medium text-yellow-600">12</td>
                                        <td class="px-4 py-2 text-sm text-gray-500">2 weeks ago</td>
                                    </tr>
                                    <tr class="table-row">
                                        <td class="px-4 py-2 text-sm text-gray-900">Emma Martinez</td>
                                        <td class="px-4 py-2 text-sm font-medium text-green-600">10</td>
                                        <td class="px-4 py-2 text-sm text-gray-500">5 days ago</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Overdue Reports Table -->
                    <div class="bg-white rounded-lg shadow overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-800">Overdue Reports</h3>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Member</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Days</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Fine</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr class="table-row">
                                        <td class="px-4 py-2 text-sm text-gray-900">David Brown</td>
                                        <td class="px-4 py-2 text-sm font-medium text-red-600">45</td>
                                        <td class="px-4 py-2 text-sm font-medium text-red-600">₱450</td>
                                    </tr>
                                    <tr class="table-row">
                                        <td class="px-4 py-2 text-sm text-gray-900">Alice Johnson</td>
                                        <td class="px-4 py-2 text-sm font-medium text-red-600">32</td>
                                        <td class="px-4 py-2 text-sm font-medium text-red-600">₱320</td>
                                    </tr>
                                    <tr class="table-row">
                                        <td class="px-4 py-2 text-sm text-gray-900">Bob Smith</td>
                                        <td class="px-4 py-2 text-sm font-medium text-yellow-600">10</td>
                                        <td class="px-4 py-2 text-sm font-medium text-yellow-600">₱100</td>
                                    </tr>
                                    <tr class="table-row">
                                        <td class="px-4 py-2 text-sm text-gray-900">Emma Martinez</td>
                                        <td class="px-4 py-2 text-sm font-medium text-red-600">7</td>
                                        <td class="px-4 py-2 text-sm font-medium text-red-600">₱70</td>
                                    </tr>
                                    <tr class="table-row">
                                        <td class="px-4 py-2 text-sm text-gray-900">Frank Wilson</td>
                                        <td class="px-4 py-2 text-sm font-medium text-yellow-600">5</td>
                                        <td class="px-4 py-2 text-sm font-medium text-yellow-600">₱50</td>
                                    </tr>
                                </tbody>
                            </table>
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

        // Initialize Charts
        document.addEventListener('DOMContentLoaded', function() {
            // Monthly Borrowing Statistics Chart
            const monthlyCtx = document.getElementById('monthlyBorrowChart').getContext('2d');
            new Chart(monthlyCtx, {
                type: 'line',
                data: {
                    labels: ['Aug', 'Sep', 'Oct', 'Nov', 'Dec', 'Jan'],
                    datasets: [{
                        label: 'Books Borrowed',
                        data: [180, 195, 210, 225, 240, 247],
                        borderColor: '#3b82f6',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        tension: 0.4,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });

            // Most Borrowed Books Chart
            const mostBorrowedCtx = document.getElementById('mostBorrowedChart').getContext('2d');
            new Chart(mostBorrowedCtx, {
                type: 'bar',
                data: {
                    labels: ['The Great Gatsby', 'To Kill a Mockingbird', '1984', 'Pride and Prejudice', 'The Catcher'],
                    datasets: [{
                        label: 'Times Borrowed',
                        data: [47, 42, 38, 35, 32],
                        backgroundColor: ['#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6']
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });

            // Member Activity Chart
            const memberActivityCtx = document.getElementById('memberActivityChart').getContext('2d');
            new Chart(memberActivityCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Active Members', 'Inactive Members', 'New Members'],
                    datasets: [{
                        data: [892, 234, 67],
                        backgroundColor: ['#10b981', '#ef4444', '#3b82f6']
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });

            // Overdue Reports Chart
            const overdueCtx = document.getElementById('overdueChart').getContext('2d');
            new Chart(overdueCtx, {
                type: 'bar',
                data: {
                    labels: ['Aug', 'Sep', 'Oct', 'Nov', 'Dec', 'Jan'],
                    datasets: [{
                        label: 'Overdue Books',
                        data: [15, 18, 12, 20, 25, 23],
                        backgroundColor: '#ef4444'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });

            // Fine Collection Chart
            const fineCollectionCtx = document.getElementById('fineCollectionChart').getContext('2d');
            new Chart(fineCollectionCtx, {
                type: 'line',
                data: {
                    labels: ['Aug', 'Sep', 'Oct', 'Nov', 'Dec', 'Jan'],
                    datasets: [{
                        label: 'Fines Collected',
                        data: [1800, 2100, 1950, 2300, 2400, 2450],
                        borderColor: '#10b981',
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                        tension: 0.4,
                        fill: true
                    }, {
                        label: 'Pending Fines',
                        data: [2800, 3200, 3500, 3100, 3300, 3250],
                        borderColor: '#f59e0b',
                        backgroundColor: 'rgba(245, 158, 11, 0.1)',
                        tension: 0.4,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        });
    </script>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Destiny Library System')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Clean sidebar scrollbar */
        .sidebar-scroll {
            overflow-y: auto;
            max-height: calc(100vh - 8rem);
        }
        
        .sidebar-scroll::-webkit-scrollbar {
            width: 8px;
        }
        
        .sidebar-scroll::-webkit-scrollbar-track {
            background: transparent;
        }
        
        .sidebar-scroll::-webkit-scrollbar-thumb {
            background: #4b5563;
            border-radius: 4px;
        }
        
        .sidebar-scroll::-webkit-scrollbar-thumb:hover {
            background: #374151;
        }
        
        /* Firefox scrollbar */
        .sidebar-scroll {
            scrollbar-width: thin;
            scrollbar-color: #4b5563 transparent;
        }
        
        /* Mobile responsive sidebar */
        @media (max-width: 1024px) {
            .sidebar-mobile {
                transform: translateX(-100%);
                transition: transform 0.3s ease-in-out;
            }
            
            .sidebar-mobile.open {
                transform: translateX(0);
            }
            
            .main-content-mobile {
                margin-left: 0 !important;
            }
        }
    </style>
    <script>
        tailwind.config = {
            theme: {
                extend: {}
            }
        }
    </script>
</head>
<body class="bg-gray-50">
    <div class="min-h-screen">
        <!-- Mobile Sidebar Overlay -->
        @auth
            <div id="sidebarOverlay" onclick="closeSidebar()" class="fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden hidden"></div>
        @endauth
        <!-- Top Navigation Bar -->
        <nav class="bg-gradient-to-r from-blue-600 to-blue-800 text-white shadow-lg">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <!-- Mobile Menu Toggle -->
                        @auth
                            <button onclick="toggleSidebar()" class="lg:hidden mr-3 p-2 rounded-md hover:bg-blue-700 transition-colors">
                                <i class="fas fa-bars text-white"></i>
                            </button>
                        @endif
                        
                        @auth
                            <a href="{{ Auth::user()->isAdmin() || Auth::user()->isLibrarian() ? route('dashboard') : (Auth::user()->isAssistant() ? route('assistant.dashboard') : route('borrower.dashboard')) }}" class="text-xl font-bold hover:text-blue-200 transition-colors flex items-center">
                                <i class="fas fa-book-open mr-2"></i>
                                Destiny Library System
                            </a>
                        @else
                            <a href="{{ url('/') }}" class="text-xl font-bold hover:text-blue-200 transition-colors flex items-center">
                                <i class="fas fa-book-open mr-2"></i>
                                Destiny Library System
                            </a>
                        @endauth
                    </div>
                    
                    <div class="flex items-center space-x-4">
                        @auth
                            <div class="flex items-center space-x-3">
                                <div class="text-right">
                                    <div class="text-sm font-medium">{{ Auth::user()->name }}</div>
                                    <div class="text-xs opacity-75">{{ Auth::user()->membership_id ?? 'N/A' }}</div>
                                </div>
                                <span class="text-xs bg-white text-blue-800 px-2 py-1 rounded-full font-semibold">
                                    {{ ucfirst(Auth::user()->role) }}
                                </span>
                                @if(Auth::user()->isBorrower() && Auth::user()->membership_expiry)
                                    <span class="text-xs {{ Auth::user()->isMembershipValid() ? 'bg-green-500' : 'bg-red-500' }} px-2 py-1 rounded">
                                        {{ Auth::user()->getMembershipStatus() }}
                                    </span>
                                @endif
                            </div>
                            <form method="POST" action="{{ route('logout') }}" class="inline">
                                @csrf
                                <button type="submit" class="bg-blue-700 hover:bg-blue-900 px-4 py-2 rounded text-sm transition-colors flex items-center">
                                    <i class="fas fa-sign-out-alt mr-2"></i>
                                    Logout
                                </button>
                            </form>
                        @else
                            <a href="/catalog" class="text-white hover:text-blue-200 px-4 py-2 transition-colors">
                                <i class="fas fa-search mr-2"></i>
                                Browse Catalog
                            </a>
                            <a href="{{ route('login') }}" class="bg-blue-700 hover:bg-blue-900 px-4 py-2 rounded text-sm transition-colors">
                                <i class="fas fa-sign-in-alt mr-2"></i>
                                Login
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>

        <!-- Main Layout -->
        @auth
            <div class="flex">
                <!-- Role-Based Sidebar -->
                @if(Auth::user()->isAdmin())
                    @include('layouts.admin-sidebar')
                @elseif(Auth::user()->isLibrarian())
                    @include('layouts.librarian-sidebar')
                @elseif(Auth::user()->isAssistant())
                    @include('layouts.assistant-sidebar')
                @elseif(Auth::user()->isBorrower())
                    @include('layouts.borrower_sidebar')
                @endif

                <!-- Main Content Area -->
                <main class="flex-1 p-6 ml-0 lg:ml-64 main-content-mobile">
                    <!-- Flash Messages -->
                    @if(session('success'))
                        <div class="mb-4 bg-green-100 border-l-4 border-green-500 text-green-700 px-4 py-3 rounded">
                            <i class="fas fa-check-circle mr-2"></i>
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="mb-4 bg-red-100 border-l-4 border-red-500 text-red-700 px-4 py-3 rounded">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            {{ session('error') }}
                        </div>
                    @endif

                    @if(session('warning'))
                        <div class="mb-4 bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 px-4 py-3 rounded">
                            <i class="fas fa-exclamation-triangle mr-2"></i>
                            {{ session('warning') }}
                        </div>
                    @endif

                    @if(session('info'))
                        <div class="mb-4 bg-blue-100 border-l-4 border-blue-500 text-blue-700 px-4 py-3 rounded">
                            <i class="fas fa-info-circle mr-2"></i>
                            {{ session('info') }}
                        </div>
                    @endif

                    @yield('content')
                </main>
            </div>
        @else
            <!-- Public Content for non-authenticated users -->
            <main class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
                @yield('content')
            </main>
        @endauth
    </div>

    @stack('scripts')
    
    <!-- Mobile Sidebar JavaScript -->
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            
            sidebar.classList.toggle('open');
            overlay.classList.toggle('hidden');
        }
        
        function closeSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            
            sidebar.classList.remove('open');
            overlay.classList.add('hidden');
        }
        
        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            
            if (window.innerWidth < 1024 && 
                !sidebar.contains(event.target) && 
                !overlay.contains(event.target) && 
                sidebar.classList.contains('open')) {
                closeSidebar();
            }
        });
        
        // Handle window resize
        window.addEventListener('resize', function() {
            if (window.innerWidth >= 1024) {
                const sidebar = document.getElementById('sidebar');
                const overlay = document.getElementById('sidebarOverlay');
                sidebar.classList.remove('open');
                overlay.classList.add('hidden');
            }
        });
    </script>
</body>
</html>

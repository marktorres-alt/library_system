<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Destiny Library Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Custom animations and styles */
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        
        * {
            font-family: 'Inter', sans-serif;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        
        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        
        .animate-fade-in-up {
            animation: fadeInUp 0.8s ease-out;
        }
        
        .animate-float {
            animation: float 6s ease-in-out infinite;
        }
        
        .animate-slide-in {
            animation: slideInLeft 0.6s ease-out;
        }
        
        .animate-pulse-slow {
            animation: pulse 3s ease-in-out infinite;
        }
        
        .hero-gradient {
            background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 25%, #3b82f6 50%, #1e40af 75%, #1e3a8a 100%);
            position: relative;
            overflow: hidden;
        }
        
        .hero-pattern {
            background-image: 
                radial-gradient(circle at 20% 50%, rgba(255, 255, 255, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(255, 255, 255, 0.08) 0%, transparent 50%),
                radial-gradient(circle at 40% 20%, rgba(255, 255, 255, 0.06) 0%, transparent 50%);
        }
        
        .card-hover {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .card-hover:hover {
            transform: translateY(-12px) scale(1.02);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(59, 130, 246, 0.4);
        }
        
        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }
        
        .btn-primary:hover::before {
            left: 100%;
        }
        
        .btn-secondary {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .btn-secondary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(245, 158, 11, 0.4);
        }
        
        .btn-secondary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }
        
        .btn-secondary:hover::before {
            left: 100%;
        }
        
        .nav-link {
            position: relative;
            transition: all 0.3s ease;
        }
        
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 50%;
            width: 0;
            height: 2px;
            background: #3b82f6;
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }
        
        .nav-link:hover::after {
            width: 100%;
        }
        
        .icon-bg {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            transition: all 0.3s ease;
        }
        
        .icon-bg:hover {
            transform: scale(1.1) rotate(5deg);
        }
        
        .stat-card {
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }
        
        .counter {
            font-variant-numeric: tabular-nums;
        }
        
        /* Smooth scrolling */
        html {
            scroll-behavior: smooth;
        }
        
        /* Mobile menu animation */
        .mobile-menu {
            transform: translateX(-100%);
            transition: transform 0.3s ease;
        }
        
        .mobile-menu.active {
            transform: translateX(0);
        }
        
        /* Glassmorphism effect */
        .glass {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        /* Feature card gradient backgrounds */
        .feature-card-1 { background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); }
        .feature-card-2 { background: linear-gradient(135deg, #10b981 0%, #059669 100%); }
        .feature-card-3 { background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); }
        .feature-card-4 { background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); }
        .feature-card-5 { background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); }
        .feature-card-6 { background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%); }
    </style>
</head>
    <!-- Fixed Top Navigation -->
    <nav class="fixed top-0 left-0 right-0 z-50 glass shadow-lg border-b border-gray-200/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo/Brand -->
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-600 to-blue-800 rounded-lg flex items-center justify-center shadow-lg">
                        <i class="fas fa-book-open text-white text-lg"></i>
                    </div>
                    <div>
                        <span class="text-xl font-bold bg-gradient-to-r from-blue-900 to-blue-600 bg-clip-text text-transparent">
                            Destiny Library
                        </span>
                        <div class="text-xs text-gray-500">Management System</div>
                    </div>
                </div>
                
                <!-- Desktop Navigation Menu -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="#home" class="nav-link text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium transition-colors">
                        <i class="fas fa-home mr-2"></i>Home
                    </a>
                    <a href="#features" class="nav-link text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium transition-colors">
                        <i class="fas fa-cube mr-2"></i>Features
                    </a>
                    <a href="#about" class="nav-link text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium transition-colors">
                        <i class="fas fa-info-circle mr-2"></i>About
                    </a>
                    @guest
                        <a href="{{ route('login') }}" class="btn-primary text-white px-6 py-2 rounded-full text-sm font-medium shadow-lg">
                            <i class="fas fa-sign-in-alt mr-2"></i>Login
                        </a>
                        <a href="{{ route('register') }}" class="btn-secondary text-white px-6 py-2 rounded-full text-sm font-medium shadow-lg">
                            <i class="fas fa-user-plus mr-2"></i>Register
                        </a>
                    @endguest
                </div>
                
                <!-- Mobile Menu Button -->
                <div class="md:hidden">
                    <button onclick="toggleMobileMenu()" class="text-gray-700 hover:text-blue-600 p-2 rounded-lg hover:bg-gray-100 transition-all">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Mobile Menu -->
        <div id="mobileMenu" class="mobile-menu fixed top-16 left-0 right-0 h-screen bg-white shadow-xl md:hidden">
            <div class="px-4 py-6 space-y-4">
                <a href="#home" onclick="closeMobileMenu()" class="block text-gray-700 hover:text-blue-600 hover:bg-blue-50 px-4 py-3 rounded-lg text-sm font-medium transition-all">
                    <i class="fas fa-home mr-3"></i>Home
                </a>
                <a href="#features" onclick="closeMobileMenu()" class="block text-gray-700 hover:text-blue-600 hover:bg-blue-50 px-4 py-3 rounded-lg text-sm font-medium transition-all">
                    <i class="fas fa-cube mr-3"></i>Features
                </a>
                <a href="#about" onclick="closeMobileMenu()" class="block text-gray-700 hover:text-blue-600 hover:bg-blue-50 px-4 py-3 rounded-lg text-sm font-medium transition-all">
                    <i class="fas fa-info-circle mr-3"></i>About
                </a>
                @guest
                    <a href="{{ route('login') }}" onclick="closeMobileMenu()" class="block btn-primary text-white px-4 py-3 rounded-lg text-sm font-medium text-center">
                        <i class="fas fa-sign-in-alt mr-2"></i>Login
                    </a>
                    <a href="{{ route('register') }}" onclick="closeMobileMenu()" class="block btn-secondary text-white px-4 py-3 rounded-lg text-sm font-medium text-center">
                        <i class="fas fa-user-plus mr-2"></i>Register
                    </a>
                @endguest
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero-gradient hero-pattern text-white pt-24 pb-20 relative">
        <!-- Animated background elements -->
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute -top-10 -left-10 w-40 h-40 bg-white/10 rounded-full animate-float"></div>
            <div class="absolute top-20 -right-20 w-60 h-60 bg-white/8 rounded-full animate-float" style="animation-delay: 2s;"></div>
            <div class="absolute -bottom-10 left-1/4 w-32 h-32 bg-white/6 rounded-full animate-float" style="animation-delay: 4s;"></div>
        </div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <!-- Hero Content -->
                <div class="animate-fade-in-up">
                    <div class="mb-6">
                        <span class="inline-block px-4 py-2 bg-white/20 backdrop-blur-sm rounded-full text-sm font-medium mb-4">
                            <i class="fas fa-star mr-2"></i>Smart Library Solution
                        </span>
                    </div>
                    <h1 class="text-4xl md:text-6xl font-bold mb-6 leading-tight">
                        Smart Library
                        <span class="block text-blue-200">Management System</span>
                    </h1>
                    <p class="text-lg md:text-xl text-blue-100 mb-8 leading-relaxed max-w-lg">
                        Manage books, library members, borrowing and returning records, overdue tracking, and reports efficiently with our comprehensive digital library solution designed for modern educational institutions.
                    </p>
                    
                    <!-- Call-to-Action Buttons -->
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="{{ route('register') }}" 
                           class="btn-primary text-white px-8 py-4 rounded-full font-semibold text-lg shadow-xl hover:shadow-2xl">
                            <i class="fas fa-rocket mr-3"></i>
                            Get Started
                        </a>
                        <a href="{{ route('login') }}" 
                           class="btn-secondary text-white px-8 py-4 rounded-full font-semibold text-lg shadow-xl hover:shadow-2xl">
                            <i class="fas fa-sign-in-alt mr-3"></i>
                            Login Now
                        </a>
                    </div>
                    
                    <!-- Trust indicators -->
                    <div class="mt-8 flex items-center space-x-6 text-sm text-blue-200">
                        <div class="flex items-center">
                            <i class="fas fa-shield-alt mr-2"></i>
                            <span>Secure</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-users mr-2"></i>
                            <span>500+ Libraries</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-star mr-2"></i>
                            <span>4.9 Rating</span>
                        </div>
                    </div>
                </div>
                
                <!-- Hero Illustration -->
                <div class="hidden lg:block animate-float">
                    <div class="relative">
                        <!-- Library Icon Background -->
                        <div class="absolute inset-0 flex items-center justify-center">
                            <div class="grid grid-cols-3 gap-6 opacity-20">
                                <i class="fas fa-book text-5xl"></i>
                                <i class="fas fa-bookmark text-5xl"></i>
                                <i class="fas fa-graduation-cap text-5xl"></i>
                                <i class="fas fa-chart-line text-5xl"></i>
                                <i class="fas fa-shield-alt text-5xl"></i>
                                <i class="fas fa-database text-5xl"></i>
                            </div>
                        </div>
                        <!-- Central Library Icon -->
                        <div class="relative z-10 text-center">
                            <div class="w-32 h-32 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center mx-auto animate-pulse-slow">
                                <i class="fas fa-book-open text-6xl"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16 animate-fade-in-up">
                <span class="inline-block px-4 py-2 bg-blue-100 text-blue-800 rounded-full text-sm font-semibold mb-4">
                    <i class="fas fa-cube mr-2"></i>Core Features
                </span>
                <h2 class="text-3xl md:text-5xl font-bold text-gray-900 mb-6">
                    Powerful Library Management
                    <span class="block text-blue-600">Capabilities</span>
                </h2>
                <p class="text-lg text-gray-600 max-w-3xl mx-auto">
                    Everything you need to manage your library efficiently and professionally
                </p>
            </div>
            
            <!-- Feature Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Book Catalog Management -->
                <div class="card-hover bg-white rounded-2xl shadow-xl p-8 border border-gray-100">
                    <div class="text-center">
                        <div class="w-20 h-20 feature-card-1 rounded-2xl flex items-center justify-center mx-auto mb-6 icon-bg">
                            <i class="fas fa-books text-3xl text-white"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Book Catalog Management</h3>
                        <p class="text-gray-600 mb-6 leading-relaxed">
                            Comprehensive book management with ISBN integration, categorization, and advanced search capabilities.
                        </p>
                        <ul class="text-left text-gray-600 space-y-3">
                            <li class="flex items-center">
                                <i class="fas fa-check-circle text-green-500 mr-3"></i>
                                <span>Add/Edit/Delete Books</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check-circle text-green-500 mr-3"></i>
                                <span>Category Management</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check-circle text-green-500 mr-3"></i>
                                <span>Advanced Search & Filter</span>
                            </li>
                        </ul>
                    </div>
                </div>
                
                <!-- Member Management -->
                <div class="card-hover bg-white rounded-2xl shadow-xl p-8 border border-gray-100">
                    <div class="text-center">
                        <div class="w-20 h-20 feature-card-2 rounded-2xl flex items-center justify-center mx-auto mb-6 icon-bg">
                            <i class="fas fa-users text-3xl text-white"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Member Management</h3>
                        <p class="text-gray-600 mb-6 leading-relaxed">
                            Complete member database with role-based access control and membership tracking.
                        </p>
                        <ul class="text-left text-gray-600 space-y-3">
                            <li class="flex items-center">
                                <i class="fas fa-check-circle text-green-500 mr-3"></i>
                                <span>Member Registration</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check-circle text-green-500 mr-3"></i>
                                <span>Role Management</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check-circle text-green-500 mr-3"></i>
                                <span>Membership Tracking</span>
                            </li>
                        </ul>
                    </div>
                </div>
                
                <!-- Borrow & Return Tracking -->
                <div class="card-hover bg-white rounded-2xl shadow-xl p-8 border border-gray-100">
                    <div class="text-center">
                        <div class="w-20 h-20 feature-card-3 rounded-2xl flex items-center justify-center mx-auto mb-6 icon-bg">
                            <i class="fas fa-exchange-alt text-3xl text-white"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Borrow & Return Tracking</h3>
                        <p class="text-gray-600 mb-6 leading-relaxed">
                            Streamlined borrowing process with due date tracking and automated notifications.
                        </p>
                        <ul class="text-left text-gray-600 space-y-3">
                            <li class="flex items-center">
                                <i class="fas fa-check-circle text-green-500 mr-3"></i>
                                <span>Quick Check-out</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check-circle text-green-500 mr-3"></i>
                                <span>Due Date Reminders</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check-circle text-green-500 mr-3"></i>
                                <span>Return Processing</span>
                            </li>
                        </ul>
                    </div>
                </div>
                
                <!-- Overdue & Fine Monitoring -->
                <div class="card-hover bg-white rounded-2xl shadow-xl p-8 border border-gray-100">
                    <div class="text-center">
                        <div class="w-20 h-20 feature-card-4 rounded-2xl flex items-center justify-center mx-auto mb-6 icon-bg">
                            <i class="fas fa-exclamation-triangle text-3xl text-white"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Overdue & Fine Monitoring</h3>
                        <p class="text-gray-600 mb-6 leading-relaxed">
                            Automated overdue tracking with fine calculation and payment processing.
                        </p>
                        <ul class="text-left text-gray-600 space-y-3">
                            <li class="flex items-center">
                                <i class="fas fa-check-circle text-green-500 mr-3"></i>
                                <span>Automatic Detection</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check-circle text-green-500 mr-3"></i>
                                <span>Fine Calculation</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check-circle text-green-500 mr-3"></i>
                                <span>Payment Tracking</span>
                            </li>
                        </ul>
                    </div>
                </div>
                
                <!-- Reports & Analytics -->
                <div class="card-hover bg-white rounded-2xl shadow-xl p-8 border border-gray-100">
                    <div class="text-center">
                        <div class="w-20 h-20 feature-card-5 rounded-2xl flex items-center justify-center mx-auto mb-6 icon-bg">
                            <i class="fas fa-chart-line text-3xl text-white"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Reports & Analytics</h3>
                        <p class="text-gray-600 mb-6 leading-relaxed">
                            Comprehensive reporting system with data visualization and export capabilities.
                        </p>
                        <ul class="text-left text-gray-600 space-y-3">
                            <li class="flex items-center">
                                <i class="fas fa-check-circle text-green-500 mr-3"></i>
                                <span>Borrowing Statistics</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check-circle text-green-500 mr-3"></i>
                                <span>Popular Books Analysis</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check-circle text-green-500 mr-3"></i>
                                <span>Data Export</span>
                            </li>
                        </ul>
                    </div>
                </div>
                
                <!-- Secure Role-Based Access -->
                <div class="card-hover bg-white rounded-2xl shadow-xl p-8 border border-gray-100">
                    <div class="text-center">
                        <div class="w-20 h-20 feature-card-6 rounded-2xl flex items-center justify-center mx-auto mb-6 icon-bg">
                            <i class="fas fa-shield-alt text-3xl text-white"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Secure Role-Based Access</h3>
                        <p class="text-gray-600 mb-6 leading-relaxed">
                            Multi-level security with role-based permissions and access control.
                        </p>
                        <ul class="text-left text-gray-600 space-y-3">
                            <li class="flex items-center">
                                <i class="fas fa-check-circle text-green-500 mr-3"></i>
                                <span>Admin Controls</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check-circle text-green-500 mr-3"></i>
                                <span>Librarian Access</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check-circle text-green-500 mr-3"></i>
                                <span>Borrower Portal</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="py-20 bg-gradient-to-br from-gray-50 to-blue-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16 animate-fade-in-up">
                <span class="inline-block px-4 py-2 bg-blue-100 text-blue-800 rounded-full text-sm font-semibold mb-4">
                    <i class="fas fa-chart-bar mr-2"></i>Real-time Analytics
                </span>
                <h2 class="text-3xl md:text-5xl font-bold text-gray-900 mb-6">
                    System Statistics
                    <span class="block text-blue-600">Live Data</span>
                </h2>
                <p class="text-lg text-gray-600 max-w-3xl mx-auto">
                    Real-time insights into your library's performance and usage
                </p>
            </div>
            
            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Total Books -->
                <div class="stat-card rounded-2xl shadow-xl p-8 text-center border border-gray-100">
                    <div class="w-16 h-16 bg-blue-100 rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-books text-2xl text-blue-600"></i>
                    </div>
                    <div class="text-4xl font-bold text-gray-900 mb-2 counter" data-target="5234">0</div>
                    <div class="text-gray-600 font-medium">Total Books</div>
                    <div class="mt-4 text-sm text-green-600">
                        <i class="fas fa-arrow-up mr-1"></i>+12% this month
                    </div>
                </div>
                
                <!-- Registered Members -->
                <div class="stat-card rounded-2xl shadow-xl p-8 text-center border border-gray-100">
                    <div class="w-16 h-16 bg-green-100 rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-users text-2xl text-green-600"></i>
                    </div>
                    <div class="text-4xl font-bold text-gray-900 mb-2 counter" data-target="1847">0</div>
                    <div class="text-gray-600 font-medium">Registered Members</div>
                    <div class="mt-4 text-sm text-green-600">
                        <i class="fas fa-arrow-up mr-1"></i>+8% this month
                    </div>
                </div>
                
                <!-- Borrowed Books -->
                <div class="stat-card rounded-2xl shadow-xl p-8 text-center border border-gray-100">
                    <div class="w-16 h-16 bg-purple-100 rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-hand-holding text-2xl text-purple-600"></i>
                    </div>
                    <div class="text-4xl font-bold text-gray-900 mb-2 counter" data-target="892">0</div>
                    <div class="text-gray-600 font-medium">Borrowed Books</div>
                    <div class="mt-4 text-sm text-green-600">
                        <i class="fas fa-arrow-up mr-1"></i>+15% this month
                    </div>
                </div>
                
                <!-- Active Users -->
                <div class="stat-card rounded-2xl shadow-xl p-8 text-center border border-gray-100">
                    <div class="w-16 h-16 bg-yellow-100 rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-user-check text-2xl text-yellow-600"></i>
                    </div>
                    <div class="text-4xl font-bold text-gray-900 mb-2 counter" data-target="347">0</div>
                    <div class="text-gray-600 font-medium">Active Users</div>
                    <div class="mt-4 text-sm text-green-600">
                        <i class="fas fa-arrow-up mr-1"></i>+22% this month
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About System Section -->
    <section id="about" class="py-20 bg-white">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <!-- About Content -->
                <div class="animate-slide-in">
                    <span class="inline-block px-4 py-2 bg-blue-100 text-blue-800 rounded-full text-sm font-semibold mb-6">
                        <i class="fas fa-info-circle mr-2"></i>About System
                    </span>
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">
                        About Destiny
                        <span class="block text-blue-600">Library System</span>
                    </h2>
                    <div class="prose prose-lg text-gray-600 space-y-6 mb-8">
                        <p class="leading-relaxed">
                            The Destiny Library Management System is a comprehensive digital solution designed to modernize library operations. Built with cutting-edge technology and user-centric design, our system streamlines every aspect of library management from catalog maintenance to member services.
                        </p>
                        <p class="leading-relaxed">
                            Whether you're managing a small school library or a large institutional collection, our scalable platform adapts to your needs while maintaining the highest standards of data security and operational efficiency.
                        </p>
                    </div>
                    
                    <h3 class="text-xl font-bold text-gray-900 mb-6">Key Benefits</h3>
                    <div class="space-y-4">
                        <div class="flex items-start">
                            <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center mr-4 mt-1">
                                <i class="fas fa-check text-green-600"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900 mb-1">Intuitive Interface</h4>
                                <p class="text-gray-600 text-sm">Designed for library staff of all technical levels</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center mr-4 mt-1">
                                <i class="fas fa-check text-green-600"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900 mb-1">Data-Driven Decisions</h4>
                                <p class="text-gray-600 text-sm">Comprehensive reporting and analytics</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center mr-4 mt-1">
                                <i class="fas fa-check text-green-600"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900 mb-1">Automated Workflows</h4>
                                <p class="text-gray-600 text-sm">Reduce manual tasks and minimize errors</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center mr-4 mt-1">
                                <i class="fas fa-check text-green-600"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900 mb-1">Enterprise Security</h4>
                                <p class="text-gray-600 text-sm">Cloud-based architecture with data protection</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Security Illustration -->
                <div class="hidden lg:block">
                    <div class="bg-gradient-to-br from-blue-50 to-indigo-100 rounded-3xl p-12 shadow-xl">
                        <div class="text-center">
                            <div class="w-24 h-24 bg-white rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-lg">
                                <i class="fas fa-shield-alt text-4xl text-blue-600"></i>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-4">Enterprise Security</h3>
                            <p class="text-gray-600 mb-6">
                                Protected with advanced encryption and role-based access control
                            </p>
                            <div class="grid grid-cols-2 gap-4 text-center">
                                <div class="bg-white rounded-xl p-4">
                                    <i class="fas fa-lock text-2xl text-blue-600 mb-2"></i>
                                    <div class="text-sm font-medium text-gray-900">256-bit Encryption</div>
                                </div>
                                <div class="bg-white rounded-xl p-4">
                                    <i class="fas fa-user-shield text-2xl text-blue-600 mb-2"></i>
                                    <div class="text-sm font-medium text-gray-900">Role-Based Access</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Security Section -->
    <section class="py-20 bg-gradient-to-br from-gray-50 to-blue-50">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16 animate-fade-in-up">
                <span class="inline-block px-4 py-2 bg-blue-100 text-blue-800 rounded-full text-sm font-semibold mb-6">
                    <i class="fas fa-shield-alt mr-2"></i>Security Features
                </span>
                <h2 class="text-3xl md:text-5xl font-bold text-gray-900 mb-6">
                    Security & Reliability
                    <span class="block text-blue-600">Enterprise Grade</span>
                </h2>
                <p class="text-lg text-gray-600 max-w-3xl mx-auto">
                    Built with enterprise-grade security to protect your library data
                </p>
            </div>
            
            <!-- Security Features -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Secure Authentication -->
                <div class="bg-white rounded-2xl shadow-xl p-8 text-center border border-gray-100 card-hover">
                    <div class="w-20 h-20 bg-blue-100 rounded-2xl flex items-center justify-center mx-auto mb-6 icon-bg">
                        <i class="fas fa-lock text-3xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Secure Authentication</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Multi-factor authentication with encrypted password storage and session management
                    </p>
                </div>
                
                <!-- Role-Based Access Control -->
                <div class="bg-white rounded-2xl shadow-xl p-8 text-center border border-gray-100 card-hover">
                    <div class="w-20 h-20 bg-green-100 rounded-2xl flex items-center justify-center mx-auto mb-6 icon-bg">
                        <i class="fas fa-user-shield text-3xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Role-Based Access Control</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Granular permissions for admins, librarians, and borrowers with audit trails
                    </p>
                </div>
                
                <!-- Protected Library Records -->
                <div class="bg-white rounded-2xl shadow-xl p-8 text-center border border-gray-100 card-hover">
                    <div class="w-20 h-20 bg-purple-100 rounded-2xl flex items-center justify-center mx-auto mb-6 icon-bg">
                        <i class="fas fa-database text-3xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Protected Library Records</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Encrypted database with regular backups and comprehensive audit trails
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Professional Footer -->
    <footer class="bg-gray-900 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 mb-12">
                <!-- Company Info -->
                <div>
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-gradient-to-br from-yellow-400 to-yellow-600 rounded-xl flex items-center justify-center mr-4">
                            <i class="fas fa-book-open text-white text-xl"></i>
                        </div>
                        <div>
                            <span class="text-2xl font-bold">Destiny Library</span>
                            <div class="text-sm text-gray-400">Management System</div>
                        </div>
                    </div>
                    <p class="text-gray-400 mb-6 leading-relaxed">
                        Professional library management solution for modern educational institutions worldwide.
                    </p>
                    <div class="space-y-3">
                        <div class="flex items-center text-gray-400">
                            <i class="fas fa-envelope mr-3"></i>
                            <span>info@destinylibrary.com</span>
                        </div>
                        <div class="flex items-center text-gray-400">
                            <i class="fas fa-phone mr-3"></i>
                            <span>+1 (555) 123-4567</span>
                        </div>
                    </div>
                </div>
                
                <!-- Quick Links -->
                <div>
                    <h4 class="text-lg font-bold mb-6">Quick Links</h4>
                    <ul class="space-y-4">
                        <li>
                            <a href="#features" class="text-gray-400 hover:text-white transition-colors flex items-center">
                                <i class="fas fa-cube mr-3"></i>
                                <span>Features</span>
                            </a>
                        </li>
                        <li>
                            <a href="#about" class="text-gray-400 hover:text-white transition-colors flex items-center">
                                <i class="fas fa-info-circle mr-3"></i>
                                <span>About Us</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('login') }}" class="text-gray-400 hover:text-white transition-colors flex items-center">
                                <i class="fas fa-sign-in-alt mr-3"></i>
                                <span>Login</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('register') }}" class="text-gray-400 hover:text-white transition-colors flex items-center">
                                <i class="fas fa-user-plus mr-3"></i>
                                <span>Register</span>
                            </a>
                        </li>
                    </ul>
                </div>
                
                <!-- Legal & Social -->
                <div>
                    <h4 class="text-lg font-bold mb-6">Legal & Social</h4>
                    <ul class="space-y-4 mb-8">
                        <li>
                            <a href="#" class="text-gray-400 hover:text-white transition-colors flex items-center">
                                <i class="fas fa-shield-alt mr-3"></i>
                                <span>Privacy Policy</span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="text-gray-400 hover:text-white transition-colors flex items-center">
                                <i class="fas fa-file-contract mr-3"></i>
                                <span>Terms of Service</span>
                            </a>
                        </li>
                    </ul>
                    
                    <!-- Social Links -->
                    <div class="flex space-x-4">
                        <a href="#" class="w-10 h-10 bg-gray-800 hover:bg-blue-600 rounded-lg flex items-center justify-center transition-colors">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-800 hover:bg-blue-400 rounded-lg flex items-center justify-center transition-colors">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-800 hover:bg-blue-700 rounded-lg flex items-center justify-center transition-colors">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-800 hover:bg-red-600 rounded-lg flex items-center justify-center transition-colors">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Copyright -->
            <div class="border-t border-gray-800 pt-8">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <p class="text-gray-400 mb-4 md:mb-0">
                        &copy; {{ date('Y') }} Destiny Library System. All rights reserved.
                    </p>
                    <p class="text-gray-500 text-sm">
                        Developed with <i class="fas fa-heart text-red-500 mx-1"></i> by Library Solutions Team
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script>
        // Mobile menu toggle
        function toggleMobileMenu() {
            const menu = document.getElementById('mobileMenu');
            menu.classList.toggle('active');
        }
        
        function closeMobileMenu() {
            const menu = document.getElementById('mobileMenu');
            menu.classList.remove('active');
        }
        
        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
        
        // Animated counters
        function animateCounters() {
            const counters = document.querySelectorAll('.counter');
            
            counters.forEach(counter => {
                const target = parseInt(counter.getAttribute('data-target'));
                const duration = 2000; // 2 seconds
                const increment = target / (duration / 16); // 60fps
                let current = 0;
                
                const updateCounter = () => {
                    current += increment;
                    if (current < target) {
                        counter.textContent = Math.ceil(current).toLocaleString();
                        requestAnimationFrame(updateCounter);
                    } else {
                        counter.textContent = target.toLocaleString();
                    }
                };
                
                updateCounter();
            });
        }
        
        // Intersection Observer for animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -100px 0px'
        };
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    // Add animation classes
                    entry.target.classList.add('animate-fade-in-up');
                    
                    // Start counter animation if it's a counter element
                    if (entry.target.classList.contains('counter')) {
                        animateCounters();
                        observer.unobserve(entry.target);
                    }
                }
            });
        }, observerOptions);
        
        // Observe elements for animation
        document.querySelectorAll('.card-hover, .stat-card, .animate-slide-in').forEach(el => {
            observer.observe(el);
        });
        
        // Add scroll effect to navigation
        window.addEventListener('scroll', function() {
            const nav = document.querySelector('nav');
            if (window.scrollY > 50) {
                nav.classList.add('shadow-xl');
            } else {
                nav.classList.remove('shadow-xl');
            }
        });
        
        // Initialize counters when page loads
        document.addEventListener('DOMContentLoaded', function() {
            // Check if counters are in view on load
            const counters = document.querySelectorAll('.counter');
            counters.forEach(counter => {
                const rect = counter.getBoundingClientRect();
                if (rect.top < window.innerHeight && rect.bottom > 0) {
                    animateCounters();
                }
            });
        });
    </script>
</body>
</html>
                                                                                            

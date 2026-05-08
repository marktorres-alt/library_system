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
        
        .animate-slide-in-left {
            animation: slideInLeft 0.6s ease-out;
        }
        
        .animate-float {
            animation: float 3s ease-in-out infinite;
        }
        
        .animate-pulse {
            animation: pulse 2s ease-in-out infinite;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, #1e40af 0%, #2563eb 100%);
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(59, 130, 246, 0.3);
        }
        
        .btn-secondary {
            background: linear-gradient(135deg, #f59e0b 0%, #f97316 100%);
            transition: all 0.3s ease;
        }
        
        .btn-secondary:hover {
            background: linear-gradient(135deg, #f59e0b 0%, #f97316 100%);
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(245, 158, 11, 0.3);
        }
        
        .nav-link {
            transition: all 0.3s ease;
        }
        
        .nav-link:hover {
            color: #3b82f6;
            transform: translateX(5px);
        }
        
        .hero-pattern {
            background-color: #f8fafc;
            background-image: 
                linear-gradient(45deg, transparent 24%, rgba(59, 130, 246, 0.03) 25%, transparent 76%),
                linear-gradient(-45deg, transparent 24%, rgba(59, 130, 246, 0.03) 25%, transparent 76%);
            background-size: 50px 50px;
        }
        
        .glass-effect {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .role-card {
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .role-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        
        .role-card.selected {
            border-color: #3b82f6;
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
        }
        
        .form-input {
            transition: all 0.3s ease;
        }
        
        .form-input:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <img src="https://via.placeholder.com/50x50?text=📚" alt="Destiny Library" class="h-8 w-8 rounded-lg">
                    </div>
                    <div class="ml-3">
                        <h1 class="text-xl font-bold text-gray-900">Destiny Library</h1>
                        <p class="text-sm text-gray-500">Modern Library Management System</p>
                    </div>
                </div>
                
                <div class="hidden md:flex items-center space-x-4">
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
            
            <!-- Mobile Menu -->
            <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-gray-200">
                <div class="px-2 pt-2 pb-3 space-y-1">
                    <a href="#features" onclick="closeMobileMenu()" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-blue-600 hover:bg-gray-50">
                        <i class="fas fa-cube mr-3"></i>Features
                    </a>
                    <a href="#about" onclick="closeMobileMenu()" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-blue-600 hover:bg-gray-50">
                        <i class="fas fa-info-circle mr-3"></i>About
                    </a>
                    @guest
                        <a href="{{ route('login') }}" onclick="closeMobileMenu()" class="block btn-primary text-white px-4 py-3 rounded-lg text-sm font-medium text-center">
                            <i class="fas fa-sign-in-alt mr-3"></i>
                            <span>Login</span>
                        </a>
                        <a href="{{ route('register') }}" onclick="closeMobileMenu()" class="block btn-secondary text-white px-4 py-3 rounded-lg text-sm font-medium text-center">
                            <i class="fas fa-user-plus mr-3"></i>
                            <span>Register</span>
                        </a>
                    @endguest
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative bg-gradient-to-br from-blue-50 to-indigo-100 py-20">
        <div class="hero-pattern"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12 py-20">
            <div class="text-center">
                <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6 animate-fade-in-up">
                    Welcome to <span class="text-blue-600">Destiny</span> Library
                </h1>
                <p class="text-xl text-gray-600 mb-8 animate-slide-in-left">
                    Your comprehensive library management solution for the modern era
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                    <a href="#features" 
                       class="btn-secondary text-white px-8 py-4 rounded-full font-semibold text-lg shadow-xl hover:shadow-2xl">
                        <i class="fas fa-rocket mr-3"></i>
                        Get Started
                    </a>
                    <a href="{{ route('login') }}" 
                       class="btn-primary text-white px-8 py-4 rounded-full font-semibold text-lg shadow-xl hover:shadow-2xl">
                        <i class="fas fa-sign-in-alt mr-3"></i>
                        Login Now
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Powerful Features</h2>
                <p class="text-lg text-gray-600 mb-12">Everything you need to manage your library efficiently</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="bg-white rounded-xl shadow-lg p-8 hover:shadow-2xl transition-all duration-300 animate-fade-in-up">
                    <div class="w-16 h-16 bg-blue-100 rounded-xl flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-book text-3xl text-blue-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Book Management</h3>
                    <p class="text-gray-600 mb-6">Complete catalog management with advanced search and filtering capabilities</p>
                    <ul class="space-y-3 text-gray-600">
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span>Add, edit, and manage books</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span>Track availability and quantity</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span>Advanced search and filtering</span>
                        </li>
                    </ul>
                </div>
                
                <!-- Feature 2 -->
                <div class="bg-white rounded-xl shadow-lg p-8 hover:shadow-2xl transition-all duration-300 animate-fade-in-up">
                    <div class="w-16 h-16 bg-green-100 rounded-xl flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-users text-3xl text-green-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Member Management</h3>
                    <p class="text-gray-600 mb-6">Comprehensive member registration and management system</p>
                    <ul class="space-y-3 text-gray-600">
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span>Membership ID generation</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span>Track borrowing history</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span>Active/inactive status</span>
                        </li>
                    </ul>
                </div>
                
                <!-- Feature 3 -->
                <div class="bg-white rounded-xl shadow-lg p-8 hover:shadow-2xl transition-all duration-300 animate-fade-in-up">
                    <div class="w-16 h-16 bg-yellow-100 rounded-xl flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-exchange-alt text-3xl text-yellow-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Borrowing System</h3>
                    <p class="text-gray-600 mb-6">Efficient book borrowing and returning process</p>
                    <ul class="space-y-3 text-gray-600">
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span>Real-time availability checking</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span>Automated due date tracking</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-green-500 mr-3"></i>
                            <span>7-day borrowing period</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="bg-gray-100 py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Trusted by Libraries</h2>
                <p class="text-lg text-gray-600 mb-12">Join 500+ institutions worldwide</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="bg-white rounded-xl shadow-lg p-6 text-center animate-fade-in-up">
                    <div class="flex items-center justify-center">
                        <i class="fas fa-check-circle text-green-500 mr-2"></i>
                        <span>500+ Libraries</span>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-lg p-6 text-center animate-fade-in-up">
                    <div class="flex items-center justify-center">
                        <i class="fas fa-star text-yellow-500 mr-2"></i>
                        <span>4.9 Rating</span>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-lg p-6 text-center animate-fade-in-up">
                    <div class="flex items-center justify-center">
                        <i class="fas fa-users text-blue-500 mr-2"></i>
                        <span>10,000+ Users</span>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-lg p-6 text-center animate-fade-in-up">
                    <div class="flex items-center justify-center">
                        <i class="fas fa-book text-purple-500 mr-2"></i>
                        <span>50,000+ Books</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="animate-slide-in-left">
                    <div class="bg-gray-50 rounded-2xl p-8">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">About Destiny Library</h2>
                        <p class="text-gray-600 mb-6">
                            Destiny Library Management System is a comprehensive solution designed to streamline library operations, 
                            enhance user experience, and provide powerful analytics for library administrators.
                        </p>
                        <div class="space-y-4">
                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-check-circle text-green-400 mt-0.5"></i>
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-lg font-medium text-gray-900">Modern Interface</h3>
                                    <p class="text-gray-600">Clean, responsive design with intuitive navigation</p>
                                </div>
                            </div>
                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-check-circle text-green-400 mt-0.5"></i>
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-lg font-medium text-gray-900">Role-Based Access</h3>
                                    <p class="text-gray-600">Different access levels for different user types</p>
                                </div>
                            </div>
                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-check-circle text-green-400 mt-0.5"></i>
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-lg font-medium text-gray-900">Real-time Analytics</h3>
                                    <p class="text-gray-600">Track performance and usage statistics</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="animate-slide-in-left">
                    <div class="bg-white rounded-2xl shadow-xl p-8">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">Get Started Today</h2>
                        <div class="space-y-6">
                            <a href="{{ route('login') }}" class="btn-primary w-full flex justify-center py-4 px-6 border border-transparent rounded-lg text-white font-medium shadow-xl hover:shadow-2xl">
                                <i class="fas fa-sign-in-alt mr-3"></i>
                                Login to Your Account
                            </a>
                            <a href="{{ route('register') }}" class="btn-secondary w-full flex justify-center py-4 px-6 border border-transparent rounded-lg text-white font-medium shadow-xl hover:shadow-2xl">
                                <i class="fas fa-user-plus mr-3"></i>
                                Create New Account
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <h3 class="text-lg font-semibold mb-4">Quick Links</h3>
                    <div class="space-y-2">
                        <a href="{{ route('login') }}" class="text-gray-400 hover:text-white transition-colors">
                            <i class="fas fa-sign-in-alt mr-2"></i>
                            <span>Login</span>
                        </a>
                        <a href="{{ route('register') }}" class="text-gray-400 hover:text-white transition-colors">
                            <i class="fas fa-user-plus mr-2"></i>
                            <span>Register</span>
                        </a>
                    </div>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-4">System</h3>
                    <div class="space-y-2">
                        <div class="flex items-center">
                            <i class="fas fa-cube text-blue-400 mr-2"></i>
                            <span>Library Management</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-shield-alt text-green-400 mr-2"></i>
                            <span>Secure Authentication</span>
                        </div>
                    </div>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-4">Contact</h3>
                    <div class="space-y-2">
                        <div class="flex items-center">
                            <i class="fas fa-envelope text-yellow-400 mr-2"></i>
                            <span>support@destinylibrary.com</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-phone text-blue-400 mr-2"></i>
                            <span>+1 (555) 123-4567</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mt-8 pt-8 border-t border-gray-800 text-center">
                <p class="text-gray-400">
                    &copy; 2026 Destiny Library Management System. All rights reserved.
                </p>
            </div>
        </div>
    </footer>

    <script>
        function toggleMobileMenu() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        }
        
        function closeMobileMenu() {
            document.getElementById('mobile-menu').classList.add('hidden');
        }
        
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const targetId = this.getAttribute('href').substring(1);
                const targetElement = document.getElementById(targetId);
                if (targetElement) {
                    targetElement.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });
        });
    </script>
</body>
</html>

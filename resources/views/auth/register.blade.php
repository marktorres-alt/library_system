@extends('layouts.app')

@section('title', 'Borrower Registration - Destiny Library')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-50 to-purple-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-lg w-full space-y-8">
        <div class="text-center">
            <div class="text-4xl mb-4">📚</div>
            <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
                Join Destiny Library
            </h2>
            <p class="mt-2 text-gray-600">Create your borrower account to access thousands of books</p>
        </div>
        
        <form class="mt-8 space-y-6" method="POST" action="{{ route('register') }}" id="registrationForm">
            @csrf
            
            @if ($errors->any())
                <div class="rounded-md bg-red-50 p-4 border border-red-200">
                    <div class="text-sm text-red-700">
                        <div class="font-medium mb-1">Please fix the following errors:</div>
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <div class="bg-white shadow rounded-lg p-6 space-y-4">
                <!-- Personal Information -->
                <div class="border-b pb-4">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Personal Information</h3>
                    
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Full Name *</label>
                        <input id="name" name="name" type="text" required
                               class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-purple-500 focus:border-purple-500"
                               value="{{ old('name') }}" placeholder="Enter your full name">
                    </div>

                    <div class="mt-4">
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address *</label>
                        <input id="email" name="email" type="email" required
                               class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-purple-500 focus:border-purple-500"
                               value="{{ old('email') }}" placeholder="your.email@example.com">
                    </div>

                    <div class="mt-4">
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                        <input id="phone" name="phone" type="tel"
                               class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-purple-500 focus:border-purple-500"
                               value="{{ old('phone') }}" placeholder="+1234567890">
                    </div>

                    <div class="mt-4">
                        <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Address</label>
                        <textarea id="address" name="address" rows="2"
                                  class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-purple-500 focus:border-purple-500"
                                  placeholder="Your street address, city, state">{{ old('address') }}</textarea>
                    </div>
                </div>

                <!-- Account Security -->
                <div class="border-b pb-4">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Account Security</h3>
                    
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password *</label>
                        <div class="mt-1 relative">
                            <input id="password" name="password" type="password" required
                                   class="appearance-none block w-full px-3 py-2 pr-10 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-purple-500 focus:border-purple-500"
                                   placeholder="Create a strong password">
                            <button type="button" onclick="togglePassword()" 
                                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-500 hover:text-gray-700">
                                <svg id="password-icon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 1 1 0 012 0 0-1zm-2 0a3 3 0 11-6 0 1 1 0 012 0 0-1zm2 0a3 3 0 11-6 0 1 1 0 012 0 0-1zm2 0a3 3 0 11-6 0 1 1 0 012 0 0-1z"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="mt-4">
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Confirm Password *</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required
                               class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-purple-500 focus:border-purple-500"
                               placeholder="Re-enter your password">
                    </div>
                </div>

                <!-- Role Selection -->
                <div>
                    <label for="role" class="block text-sm font-medium text-gray-700 mb-1">Account Type *</label>
                    <select id="role" name="role" required
                            class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-purple-500 focus:border-purple-500">
                        <option value="">Select your role</option>
                        <option value="assistant">Assistant (Limited Access)</option>
                        <option value="librarian">Librarian (Full Access)</option>
                        <option value="borrower">Borrower (Member Access)</option>
                    </select>
                    <p class="mt-1 text-xs text-gray-500">
                        Choose your role based on your library responsibilities
                    </p>
                </div>

                <!-- Role Information -->
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-info-circle text-blue-400"></i>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-blue-800">Role Permissions</h3>
                            <div class="mt-2 text-sm text-blue-700">
                                <p><strong>Assistant:</strong> Limited access to basic library operations</p>
                                <p><strong>Librarian:</strong> Full access to all library management features</p>
                                <p><strong>Borrower:</strong> Personal catalog access and borrowing history</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div>
                <button type="submit" id="submitBtn" disabled
                        class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-700 hover:to-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-all disabled:opacity-50 disabled:cursor-not-allowed">
                    <i id="submitIcon" class="fas fa-user-plus mr-2"></i>
                    <span id="submitText">Create Account</span>
                </button>
            </div>

            <div class="text-center space-y-2">
                <p class="text-sm text-gray-600">
                    Already have an account? 
                    <a href="{{ route('login') }}" class="font-medium text-purple-600 hover:text-purple-500">
                        Sign in here
                    </a>
                </p>
                <p class="text-xs text-gray-500">
                    By registering, you agree to the library's terms of service and privacy policy.
                </p>
            </div>
        </form>
    </div>
</div>
<script>
function togglePassword() {
    const passwordInput = document.getElementById('password');
    const passwordIcon = document.getElementById('password-icon');
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        passwordIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 1 1 0 012 0 0-1zm2 0a3 3 0 11-6 0 1 1 0 012 0 0-1zm2 0a3 3 0 11-6 0 1 1 0 012 0 0-1zm2 0a3 3 0 11-6 0 1 1 0 012 0 0-1z"/>';
    } else {
        passwordInput.type = 'password';
        passwordIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 1 1 0 012 0 0-1zm2 0a3 3 0 11-6 0 1 1 0 012 0 0-1zm2 0a3 3 0 11-6 0 1 1 0 012 0 0-1zm2 0a3 3 0 11-6 0 1 1 0 012 0 0-1z"/>';
    }
}

// Form validation and submission optimization
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('registrationForm');
    const submitBtn = document.getElementById('submitBtn');
    const submitIcon = document.getElementById('submitIcon');
    const submitText = document.getElementById('submitText');
    
    // Enable submit button when form is valid
    const inputs = form.querySelectorAll('input[required], select[required]');
    
    function validateForm() {
        let isValid = true;
        inputs.forEach(input => {
            if (!input.value.trim()) {
                isValid = false;
            }
        });
        
        // Check password confirmation
        const password = document.getElementById('password').value;
        const passwordConfirm = document.getElementById('password_confirmation').value;
        if (password !== passwordConfirm) {
            isValid = false;
        }
        
        submitBtn.disabled = !isValid;
    }
    
    // Add input listeners
    inputs.forEach(input => {
        input.addEventListener('input', validateForm);
        input.addEventListener('change', validateForm);
    });
    
    // Handle form submission with loading state
    form.addEventListener('submit', function(e) {
        submitBtn.disabled = true;
        submitIcon.className = 'fas fa-spinner fa-spin mr-2';
        submitText.textContent = 'Creating Account...';
        
        // Prevent double submission
        setTimeout(() => {
            submitBtn.disabled = false;
            submitIcon.className = 'fas fa-user-plus mr-2';
            submitText.textContent = 'Create Account';
        }, 5000);
    });
    
    // Initial validation
    validateForm();
});
</script>
@endsection

@extends('layouts.app')

@section('title', 'System Settings - Destiny Library')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Header -->
    <div class="bg-gradient-to-r from-gray-600 to-gray-800 rounded-lg shadow-lg p-6 mb-6 text-white">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold mb-2">⚙️ System Settings</h1>
                <p class="text-gray-100">Configure system-wide settings and preferences</p>
            </div>
            <div>
                <a href="{{ route('dashboard') }}" class="bg-white text-gray-600 hover:bg-gray-50 px-4 py-2 rounded-lg font-medium transition-colors">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Back to Dashboard
                </a>
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('settings.update') }}" class="space-y-6">
        @csrf
        @method('PUT')
        
        <!-- General Settings -->
        <div class="bg-white rounded-lg shadow-md">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">General Settings</h2>
                <p class="text-sm text-gray-600 mt-1">Basic system configuration</p>
            </div>
            <div class="p-6 space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="app_name" class="block text-sm font-medium text-gray-700 mb-1">Application Name</label>
                        <input type="text" id="app_name" name="app_name" value="{{ $settings['app_name'] }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-gray-500 focus:border-gray-500">
                        <p class="text-xs text-gray-500 mt-1">Name displayed in the header and title</p>
                    </div>
                    
                    <div>
                        <label for="timezone" class="block text-sm font-medium text-gray-700 mb-1">Timezone</label>
                        <select id="timezone" name="timezone" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-gray-500 focus:border-gray-500">
                            <option value="UTC" {{ $settings['timezone'] == 'UTC' ? 'selected' : '' }}>UTC</option>
                            <option value="Asia/Manila" {{ $settings['timezone'] == 'Asia/Manila' ? 'selected' : '' }}>Asia/Manila</option>
                            <option value="America/New_York" {{ $settings['timezone'] == 'America/New_York' ? 'selected' : '' }}>America/New_York</option>
                            <option value="Europe/London" {{ $settings['timezone'] == 'Europe/London' ? 'selected' : '' }}>Europe/London</option>
                        </select>
                        <p class="text-xs text-gray-500 mt-1">System timezone for date/time display</p>
                    </div>
                    
                    <div>
                        <label for="locale" class="block text-sm font-medium text-gray-700 mb-1">Language</label>
                        <select id="locale" name="locale" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-gray-500 focus:border-gray-500">
                            <option value="en" {{ $settings['locale'] == 'en' ? 'selected' : '' }}>English</option>
                            <option value="es" {{ $settings['locale'] == 'es' ? 'selected' : '' }}>Spanish</option>
                            <option value="fr" {{ $settings['locale'] == 'fr' ? 'selected' : '' }}>French</option>
                        </select>
                        <p class="text-xs text-gray-500 mt-1">System language</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Library Settings -->
        <div class="bg-white rounded-lg shadow-md">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">Library Settings</h2>
                <p class="text-sm text-gray-600 mt-1">Configure borrowing policies and limits</p>
            </div>
            <div class="p-6 space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label for="max_borrow_days" class="block text-sm font-medium text-gray-700 mb-1">Maximum Borrow Days</label>
                        <input type="number" id="max_borrow_days" name="max_borrow_days" 
                               value="{{ $settings['max_borrow_days'] }}" min="1" max="365"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-gray-500 focus:border-gray-500">
                        <p class="text-xs text-gray-500 mt-1">Days a member can keep a book</p>
                    </div>
                    
                    <div>
                        <label for="fine_per_day" class="block text-sm font-medium text-gray-700 mb-1">Fine Per Day (₱)</label>
                        <input type="number" id="fine_per_day" name="fine_per_day" 
                               value="{{ $settings['fine_per_day'] }}" min="0" step="0.01"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-gray-500 focus:border-gray-500">
                        <p class="text-xs text-gray-500 mt-1">Daily fine for overdue books</p>
                    </div>
                    
                    <div>
                        <label for="max_borrow_books" class="block text-sm font-medium text-gray-700 mb-1">Max Books Per Member</label>
                        <input type="number" id="max_borrow_books" name="max_borrow_books" 
                               value="{{ $settings['max_borrow_books'] }}" min="1" max="20"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-gray-500 focus:border-gray-500">
                        <p class="text-xs text-gray-500 mt-1">Maximum books a member can borrow</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Email Settings -->
        <div class="bg-white rounded-lg shadow-md">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">Email Settings</h2>
                <p class="text-sm text-gray-600 mt-1">Configure email notifications</p>
            </div>
            <div class="p-6 space-y-4">
                <div class="space-y-3">
                    <div class="flex items-center">
                        <input type="checkbox" id="email_due_reminders" name="email_due_reminders" value="1"
                               class="h-4 w-4 text-gray-600 focus:ring-gray-500 border-gray-300 rounded">
                        <label for="email_due_reminders" class="ml-2 block text-sm text-gray-700">
                            Send due date reminders
                        </label>
                    </div>
                    <div class="flex items-center">
                        <input type="checkbox" id="email_overdue_notices" name="email_overdue_notices" value="1"
                               class="h-4 w-4 text-gray-600 focus:ring-gray-500 border-gray-300 rounded">
                        <label for="email_overdue_notices" class="ml-2 block text-sm text-gray-700">
                            Send overdue notices
                        </label>
                    </div>
                    <div class="flex items-center">
                        <input type="checkbox" id="email_new_books" name="email_new_books" value="1"
                               class="h-4 w-4 text-gray-600 focus:ring-gray-500 border-gray-300 rounded">
                        <label for="email_new_books" class="ml-2 block text-sm text-gray-700">
                            Notify about new book arrivals
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <!-- System Maintenance -->
        <div class="bg-white rounded-lg shadow-md">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">System Maintenance</h2>
                <p class="text-sm text-gray-600 mt-1">Database and system maintenance options</p>
            </div>
            <div class="p-6 space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <button type="button" onclick="confirmAction('cleanup')" 
                            class="bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded-lg transition-colors">
                        <i class="fas fa-broom mr-2"></i>
                        Clean Up Old Records
                    </button>
                    
                    <button type="button" onclick="confirmAction('backup')" 
                            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors">
                        <i class="fas fa-download mr-2"></i>
                        Backup Database
                    </button>
                    
                    <button type="button" onclick="confirmAction('optimize')" 
                            class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition-colors">
                        <i class="fas fa-tachometer-alt mr-2"></i>
                        Optimize Database
                    </button>
                    
                    <button type="button" onclick="confirmAction('logs')" 
                            class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg transition-colors">
                        <i class="fas fa-file-alt mr-2"></i>
                        View System Logs
                    </button>
                </div>
            </div>
        </div>

        <!-- Save Button -->
        <div class="flex justify-end space-x-4">
            <a href="{{ route('dashboard') }}" 
               class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-6 py-2 rounded-lg transition-colors">
                Cancel
            </a>
            <button type="submit" 
                    class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-2 rounded-lg transition-colors">
                <i class="fas fa-save mr-2"></i>
                Save Settings
            </button>
        </div>
    </form>
</div>

<script>
function confirmAction(action) {
    const actions = {
        'cleanup': 'Are you sure you want to clean up old records? This action cannot be undone.',
        'backup': 'Are you sure you want to backup the database?',
        'optimize': 'Are you sure you want to optimize the database? This may take a few minutes.',
        'logs': 'View system logs in a new window?'
    };
    
    if (confirm(actions[action])) {
        // Handle the action based on the type
        console.log('Action:', action);
        // You can implement actual functionality here
        alert('This feature is coming soon!');
    }
}
</script>
@endsection

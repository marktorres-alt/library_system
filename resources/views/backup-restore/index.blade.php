@extends('layouts.app')

@section('title', 'Backup & Restore - Destiny Library')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Header -->
    <div class="bg-gradient-to-r from-teal-600 to-cyan-600 rounded-lg shadow-lg p-6 mb-6 text-white">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold mb-2">💾 Backup & Restore</h1>
                <p class="text-teal-100">Manage database backups and system restoration</p>
            </div>
            <div>
                <a href="{{ route('dashboard') }}" class="bg-white text-teal-600 hover:bg-teal-50 px-4 py-2 rounded-lg font-medium transition-colors">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Back to Dashboard
                </a>
            </div>
        </div>
    </div>

    <!-- Database Information -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Database Information</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-gray-50 p-4 rounded">
                <div class="text-sm text-gray-600">Database Name</div>
                <div class="font-semibold text-gray-900">{{ $databaseInfo['database'] }}</div>
            </div>
            <div class="bg-gray-50 p-4 rounded">
                <div class="text-sm text-gray-600">Host</div>
                <div class="font-semibold text-gray-900">{{ $databaseInfo['host'] }}</div>
            </div>
            <div class="bg-gray-50 p-4 rounded">
                <div class="text-sm text-gray-600">Driver</div>
                <div class="font-semibold text-gray-900">{{ $databaseInfo['driver'] }}</div>
            </div>
        </div>
    </div>

    <!-- Create Backup -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Create New Backup</h2>
        <div class="border-l-4 border-yellow-400 bg-yellow-50 p-4 mb-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-exclamation-triangle text-yellow-400"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-yellow-700">
                        Creating a backup will save a complete copy of your database. This process may take a few minutes depending on your database size.
                    </p>
                </div>
            </div>
        </div>
        
        <form action="{{ route('backup.create') }}" method="POST" class="inline">
            @csrf
            <button type="submit" onclick="return confirm('Are you sure you want to create a new backup?')" 
                    class="bg-teal-600 hover:bg-teal-700 text-white px-6 py-3 rounded-lg font-medium transition-colors">
                <i class="fas fa-download mr-2"></i>
                Create Database Backup
            </button>
        </form>
    </div>

    <!-- Existing Backups -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-800">
                Existing Backups ({{ count($backups) }} total)
            </h2>
        </div>
        
        @if(count($backups) > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Filename</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Size</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($backups as $backup)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ $backup['filename'] }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ number_format($backup['size'] / 1024, 2) }} KB</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $backup['created_at'] }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <button onclick="downloadBackup('{{ $backup['filename'] }}')" 
                                            class="text-teal-600 hover:text-teal-900 mr-3">
                                        <i class="fas fa-download mr-1"></i>
                                        Download
                                    </button>
                                    <form action="{{ route('backup.restore') }}" method="POST" class="inline" onsubmit="return confirmRestore('{{ $backup['filename'] }}')">
                                        @csrf
                                        <input type="hidden" name="backup_file" value="{{ $backup['filename'] }}">
                                        <button type="submit" class="text-blue-600 hover:text-blue-900 mr-3">
                                            <i class="fas fa-history mr-1"></i>
                                            Restore
                                        </button>
                                    </form>
                                    <button onclick="deleteBackup('{{ $backup['filename'] }}')" 
                                            class="text-red-600 hover:text-red-900">
                                        <i class="fas fa-trash mr-1"></i>
                                        Delete
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="px-6 py-12 text-center">
                <div class="text-gray-500">
                    <i class="fas fa-database text-4xl mb-4"></i>
                    <p class="text-lg font-medium">No backups found</p>
                    <p class="text-sm mt-2">Create your first backup using the button above.</p>
                </div>
            </div>
        @endif
    </div>

    <!-- Restore from File -->
    <div class="bg-white rounded-lg shadow-md p-6 mt-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Restore from File</h2>
        <div class="border-l-4 border-red-400 bg-red-50 p-4 mb-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-exclamation-triangle text-red-400"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-red-700">
                        <strong>Warning:</strong> Restoring from a backup will overwrite your current database. This action cannot be undone. Please make sure you have a current backup before proceeding.
                    </p>
                </div>
            </div>
        </div>
        
        <div class="space-y-4">
            <div>
                <label for="backup_file_upload" class="block text-sm font-medium text-gray-700 mb-1">Upload Backup File</label>
                <input type="file" id="backup_file_upload" name="backup_file_upload" 
                       accept=".sql" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-teal-500 focus:border-teal-500">
                <p class="text-xs text-gray-500 mt-1">Only .sql files are allowed</p>
            </div>
            
            <button type="button" onclick="uploadAndRestore()" 
                    class="bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded-lg font-medium transition-colors">
                <i class="fas fa-upload mr-2"></i>
                Upload and Restore
            </button>
        </div>
    </div>

    <!-- Scheduled Backups -->
    <div class="bg-white rounded-lg shadow-md p-6 mt-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Scheduled Backups</h2>
        <div class="space-y-4">
            <div class="flex items-center justify-between p-4 bg-gray-50 rounded">
                <div>
                    <div class="font-medium text-gray-900">Automatic Daily Backups</div>
                    <div class="text-sm text-gray-600">Create automatic backups every day at 2:00 AM</div>
                </div>
                <div class="flex items-center">
                    <input type="checkbox" id="auto_backup" class="h-4 w-4 text-teal-600 focus:ring-teal-500 border-gray-300 rounded">
                    <label for="auto_backup" class="ml-2 block text-sm text-gray-700">
                        Enable
                    </label>
                </div>
            </div>
            
            <div class="flex items-center justify-between p-4 bg-gray-50 rounded">
                <div>
                    <div class="font-medium text-gray-900">Weekly Cleanup</div>
                    <div class="text-sm text-gray-600">Delete backups older than 30 days</div>
                </div>
                <div class="flex items-center">
                    <input type="checkbox" id="auto_cleanup" class="h-4 w-4 text-teal-600 focus:ring-teal-500 border-gray-300 rounded">
                    <label for="auto_cleanup" class="ml-2 block text-sm text-gray-700">
                        Enable
                    </label>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function confirmRestore(filename) {
    return confirm('Are you sure you want to restore from backup: ' + filename + '?\n\nThis will overwrite your current database and cannot be undone.');
}

function downloadBackup(filename) {
    // In a real application, this would trigger a file download
    alert('Download functionality coming soon for: ' + filename);
}

function deleteBackup(filename) {
    if (confirm('Are you sure you want to delete backup: ' + filename + '?\n\nThis action cannot be undone.')) {
        // In a real application, this would send a request to delete the file
        alert('Delete functionality coming soon for: ' + filename);
    }
}

function uploadAndRestore() {
    const fileInput = document.getElementById('backup_file_upload');
    if (!fileInput.files.length) {
        alert('Please select a backup file to upload.');
        return;
    }
    
    const file = fileInput.files[0];
    if (!file.name.endsWith('.sql')) {
        alert('Please select a valid SQL backup file.');
        return;
    }
    
    if (confirm('Are you sure you want to restore from file: ' + file.name + '?\n\nThis will overwrite your current database and cannot be undone.')) {
        // In a real application, this would upload and restore the file
        alert('Upload and restore functionality coming soon for: ' + file.name);
    }
}

// Save scheduled backup preferences
document.getElementById('auto_backup')?.addEventListener('change', function() {
    console.log('Auto backup:', this.checked);
    // In a real application, this would save the preference
});

document.getElementById('auto_cleanup')?.addEventListener('change', function() {
    console.log('Auto cleanup:', this.checked);
    // In a real application, this would save the preference
});
</script>
@endsection

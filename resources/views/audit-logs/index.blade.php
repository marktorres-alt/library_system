@extends('layouts.app')

@section('title', 'Audit Logs - Destiny Library')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Header -->
    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 rounded-lg shadow-lg p-6 mb-6 text-white">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold mb-2">📋 Audit Logs</h1>
                <p class="text-indigo-100">View system activity and user actions</p>
            </div>
            <div>
                <a href="{{ route('dashboard') }}" class="bg-white text-indigo-600 hover:bg-indigo-50 px-4 py-2 rounded-lg font-medium transition-colors">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Back to Dashboard
                </a>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <form method="GET" action="{{ route('audit-logs') }}" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label for="action" class="block text-sm font-medium text-gray-700 mb-1">Action</label>
                    <input type="text" id="action" name="action" 
                           value="{{ request('action') }}"
                           placeholder="Search actions..."
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                
                <div>
                    <label for="user_id" class="block text-sm font-medium text-gray-700 mb-1">User</label>
                    <select name="user_id" id="user_id" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">All Users</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div>
                    <label for="date_from" class="block text-sm font-medium text-gray-700 mb-1">From Date</label>
                    <input type="date" id="date_from" name="date_from" 
                           value="{{ request('date_from') }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                
                <div>
                    <label for="date_to" class="block text-sm font-medium text-gray-700 mb-1">To Date</label>
                    <input type="date" id="date_to" name="date_to" 
                           value="{{ request('date_to') }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500">
                </div>
            </div>
            
            <div class="flex justify-between items-center">
                <button type="submit" 
                        class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg transition-colors">
                    <i class="fas fa-search mr-2"></i>
                    Filter Logs
                </button>
                
                @if(request()->hasAny(['action', 'user_id', 'date_from', 'date_to']))
                    <a href="{{ route('audit-logs') }}" class="text-indigo-600 hover:text-indigo-800 text-sm">
                        <i class="fas fa-times mr-1"></i>
                        Clear Filters
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Summary Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-lg shadow-md p-4">
            <div class="flex items-center">
                <div class="p-2 bg-blue-100 rounded-full">
                    <i class="fas fa-list text-blue-600"></i>
                </div>
                <div class="ml-3">
                    <div class="text-lg font-semibold text-gray-900">{{ $paginatedLogs->total() }}</div>
                    <div class="text-sm text-gray-600">Total Logs</div>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-4">
            <div class="flex items-center">
                <div class="p-2 bg-green-100 rounded-full">
                    <i class="fas fa-users text-green-600"></i>
                </div>
                <div class="ml-3">
                    <div class="text-lg font-semibold text-gray-900">{{ $users->count() }}</div>
                    <div class="text-sm text-gray-600">Active Users</div>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-4">
            <div class="flex items-center">
                <div class="p-2 bg-purple-100 rounded-full">
                    <i class="fas fa-calendar-day text-purple-600"></i>
                </div>
                <div class="ml-3">
                    <div class="text-lg font-semibold text-gray-900">Today</div>
                    <div class="text-sm text-gray-600">Latest Activity</div>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-4">
            <div class="flex items-center">
                <div class="p-2 bg-yellow-100 rounded-full">
                    <i class="fas fa-exclamation-triangle text-yellow-600"></i>
                </div>
                <div class="ml-3">
                    <div class="text-lg font-semibold text-gray-900">System</div>
                    <div class="text-sm text-gray-600">Status Normal</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Logs Table -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-800">
                System Activity Logs ({{ $paginatedLogs->total() }} total)
            </h2>
        </div>
        
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Timestamp</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">IP Address</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Details</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($paginatedLogs as $log)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $log['created_at']->format('M d, Y H:i:s') }}</div>
                                <div class="text-xs text-gray-500">{{ $log['created_at']->diffForHumans() }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $log['user_name'] }}</div>
                                <div class="text-xs text-gray-500">ID: {{ $log['user_id'] }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @switch($log['action'])
                                    @case(str_contains($log['action'], 'Created'))
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                            {{ $log['action'] }}
                                        </span>
                                        @break
                                    @case(str_contains($log['action'], 'Updated'))
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                            {{ $log['action'] }}
                                        </span>
                                        @break
                                    @case(str_contains($log['action'], 'Deleted'))
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                            {{ $log['action'] }}
                                        </span>
                                        @break
                                    @default
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                            {{ $log['action'] }}
                                        </span>
                                @endswitch
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900 max-w-xs truncate" title="{{ $log['description'] }}">
                                    {{ $log['description'] }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $log['ip_address'] }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <button onclick="showDetails({{ $log['id'] }})" 
                                        class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">
                                    <i class="fas fa-eye mr-1"></i>
                                    View
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div class="text-gray-500">
                                    <i class="fas fa-history text-4xl mb-4"></i>
                                    <p class="text-lg font-medium">No audit logs found</p>
                                    <p class="text-sm mt-2">No system activity recorded for the selected criteria.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($paginatedLogs->hasPages())
            <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
                {{ $paginatedLogs->links() }}
            </div>
        @endif
    </div>

    <!-- Export Button -->
    <div class="mt-6 text-center">
        <button onclick="exportLogs()" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg font-medium transition-colors">
            <i class="fas fa-download mr-2"></i>
            Export Logs as CSV
        </button>
    </div>
</div>

<!-- Details Modal -->
<div id="detailsModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">Log Entry Details</h3>
                <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div id="modalContent" class="space-y-3">
                <!-- Content will be populated by JavaScript -->
            </div>
        </div>
    </div>
</div>

<script>
// Sample log data (in real app, this would come from the controller)
const logData = @json($paginatedLogs->items());

function showDetails(logId) {
    const log = logData.find(l => l.id === logId);
    if (!log) return;
    
    const content = `
        <div class="bg-gray-50 p-4 rounded">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="text-sm font-medium text-gray-600">Log ID:</label>
                    <p class="text-sm text-gray-900">#${log.id}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-600">Timestamp:</label>
                    <p class="text-sm text-gray-900">${log.created_at}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-600">User:</label>
                    <p class="text-sm text-gray-900">${log.user_name} (ID: ${log.user_id})</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-600">Action:</label>
                    <p class="text-sm text-gray-900">${log.action}</p>
                </div>
                <div class="col-span-2">
                    <label class="text-sm font-medium text-gray-600">Description:</label>
                    <p class="text-sm text-gray-900">${log.description}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-600">IP Address:</label>
                    <p class="text-sm text-gray-900">${log.ip_address}</p>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-600">User Agent:</label>
                    <p class="text-sm text-gray-900 truncate" title="${log.user_agent}">${log.user_agent}</p>
                </div>
            </div>
        </div>
    `;
    
    document.getElementById('modalContent').innerHTML = content;
    document.getElementById('detailsModal').classList.remove('hidden');
}

function closeModal() {
    document.getElementById('detailsModal').classList.add('hidden');
}

function exportLogs() {
    // In a real application, this would trigger a CSV download
    alert('Export functionality coming soon!');
}

// Close modal when clicking outside
window.onclick = function(event) {
    const modal = document.getElementById('detailsModal');
    if (event.target == modal) {
        closeModal();
    }
}
</script>
@endsection

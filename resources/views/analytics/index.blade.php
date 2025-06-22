@extends('layouts.app')

@section('title', 'Analytics Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Analytics Dashboard</h1>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Track your event performance and insights</p>
        </div>
        <div class="mt-4 sm:mt-0">
            <button onclick="exportAnalytics()" 
                    class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-purple-600 to-red-600 text-white font-medium rounded-lg hover:from-purple-700 hover:to-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-all duration-200 transform hover:scale-105">
                <i class="fas fa-download mr-2"></i>
                Export Report
            </button>
        </div>
    </div>

    <!-- Filters and Date Range -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <!-- Date Range -->
            <div class="md:col-span-2">
                <label for="date-range" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Date Range</label>
                <select id="date-range" name="date_range" 
                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent dark:bg-gray-700 dark:text-white">
                    <option value="7">Last 7 days</option>
                    <option value="30" selected>Last 30 days</option>
                    <option value="90">Last 90 days</option>
                    <option value="365">Last year</option>
                    <option value="custom">Custom range</option>
                </select>
            </div>

            <!-- Event Filter -->
            <div>
                <label for="event-filter" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Event</label>
                <select id="event-filter" name="event_id" 
                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent dark:bg-gray-700 dark:text-white">
                    <option value="">All Events</option>
                    <option value="wedding">Wedding</option>
                    <option value="corporate">Corporate</option>
                    <option value="birthday">Birthday</option>
                    <option value="anniversary">Anniversary</option>
                </select>
            </div>

            <!-- Metric Type -->
            <div>
                <label for="metric-filter" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Metric</label>
                <select id="metric-filter" name="metric" 
                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent dark:bg-gray-700 dark:text-white">
                    <option value="overview">Overview</option>
                    <option value="invitations">Invitations</option>
                    <option value="rsvp">RSVP Rates</option>
                    <option value="attendance">Attendance</option>
                    <option value="engagement">Engagement</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Analytics Grid -->
    <div id="analytics-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Analytics cards will be loaded here via AJAX -->
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Chart containers will be loaded here via AJAX -->
    </div>

    <!-- Empty State -->
    <div id="empty-state" class="text-center py-12 hidden">
        <div class="w-16 h-16 mx-auto mb-4 bg-gray-100 dark:bg-gray-700 rounded-full flex items-center justify-center">
            <i class="fas fa-chart-bar text-gray-400 dark:text-gray-500 text-2xl"></i>
        </div>
        <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">No analytics data found</h3>
        <p class="text-gray-600 dark:text-gray-400 mb-4">Create some events and send invitations to see analytics.</p>
        <a href="{{ route('events.index') }}" 
           class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-purple-600 to-red-600 text-white font-medium rounded-lg hover:from-purple-700 hover:to-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-all duration-200 transform hover:scale-105">
            <i class="fas fa-plus mr-2"></i>
            Create Event
        </a>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    loadAnalytics();
    
    // Filter handlers
    const dateRange = document.getElementById('date-range');
    const eventFilter = document.getElementById('event-filter');
    const metricFilter = document.getElementById('metric-filter');
    
    dateRange.addEventListener('change', function() {
        loadAnalytics();
    });
    
    eventFilter.addEventListener('change', function() {
        loadAnalytics();
    });
    
    metricFilter.addEventListener('change', function() {
        loadAnalytics();
    });
});

function loadAnalytics() {
    const dateRange = document.getElementById('date-range').value;
    const eventId = document.getElementById('event-filter').value;
    const metric = document.getElementById('metric-filter').value;
    
    fetch(`{{ route('analytics.index') }}?date_range=${dateRange}&event_id=${eventId}&metric=${metric}`, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.getElementById('analytics-grid').innerHTML = data.cards || '';
            
            // Load charts if available
            if (data.charts) {
                const chartsContainer = document.querySelector('.grid.grid-cols-1.lg\\:grid-cols-2');
                if (chartsContainer) {
                    chartsContainer.innerHTML = data.charts;
                }
            }
            
            // Show/hide empty state
            const emptyState = document.getElementById('empty-state');
            if (data.cards && data.cards.trim() === '') {
                emptyState.classList.remove('hidden');
            } else {
                emptyState.classList.add('hidden');
            }
        }
    })
    .catch(error => {
        console.error('Error loading analytics:', error);
        showToast('Error loading analytics', 'error');
    });
}

function exportAnalytics() {
    const dateRange = document.getElementById('date-range').value;
    const eventId = document.getElementById('event-filter').value;
    const metric = document.getElementById('metric-filter').value;
    
    const url = `{{ route('analytics.export') }}?date_range=${dateRange}&event_id=${eventId}&metric=${metric}`;
    
    // Create a temporary link to trigger download
    const link = document.createElement('a');
    link.href = url;
    link.download = `analytics-report-${new Date().toISOString().split('T')[0]}.xlsx`;
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    
    showToast('Analytics report exported successfully', 'success');
}
</script>
@endpush
@endsection 
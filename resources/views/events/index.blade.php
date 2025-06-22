@extends('layouts.app')

@section('title', 'Events Management')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Events Management</h1>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Create and manage your events</p>
        </div>
        <div class="mt-4 sm:mt-0">
            <button onclick="openCreateModal()" 
                    class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-purple-600 to-red-600 text-white font-medium rounded-lg hover:from-purple-700 hover:to-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-all duration-200 transform hover:scale-105">
                <i class="fas fa-plus mr-2"></i>
                Create Event
            </button>
        </div>
    </div>

    <!-- Filters and Search -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <!-- Search -->
            <div class="md:col-span-2">
                <label for="search" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Search Events</label>
                <div class="relative">
                    <input type="text" id="search" name="search" 
                           class="w-full pl-10 pr-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent dark:bg-gray-700 dark:text-white"
                           placeholder="Search by name, location, or type...">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-search text-gray-400"></i>
                    </div>
                </div>
            </div>

            <!-- Status Filter -->
            <div>
                <label for="status-filter" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Status</label>
                <select id="status-filter" name="status" 
                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent dark:bg-gray-700 dark:text-white">
                    <option value="">All Status</option>
                    <option value="draft">Draft</option>
                    <option value="active">Active</option>
                    <option value="completed">Completed</option>
                    <option value="cancelled">Cancelled</option>
                </select>
            </div>

            <!-- Type Filter -->
            <div>
                <label for="type-filter" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Type</label>
                <select id="type-filter" name="type" 
                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent dark:bg-gray-700 dark:text-white">
                    <option value="">All Types</option>
                    <option value="wedding">Wedding</option>
                    <option value="corporate">Corporate</option>
                    <option value="birthday">Birthday</option>
                    <option value="anniversary">Anniversary</option>
                    <option value="graduation">Graduation</option>
                    <option value="other">Other</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Events Grid -->
    <div id="events-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Events will be loaded here via AJAX -->
    </div>

    <!-- Load More Button -->
    <div id="load-more-container" class="text-center hidden">
        <button id="load-more-btn" 
                class="inline-flex items-center px-6 py-3 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 font-medium rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-all duration-200">
            <i class="fas fa-spinner fa-spin mr-2 hidden"></i>
            Load More Events
        </button>
    </div>

    <!-- Empty State -->
    <div id="empty-state" class="text-center py-12 hidden">
        <div class="w-16 h-16 mx-auto mb-4 bg-gray-100 dark:bg-gray-700 rounded-full flex items-center justify-center">
            <i class="fas fa-calendar-times text-gray-400 dark:text-gray-500 text-2xl"></i>
        </div>
        <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">No events found</h3>
        <p class="text-gray-600 dark:text-gray-400 mb-4">Create your first event to get started.</p>
        <button onclick="openCreateModal()" 
               class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-purple-600 to-red-600 text-white font-medium rounded-lg hover:from-purple-700 hover:to-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-all duration-200 transform hover:scale-105">
            <i class="fas fa-plus mr-2"></i>
            Create Event
        </button>
    </div>
</div>

<!-- Create/Edit Event Modal -->
@include('events.partials.event-modal')

@push('scripts')
<script>
let currentPage = 1;
let isLoading = false;
let hasMorePages = true;

document.addEventListener('DOMContentLoaded', function() {
    loadEvents();
    
    // Search and filter handlers
    const searchInput = document.getElementById('search');
    const statusFilter = document.getElementById('status-filter');
    const typeFilter = document.getElementById('type-filter');
    
    let searchTimeout;
    
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            currentPage = 1;
            loadEvents();
        }, 500);
    });
    
    statusFilter.addEventListener('change', function() {
        currentPage = 1;
        loadEvents();
    });
    
    typeFilter.addEventListener('change', function() {
        currentPage = 1;
        loadEvents();
    });
    
    // Load more button
    document.getElementById('load-more-btn').addEventListener('click', function() {
        if (!isLoading && hasMorePages) {
            currentPage++;
            loadEvents(true);
        }
    });
});

function loadEvents(append = false) {
    if (isLoading) return;
    
    isLoading = true;
    const spinner = document.querySelector('#load-more-btn i');
    if (spinner) spinner.classList.remove('hidden');
    
    const search = document.getElementById('search').value;
    const status = document.getElementById('status-filter').value;
    const type = document.getElementById('type-filter').value;
    
    fetch(`{{ route('events.index') }}?page=${currentPage}&search=${search}&status=${status}&type=${type}`, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            if (append) {
                document.getElementById('events-grid').insertAdjacentHTML('beforeend', data.html);
            } else {
                document.getElementById('events-grid').innerHTML = data.html;
            }
            
            hasMorePages = data.hasMore;
            currentPage = data.currentPage;
            
            // Show/hide load more button
            const loadMoreContainer = document.getElementById('load-more-container');
            if (hasMorePages) {
                loadMoreContainer.classList.remove('hidden');
            } else {
                loadMoreContainer.classList.add('hidden');
            }
            
            // Show/hide empty state
            const emptyState = document.getElementById('empty-state');
            if (data.html.trim() === '' && currentPage === 1) {
                emptyState.classList.remove('hidden');
            } else {
                emptyState.classList.add('hidden');
            }
        }
    })
    .catch(error => {
        console.error('Error loading events:', error);
        showToast('Error loading events', 'error');
    })
    .finally(() => {
        isLoading = false;
        const spinner = document.querySelector('#load-more-btn i');
        if (spinner) spinner.classList.add('hidden');
    });
}

function openCreateModal() {
    document.getElementById('modal-title').textContent = 'Create New Event';
    document.getElementById('event-form').reset();
    document.getElementById('event-form').action = '{{ route("events.store") }}';
    document.getElementById('event-form').method = 'POST';
    document.getElementById('modal-submit-btn').textContent = 'Create Event';
    
    // Reset form fields
    document.getElementById('name').value = '';
    document.getElementById('type').value = '';
    document.getElementById('status').value = 'draft';
    document.getElementById('date').value = '';
    document.getElementById('start_time').value = '';
    document.getElementById('end_time').value = '';
    document.getElementById('location').value = '';
    document.getElementById('description').value = '';
    document.getElementById('expected_guests').value = '';
    document.getElementById('venue_address').value = '';
    document.getElementById('venue_city').value = '';
    document.getElementById('venue_state').value = '';
    document.getElementById('venue_country').value = '';
    document.getElementById('venue_zip_code').value = '';
    
    document.getElementById('event-modal').classList.remove('hidden');
}

function openEditModal(eventId) {
    // Fetch event data and populate form
    fetch(`/events/${eventId}/edit`)
        .then(response => response.text())
        .then(html => {
            // Extract form data from the edit page
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            
            document.getElementById('modal-title').textContent = 'Edit Event';
            document.getElementById('event-form').action = `/events/${eventId}`;
            document.getElementById('event-form').method = 'POST';
            document.getElementById('modal-submit-btn').textContent = 'Update Event';
            
            // Add method override for PUT request
            let methodInput = document.getElementById('_method');
            if (!methodInput) {
                methodInput = document.createElement('input');
                methodInput.type = 'hidden';
                methodInput.name = '_method';
                methodInput.id = '_method';
                document.getElementById('event-form').appendChild(methodInput);
            }
            methodInput.value = 'PUT';
            
            // Populate form fields
            document.getElementById('name').value = doc.getElementById('name')?.value || '';
            document.getElementById('type').value = doc.getElementById('type')?.value || '';
            document.getElementById('status').value = doc.getElementById('status')?.value || '';
            document.getElementById('date').value = doc.getElementById('date')?.value || '';
            document.getElementById('start_time').value = doc.getElementById('start_time')?.value || '';
            document.getElementById('end_time').value = doc.getElementById('end_time')?.value || '';
            document.getElementById('location').value = doc.getElementById('location')?.value || '';
            document.getElementById('description').value = doc.getElementById('description')?.value || '';
            document.getElementById('expected_guests').value = doc.getElementById('expected_guests')?.value || '';
            document.getElementById('venue_address').value = doc.getElementById('venue_address')?.value || '';
            document.getElementById('venue_city').value = doc.getElementById('venue_city')?.value || '';
            document.getElementById('venue_state').value = doc.getElementById('venue_state')?.value || '';
            document.getElementById('venue_country').value = doc.getElementById('venue_country')?.value || '';
            document.getElementById('venue_zip_code').value = doc.getElementById('venue_zip_code')?.value || '';
            
            document.getElementById('event-modal').classList.remove('hidden');
        })
        .catch(error => {
            console.error('Error loading event:', error);
            showToast('Error loading event details', 'error');
        });
}

function deleteEvent(eventId) {
    if (confirm('Are you sure you want to delete this event? This action cannot be undone.')) {
        fetch(`/events/${eventId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast(data.message, 'success');
                loadEvents();
            } else {
                showToast('Error deleting event', 'error');
            }
        })
        .catch(error => {
            console.error('Error deleting event:', error);
            showToast('Error deleting event', 'error');
        });
    }
}

function duplicateEvent(eventId) {
    fetch(`/events/${eventId}/duplicate`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast(data.message, 'success');
            loadEvents();
        } else {
            showToast('Error duplicating event', 'error');
        }
    })
    .catch(error => {
        console.error('Error duplicating event:', error);
        showToast('Error duplicating event', 'error');
    });
}

function updateEventStatus(eventId, status) {
    fetch(`/events/${eventId}/status`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest',
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ status: status })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast(data.message, 'success');
            loadEvents();
        } else {
            showToast('Error updating event status', 'error');
        }
    })
    .catch(error => {
        console.error('Error updating event status:', error);
        showToast('Error updating event status', 'error');
    });
}
</script>
@endpush
@endsection 
@extends('layouts.app')

@section('title', 'Guests Management')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Guests Management</h1>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Manage your event guests and track RSVPs</p>
        </div>
        <div class="mt-4 sm:mt-0">
            <button onclick="openCreateModal()" 
                    class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-purple-600 to-red-600 text-white font-medium rounded-lg hover:from-purple-700 hover:to-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-all duration-200 transform hover:scale-105">
                <i class="fas fa-plus mr-2"></i>
                Add Guest
            </button>
        </div>
    </div>

    <!-- Filters and Search -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <!-- Search -->
            <div class="md:col-span-2">
                <label for="search" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Search Guests</label>
                <div class="relative">
                    <input type="text" id="search" name="search"
                           class="w-full pl-10 pr-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent dark:bg-gray-700 dark:text-white"
                           placeholder="Search by name, email, phone...">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-search text-gray-400"></i>
                    </div>
                </div>
            </div>

            <!-- Event Filter -->
            <div>
                <label for="event-filter" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Event</label>
                <select id="event-filter" name="event_id"
                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent dark:bg-gray-700 dark:text-white">
                    <option value="">All Events</option>
                    @foreach($events as $id => $name)
                        <option value="{{ $id }}" {{ request('event') == $id ? 'selected' : '' }}>{{ $name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- RSVP Status Filter -->
            <div>
                <label for="rsvp-filter" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">RSVP Status</label>
                <select id="rsvp-filter" name="rsvp_status"
                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent dark:bg-gray-700 dark:text-white">
                    <option value="">All RSVPs</option>
                    <option value="pending">Pending</option>
                    <option value="confirmed">Confirmed</option>
                    <option value="declined">Declined</option>
                    <option value="maybe">Maybe</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Guests Grid -->
    <div id="guests-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Guests will be loaded here via AJAX -->
    </div>

    <!-- Load More Button -->
    <div id="load-more-container" class="text-center hidden">
        <button id="load-more-btn" 
                class="inline-flex items-center px-6 py-3 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 font-medium rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-all duration-200">
            <i class="fas fa-spinner fa-spin mr-2 hidden"></i>
            Load More Guests
        </button>
    </div>

    <!-- Empty State -->
    <div id="empty-state" class="text-center py-12 hidden">
        <div class="w-16 h-16 mx-auto mb-4 bg-gray-100 dark:bg-gray-700 rounded-full flex items-center justify-center">
            <i class="fas fa-users text-gray-400 dark:text-gray-500 text-2xl"></i>
        </div>
        <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">No guests found</h3>
        <p class="text-gray-600 dark:text-gray-400 mb-4">Add your first guest to get started.</p>
        <button onclick="openCreateModal()" 
               class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-purple-600 to-red-600 text-white font-medium rounded-lg hover:from-purple-700 hover:to-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-all duration-200 transform hover:scale-105">
            <i class="fas fa-plus mr-2"></i>
            Add Guest
        </button>
    </div>
</div>

<!-- Create/Edit Guest Modal -->
@include('guests.partials.guest-modal')

@push('scripts')
<script>
let currentPage = 1;
let isLoading = false;
let hasMorePages = true;

document.addEventListener('DOMContentLoaded', function() {
    loadGuests();
    
    // Search and filter handlers
    const searchInput = document.getElementById('search');
    const eventFilter = document.getElementById('event-filter');
    const rsvpFilter = document.getElementById('rsvp-filter');
    
    let searchTimeout;
    
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            currentPage = 1;
            loadGuests();
        }, 500);
    });
    
    eventFilter.addEventListener('change', function() {
        currentPage = 1;
        loadGuests();
    });
    
    rsvpFilter.addEventListener('change', function() {
        currentPage = 1;
        loadGuests();
    });
    
    // Load more button
    document.getElementById('load-more-btn').addEventListener('click', function() {
        if (!isLoading && hasMorePages) {
            currentPage++;
            loadGuests(true);
        }
    });
});

function loadGuests(append = false) {
    if (isLoading) return;
    
    isLoading = true;
    const spinner = document.querySelector('#load-more-btn i');
    if (spinner) spinner.classList.remove('hidden');
    
    const search = document.getElementById('search').value;
    const eventId = document.getElementById('event-filter').value;
    const rsvpStatus = document.getElementById('rsvp-filter').value;
    
    fetch(`{{ route('guests.index') }}?page=${currentPage}&search=${search}&event_id=${eventId}&rsvp_status=${rsvpStatus}`, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            if (append) {
                document.getElementById('guests-grid').insertAdjacentHTML('beforeend', data.html);
            } else {
                document.getElementById('guests-grid').innerHTML = data.html;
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
        console.error('Error loading guests:', error);
        showToast('Error loading guests', 'error');
    })
    .finally(() => {
        isLoading = false;
        const spinner = document.querySelector('#load-more-btn i');
        if (spinner) spinner.classList.add('hidden');
    });
}

function openCreateModal() {
    document.getElementById('modal-title').textContent = 'Add New Guest';
    const form = document.getElementById('guest-form');
    form.reset();
    form.action = '{{ route("guests.store") }}';
    
    // Remove _method input if it exists from a previous edit session
    const methodInput = form.querySelector('input[name="_method"]');
    if (methodInput) {
        methodInput.remove();
    }
    
    document.getElementById('modal-submit-btn').textContent = 'Add Guest';
    
    document.getElementById('rsvp-status-field').classList.add('hidden');
    document.getElementById('attendance-status-field').classList.add('hidden');
    
    document.getElementById('guest-modal').classList.remove('hidden');
}

function openEditModal(guestId) {
    fetch(`/guests/${guestId}/edit`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const guest = data.guest;
                const form = document.getElementById('guest-form');

                document.getElementById('modal-title').textContent = 'Edit Guest';
                form.action = `/guests/${guest.id}`;
                if (!form.querySelector('input[name="_method"]')) {
                    const methodInput = document.createElement('input');
                    methodInput.type = 'hidden';
                    methodInput.name = '_method';
                    methodInput.value = 'PUT';
                    form.appendChild(methodInput);
                }
                
                document.getElementById('modal-submit-btn').textContent = 'Update Guest';
                
                document.getElementById('event_id').value = guest.event_id;
                document.getElementById('name').value = guest.name;
                document.getElementById('email').value = guest.email;
                document.getElementById('phone').value = guest.phone;
                document.getElementById('invite_type').value = guest.invite_type;
                document.getElementById('platform').value = guest.platform;
                document.getElementById('notes').value = guest.notes;

                const rsvpField = document.getElementById('rsvp-status-field');
                const attendanceField = document.getElementById('attendance-status-field');
                rsvpField.classList.remove('hidden');
                attendanceField.classList.remove('hidden');
                document.getElementById('rsvp_status').value = guest.rsvp_status;
                document.getElementById('attendance_status').value = guest.attendance_status;

                document.getElementById('guest-modal').classList.remove('hidden');
            } else {
                showToast('Error loading guest details', 'error');
            }
        })
        .catch(error => {
            console.error('Error loading guest:', error);
            showToast('Error loading guest details', 'error');
        });
}

function deleteGuest(guestId) {
    if (confirm('Are you sure you want to delete this guest? This action cannot be undone.')) {
        fetch(`/guests/${guestId}`, {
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
                loadGuests();
            } else {
                showToast(data.errors?.message || 'Error deleting guest', 'error');
            }
        })
        .catch(error => {
            console.error('Error deleting guest:', error);
            showToast('Error deleting guest', 'error');
        });
    }
}

function updateRsvpStatus(guestId, status) {
    fetch(`/guests/${guestId}/rsvp`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest',
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ rsvp_status: status })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast(data.message, 'success');
            loadGuests();
        } else {
            showToast('Error updating RSVP status', 'error');
        }
    })
    .catch(error => {
        console.error('Error updating RSVP status:', error);
        showToast('Error updating RSVP status', 'error');
    });
}

function checkInGuest(guestId) {
    fetch(`/guests/${guestId}/checkin`, {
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
            loadGuests();
        } else {
            showToast('Error checking in guest', 'error');
        }
    })
    .catch(error => {
        console.error('Error checking in guest:', error);
        showToast('Error checking in guest', 'error');
    });
}
</script>
@endpush
@endsection 
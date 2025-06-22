@extends('layouts.app')

@section('title', 'Invitations Management')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Invitations Management</h1>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Create and manage event invitations</p>
        </div>
        <div class="mt-4 sm:mt-0">
            <button onclick="openCreateModal()" 
                    class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-purple-600 to-red-600 text-white font-medium rounded-lg hover:from-purple-700 hover:to-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-all duration-200 transform hover:scale-105">
                <i class="fas fa-plus mr-2"></i>
                Create Invitation
            </button>
        </div>
    </div>

    <!-- Filters and Search -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <!-- Search -->
            <div class="md:col-span-2">
                <label for="search" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Search Invitations</label>
                <div class="relative">
                    <input type="text" id="search" name="search" 
                           class="w-full pl-10 pr-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent dark:bg-gray-700 dark:text-white"
                           placeholder="Search by guest name, email, or event...">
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
                    <option value="wedding">Wedding</option>
                    <option value="corporate">Corporate</option>
                    <option value="birthday">Birthday</option>
                    <option value="anniversary">Anniversary</option>
                </select>
            </div>

            <!-- Status Filter -->
            <div>
                <label for="status-filter" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Status</label>
                <select id="status-filter" name="status" 
                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent dark:bg-gray-700 dark:text-white">
                    <option value="">All Status</option>
                    <option value="draft">Draft</option>
                    <option value="sent">Sent</option>
                    <option value="delivered">Delivered</option>
                    <option value="opened">Opened</option>
                    <option value="failed">Failed</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Invitations Grid -->
    <div id="invitations-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Invitations will be loaded here via AJAX -->
    </div>

    <!-- Load More Button -->
    <div id="load-more-container" class="text-center hidden">
        <button id="load-more-btn" 
                class="inline-flex items-center px-6 py-3 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 font-medium rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-all duration-200">
            <i class="fas fa-spinner fa-spin mr-2 hidden"></i>
            Load More Invitations
        </button>
    </div>

    <!-- Empty State -->
    <div id="empty-state" class="text-center py-12 hidden">
        <div class="w-16 h-16 mx-auto mb-4 bg-gray-100 dark:bg-gray-700 rounded-full flex items-center justify-center">
            <i class="fas fa-envelope text-gray-400 dark:text-gray-500 text-2xl"></i>
        </div>
        <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">No invitations found</h3>
        <p class="text-gray-600 dark:text-gray-400 mb-4">Create your first invitation to get started.</p>
        <button onclick="openCreateModal()" 
               class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-purple-600 to-red-600 text-white font-medium rounded-lg hover:from-purple-700 hover:to-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-all duration-200 transform hover:scale-105">
            <i class="fas fa-plus mr-2"></i>
            Create Invitation
        </button>
    </div>
</div>

<!-- Create/Edit Invitation Modal -->
@include('invitations.partials.invitation-modal')

@push('scripts')
<script>
let currentPage = 1;
let isLoading = false;
let hasMorePages = true;

document.addEventListener('DOMContentLoaded', function() {
    loadInvitations();
    
    // Search and filter handlers
    const searchInput = document.getElementById('search');
    const eventFilter = document.getElementById('event-filter');
    const statusFilter = document.getElementById('status-filter');
    
    let searchTimeout;
    
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            currentPage = 1;
            loadInvitations();
        }, 500);
    });
    
    eventFilter.addEventListener('change', function() {
        currentPage = 1;
        loadInvitations();
    });
    
    statusFilter.addEventListener('change', function() {
        currentPage = 1;
        loadInvitations();
    });
    
    // Load more button
    document.getElementById('load-more-btn').addEventListener('click', function() {
        if (!isLoading && hasMorePages) {
            currentPage++;
            loadInvitations(true);
        }
    });
});

function loadInvitations(append = false) {
    if (isLoading) return;
    
    isLoading = true;
    const spinner = document.querySelector('#load-more-btn i');
    if (spinner) spinner.classList.remove('hidden');
    
    const search = document.getElementById('search').value;
    const eventId = document.getElementById('event-filter').value;
    const status = document.getElementById('status-filter').value;
    
    fetch(`{{ route('invitations.index') }}?page=${currentPage}&search=${search}&event_id=${eventId}&status=${status}`, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            if (append) {
                document.getElementById('invitations-grid').insertAdjacentHTML('beforeend', data.html);
            } else {
                document.getElementById('invitations-grid').innerHTML = data.html;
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
        console.error('Error loading invitations:', error);
        showToast('Error loading invitations', 'error');
    })
    .finally(() => {
        isLoading = false;
        const spinner = document.querySelector('#load-more-btn i');
        if (spinner) spinner.classList.add('hidden');
    });
}

function openCreateModal() {
    document.getElementById('modal-title').textContent = 'Create New Invitation';
    const form = document.getElementById('invitation-form');
    form.reset();
    form.action = '{{ route("invitations.store") }}';
    
    // Remove _method input if it exists from a previous edit session
    const methodInput = form.querySelector('input[name="_method"]');
    if (methodInput) {
        methodInput.remove();
    }
    
    document.getElementById('modal-submit-btn').textContent = 'Create Invitation';
    
    document.getElementById('invitation-modal').classList.remove('hidden');
}

function openEditModal(invitationId) {
    fetch(`/invitations/${invitationId}/edit`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const invitation = data.invitation;
                const form = document.getElementById('invitation-form');

                document.getElementById('modal-title').textContent = 'Edit Invitation';
                form.action = `/invitations/${invitation.id}`;
                if (!form.querySelector('input[name="_method"]')) {
                    const methodInput = document.createElement('input');
                    methodInput.type = 'hidden';
                    methodInput.name = '_method';
                    methodInput.value = 'PUT';
                    form.appendChild(methodInput);
                }
                
                document.getElementById('modal-submit-btn').textContent = 'Update Invitation';
                
                // Populate form fields
                document.getElementById('guest_id').value = invitation.guest_id;
                document.getElementById('template_id').value = invitation.template_id;
                document.getElementById('status').value = invitation.status;
                document.getElementById('scheduled_at').value = invitation.scheduled_at;
                document.getElementById('sent_at').value = invitation.sent_at;

                document.getElementById('invitation-modal').classList.remove('hidden');
            } else {
                showToast('Error loading invitation details', 'error');
            }
        })
        .catch(error => {
            console.error('Error loading invitation:', error);
            showToast('Error loading invitation details', 'error');
        });
}

function deleteInvitation(invitationId) {
    if (confirm('Are you sure you want to delete this invitation? This action cannot be undone.')) {
        fetch(`/invitations/${invitationId}`, {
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
                loadInvitations();
            } else {
                showToast(data.errors?.message || 'Error deleting invitation', 'error');
            }
        })
        .catch(error => {
            console.error('Error deleting invitation:', error);
            showToast('Error deleting invitation', 'error');
        });
    }
}

function resendInvitation(invitationId) {
    fetch(`/invitations/${invitationId}/resend`, {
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
            loadInvitations();
        } else {
            showToast('Error resending invitation', 'error');
        }
    })
    .catch(error => {
        console.error('Error resending invitation:', error);
        showToast('Error resending invitation', 'error');
    });
}
</script>
@endpush
@endsection 
@extends('layouts.app')

@section('title', 'Events Management')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white flex items-center">
                Your Events
                <span class="ml-3 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-400">
                    New
                </span>
            </h1>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Create and manage your events.</p>
        </div>
        <div class="mt-4 sm:mt-0 flex items-center space-x-3">
            <button onclick="toggleFilter()"
                    class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 font-medium rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-all duration-200">
                <i class="fas fa-filter mr-2"></i>
                Filter
            </button>
            <button onclick="openCreateModal()" 
                    class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-purple-600 to-red-600 text-white font-medium rounded-lg hover:from-purple-700 hover:to-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-all duration-200 transform hover:scale-105">
                <i class="fas fa-plus mr-2"></i>
                Create Event
            </button>
        </div>
    </div>

    <!-- Filters and Search -->
    <div id="filter-bar" class="bg-gray-50 dark:bg-gray-800/50 rounded-lg p-4 hidden">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <!-- Search -->
            <div class="md:col-span-2">
                <label for="search" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Search Events</label>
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
                <label for="status-filter" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status</label>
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
                <label for="type-filter" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Type</label>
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
    
    <!-- Modern DataTable -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table id="events-table" class="w-full">
                <thead>
                    <tr>
                        <th class="p-4 text-left text-sm font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Event</th>
                        <th class="p-4 text-left text-sm font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Status</th>
                        <th class="p-4 text-left text-sm font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Guests</th>
                        <th class="p-4 text-left text-sm font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Location</th>
                        <th class="p-4 text-left text-sm font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Data will be loaded here -->
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Create/Edit Event Modal -->
@include('events.partials.event-modal')

@push('scripts')
<!-- DataTables CSS and JS -->
<style>
    #events-table_wrapper { padding: 1.5rem; }
    #events-table_filter { display: none; }

    /* Table styles */
    #events-table {
        border-collapse: collapse;
        width: 100%;
    }
    #events-table thead {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-bottom: 2px solid #e2e8f0;
    }
    .dark #events-table thead {
        background: linear-gradient(135deg, rgba(55, 65, 81, 0.8) 0%, rgba(31, 41, 55, 0.9) 100%);
        border-bottom: 2px solid #4b5563;
    }
    #events-table th {
        padding: 1rem 1.5rem;
        text-align: left;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        color: #374151;
        position: relative;
    }
    .dark #events-table th {
        color: #f3f4f6;
    }
    #events-table tbody tr {
        border-bottom: 1px solid #f1f5f9;
        transition: all 0.2s ease-in-out;
    }
    .dark #events-table tbody tr {
        border-bottom: 1px solid #374151;
    }
    #events-table tbody tr:last-child {
        border-bottom-width: 0;
    }
    #events-table tbody tr:hover {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        transform: translateY(-1px);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    }
    .dark #events-table tbody tr:hover {
        background: linear-gradient(135deg, rgba(55, 65, 81, 0.4) 0%, rgba(31, 41, 55, 0.5) 100%);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.3), 0 2px 4px -1px rgba(0, 0, 0, 0.2);
    }
    #events-table td {
        padding: 1.25rem 1.5rem;
        vertical-align: middle;
        color: #1f2937;
    }
    .dark #events-table td {
        color: #f9fafb;
    }

    /* Modern Length Dropdown */
    #events-table_length {
        margin-bottom: 1.5rem;
    }
    #events-table_length label {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-weight: 500;
        color: #374151;
    }
    .dark #events-table_length label {
        color: #d1d5db;
    }
    #events-table_length select {
        background: white;
        border: 2px solid #e5e7eb;
        border-radius: 0.75rem;
        padding: 0.5rem 1rem;
        font-size: 0.875rem;
        font-weight: 500;
        color: #374151;
        cursor: pointer;
        transition: all 0.2s ease-in-out;
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
    }
    .dark #events-table_length select {
        background: #374151;
        border-color: #4b5563;
        color: #f9fafb;
    }
    #events-table_length select:hover {
        border-color: #d1d5db;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    }
    .dark #events-table_length select:hover {
        border-color: #6b7280;
    }
    #events-table_length select:focus {
        outline: none;
        border-color: #8b5cf6;
        box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.1);
    }
    .dark #events-table_length select:focus {
        border-color: #a78bfa;
        box-shadow: 0 0 0 3px rgba(167, 139, 250, 0.2);
    }

    /* Modern Pagination */
    #events-table_info {
        font-weight: 500;
        color: #6b7280;
        margin-top: 1.5rem;
    }
    .dark #events-table_info {
        color: #9ca3af;
    }
    #events-table_paginate {
        margin-top: 1.5rem;
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 0.5rem;
    }
    .dataTables_paginate .paginate_button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 2.5rem;
        height: 2.5rem;
        padding: 0 0.75rem;
        margin: 0 0.125rem;
        border-radius: 0.75rem;
        border: 2px solid transparent;
        background: white;
        color: #374151;
        font-weight: 500;
        font-size: 0.875rem;
        text-decoration: none;
        transition: all 0.2s ease-in-out;
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
        cursor: pointer;
    }
    .dark .dataTables_paginate .paginate_button {
        background: #374151;
        color: #f9fafb;
        border-color: #4b5563;
    }
    .dataTables_paginate .paginate_button:hover {
        background: #f8fafc;
        border-color: #d1d5db;
        color: #1f2937;
        transform: translateY(-1px);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    }
    .dark .dataTables_paginate .paginate_button:hover {
        background: #4b5563;
        border-color: #6b7280;
        color: #f9fafb;
    }
    .dataTables_paginate .paginate_button.current,
    .dark .dataTables_paginate .paginate_button.current {
        background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
        color: white !important;
        border-color: #8b5cf6;
        box-shadow: 0 4px 6px -1px rgba(139, 92, 246, 0.3), 0 2px 4px -1px rgba(139, 92, 246, 0.2);
        transform: translateY(-1px);
    }
    .dataTables_paginate .paginate_button.current:hover {
        background: linear-gradient(135deg, #7c3aed 0%, #6d28d9 100%);
        border-color: #7c3aed;
    }
    .dataTables_paginate .paginate_button.disabled {
        opacity: 0.4;
        cursor: not-allowed;
        transform: none;
        box-shadow: none;
    }
    .dataTables_paginate .paginate_button.disabled:hover {
        background: white;
        border-color: transparent;
        transform: none;
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
    }
    .dark .dataTables_paginate .paginate_button.disabled:hover {
        background: #374151;
        border-color: #4b5563;
    }

    /* Event Avatar Colors - Ensure visibility in both modes */
    .event-avatar {
        background-color: var(--avatar-color) !important;
        color: white !important;
        font-weight: bold !important;
        text-shadow: 0 1px 2px rgba(0, 0, 0, 0.3) !important;
    }
    
    /* Specific color classes for event avatars */
    .bg-red-500 { background-color: #ef4444 !important; }
    .bg-orange-500 { background-color: #f97316 !important; }
    .bg-amber-500 { background-color: #f59e0b !important; }
    .bg-yellow-500 { background-color: #eab308 !important; }
    .bg-lime-500 { background-color: #84cc16 !important; }
    .bg-green-500 { background-color: #22c55e !important; }
    .bg-emerald-500 { background-color: #10b981 !important; }
    .bg-teal-500 { background-color: #14b8a6 !important; }
    .bg-cyan-500 { background-color: #06b6d4 !important; }
    .bg-sky-500 { background-color: #0ea5e9 !important; }
    .bg-blue-500 { background-color: #3b82f6 !important; }
    .bg-indigo-500 { background-color: #6366f1 !important; }
    .bg-violet-500 { background-color: #8b5cf6 !important; }
    .bg-purple-500 { background-color: #a855f7 !important; }
    .bg-fuchsia-500 { background-color: #d946ef !important; }
    .bg-pink-500 { background-color: #ec4899 !important; }
    .bg-rose-500 { background-color: #f43f5e !important; }
    
    .bg-red-600 { background-color: #dc2626 !important; }
    .bg-orange-600 { background-color: #ea580c !important; }
    .bg-amber-600 { background-color: #d97706 !important; }
    .bg-yellow-600 { background-color: #ca8a04 !important; }
    .bg-lime-600 { background-color: #65a30d !important; }
    .bg-green-600 { background-color: #16a34a !important; }
    .bg-emerald-600 { background-color: #059669 !important; }
    .bg-teal-600 { background-color: #0d9488 !important; }
    .bg-cyan-600 { background-color: #0891b2 !important; }
    .bg-sky-600 { background-color: #0284c7 !important; }
    .bg-blue-600 { background-color: #2563eb !important; }
    .bg-indigo-600 { background-color: #4f46e5 !important; }
    .bg-violet-600 { background-color: #7c3aed !important; }
    .bg-purple-600 { background-color: #9333ea !important; }
    .bg-fuchsia-600 { background-color: #c026d3 !important; }
    .bg-pink-600 { background-color: #db2777 !important; }
    .bg-rose-600 { background-color: #e11d48 !important; }
</style>

<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/dataTables.tailwindcss.min.css">
<script type="text/javascript" src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.13.7/js/dataTables.tailwindcss.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>

<script>
let eventsTable;

document.addEventListener('DOMContentLoaded', function() {
    initializeDataTable();
    
    const searchInput = document.getElementById('search');
    const statusFilter = document.getElementById('status-filter');
    const typeFilter = document.getElementById('type-filter');
    
    let searchTimeout;
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            eventsTable.search(this.value).draw();
        }, 500);
    });
    
    statusFilter.addEventListener('change', () => eventsTable.ajax.reload());
    typeFilter.addEventListener('change', () => eventsTable.ajax.reload());
});

function colorFromString(str) {
    if (!str) return 'bg-gray-600';
    
    // Create a more deterministic hash for consistent colors
    let hash = 0;
    for (let i = 0; i < str.length; i++) {
        const char = str.charCodeAt(i);
        hash = ((hash << 5) - hash) + char;
        hash = hash & hash; // Convert to 32-bit integer
    }
    
    // Use a curated list of colors that work well in both light and dark modes
    const colors = [
        'bg-red-500',      // Red
        'bg-orange-500',   // Orange
        'bg-amber-500',    // Amber
        'bg-yellow-500',   // Yellow
        'bg-lime-500',     // Lime
        'bg-green-500',    // Green
        'bg-emerald-500',  // Emerald
        'bg-teal-500',     // Teal
        'bg-cyan-500',     // Cyan
        'bg-sky-500',      // Sky
        'bg-blue-500',     // Blue
        'bg-indigo-500',   // Indigo
        'bg-violet-500',   // Violet
        'bg-purple-500',   // Purple
        'bg-fuchsia-500',  // Fuchsia
        'bg-pink-500',     // Pink
        'bg-rose-500',     // Rose
        'bg-red-600',      // Darker Red
        'bg-orange-600',   // Darker Orange
        'bg-amber-600',    // Darker Amber
        'bg-yellow-600',   // Darker Yellow
        'bg-lime-600',     // Darker Lime
        'bg-green-600',    // Darker Green
        'bg-emerald-600',  // Darker Emerald
        'bg-teal-600',     // Darker Teal
        'bg-cyan-600',     // Darker Cyan
        'bg-sky-600',      // Darker Sky
        'bg-blue-600',     // Darker Blue
        'bg-indigo-600',   // Darker Indigo
        'bg-violet-600',   // Darker Violet
        'bg-purple-600',   // Darker Purple
        'bg-fuchsia-600',  // Darker Fuchsia
        'bg-pink-600',     // Darker Pink
        'bg-rose-600'      // Darker Rose
    ];
    
    return colors[Math.abs(hash) % colors.length];
}

function initializeDataTable() {
    eventsTable = $('#events-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '{{ route("events.index") }}',
            type: 'GET',
            data: function(d) {
                d.status = $('#status-filter').val();
                d.type = $('#type-filter').val();
            },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                'X-Requested-With': 'XMLHttpRequest'
            },
            error: function (xhr, error, thrown) {
                showToast('Error loading events data', 'error');
            }
        },
        columns: [
            {
                data: 'name',
                render: function(data, type, row) {
                    const colorClass = colorFromString(row.name);
                    return `<div class="flex items-center">
                                <div class="flex-shrink-0 h-10 w-10 rounded-lg ${colorClass} event-avatar flex items-center justify-center shadow-lg ring-2 ring-white dark:ring-gray-800">
                                    <i class="fas fa-calendar-alt text-white drop-shadow-sm"></i>
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900 dark:text-white">${row.name}</div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">${new Date(row.date).toLocaleDateString()}</div>
                                </div>
                            </div>`;
                }
            },
            {
                data: 'status',
                render: function(data, type, row) {
                    const statusConfig = {
                        'draft': 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300',
                        'active': 'bg-green-100 text-green-800 dark:bg-green-900/40 dark:text-green-300',
                        'completed': 'bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300',
                        'cancelled': 'bg-red-100 text-red-800 dark:bg-red-900/40 dark:text-red-300'
                    };
                    return `<span class="inline-flex px-2 py-1 text-xs font-semibold rounded-md ${statusConfig[row.status] || 'bg-gray-100'}">${row.status}</span>`;
                }
            },
            {
                data: 'guests_count',
                render: function(data, type, row) {
                    return `<div class="text-sm text-gray-900 dark:text-white">${row.guests_count} / ${row.expected_guests}</div>`;
                }
            },
            {
                data: 'location',
                render: function(data, type, row) {
                    return `<div class="text-sm text-gray-900 dark:text-white">${row.location}</div>`;
                }
            },
            {
                data: 'id',
                orderable: false,
                searchable: false,
                render: function(data, type, row) {
                    return `<div class="flex items-center space-x-2">
                                <a href="/events/${row.id}" class="inline-flex items-center p-2 text-purple-600 dark:text-purple-400 hover:text-purple-800 dark:hover:text-purple-300 hover:bg-purple-50 dark:hover:bg-purple-900/20 rounded-lg transition-all duration-200" title="View Details">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                </a>
                                <button onclick="openEditModal(${row.id})" class="inline-flex items-center p-2 text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 hover:bg-blue-50 dark:hover:bg-blue-900/20 rounded-lg transition-all duration-200" title="Edit Event">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                </button>
                                <button onclick="deleteEvent(${row.id})" class="inline-flex items-center p-2 text-red-600 dark:text-red-400 hover:text-red-800 dark:hover:text-red-300 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg transition-all duration-200" title="Delete Event">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </div>`;
                }
            }
        ],
        pagingType: 'full_numbers',
        language: {
            lengthMenu: "Show _MENU_",
            info: "Showing _START_ to _END_ of _TOTAL_ events",
            infoEmpty: "No events found",
            infoFiltered: "(filtered from _MAX_ total)",
            search: "_INPUT_",
            searchPlaceholder: "Search...",
            paginate: { first: "«", last: "»", next: "→", previous: "←" }
        },
        drawCallback: function(settings) {
            $('#events-table_length label').contents().filter(function() {
                return this.nodeType === 3;
            }).remove();
        }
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
    if (confirm('Are you sure you want to delete this event? This cannot be undone.')) {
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
                eventsTable.ajax.reload();
            } else {
                showToast('Error deleting event', 'error');
            }
        })
        .catch(error => showToast('Error deleting event', 'error'));
    }
}

function toggleFilter() {
    document.getElementById('filter-bar').classList.toggle('hidden');
}
</script>
@endpush
@endsection 
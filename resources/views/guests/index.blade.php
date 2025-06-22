@extends('layouts.app')

@section('title', 'Guests Management')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white flex items-center">
                Your Guests
                <span class="ml-3 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-400">
                    New
                </span>
            </h1>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Manage your event guests and track RSVPs.</p>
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
                Add Guest
            </button>
        </div>
    </div>

    <!-- Filters and Search -->
    <div id="filter-bar" class="bg-gray-50 dark:bg-gray-800/50 rounded-lg p-4 hidden">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <!-- Search -->
            <div class="md:col-span-2">
                <label for="search" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Search Guests</label>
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
                <label for="event-filter" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Event</label>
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
                <label for="rsvp-filter" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">RSVP Status</label>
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

    <!-- Modern DataTable -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table id="guests-table" class="w-full">
                <thead>
                    <tr>
                        <th class="p-4 text-left text-sm font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">
                            Guest
                        </th>
                        <th class="p-4 text-left text-sm font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">
                            Contact
                        </th>
                        <th class="p-4 text-left text-sm font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">
                           Event
                        </th>
                        <th class="p-4 text-left text-sm font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">
                            RSVP Status
                        </th>
                        <th class="p-4 text-left text-sm font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">
                            Attendance
                        </th>
                        <th class="p-4 text-left text-sm font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Data will be loaded here -->
                </tbody>
            </table>
        </div>
    </div>

    <!-- Empty State -->
    <div id="empty-state" class="text-center py-16 hidden">
        <div class="w-32 h-32 mx-auto mb-8 bg-gradient-to-r from-purple-100 to-red-100 dark:from-purple-900/30 dark:to-red-900/30 rounded-full flex items-center justify-center shadow-lg">
            <i class="fas fa-users text-5xl text-purple-600 dark:text-purple-400"></i>
        </div>
        <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-3">No guests found</h3>
        <p class="text-gray-600 dark:text-gray-400 mb-8 max-w-lg mx-auto text-lg leading-relaxed">Start building your guest list by adding your first guest. You can invite them via email, SMS, or social media platforms.</p>
        <button onclick="openCreateModal()" 
               class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-purple-600 to-red-600 text-white font-semibold rounded-xl hover:from-purple-700 hover:to-red-700 focus:outline-none focus:ring-4 focus:ring-purple-500/30 transition-all duration-300 transform hover:scale-105 shadow-lg">
            <i class="fas fa-plus mr-3 text-lg"></i>
            Add Your First Guest
        </button>
    </div>
</div>

<!-- Guest Details Modal -->
<div id="guest-details-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white dark:bg-gray-800">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900 dark:text-white" id="guest-details-title">Guest Details</h3>
                <button onclick="closeGuestDetailsModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <div id="guest-details-content" class="space-y-4">
                <!-- Guest details will be loaded here -->
            </div>
            <div class="flex justify-end space-x-3 mt-6">
                <button onclick="closeGuestDetailsModal()" 
                        class="px-4 py-2 bg-gray-300 dark:bg-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-400 dark:hover:bg-gray-500 transition-colors">
                    Close
                </button>
                <button id="edit-guest-btn" 
                        class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors">
                    Edit Guest
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Create/Edit Guest Modal -->
@include('guests.partials.guest-modal', ['events' => $events])

@push('scripts')
<!-- DataTables CSS and JS -->
<style>
    /* Minimalist DataTable styles */
    #guests-table_wrapper {
        padding: 1.5rem;
    }
    #guests-table_filter {
        display: none; /* Hide default search as we have a custom one */
    }
    
    /* Table styles */
    #guests-table {
        border-collapse: collapse;
        width: 100%;
    }
    #guests-table thead {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-bottom: 2px solid #e2e8f0;
    }
    .dark #guests-table thead {
        background: linear-gradient(135deg, rgba(55, 65, 81, 0.8) 0%, rgba(31, 41, 55, 0.9) 100%);
        border-bottom: 2px solid #4b5563;
    }
    #guests-table th {
        padding: 1rem 1.5rem;
        text-align: left;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        color: #374151;
        position: relative;
    }
    .dark #guests-table th {
        color: #f3f4f6;
    }
    #guests-table tbody tr {
        border-bottom: 1px solid #f1f5f9;
        transition: all 0.2s ease-in-out;
    }
    .dark #guests-table tbody tr {
        border-bottom: 1px solid #374151;
    }
    #guests-table tbody tr:last-child {
        border-bottom-width: 0;
    }
    #guests-table tbody tr:hover {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        transform: translateY(-1px);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    }
    .dark #guests-table tbody tr:hover {
        background: linear-gradient(135deg, rgba(55, 65, 81, 0.4) 0%, rgba(31, 41, 55, 0.5) 100%);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.3), 0 2px 4px -1px rgba(0, 0, 0, 0.2);
    }
    #guests-table td {
        padding: 1.25rem 1.5rem;
        vertical-align: middle;
        color: #1f2937;
    }
    .dark #guests-table td {
        color: #f9fafb;
    }

    /* Modern Length Dropdown */
    #guests-table_length {
        margin-bottom: 1.5rem;
    }
    #guests-table_length label {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-weight: 500;
        color: #374151;
    }
    .dark #guests-table_length label {
        color: #d1d5db;
    }
    #guests-table_length select {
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
    .dark #guests-table_length select {
        background: #374151;
        border-color: #4b5563;
        color: #f9fafb;
    }
    #guests-table_length select:hover {
        border-color: #d1d5db;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    }
    .dark #guests-table_length select:hover {
        border-color: #6b7280;
    }
    #guests-table_length select:focus {
        outline: none;
        border-color: #8b5cf6;
        box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.1);
    }
    .dark #guests-table_length select:focus {
        border-color: #a78bfa;
        box-shadow: 0 0 0 3px rgba(167, 139, 250, 0.2);
    }

    /* Modern Pagination */
    #guests-table_info {
        font-weight: 500;
        color: #6b7280;
        margin-top: 1.5rem;
    }
    .dark #guests-table_info {
        color: #9ca3af;
    }
    #guests-table_paginate {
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

    /* Guest Avatar Colors - Ensure visibility in both modes */
    .guest-avatar {
        background-color: var(--avatar-color) !important;
        color: white !important;
        font-weight: bold !important;
        text-shadow: 0 1px 2px rgba(0, 0, 0, 0.3) !important;
    }
    
    /* Specific color classes for avatars */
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
let guestsTable;
let selectedGuestId = null;

document.addEventListener('DOMContentLoaded', function() {
    initializeDataTable();
    
    // Custom search and filter handlers
    const searchInput = document.getElementById('search');
    const eventFilter = document.getElementById('event-filter');
    const rsvpFilter = document.getElementById('rsvp-filter');
    
    let searchTimeout;
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            guestsTable.search(this.value).draw();
        }, 500);
    });
    
    eventFilter.addEventListener('change', () => guestsTable.ajax.reload());
    rsvpFilter.addEventListener('change', () => guestsTable.ajax.reload());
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
    guestsTable = $('#guests-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '{{ route("guests.index") }}',
            type: 'GET',
            data: function(d) {
                // Add custom filters
                d.event_id = document.getElementById('event-filter').value;
                d.rsvp_status = document.getElementById('rsvp-filter').value;
            },
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                'X-Requested-With': 'XMLHttpRequest'
            },
            error: function (xhr, error, thrown) {
                console.error('DataTables error:', error);
                console.error('Response:', xhr.responseText);
                showToast('Error loading guests data', 'error');
            }
        },
        columns: [
            {
                data: 'name',
                render: function(data, type, row) {
                    const colorClass = colorFromString(row.name);
                    return `<div class="flex items-center">
                                <div class="flex-shrink-0 h-10 w-10">
                                    <div class="${colorClass} guest-avatar h-10 w-10 rounded-full flex items-center justify-center shadow-lg ring-2 ring-white dark:ring-gray-800">
                                        <span class="text-sm font-bold text-white drop-shadow-sm">${row.name.charAt(0).toUpperCase()}</span>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900 dark:text-white">${row.name}</div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">${row.platform || 'N/A'} invite</div>
                                </div>
                            </div>`;
                }
            },
            {
                data: 'email',
                render: function(data, type, row) {
                    return `<div class="text-sm text-gray-900 dark:text-white">${row.email || 'N/A'}</div>
                            <div class="text-xs text-gray-500 dark:text-gray-400">${row.phone || ''}</div>`;
                }
            },
            {
                data: 'event_name',
                 render: function(data, type, row) {
                    return `<div class="text-sm text-gray-900 dark:text-white">${row.event_name || 'N/A'}</div>`;
                }
            },
            {
                data: 'rsvp_status',
                render: function(data, type, row) {
                    const statusConfig = {
                        'pending': 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/40 dark:text-yellow-300',
                        'confirmed': 'bg-green-100 text-green-800 dark:bg-green-900/40 dark:text-green-300',
                        'declined': 'bg-red-100 text-red-800 dark:bg-red-900/40 dark:text-red-300',
                        'maybe': 'bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300'
                    };
                    const config = statusConfig[row.rsvp_status] || 'bg-gray-100 text-gray-800';
                    return `<span class="inline-flex px-2 py-1 text-xs font-semibold rounded-md ${config}">${row.rsvp_status || 'Pending'}</span>`;
                }
            },
            {
                data: 'attendance_status',
                render: function(data, type, row) {
                    const statusConfig = {
                        'attended': 'bg-green-100 text-green-800 dark:bg-green-900/40 dark:text-green-300',
                        'not_attended': 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300',
                        'late': 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/40 dark:text-yellow-300'
                    };
                    const config = statusConfig[row.attendance_status] || statusConfig['not_attended'];
                    const status = row.attendance_status ? row.attendance_status.replace('_', ' ') : 'Not attended';
                    return `<span class="inline-flex px-2 py-1 text-xs font-semibold rounded-md ${config}">${status}</span>`;
                }
            },
            {
                data: 'id',
                orderable: false,
                searchable: false,
                render: function(data, type, row) {
                    return `<div class="flex items-center space-x-2">
                                <button onclick="viewGuestDetails(${row.id})" 
                                        class="inline-flex items-center p-2 text-purple-600 dark:text-purple-400 hover:text-purple-800 dark:hover:text-purple-300 hover:bg-purple-50 dark:hover:bg-purple-900/20 rounded-lg transition-all duration-200" 
                                        title="View Details">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                </button>
                                <button onclick="openEditModal(${row.id})" 
                                        class="inline-flex items-center p-2 text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 hover:bg-blue-50 dark:hover:bg-blue-900/20 rounded-lg transition-all duration-200" 
                                        title="Edit Guest">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                </button>
                                <button onclick="deleteGuest(${row.id})" 
                                        class="inline-flex items-center p-2 text-red-600 dark:text-red-400 hover:text-red-800 dark:hover:text-red-300 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg transition-all duration-200" 
                                        title="Delete Guest">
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
            info: "Showing _START_ to _END_ of _TOTAL_ guests",
            infoEmpty: "No guests found",
            infoFiltered: "(filtered from _MAX_ total)",
            search: "_INPUT_",
            searchPlaceholder: "Search...",
            paginate: {
                first: "«",
                last: "»",
                next: "→",
                previous: "←"
            }
        },
        drawCallback: function(settings) {
            // Remove the default search label and paginate labels
            $('#guests-table_length label').contents().filter(function() {
                return this.nodeType === 3; // Node.TEXT_NODE
            }).remove();
            
            // Show/hide empty state
            const emptyState = document.getElementById('empty-state');
            const table = $('#guests-table').DataTable();
            if (table.data().count() === 0) {
                emptyState.classList.remove('hidden');
                $('#guests-table_wrapper').hide();
            } else {
                emptyState.classList.add('hidden');
                $('#guests-table_wrapper').show();
            }
        }
    });
}

function viewGuestDetails(guestId) {
    // Navigate to the guest show page
    window.location.href = `/guests/${guestId}`;
}

function closeGuestDetailsModal() {
    document.getElementById('guest-details-modal').classList.add('hidden');
    selectedGuestId = null;
}

function getRsvpStatusColor(status) {
    const colors = {
        'pending': 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/40 dark:text-yellow-300',
        'confirmed': 'bg-green-100 text-green-800 dark:bg-green-900/40 dark:text-green-300',
        'declined': 'bg-red-100 text-red-800 dark:bg-red-900/40 dark:text-red-300',
        'maybe': 'bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300'
    };
    return colors[status] || 'bg-gray-100 text-gray-800';
}

function getAttendanceStatusColor(status) {
    const colors = {
        'attended': 'bg-green-100 text-green-800 dark:bg-green-900/40 dark:text-green-300',
        'not_attended': 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300',
        'late': 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/40 dark:text-yellow-300'
    };
    return colors[status] || 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300';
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
                guestsTable.ajax.reload();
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

function toggleFilter() {
    const filterBar = document.getElementById('filter-bar');
    filterBar.classList.toggle('hidden');
}
</script>
@endpush
@endsection 
@extends('layouts.app')

@section('title', 'QR Check-in System')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">QR Check-in System</h1>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Scan QR codes and manage guest check-ins.</p>
        </div>
        <div class="mt-4 sm:mt-0 flex items-center space-x-3">
             <button onclick="toggleFilter()"
                    class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 font-medium rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-all duration-200">
                <i class="fas fa-filter mr-2"></i>
                Filter
            </button>
            <button onclick="openScanner()" 
                    class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-purple-600 to-red-600 text-white font-medium rounded-lg hover:from-purple-700 hover:to-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-all duration-200 transform hover:scale-105">
                <i class="fas fa-qrcode mr-2"></i>
                Start Scanner
            </button>
        </div>
    </div>

    <!-- QR Scanner Section -->
    <div id="scanner-section" class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-6 hidden">
        <div class="text-center">
            <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">QR Code Scanner</h3>
            <div id="qr-reader" class="mx-auto max-w-sm rounded-lg overflow-hidden"></div>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-4">Point the camera at a QR code to scan.</p>
            <button onclick="closeScanner()" 
                    class="mt-4 inline-flex items-center px-4 py-2 bg-gray-600 text-white font-medium rounded-lg hover:bg-gray-700">
                <i class="fas fa-times mr-2"></i>
                Close Scanner
            </button>
        </div>
    </div>

    <!-- Filters and Search -->
    <div id="filter-bar" class="bg-gray-50 dark:bg-gray-800/50 rounded-lg p-4 hidden">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="md:col-span-2">
                <label for="search" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Search Guests</label>
                <input type="text" id="search" name="search" class="w-full px-3 py-2 border rounded-lg dark:bg-gray-700" placeholder="Search by name, email, etc.">
            </div>
            <div>
                <label for="event-filter" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Event</label>
                <select id="event-filter" name="event_id" class="w-full px-3 py-2 border rounded-lg dark:bg-gray-700">
                    <option value="">All Events</option>
                     @foreach($events as $id => $name)
                        <option value="{{ $id }}">{{ $name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="status-filter" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status</label>
                <select id="status-filter" name="status" class="w-full px-3 py-2 border rounded-lg dark:bg-gray-700">
                    <option value="">All Status</option>
                    <option value="attended">Attended</option>
                    <option value="not_attended">Not Attended</option>
                    <option value="late">Late</option>
                </select>
            </div>
        </div>
    </div>
    
    <!-- Modern DataTable -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table id="checkins-table" class="w-full">
                <thead>
                    <tr>
                        <th class="p-4 text-left text-sm font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Guest</th>
                        <th class="p-4 text-left text-sm font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Event</th>
                        <th class="p-4 text-left text-sm font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Status</th>
                        <th class="p-4 text-left text-sm font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Check-in Time</th>
                        <th class="p-4 text-left text-sm font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<!-- DataTables & QR Scanner -->
<style>
    #checkins-table_wrapper { padding: 1.5rem; }
    #checkins-table_filter { display: none; }

    /* Table styles */
    #checkins-table {
        border-collapse: collapse;
        width: 100%;
    }
    #checkins-table thead {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-bottom: 2px solid #e2e8f0;
    }
    .dark #checkins-table thead {
        background: linear-gradient(135deg, rgba(55, 65, 81, 0.8) 0%, rgba(31, 41, 55, 0.9) 100%);
        border-bottom: 2px solid #4b5563;
    }
    #checkins-table th {
        padding: 1rem 1.5rem;
        text-align: left;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        color: #374151;
        position: relative;
    }
    .dark #checkins-table th {
        color: #f3f4f6;
    }
    #checkins-table tbody tr {
        border-bottom: 1px solid #f1f5f9;
        transition: all 0.2s ease-in-out;
    }
    .dark #checkins-table tbody tr {
        border-bottom: 1px solid #374151;
    }
    #checkins-table tbody tr:last-child {
        border-bottom-width: 0;
    }
    #checkins-table tbody tr:hover {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        transform: translateY(-1px);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    }
    .dark #checkins-table tbody tr:hover {
        background: linear-gradient(135deg, rgba(55, 65, 81, 0.4) 0%, rgba(31, 41, 55, 0.5) 100%);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.3), 0 2px 4px -1px rgba(0, 0, 0, 0.2);
    }
    #checkins-table td {
        padding: 1.25rem 1.5rem;
        vertical-align: middle;
        color: #1f2937;
    }
    .dark #checkins-table td {
        color: #f9fafb;
    }

    /* Modern Length Dropdown */
    #checkins-table_length {
        margin-bottom: 1.5rem;
    }
    #checkins-table_length label {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-weight: 500;
        color: #374151;
    }
    .dark #checkins-table_length label {
        color: #d1d5db;
    }
    #checkins-table_length select {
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
    .dark #checkins-table_length select {
        background: #374151;
        border-color: #4b5563;
        color: #f9fafb;
    }
    #checkins-table_length select:hover {
        border-color: #d1d5db;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    }
    .dark #checkins-table_length select:hover {
        border-color: #6b7280;
    }
    #checkins-table_length select:focus {
        outline: none;
        border-color: #8b5cf6;
        box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.1);
    }
    .dark #checkins-table_length select:focus {
        border-color: #a78bfa;
        box-shadow: 0 0 0 3px rgba(167, 139, 250, 0.2);
    }

    /* Modern Pagination */
    #checkins-table_info {
        font-weight: 500;
        color: #6b7280;
        margin-top: 1.5rem;
    }
    .dark #checkins-table_info {
        color: #9ca3af;
    }
    #checkins-table_paginate {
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
</style>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/dataTables.tailwindcss.min.css">
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.tailwindcss.min.js"></script>
<script src="https://unpkg.com/html5-qrcode"></script>

<script>
let checkinsTable;
let html5QrcodeScanner;

document.addEventListener('DOMContentLoaded', function() {
    initializeDataTable();

    let searchTimeout;
    $('#search').on('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => checkinsTable.search(this.value).draw(), 500);
    });
    $('#event-filter, #status-filter').on('change', () => checkinsTable.ajax.reload());
});

function initializeDataTable() {
    checkinsTable = $('#checkins-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '{{ route("checkin.index") }}',
            type: 'GET',
            data: function(d) {
                d.event_id = $('#event-filter').val();
                d.status = $('#status-filter').val();
            },
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        },
        columns: [
            { data: 'name', name: 'guests.name', render: function(data, type, row) {
                return `<div class="text-sm font-medium text-gray-900 dark:text-white">${row.name}</div>
                        <div class="text-xs text-gray-500 dark:text-gray-400">${row.email || ''}</div>`;
            }},
            { data: 'event_name', name: 'events.name' },
            { data: 'attendance_status', name: 'guests.attendance_status', render: function(data) {
                const config = {
                    'attended': 'bg-green-100 text-green-800 dark:bg-green-900/40 dark:text-green-300', 
                    'late': 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/40 dark:text-yellow-300',
                    'not_attended': 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300'
                };
                return `<span class="inline-flex px-2 py-1 text-xs font-semibold rounded-md ${config[data] || config.not_attended}">${data.replace('_', ' ')}</span>`;
            }},
            { data: 'checked_in_at', name: 'guests.checked_in_at', render: function(data) {
                return data ? new Date(data).toLocaleString() : 'N/A';
            }},
            { data: 'id', name: 'id', orderable: false, searchable: false, render: function(data, type, row) {
                return `<div class="flex items-center space-x-2">
                            <button onclick="viewGuestDetails(${data})" class="inline-flex items-center p-2 text-purple-600 dark:text-purple-400 hover:text-purple-800 dark:hover:text-purple-300 hover:bg-purple-50 dark:hover:bg-purple-900/20 rounded-lg transition-all duration-200" title="View Details">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                            </button>
                            <button onclick="toggleAttendance(${data})" class="inline-flex items-center p-2 text-green-600 dark:text-green-400 hover:text-green-800 dark:hover:text-green-300 hover:bg-green-50 dark:hover:bg-green-900/20 rounded-lg transition-all duration-200" title="Toggle Attendance">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </button>
                        </div>`;
            }}
        ],
        pagingType: 'full_numbers',
        drawCallback: function(settings) {
            $('#checkins-table_length label').contents().filter(function() {
                return this.nodeType === 3;
            }).remove();
        }
    });
}

function openScanner() {
    $('#scanner-section').removeClass('hidden');
    if (!html5QrcodeScanner) {
        html5QrcodeScanner = new Html5QrcodeScanner("qr-reader", { fps: 10, qrbox: { width: 250, height: 250 } }, false);
        html5QrcodeScanner.render(onScanSuccess, () => {});
    }
}

function closeScanner() {
    if (html5QrcodeScanner) {
        html5QrcodeScanner.clear().catch(() => {});
        html5QrcodeScanner = null;
    }
    $('#scanner-section').addClass('hidden');
}

function onScanSuccess(decodedText) {
    closeScanner();
    performCheckIn(decodedText);
}

function manualCheckIn(guestId) {
    performCheckIn(guestId, true);
}

function performCheckIn(identifier, isId = false) {
    let payload = isId ? { guest_id: identifier } : { qr_code: identifier };
    fetch(`{{ route('checkin.scan') }}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify(payload)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast(data.message, 'success');
            checkinsTable.ajax.reload();
        } else {
            showToast(data.message || 'Check-in failed', 'error');
        }
    })
    .catch(() => showToast('An error occurred during check-in.', 'error'));
}

function toggleFilter() {
    $('#filter-bar').toggleClass('hidden');
}
</script>
@endpush
@endsection 
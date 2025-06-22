@extends('layouts.app')

@section('title', 'QR Check-in System')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">QR Check-in System</h1>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Scan QR codes to check in guests</p>
        </div>
        <div class="mt-4 sm:mt-0">
            <button onclick="openScanner()" 
                    class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-purple-600 to-red-600 text-white font-medium rounded-lg hover:from-purple-700 hover:to-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-all duration-200 transform hover:scale-105">
                <i class="fas fa-qrcode mr-2"></i>
                Start Scanner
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
                           placeholder="Search by guest name, email, or phone...">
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

            <!-- Check-in Status -->
            <div>
                <label for="status-filter" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Status</label>
                <select id="status-filter" name="status" 
                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent dark:bg-gray-700 dark:text-white">
                    <option value="">All Status</option>
                    <option value="checked_in">Checked In</option>
                    <option value="not_checked_in">Not Checked In</option>
                    <option value="late">Late</option>
                </select>
            </div>
        </div>
    </div>

    <!-- QR Scanner Section -->
    <div id="scanner-section" class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 hidden">
        <div class="text-center">
            <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">QR Code Scanner</h3>
            <div id="qr-reader" class="mx-auto max-w-md"></div>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-4">Point the camera at a QR code to scan</p>
            <button onclick="closeScanner()" 
                    class="mt-4 inline-flex items-center px-4 py-2 bg-gray-500 text-white font-medium rounded-lg hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition-all duration-200">
                <i class="fas fa-times mr-2"></i>
                Close Scanner
            </button>
        </div>
    </div>

    <!-- Check-ins Grid -->
    <div id="checkins-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Check-ins will be loaded here via AJAX -->
    </div>

    <!-- Load More Button -->
    <div id="load-more-container" class="text-center hidden">
        <button id="load-more-btn" 
                class="inline-flex items-center px-6 py-3 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 font-medium rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-all duration-200">
            <i class="fas fa-spinner fa-spin mr-2 hidden"></i>
            Load More Check-ins
        </button>
    </div>

    <!-- Empty State -->
    <div id="empty-state" class="text-center py-12 hidden">
        <div class="w-16 h-16 mx-auto mb-4 bg-gray-100 dark:bg-gray-700 rounded-full flex items-center justify-center">
            <i class="fas fa-qrcode text-gray-400 dark:text-gray-500 text-2xl"></i>
        </div>
        <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">No check-ins found</h3>
        <p class="text-gray-600 dark:text-gray-400 mb-4">Start scanning QR codes to check in guests.</p>
        <button onclick="openScanner()" 
               class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-purple-600 to-red-600 text-white font-medium rounded-lg hover:from-purple-700 hover:to-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-all duration-200 transform hover:scale-105">
            <i class="fas fa-qrcode mr-2"></i>
            Start Scanner
        </button>
    </div>
</div>

@push('scripts')
<script src="https://unpkg.com/html5-qrcode"></script>
<script>
let currentPage = 1;
let isLoading = false;
let hasMorePages = true;
let html5QrcodeScanner = null;

document.addEventListener('DOMContentLoaded', function() {
    loadCheckins();
    
    // Search and filter handlers
    const searchInput = document.getElementById('search');
    const eventFilter = document.getElementById('event-filter');
    const statusFilter = document.getElementById('status-filter');
    
    let searchTimeout;
    
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            currentPage = 1;
            loadCheckins();
        }, 500);
    });
    
    eventFilter.addEventListener('change', function() {
        currentPage = 1;
        loadCheckins();
    });
    
    statusFilter.addEventListener('change', function() {
        currentPage = 1;
        loadCheckins();
    });
    
    // Load more button
    document.getElementById('load-more-btn').addEventListener('click', function() {
        if (!isLoading && hasMorePages) {
            currentPage++;
            loadCheckins(true);
        }
    });
});

function loadCheckins(append = false) {
    if (isLoading) return;
    
    isLoading = true;
    const spinner = document.querySelector('#load-more-btn i');
    if (spinner) spinner.classList.remove('hidden');
    
    const search = document.getElementById('search').value;
    const eventId = document.getElementById('event-filter').value;
    const status = document.getElementById('status-filter').value;
    
    fetch(`{{ route('checkin.index') }}?page=${currentPage}&search=${search}&event_id=${eventId}&status=${status}`, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            if (append) {
                document.getElementById('checkins-grid').insertAdjacentHTML('beforeend', data.html);
            } else {
                document.getElementById('checkins-grid').innerHTML = data.html;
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
        console.error('Error loading check-ins:', error);
        showToast('Error loading check-ins', 'error');
    })
    .finally(() => {
        isLoading = false;
        const spinner = document.querySelector('#load-more-btn i');
        if (spinner) spinner.classList.add('hidden');
    });
}

function openScanner() {
    document.getElementById('scanner-section').classList.remove('hidden');
    
    if (!html5QrcodeScanner) {
        html5QrcodeScanner = new Html5QrcodeScanner(
            "qr-reader",
            { fps: 10, qrbox: { width: 250, height: 250 } },
            false
        );
        
        html5QrcodeScanner.render(onScanSuccess, onScanFailure);
    }
}

function closeScanner() {
    document.getElementById('scanner-section').classList.add('hidden');
    
    if (html5QrcodeScanner) {
        html5QrcodeScanner.clear();
        html5QrcodeScanner = null;
    }
}

function onScanSuccess(decodedText, decodedResult) {
    // Handle the scanned QR code
    checkInGuest(decodedText);
    
    // Stop the scanner
    closeScanner();
    
    showToast('QR code scanned successfully', 'success');
}

function onScanFailure(error) {
    // Handle scan failure, usually better to ignore and keep scanning
    console.warn(`QR scan error = ${error}`);
}

function checkInGuest(qrCode) {
    fetch(`{{ route('checkin.scan') }}`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest',
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ qr_code: qrCode })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast(data.message, 'success');
            loadCheckins();
        } else {
            showToast(data.errors?.message || 'Error checking in guest', 'error');
        }
    })
    .catch(error => {
        console.error('Error checking in guest:', error);
        showToast('Error checking in guest', 'error');
    });
}

function manualCheckIn(guestId) {
    fetch(`{{ route('checkin.manual') }}`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest',
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ guest_id: guestId })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast(data.message, 'success');
            loadCheckins();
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
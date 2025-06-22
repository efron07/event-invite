@extends('layouts.app')

@section('title', $event->name)

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div class="flex items-center space-x-4">
            <button onclick="history.back()" 
                    class="inline-flex items-center p-2 text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-all duration-200">
                <i class="fas fa-arrow-left text-xl"></i>
            </button>
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $event->name }}</h1>
                <p class="text-sm text-gray-600 dark:text-gray-400">{{ $event->formatted_date }} at {{ $event->formatted_time }}</p>
            </div>
        </div>
        <div class="mt-4 sm:mt-0 flex space-x-3">
            <button onclick="openEditModal({{ $event->id }})" 
                    class="inline-flex items-center px-4 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all duration-200">
                <i class="fas fa-edit mr-2"></i>
                Edit Event
            </button>
            <div class="relative">
                <button onclick="toggleEventDropdown()" 
                        class="inline-flex items-center px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 font-medium rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-all duration-200">
                    <i class="fas fa-ellipsis-v"></i>
                </button>
                <div id="event-dropdown" class="absolute right-0 mt-2 w-48 bg-white dark:bg-gray-800 rounded-lg shadow-lg border border-gray-200 dark:border-gray-700 z-10 hidden">
                    <div class="py-1">
                        <button onclick="duplicateEvent({{ $event->id }})" 
                                class="w-full text-left px-3 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                            <i class="fas fa-copy mr-2"></i>Duplicate Event
                        </button>
                        <button onclick="deleteEvent({{ $event->id }})" 
                                class="w-full text-left px-3 py-2 text-sm text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/10 transition-colors">
                            <i class="fas fa-trash mr-2"></i>Delete Event
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Event Status Banner -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-12 h-12 rounded-xl flex items-center justify-center
                    @if($event->type === 'wedding') bg-purple-100 dark:bg-purple-900/30 @endif
                    @if($event->type === 'corporate') bg-blue-100 dark:bg-blue-900/30 @endif
                    @if($event->type === 'birthday') bg-green-100 dark:bg-green-900/30 @endif
                    @if($event->type === 'anniversary') bg-pink-100 dark:bg-pink-900/30 @endif
                    @if($event->type === 'graduation') bg-yellow-100 dark:bg-yellow-900/30 @endif
                    @if($event->type === 'other') bg-gray-100 dark:bg-gray-700 @endif
                ">
                    <i class="fas 
                        @if($event->type === 'wedding') fa-heart text-purple-600 dark:text-purple-400 @endif
                        @if($event->type === 'corporate') fa-briefcase text-blue-600 dark:text-blue-400 @endif
                        @if($event->type === 'birthday') fa-birthday-cake text-green-600 dark:text-green-400 @endif
                        @if($event->type === 'anniversary') fa-ring text-pink-600 dark:text-pink-400 @endif
                        @if($event->type === 'graduation') fa-graduation-cap text-yellow-600 dark:text-yellow-400 @endif
                        @if($event->type === 'other') fa-calendar text-gray-600 dark:text-gray-400 @endif
                    "></i>
                </div>
                <div>
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white capitalize">{{ $event->type }} Event</h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Created {{ $event->created_at->diffForHumans() }}</p>
                </div>
            </div>
            <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full
                @if($event->status === 'active') bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400 @endif
                @if($event->status === 'draft') bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400 @endif
                @if($event->status === 'completed') bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400 @endif
                @if($event->status === 'cancelled') bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400 @endif
            ">
                {{ ucfirst($event->status) }}
            </span>
        </div>
    </div>

    <!-- Event Details Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Event Information -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Event Details Card -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Event Details</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Date</label>
                            <p class="text-sm text-gray-900 dark:text-white">{{ $event->formatted_date }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Time</label>
                            <p class="text-sm text-gray-900 dark:text-white">{{ $event->formatted_time }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Location</label>
                            <p class="text-sm text-gray-900 dark:text-white">{{ $event->location }}</p>
                        </div>
                    </div>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Expected Guests</label>
                            <p class="text-sm text-gray-900 dark:text-white">{{ $event->expected_guests ?: 'Not specified' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Event Type</label>
                            <p class="text-sm text-gray-900 dark:text-white capitalize">{{ $event->type }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Status</label>
                            <p class="text-sm text-gray-900 dark:text-white capitalize">{{ $event->status }}</p>
                        </div>
                    </div>
                </div>
                
                @if($event->description)
                <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                    <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">Description</label>
                    <p class="text-sm text-gray-900 dark:text-white">{{ $event->description }}</p>
                </div>
                @endif
            </div>

            <!-- Venue Information -->
            @if($event->venue_address || $event->venue_city || $event->venue_state || $event->venue_country)
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Venue Information</h3>
                <div class="space-y-3">
                    @if($event->venue_address)
                    <div class="flex items-start space-x-3">
                        <i class="fas fa-map-marker-alt text-gray-400 dark:text-gray-500 mt-1"></i>
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Address</label>
                            <p class="text-sm text-gray-900 dark:text-white">{{ $event->venue_address }}</p>
                        </div>
                    </div>
                    @endif
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @if($event->venue_city)
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">City</label>
                            <p class="text-sm text-gray-900 dark:text-white">{{ $event->venue_city }}</p>
                        </div>
                        @endif
                        
                        @if($event->venue_state)
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">State/Province</label>
                            <p class="text-sm text-gray-900 dark:text-white">{{ $event->venue_state }}</p>
                        </div>
                        @endif
                        
                        @if($event->venue_country)
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Country</label>
                            <p class="text-sm text-gray-900 dark:text-white">{{ $event->venue_country }}</p>
                        </div>
                        @endif
                        
                        @if($event->venue_zip_code)
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Zip/Postal Code</label>
                            <p class="text-sm text-gray-900 dark:text-white">{{ $event->venue_zip_code }}</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Event Statistics -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Event Statistics</h3>
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600 dark:text-gray-400">Total Guests</span>
                        <span class="text-lg font-bold text-gray-900 dark:text-white">{{ $event->getGuestCount() }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600 dark:text-gray-400">Confirmed</span>
                        <span class="text-lg font-bold text-green-600 dark:text-green-400">{{ $event->getConfirmedCount() }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600 dark:text-gray-400">Attended</span>
                        <span class="text-lg font-bold text-blue-600 dark:text-blue-400">{{ $event->getAttendanceCount() }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600 dark:text-gray-400">Attendance Rate</span>
                        <span class="text-lg font-bold text-purple-600 dark:text-purple-400">{{ $event->getAttendanceRate() }}%</span>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Quick Actions</h3>
                <div class="space-y-3">
                    <a href="{{ route('guests.index', ['event' => $event->id]) }}" 
                       class="w-full inline-flex items-center justify-center px-4 py-2 bg-purple-600 text-white font-medium rounded-lg hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-all duration-200">
                        <i class="fas fa-users mr-2"></i>
                        Manage Guests
                    </a>
                    <a href="{{ route('invitations.index', ['event' => $event->id]) }}" 
                       class="w-full inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all duration-200">
                        <i class="fas fa-envelope mr-2"></i>
                        Send Invitations
                    </a>
                    <a href="{{ route('checkin.index', ['event' => $event->id]) }}" 
                       class="w-full inline-flex items-center justify-center px-4 py-2 bg-green-600 text-white font-medium rounded-lg hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-all duration-200">
                        <i class="fas fa-qrcode mr-2"></i>
                        QR Check-in
                    </a>
                    <a href="{{ route('analytics.index', ['event' => $event->id]) }}" 
                       class="w-full inline-flex items-center justify-center px-4 py-2 bg-red-600 text-white font-medium rounded-lg hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-all duration-200">
                        <i class="fas fa-chart-bar mr-2"></i>
                        View Analytics
                    </a>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Recent Activity</h3>
                <div class="space-y-3">
                    <div class="flex items-start space-x-3">
                        <div class="w-8 h-8 bg-purple-100 dark:bg-purple-900/30 rounded-full flex items-center justify-center">
                            <i class="fas fa-calendar-plus text-purple-600 dark:text-purple-400 text-sm"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-gray-900 dark:text-white">Event created</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">{{ $event->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                    
                    @if($event->updated_at != $event->created_at)
                    <div class="flex items-start space-x-3">
                        <div class="w-8 h-8 bg-blue-100 dark:bg-blue-900/30 rounded-full flex items-center justify-center">
                            <i class="fas fa-edit text-blue-600 dark:text-blue-400 text-sm"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-gray-900 dark:text-white">Event updated</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">{{ $event->updated_at->diffForHumans() }}</p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Include the event modal for editing -->
@include('events.partials.event-modal')

@push('scripts')
<script>
function toggleEventDropdown() {
    const dropdown = document.getElementById('event-dropdown');
    dropdown.classList.toggle('hidden');
}

// Close dropdown when clicking outside
document.addEventListener('click', function(event) {
    const dropdown = document.getElementById('event-dropdown');
    const button = event.target.closest('button[onclick*="toggleEventDropdown"]');
    
    if (!button && !dropdown.contains(event.target)) {
        dropdown.classList.add('hidden');
    }
});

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
                window.location.href = '{{ route("events.index") }}';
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
            window.location.href = '{{ route("events.index") }}';
        } else {
            showToast('Error duplicating event', 'error');
        }
    })
    .catch(error => {
        console.error('Error duplicating event:', error);
        showToast('Error duplicating event', 'error');
    });
}
</script>
@endpush
@endsection 
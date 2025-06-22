@extends('layouts.app')

@section('title', $guest->name)

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div class="flex items-center space-x-4">
            <button onclick="history.back()" 
                    class="inline-flex items-center p-2 text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-all duration-200">
                <i class="fas fa-arrow-left text-xl"></i>
            </button>
            <div class="flex items-center space-x-4">
                <div class="flex-shrink-0 h-12 w-12">
                    @php
                        $colorClass = '';
                        if ($guest->name) {
                            $hash = 0;
                            for ($i = 0; $i < strlen($guest->name); $i++) {
                                $char = ord($guest->name[$i]);
                                $hash = (($hash << 5) - $hash) + $char;
                                $hash = $hash & $hash;
                            }
                            $colors = [
                                'bg-red-500', 'bg-orange-500', 'bg-amber-500', 'bg-yellow-500', 'bg-lime-500', 'bg-green-500', 'bg-emerald-500', 'bg-teal-500', 'bg-cyan-500', 'bg-sky-500', 'bg-blue-500', 'bg-indigo-500', 'bg-violet-500', 'bg-purple-500', 'bg-fuchsia-500', 'bg-pink-500', 'bg-rose-500',
                                'bg-red-600', 'bg-orange-600', 'bg-amber-600', 'bg-yellow-600', 'bg-lime-600', 'bg-green-600', 'bg-emerald-600', 'bg-teal-600', 'bg-cyan-600', 'bg-sky-600', 'bg-blue-600', 'bg-indigo-600', 'bg-violet-600', 'bg-purple-600', 'bg-fuchsia-600', 'bg-pink-600', 'bg-rose-600'
                            ];
                            $colorClass = $colors[abs($hash) % count($colors)];
                        }
                    @endphp
                    <div class="{{ $colorClass }} guest-avatar h-12 w-12 rounded-full flex items-center justify-center shadow-lg ring-2 ring-white dark:ring-gray-800">
                        <span class="text-lg font-bold text-white drop-shadow-sm">{{ strtoupper(substr($guest->name, 0, 1)) }}</span>
                    </div>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $guest->name }}</h1>
                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ $guest->event->name ?? 'No event assigned' }}</p>
                </div>
            </div>
        </div>
        <div class="mt-4 sm:mt-0 flex space-x-3">
            <button onclick="openEditModal({{ $guest->id }})" 
                    class="inline-flex items-center px-4 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all duration-200">
                <i class="fas fa-edit mr-2"></i>
                Edit Guest
            </button>
            <div class="relative">
                <button onclick="toggleGuestDropdown()" 
                        class="inline-flex items-center px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 font-medium rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-all duration-200">
                    <i class="fas fa-ellipsis-v"></i>
                </button>
                <div id="guest-dropdown" class="absolute right-0 mt-2 w-48 bg-white dark:bg-gray-800 rounded-lg shadow-lg border border-gray-200 dark:border-gray-700 z-10 hidden">
                    <div class="py-1">
                        <button onclick="sendInvitation({{ $guest->id }})" 
                                class="w-full text-left px-3 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                            <i class="fas fa-envelope mr-2"></i>Send Invitation
                        </button>
                        <button onclick="toggleAttendance({{ $guest->id }})" 
                                class="w-full text-left px-3 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                            <i class="fas fa-check-circle mr-2"></i>Toggle Attendance
                        </button>
                        <hr class="my-1 border-gray-200 dark:border-gray-700">
                        <button onclick="deleteGuest({{ $guest->id }})" 
                                class="w-full text-left px-3 py-2 text-sm text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/10 transition-colors">
                            <i class="fas fa-trash mr-2"></i>Delete Guest
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Guest Status Banner -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-12 h-12 rounded-xl flex items-center justify-center
                    @if($guest->invite_type === 'email') bg-blue-100 dark:bg-blue-900/30 @endif
                    @if($guest->invite_type === 'sms') bg-green-100 dark:bg-green-900/30 @endif
                    @if($guest->invite_type === 'whatsapp') bg-green-100 dark:bg-green-900/30 @endif
                    @if($guest->invite_type === 'social') bg-purple-100 dark:bg-purple-900/30 @endif
                    @if($guest->invite_type === 'print') bg-gray-100 dark:bg-gray-700 @endif
                ">
                    <i class="fas 
                        @if($guest->invite_type === 'email') fa-envelope text-blue-600 dark:text-blue-400 @endif
                        @if($guest->invite_type === 'sms') fa-sms text-green-600 dark:text-green-400 @endif
                        @if($guest->invite_type === 'whatsapp') fa-whatsapp text-green-600 dark:text-green-400 @endif
                        @if($guest->invite_type === 'social') fa-share-alt text-purple-600 dark:text-purple-400 @endif
                        @if($guest->invite_type === 'print') fa-print text-gray-600 dark:text-gray-400 @endif
                        @if(!$guest->invite_type) fa-user text-gray-600 dark:text-gray-400 @endif
                    "></i>
                </div>
                <div>
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white capitalize">{{ $guest->invite_type ?: 'Direct' }} Invite</h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Added {{ $guest->created_at->diffForHumans() }}</p>
                </div>
            </div>
            <div class="flex space-x-2">
                <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full
                    @if($guest->rsvp_status === 'confirmed') bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400 @endif
                    @if($guest->rsvp_status === 'pending') bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400 @endif
                    @if($guest->rsvp_status === 'declined') bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400 @endif
                    @if($guest->rsvp_status === 'maybe') bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400 @endif
                    @if(!$guest->rsvp_status) bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300 @endif
                ">
                    {{ ucfirst($guest->rsvp_status ?: 'Pending') }}
                </span>
                <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full
                    @if($guest->attendance_status === 'attended') bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400 @endif
                    @if($guest->attendance_status === 'not_attended') bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300 @endif
                    @if($guest->attendance_status === 'late') bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400 @endif
                    @if(!$guest->attendance_status) bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300 @endif
                ">
                    {{ $guest->attendance_status ? ucfirst(str_replace('_', ' ', $guest->attendance_status)) : 'Not Checked In' }}
                </span>
            </div>
        </div>
    </div>

    <!-- Guest Details Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Guest Information -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Guest Details Card -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Guest Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Full Name</label>
                            <p class="text-sm text-gray-900 dark:text-white">{{ $guest->name }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Email</label>
                            <p class="text-sm text-gray-900 dark:text-white">{{ $guest->email ?: 'Not provided' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Phone</label>
                            <p class="text-sm text-gray-900 dark:text-white">{{ $guest->phone ?: 'Not provided' }}</p>
                        </div>
                    </div>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Invite Type</label>
                            <p class="text-sm text-gray-900 dark:text-white capitalize">{{ $guest->invite_type ?: 'Direct' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Platform</label>
                            <p class="text-sm text-gray-900 dark:text-white">{{ $guest->platform ?: 'Not specified' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Guest ID</label>
                            <p class="text-sm text-gray-900 dark:text-white">#{{ $guest->id }}</p>
                        </div>
                    </div>
                </div>
                
                @if($guest->notes)
                <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                    <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">Notes</label>
                    <p class="text-sm text-gray-900 dark:text-white">{{ $guest->notes }}</p>
                </div>
                @endif
            </div>

            <!-- Event Information -->
            @if($guest->event)
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Event Information</h3>
                <div class="space-y-4">
                    <div class="flex items-center space-x-3">
                        @php
                            $eventColorClass = '';
                            if ($guest->event->name) {
                                $hash = 0;
                                for ($i = 0; $i < strlen($guest->event->name); $i++) {
                                    $char = ord($guest->event->name[$i]);
                                    $hash = (($hash << 5) - $hash) + $char;
                                    $hash = $hash & $hash;
                                }
                                $colors = [
                                    'bg-red-500', 'bg-orange-500', 'bg-amber-500', 'bg-yellow-500', 'bg-lime-500', 'bg-green-500', 'bg-emerald-500', 'bg-teal-500', 'bg-cyan-500', 'bg-sky-500', 'bg-blue-500', 'bg-indigo-500', 'bg-violet-500', 'bg-purple-500', 'bg-fuchsia-500', 'bg-pink-500', 'bg-rose-500',
                                    'bg-red-600', 'bg-orange-600', 'bg-amber-600', 'bg-yellow-600', 'bg-lime-600', 'bg-green-600', 'bg-emerald-600', 'bg-teal-600', 'bg-cyan-600', 'bg-sky-600', 'bg-blue-600', 'bg-indigo-600', 'bg-violet-600', 'bg-purple-600', 'bg-fuchsia-600', 'bg-pink-600', 'bg-rose-600'
                                ];
                                $eventColorClass = $colors[abs($hash) % count($colors)];
                            }
                        @endphp
                        <div class="{{ $eventColorClass }} event-avatar h-10 w-10 rounded-lg flex items-center justify-center shadow-lg ring-2 ring-white dark:ring-gray-800">
                            <i class="fas fa-calendar-alt text-white drop-shadow-sm"></i>
                        </div>
                        <div>
                            <h4 class="text-lg font-semibold text-gray-900 dark:text-white">{{ $guest->event->name }}</h4>
                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ $guest->event->date }} at {{ $guest->event->start_time }}</p>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Event Type</label>
                            <p class="text-sm text-gray-900 dark:text-white capitalize">{{ $guest->event->type }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Location</label>
                            <p class="text-sm text-gray-900 dark:text-white">{{ $guest->event->location }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Event Status</label>
                            <p class="text-sm text-gray-900 dark:text-white capitalize">{{ $guest->event->status }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Expected Guests</label>
                            <p class="text-sm text-gray-900 dark:text-white">{{ $guest->event->expected_guests ?: 'Not specified' }}</p>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Guest Statistics -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Guest Statistics</h3>
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600 dark:text-gray-400">RSVP Status</span>
                        <span class="text-lg font-bold 
                            @if($guest->rsvp_status === 'confirmed') text-green-600 dark:text-green-400 @endif
                            @if($guest->rsvp_status === 'pending') text-yellow-600 dark:text-yellow-400 @endif
                            @if($guest->rsvp_status === 'declined') text-red-600 dark:text-red-400 @endif
                            @if($guest->rsvp_status === 'maybe') text-blue-600 dark:text-blue-400 @endif
                            @if(!$guest->rsvp_status) text-gray-600 dark:text-gray-400 @endif
                        ">
                            {{ ucfirst($guest->rsvp_status ?: 'Pending') }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600 dark:text-gray-400">Attendance</span>
                        <span class="text-lg font-bold 
                            @if($guest->attendance_status === 'attended') text-green-600 dark:text-green-400 @endif
                            @if($guest->attendance_status === 'not_attended') text-gray-600 dark:text-gray-400 @endif
                            @if($guest->attendance_status === 'late') text-yellow-600 dark:text-yellow-400 @endif
                            @if(!$guest->attendance_status) text-gray-600 dark:text-gray-400 @endif
                        ">
                            {{ $guest->attendance_status ? ucfirst(str_replace('_', ' ', $guest->attendance_status)) : 'Not Checked In' }}
                        </span>
                    </div>
                    @if($guest->checked_in_at)
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600 dark:text-gray-400">Check-in Time</span>
                        <span class="text-lg font-bold text-purple-600 dark:text-purple-400">{{ \Carbon\Carbon::parse($guest->checked_in_at)->format('M j, g:i A') }}</span>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Quick Actions</h3>
                <div class="space-y-3">
                    <button onclick="sendInvitation({{ $guest->id }})" 
                            class="w-full inline-flex items-center justify-center px-4 py-2 bg-purple-600 text-white font-medium rounded-lg hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-all duration-200">
                        <i class="fas fa-envelope mr-2"></i>
                        Send Invitation
                    </button>
                    <button onclick="toggleAttendance({{ $guest->id }})" 
                            class="w-full inline-flex items-center justify-center px-4 py-2 bg-green-600 text-white font-medium rounded-lg hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-all duration-200">
                        <i class="fas fa-check-circle mr-2"></i>
                        Toggle Attendance
                    </button>
                    <button onclick="openEditModal({{ $guest->id }})" 
                            class="w-full inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all duration-200">
                        <i class="fas fa-edit mr-2"></i>
                        Edit Guest
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Guest Modal -->
@include('guests.partials.guest-modal', ['events' => $events])

@push('scripts')
<script>
function toggleGuestDropdown() {
    document.getElementById('guest-dropdown').classList.toggle('hidden');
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
                
                // Populate form fields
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

function sendInvitation(guestId) {
    showToast('Invitation feature coming soon!', 'info');
}

function toggleAttendance(guestId) {
    fetch(`/guests/${guestId}/toggle-attendance`, {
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
            setTimeout(() => {
                window.location.reload();
            }, 1000);
        } else {
            showToast(data.message || 'Error toggling attendance', 'error');
        }
    })
    .catch(error => {
        console.error('Error toggling attendance:', error);
        showToast('Error toggling attendance', 'error');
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
                setTimeout(() => {
                    window.location.href = '/guests';
                }, 1000);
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

// Close dropdown when clicking outside
document.addEventListener('click', function(event) {
    const dropdown = document.getElementById('guest-dropdown');
    const button = event.target.closest('button');
    
    if (!button || !button.onclick || button.onclick.toString().indexOf('toggleGuestDropdown') === -1) {
        dropdown.classList.add('hidden');
    }
});
</script>

<style>
/* Guest Avatar Colors - Ensure visibility in both modes */
.guest-avatar {
    background-color: var(--avatar-color) !important;
    color: white !important;
    font-weight: bold !important;
    text-shadow: 0 1px 2px rgba(0, 0, 0, 0.3) !important;
}

.event-avatar {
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
@endpush
@endsection 
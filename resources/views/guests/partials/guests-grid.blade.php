@if($guests->count() > 0)
    @foreach($guests as $guest)
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
        <!-- Guest Header -->
        <div class="flex items-start justify-between mb-4">
            <div>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ $guest->name }}</h3>
                <p class="text-xs text-gray-500 dark:text-gray-400">Card #: <span class="font-mono">{{ $guest->card_number }}</span></p>
            </div>
            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $guest->status_badge }}">
                {{ ucfirst($guest->invitation_status) }}
            </span>
        </div>

        <!-- Guest Details -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-4 gap-y-2 mb-4 text-sm">
            <!-- Event -->
            <div class="flex items-center space-x-2">
                <i class="fas fa-calendar text-gray-400 dark:text-gray-500 w-4 text-center"></i>
                <span class="text-gray-700 dark:text-gray-300">{{ $guest->event->name }}</span>
            </div>

            <!-- Invite Type -->
            <div class="flex items-center space-x-2">
                <i class="fas fa-user-friends text-gray-400 dark:text-gray-500 w-4 text-center"></i>
                <span class="text-gray-700 dark:text-gray-300 capitalize">{{ $guest->invite_type }}</span>
            </div>

            <!-- Email -->
            @if($guest->email)
            <div class="flex items-center space-x-2">
                <i class="fas fa-envelope text-gray-400 dark:text-gray-500 w-4 text-center"></i>
                <span class="text-gray-700 dark:text-gray-300 truncate">{{ $guest->email }}</span>
            </div>
            @endif

            <!-- Platform -->
            <div class="flex items-center space-x-2">
                <i class="fas fa-paper-plane text-gray-400 dark:text-gray-500 w-4 text-center"></i>
                <span class="text-gray-700 dark:text-gray-300 capitalize">{{ $guest->platform }}</span>
            </div>
            
            <!-- Phone -->
            @if($guest->phone)
            <div class="flex items-center space-x-2 sm:col-span-2">
                <i class="fas fa-phone text-gray-400 dark:text-gray-500 w-4 text-center"></i>
                <span class="text-gray-700 dark:text-gray-300">{{ $guest->phone }}</span>
            </div>
            @endif
        </div>

        <!-- Status Badges -->
        <div class="flex items-center space-x-2 mb-4">
            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $guest->rsvp_badge }}">
                RSVP: {{ ucfirst($guest->rsvp_status) }}
            </span>
            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $guest->attendance_badge }}">
                Attendance: {{ ucfirst(str_replace('_', ' ', $guest->attendance_status)) }}
            </span>
        </div>

        <!-- Action Buttons -->
        <div class="flex items-center justify-between">
            <div class="flex space-x-2">
                <!-- Edit Button -->
                <button onclick="openEditModal({{ $guest->id }})"
                        class="inline-flex items-center px-3 py-2 text-sm font-medium text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all duration-200">
                    <i class="fas fa-edit mr-1"></i>
                    Edit
                </button>
                <!-- Check-in Button -->
                @if($guest->attendance_status !== 'attended')
                <button onclick="checkInGuest({{ $guest->id }})"
                        class="inline-flex items-center px-3 py-2 text-sm font-medium text-green-600 dark:text-green-400 hover:text-green-700 dark:hover:text-green-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-all duration-200">
                    <i class="fas fa-user-check mr-1"></i>
                    Check-in
                </button>
                @endif
            </div>
            <!-- Dropdown Menu -->
            <div class="relative">
                <button onclick="toggleGuestDropdown({{ $guest->id }})"
                        class="inline-flex items-center p-2 text-sm font-medium text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-all duration-200">
                    <i class="fas fa-ellipsis-v"></i>
                </button>
                <div id="guest-dropdown-{{ $guest->id }}" class="absolute right-0 mt-2 w-44 bg-white dark:bg-gray-800 rounded-lg shadow-lg border border-gray-200 dark:border-gray-700 z-10 hidden">
                    <div class="py-1">
                        <button onclick="updateRsvpStatus({{ $guest->id }}, 'confirmed')"
                                class="w-full text-left px-3 py-2 text-sm text-green-600 dark:text-green-400 hover:bg-green-50 dark:hover:bg-green-900/10 transition-colors">
                            <i class="fas fa-check mr-2"></i>Mark as Confirmed
                        </button>
                        <button onclick="updateRsvpStatus({{ $guest->id }}, 'declined')"
                                class="w-full text-left px-3 py-2 text-sm text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/10 transition-colors">
                            <i class="fas fa-times mr-2"></i>Mark as Declined
                        </button>
                        <button onclick="updateRsvpStatus({{ $guest->id }}, 'maybe')"
                                class="w-full text-left px-3 py-2 text-sm text-yellow-600 dark:text-yellow-400 hover:bg-yellow-50 dark:hover:bg-yellow-900/10 transition-colors">
                            <i class="fas fa-question mr-2"></i>Mark as Maybe
                        </button>
                        <div class="border-t border-gray-200 dark:border-gray-700 my-1"></div>
                        <button onclick="deleteGuest({{ $guest->id }})"
                                class="w-full text-left px-3 py-2 text-sm text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/10 transition-colors">
                            <i class="fas fa-trash mr-2"></i>Delete Guest
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
@endif

<script>
function toggleGuestDropdown(guestId) {
    const dropdown = document.getElementById(`guest-dropdown-${guestId}`);
    const isHidden = dropdown.classList.contains('hidden');
    // Close all other dropdowns
    document.querySelectorAll('[id^="guest-dropdown-"]').forEach(d => {
        d.classList.add('hidden');
    });
    // Toggle current dropdown
    if (isHidden) {
        dropdown.classList.remove('hidden');
    }
}
// Close dropdowns when clicking outside
document.addEventListener('click', function(event) {
    if (!event.target.closest('[id^="guest-dropdown-"]') && !event.target.closest('button[onclick*="toggleGuestDropdown"]')) {
        document.querySelectorAll('[id^="guest-dropdown-"]').forEach(d => {
            d.classList.add('hidden');
        });
    }
});
</script> 
@if($events->count() > 0)
    @foreach($events as $event)
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
        <!-- Event Header -->
        <div class="flex items-start justify-between mb-4">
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
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ $event->name }}</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 capitalize">{{ $event->type }}</p>
                </div>
            </div>
            
            <!-- Status Badge -->
            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                @if($event->status === 'active') bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400 @endif
                @if($event->status === 'draft') bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400 @endif
                @if($event->status === 'completed') bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400 @endif
                @if($event->status === 'cancelled') bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400 @endif
            ">
                {{ ucfirst($event->status) }}
            </span>
        </div>

        <!-- Event Details -->
        <div class="space-y-3 mb-6">
            <!-- Date and Time -->
            <div class="flex items-center space-x-2">
                <i class="fas fa-calendar text-gray-400 dark:text-gray-500"></i>
                <span class="text-sm text-gray-700 dark:text-gray-300">{{ $event->formatted_date }}</span>
            </div>
            
            <div class="flex items-center space-x-2">
                <i class="fas fa-clock text-gray-400 dark:text-gray-500"></i>
                <span class="text-sm text-gray-700 dark:text-gray-300">{{ $event->formatted_time }}</span>
            </div>
            
            <!-- Location -->
            @if($event->location)
            <div class="flex items-center space-x-2">
                <i class="fas fa-map-marker-alt text-gray-400 dark:text-gray-500"></i>
                <span class="text-sm text-gray-700 dark:text-gray-300">{{ $event->location }}</span>
            </div>
            @endif
            
            <!-- Expected Guests -->
            @if($event->expected_guests)
            <div class="flex items-center space-x-2">
                <i class="fas fa-users text-gray-400 dark:text-gray-500"></i>
                <span class="text-sm text-gray-700 dark:text-gray-300">{{ $event->expected_guests }} expected guests</span>
            </div>
            @endif
        </div>

        <!-- Event Stats -->
        <div class="grid grid-cols-3 gap-4 mb-6 p-4 bg-gray-50 dark:bg-gray-700/50 rounded-xl">
            <div class="text-center">
                <div class="text-lg font-bold text-gray-900 dark:text-white">{{ $event->getGuestCount() }}</div>
                <div class="text-xs text-gray-500 dark:text-gray-400">Guests</div>
            </div>
            <div class="text-center">
                <div class="text-lg font-bold text-gray-900 dark:text-white">{{ $event->getConfirmedCount() }}</div>
                <div class="text-xs text-gray-500 dark:text-gray-400">Confirmed</div>
            </div>
            <div class="text-center">
                <div class="text-lg font-bold text-gray-900 dark:text-white">{{ $event->getAttendanceCount() }}</div>
                <div class="text-xs text-gray-500 dark:text-gray-400">Attended</div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex items-center justify-between">
            <div class="flex space-x-2">
                <!-- View Button -->
                <a href="{{ route('events.show', $event) }}" 
                   class="inline-flex items-center px-3 py-2 text-sm font-medium text-purple-600 dark:text-purple-400 hover:text-purple-700 dark:hover:text-purple-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-all duration-200">
                    <i class="fas fa-eye mr-1"></i>
                    View
                </a>
                
                <!-- Edit Button -->
                <button onclick="openEditModal({{ $event->id }})" 
                        class="inline-flex items-center px-3 py-2 text-sm font-medium text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all duration-200">
                    <i class="fas fa-edit mr-1"></i>
                    Edit
                </button>
            </div>
            
            <!-- Dropdown Menu -->
            <div class="relative">
                <button onclick="toggleDropdown({{ $event->id }})" 
                        class="inline-flex items-center p-2 text-sm font-medium text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-all duration-200">
                    <i class="fas fa-ellipsis-v"></i>
                </button>
                
                <!-- Dropdown Content -->
                <div id="dropdown-{{ $event->id }}" class="absolute right-0 mt-2 w-56 bg-white dark:bg-gray-800 rounded-lg shadow-lg border border-gray-200 dark:border-gray-700 z-10 hidden">
                    <div class="py-1">
                        <!-- Guest and Invitation Management -->
                        <a href="{{ route('guests.index', ['event_id' => $event->id]) }}" 
                           class="flex items-center w-full text-left px-3 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                            <i class="fas fa-users mr-2 w-4 text-center"></i>Manage Guests
                        </a>
                        <a href="{{ route('invitations.index', ['event_id' => $event->id]) }}" 
                           class="flex items-center w-full text-left px-3 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                            <i class="fas fa-envelope mr-2 w-4 text-center"></i>Manage Invitations
                        </a>
                        
                        <div class="border-t border-gray-200 dark:border-gray-700 my-1"></div>
                        
                        <!-- Status Update Options -->
                        <div class="px-3 py-2 text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wide">Update Status</div>
                        <button onclick="updateEventStatus({{ $event->id }}, 'draft')" 
                                class="w-full text-left px-3 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                            <i class="fas fa-edit mr-2 w-4 text-center"></i>Mark as Draft
                        </button>
                        <button onclick="updateEventStatus({{ $event->id }}, 'active')" 
                                class="w-full text-left px-3 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                            <i class="fas fa-play mr-2 w-4 text-center"></i>Mark as Active
                        </button>
                        <button onclick="updateEventStatus({{ $event->id }}, 'completed')" 
                                class="w-full text-left px-3 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                            <i class="fas fa-check mr-2 w-4 text-center"></i>Mark as Completed
                        </button>
                        <button onclick="updateEventStatus({{ $event->id }}, 'cancelled')" 
                                class="w-full text-left px-3 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                            <i class="fas fa-times mr-2 w-4 text-center"></i>Mark as Cancelled
                        </button>
                        
                        <div class="border-t border-gray-200 dark:border-gray-700 my-1"></div>
                        
                        <!-- Other Actions -->
                        <button onclick="duplicateEvent({{ $event->id }})" 
                                class="w-full text-left px-3 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                            <i class="fas fa-copy mr-2 w-4 text-center"></i>Duplicate Event
                        </button>
                        <button onclick="deleteEvent({{ $event->id }})" 
                                class="w-full text-left px-3 py-2 text-sm text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/10 transition-colors">
                            <i class="fas fa-trash mr-2 w-4 text-center"></i>Delete Event
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
@else
    <div class="col-span-full text-center py-12">
        <div class="w-16 h-16 mx-auto mb-4 bg-gray-100 dark:bg-gray-700 rounded-full flex items-center justify-center">
            <i class="fas fa-calendar-times text-gray-400 dark:text-gray-500 text-2xl"></i>
        </div>
        <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">No events found</h3>
        <p class="text-gray-600 dark:text-gray-400 mb-4">Try adjusting your search or filters.</p>
        <button onclick="openCreateModal()" 
               class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-purple-600 to-red-600 text-white font-medium rounded-lg hover:from-purple-700 hover:to-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-all duration-200 transform hover:scale-105">
            <i class="fas fa-plus mr-2"></i>
            Create Event
        </button>
    </div>
@endif

<script>
function toggleDropdown(eventId) {
    const dropdown = document.getElementById(`dropdown-${eventId}`);
    const isHidden = dropdown.classList.contains('hidden');
    
    // Close all other dropdowns
    document.querySelectorAll('[id^="dropdown-"]').forEach(d => {
        d.classList.add('hidden');
    });
    
    // Toggle current dropdown
    if (isHidden) {
        dropdown.classList.remove('hidden');
    }
}

// Close dropdowns when clicking outside
document.addEventListener('click', function(event) {
    if (!event.target.closest('[id^="dropdown-"]') && !event.target.closest('button[onclick*="toggleDropdown"]')) {
        document.querySelectorAll('[id^="dropdown-"]').forEach(d => {
            d.classList.add('hidden');
        });
    }
});
</script> 
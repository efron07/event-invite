@forelse($guests as $guest)
<tr class="bg-white dark:bg-gray-800 border-b dark:border-gray-700">
    <td class="px-6 py-4" colspan="6">
        <div class="space-y-3">
            <!-- Guest Header Row -->
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-r from-purple-500 to-red-500 rounded-full flex items-center justify-center">
                        <span class="text-white font-semibold text-sm">{{ substr($guest->name, 0, 1) }}</span>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ $guest->name }}</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Card #: {{ $guest->card_number }}</p>
                    </div>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $guest->rsvp_badge }}">
                        {{ ucfirst($guest->rsvp_status) }}
                    </span>
                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $guest->attendance_badge }}">
                        {{ ucfirst(str_replace('_', ' ', $guest->attendance_status)) }}
                    </span>
                </div>
            </div>

            <!-- Event Row -->
            <div class="flex items-center space-x-2 text-sm">
                <i class="fas fa-calendar text-gray-400 dark:text-gray-500 w-4"></i>
                <span class="text-gray-700 dark:text-gray-300 font-medium">Event:</span>
                <span class="text-gray-600 dark:text-gray-400">{{ $guest->event->name }}</span>
            </div>

            <!-- Contact Row -->
            <div class="flex items-center space-x-2 text-sm">
                <i class="fas fa-envelope text-gray-400 dark:text-gray-500 w-4"></i>
                <span class="text-gray-700 dark:text-gray-300 font-medium">Email:</span>
                <span class="text-gray-600 dark:text-gray-400">{{ $guest->email ?: 'Not provided' }}</span>
            </div>

            <!-- Phone Row -->
            <div class="flex items-center space-x-2 text-sm">
                <i class="fas fa-phone text-gray-400 dark:text-gray-500 w-4"></i>
                <span class="text-gray-700 dark:text-gray-300 font-medium">Phone:</span>
                <span class="text-gray-600 dark:text-gray-400">{{ $guest->phone ?: 'Not provided' }}</span>
            </div>

            <!-- Invite Type Row -->
            <div class="flex items-center space-x-2 text-sm">
                <i class="fas fa-user-friends text-gray-400 dark:text-gray-500 w-4"></i>
                <span class="text-gray-700 dark:text-gray-300 font-medium">Invite Type:</span>
                <span class="text-gray-600 dark:text-gray-400 capitalize">{{ $guest->invite_type }}</span>
            </div>

            <!-- Platform Row -->
            <div class="flex items-center space-x-2 text-sm">
                <i class="fas fa-paper-plane text-gray-400 dark:text-gray-500 w-4"></i>
                <span class="text-gray-700 dark:text-gray-300 font-medium">Platform:</span>
                <span class="text-gray-600 dark:text-gray-400 capitalize">{{ $guest->platform }}</span>
            </div>

            <!-- Actions Row -->
            <div class="flex items-center justify-between pt-2 border-t border-gray-200 dark:border-gray-600">
                <div class="flex items-center space-x-3">
                    <button onclick="openEditModal({{ $guest->id }})" 
                            class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all duration-200">
                        <i class="fas fa-edit mr-1"></i>
                        Edit
                    </button>
                    @if($guest->attendance_status !== 'attended')
                    <button onclick="checkInGuest({{ $guest->id }})" 
                            class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-green-600 dark:text-green-400 hover:text-green-700 dark:hover:text-green-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-all duration-200">
                        <i class="fas fa-user-check mr-1"></i>
                        Check-in
                    </button>
                    @endif
                </div>
                <button onclick="deleteGuest({{ $guest->id }})" 
                        class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-red-600 dark:text-red-400 hover:text-red-700 dark:hover:text-red-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-all duration-200">
                    <i class="fas fa-trash mr-1"></i>
                    Delete
                </button>
            </div>
        </div>
    </td>
</tr>
@empty
    {{-- This will be handled by the main view's empty state section --}}
@endforelse 
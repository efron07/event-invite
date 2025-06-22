@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Welcome Section -->
    <div class="bg-gradient-to-r from-purple-600 via-purple-700 to-red-600 rounded-2xl shadow-xl p-8 text-white relative overflow-hidden">
        <div class="absolute inset-0 bg-black/10"></div>
        <div class="relative z-10">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                <div class="flex-1">
                    <h2 class="text-3xl lg:text-4xl font-bold mb-2">Welcome back, {{ auth()->user()->name }}! 👋</h2>
                    <p class="text-purple-100 text-lg mb-4">Here's what's happening with your events today.</p>
                    <div class="flex flex-wrap gap-4">
                        <div class="flex items-center space-x-2 bg-white/20 rounded-lg px-4 py-2">
                            <i class="fas fa-calendar-check text-purple-200"></i>
                            <span class="text-sm font-medium">Today's Events: {{ $upcomingEvents->count() }}</span>
                        </div>
                        <div class="flex items-center space-x-2 bg-white/20 rounded-lg px-4 py-2">
                            <i class="fas fa-clock text-purple-200"></i>
                            <span class="text-sm font-medium">{{ now()->format('l, M j') }}</span>
                        </div>
                    </div>
                </div>
                <div class="hidden lg:block mt-6 lg:mt-0">
                    <div class="w-32 h-32 bg-white/10 rounded-full flex items-center justify-center backdrop-blur-sm">
                        <i class="fas fa-chart-line text-6xl text-purple-200"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Events -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">Total Events</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $stats['events']['total'] ?? 0 }}</p>
                    <div class="flex items-center mt-2">
                        <span class="text-sm text-green-600 dark:text-green-400 font-medium">
                            <i class="fas fa-arrow-up mr-1"></i> 12%
                        </span>
                        <span class="text-sm text-gray-500 dark:text-gray-400 ml-2">from last month</span>
                    </div>
                </div>
                <div class="w-12 h-12 bg-purple-100 dark:bg-purple-900/30 rounded-xl flex items-center justify-center">
                    <i class="fas fa-calendar-alt text-xl text-purple-600 dark:text-purple-400"></i>
                </div>
            </div>
        </div>

        <!-- Active Events -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">Active Events</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $stats['events']['active'] ?? 0 }}</p>
                    <div class="flex items-center mt-2">
                        <span class="text-sm text-green-600 dark:text-green-400 font-medium">
                            <i class="fas fa-arrow-up mr-1"></i> 8%
                        </span>
                        <span class="text-sm text-gray-500 dark:text-gray-400 ml-2">from last month</span>
                    </div>
                </div>
                <div class="w-12 h-12 bg-green-100 dark:bg-green-900/30 rounded-xl flex items-center justify-center">
                    <i class="fas fa-play-circle text-xl text-green-600 dark:text-green-400"></i>
                </div>
            </div>
        </div>

        <!-- Total Guests -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">Total Guests</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $stats['guests']['total'] ?? 0 }}</p>
                    <div class="flex items-center mt-2">
                        <span class="text-sm text-green-600 dark:text-green-400 font-medium">
                            <i class="fas fa-arrow-up mr-1"></i> 15%
                        </span>
                        <span class="text-sm text-gray-500 dark:text-gray-400 ml-2">from last month</span>
                    </div>
                </div>
                <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900/30 rounded-xl flex items-center justify-center">
                    <i class="fas fa-users text-xl text-blue-600 dark:text-blue-400"></i>
                </div>
            </div>
        </div>

        <!-- Invitations Sent -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400 mb-1">Invitations Sent</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $stats['invitations']['sent'] ?? 0 }}</p>
                    <div class="flex items-center mt-2">
                        <span class="text-sm text-green-600 dark:text-green-400 font-medium">
                            <i class="fas fa-arrow-up mr-1"></i> 23%
                        </span>
                        <span class="text-sm text-gray-500 dark:text-gray-400 ml-2">from last month</span>
                    </div>
                </div>
                <div class="w-12 h-12 bg-red-100 dark:bg-red-900/30 rounded-xl flex items-center justify-center">
                    <i class="fas fa-envelope text-xl text-red-600 dark:text-red-400"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts and Analytics -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Event Types Chart -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Events by Type</h3>
                <button class="text-sm text-purple-600 dark:text-purple-400 hover:text-purple-700 dark:hover:text-purple-300 font-medium">
                    View All
                </button>
            </div>
            <div class="space-y-4">
                <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700/50 rounded-xl">
                    <div class="flex items-center">
                        <div class="w-3 h-3 bg-purple-500 rounded-full mr-3"></div>
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Weddings</span>
                    </div>
                    <span class="text-sm font-bold text-gray-900 dark:text-white">45%</span>
                </div>
                <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700/50 rounded-xl">
                    <div class="flex items-center">
                        <div class="w-3 h-3 bg-blue-500 rounded-full mr-3"></div>
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Corporate</span>
                    </div>
                    <span class="text-sm font-bold text-gray-900 dark:text-white">30%</span>
                </div>
                <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700/50 rounded-xl">
                    <div class="flex items-center">
                        <div class="w-3 h-3 bg-green-500 rounded-full mr-3"></div>
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Birthdays</span>
                    </div>
                    <span class="text-sm font-bold text-gray-900 dark:text-white">15%</span>
                </div>
                <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700/50 rounded-xl">
                    <div class="flex items-center">
                        <div class="w-3 h-3 bg-yellow-500 rounded-full mr-3"></div>
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Other</span>
                    </div>
                    <span class="text-sm font-bold text-gray-900 dark:text-white">10%</span>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Recent Activity</h3>
                <button class="text-sm text-purple-600 dark:text-purple-400 hover:text-purple-700 dark:hover:text-purple-300 font-medium">
                    View All
                </button>
            </div>
            <div class="space-y-4">
                <div class="flex items-start space-x-3 p-3 bg-gray-50 dark:bg-gray-700/50 rounded-xl">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 bg-purple-100 dark:bg-purple-900/30 rounded-xl flex items-center justify-center">
                            <i class="fas fa-calendar-plus text-purple-600 dark:text-purple-400"></i>
                        </div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900 dark:text-white">New event created</p>
                        <p class="text-sm text-gray-600 dark:text-gray-400">"Summer Wedding 2024" was created</p>
                        <p class="text-xs text-gray-500 dark:text-gray-500 mt-1">2 hours ago</p>
                    </div>
                </div>

                <div class="flex items-start space-x-3 p-3 bg-gray-50 dark:bg-gray-700/50 rounded-xl">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 bg-green-100 dark:bg-green-900/30 rounded-xl flex items-center justify-center">
                            <i class="fas fa-user-plus text-green-600 dark:text-green-400"></i>
                        </div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900 dark:text-white">Guest added</p>
                        <p class="text-sm text-gray-600 dark:text-gray-400">John Doe was added to "Corporate Meeting"</p>
                        <p class="text-xs text-gray-500 dark:text-gray-500 mt-1">4 hours ago</p>
                    </div>
                </div>

                <div class="flex items-start space-x-3 p-3 bg-gray-50 dark:bg-gray-700/50 rounded-xl">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 bg-blue-100 dark:bg-blue-900/30 rounded-xl flex items-center justify-center">
                            <i class="fas fa-envelope text-blue-600 dark:text-blue-400"></i>
                        </div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900 dark:text-white">Invitation sent</p>
                        <p class="text-sm text-gray-600 dark:text-gray-400">50 invitations sent for "Birthday Party"</p>
                        <p class="text-xs text-gray-500 dark:text-gray-500 mt-1">6 hours ago</p>
                    </div>
                </div>

                <div class="flex items-start space-x-3 p-3 bg-gray-50 dark:bg-gray-700/50 rounded-xl">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 bg-yellow-100 dark:bg-yellow-900/30 rounded-xl flex items-center justify-center">
                            <i class="fas fa-qrcode text-yellow-600 dark:text-yellow-400"></i>
                        </div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900 dark:text-white">Check-in</p>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Jane Smith checked in to "Wedding Reception"</p>
                        <p class="text-xs text-gray-500 dark:text-gray-500 mt-1">1 day ago</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-6">Quick Actions</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <a href="{{ route('events.index') }}" 
                    class="group flex flex-col items-center justify-center p-6 border-2 border-dashed border-purple-300 dark:border-purple-600 rounded-2xl hover:border-purple-400 dark:hover:border-purple-500 hover:bg-purple-50 dark:hover:bg-purple-900/10 transition-all duration-200 transform hover:scale-105">
                <div class="w-12 h-12 bg-purple-100 dark:bg-purple-900/30 rounded-xl flex items-center justify-center mb-3 group-hover:bg-purple-200 dark:group-hover:bg-purple-900/50 transition-colors">
                    <i class="fas fa-calendar-alt text-2xl text-purple-600 dark:text-purple-400"></i>
                </div>
                <p class="text-sm font-medium text-gray-900 dark:text-white">Manage Events</p>
            </a>

            <a href="{{ route('guests.index') }}"
                    class="group flex flex-col items-center justify-center p-6 border-2 border-dashed border-blue-300 dark:border-blue-600 rounded-2xl hover:border-blue-400 dark:hover:border-blue-500 hover:bg-blue-50 dark:hover:bg-blue-900/10 transition-all duration-200 transform hover:scale-105">
                <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900/30 rounded-xl flex items-center justify-center mb-3 group-hover:bg-blue-200 dark:group-hover:bg-blue-900/50 transition-colors">
                    <i class="fas fa-users text-2xl text-blue-600 dark:text-blue-400"></i>
                </div>
                <p class="text-sm font-medium text-gray-900 dark:text-white">Manage Guests</p>
            </a>

            <a href="{{ route('templates.index') }}"
                    class="group flex flex-col items-center justify-center p-6 border-2 border-dashed border-green-300 dark:border-green-600 rounded-2xl hover:border-green-400 dark:hover:border-green-500 hover:bg-green-50 dark:hover:bg-green-900/10 transition-all duration-200 transform hover:scale-105">
                <div class="w-12 h-12 bg-green-100 dark:bg-green-900/30 rounded-xl flex items-center justify-center mb-3 group-hover:bg-green-200 dark:group-hover:bg-green-900/50 transition-colors">
                    <i class="fas fa-file-alt text-2xl text-green-600 dark:text-green-400"></i>
                </div>
                <p class="text-sm font-medium text-gray-900 dark:text-white">Manage Templates</p>
            </a>

            <a href="{{ route('analytics.index') }}"
                    class="group flex flex-col items-center justify-center p-6 border-2 border-dashed border-red-300 dark:border-red-600 rounded-2xl hover:border-red-400 dark:hover:border-red-500 hover:bg-red-50 dark:hover:bg-red-900/10 transition-all duration-200 transform hover:scale-105">
                <div class="w-12 h-12 bg-red-100 dark:bg-red-900/30 rounded-xl flex items-center justify-center mb-3 group-hover:bg-red-200 dark:group-hover:bg-red-900/50 transition-colors">
                    <i class="fas fa-chart-bar text-2xl text-red-600 dark:text-red-400"></i>
                </div>
                <p class="text-sm font-medium text-gray-900 dark:text-white">View Analytics</p>
            </a>
        </div>
    </div>

    <!-- Upcoming Events -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-6">Upcoming Events</h3>
        <div class="divide-y divide-gray-200 dark:divide-gray-700">
            @forelse ($upcomingEvents as $event)
                <div class="py-4 flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 bg-purple-100 dark:bg-purple-900/30 rounded-xl flex items-center justify-center">
                            <i class="fas fa-calendar-alt text-xl text-purple-600 dark:text-purple-400"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-900 dark:text-white">{{ $event->name }}</p>
                            <p class="text-sm text-gray-600 dark:text-gray-400">{{ $event->date->format('M d, Y') }} at {{ \Carbon\Carbon::parse($event->time)->format('h:i A') }}</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-2">
                         <a href="{{ route('events.show', $event) }}" class="px-3 py-2 text-xs font-medium text-center text-white bg-purple-600 rounded-lg hover:bg-purple-700 focus:ring-4 focus:outline-none focus:ring-purple-300 dark:bg-purple-500 dark:hover:bg-purple-600 dark:focus:ring-purple-800 transition-all">View Details</a>
                        <a href="{{ route('checkin.index', ['event_id' => $event->id]) }}" class="px-3 py-2 text-xs font-medium text-center text-gray-900 bg-white border border-gray-300 rounded-lg hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-gray-200 dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:hover:bg-gray-700 dark:hover:border-gray-600 dark:focus:ring-gray-700 transition-all">Check-in</a>
                    </div>
                </div>
            @empty
                <div class="text-center py-12">
                    <div class="w-24 h-24 bg-gray-100 dark:bg-gray-800/50 rounded-full flex items-center justify-center mx-auto">
                        <i class="fas fa-calendar-times text-4xl text-gray-400 dark:text-gray-500"></i>
                    </div>
                    <h4 class="mt-4 text-lg font-semibold text-gray-900 dark:text-white">No upcoming events</h4>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">You don't have any events scheduled soon.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Dashboard specific JavaScript
    document.addEventListener('DOMContentLoaded', function() {
        // Add any dashboard-specific functionality here
        
        // Example: Auto-refresh statistics every 30 seconds
        setInterval(function() {
            // You can add AJAX calls here to refresh data
            console.log('Refreshing dashboard data...');
        }, 30000);
    });
</script>
@endpush
@endsection

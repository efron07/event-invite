@extends('layouts.app')

@section('title', 'My Statistics')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white flex items-center">
                My Statistics
                <span class="ml-3 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-400">
                    {{ $user->roleLabel }}
                </span>
            </h1>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">View detailed analytics about your events and activities.</p>
        </div>
        <div class="mt-4 sm:mt-0 flex items-center space-x-3">
            <a href="{{ route('profile.show') }}" 
               class="inline-flex items-center px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 font-medium rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-all duration-200">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Profile
            </a>
        </div>
    </div>

    <!-- Overview Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-blue-100 dark:bg-blue-900/30 rounded-lg flex items-center justify-center">
                        <i class="fas fa-calendar-alt text-blue-600 dark:text-blue-400"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Events</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['total_events'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-green-100 dark:bg-green-900/30 rounded-lg flex items-center justify-center">
                        <i class="fas fa-users text-green-600 dark:text-green-400"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Guests</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['total_guests'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-purple-100 dark:bg-purple-900/30 rounded-lg flex items-center justify-center">
                        <i class="fas fa-envelope text-purple-600 dark:text-purple-400"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Invitations</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['total_invitations'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-yellow-100 dark:bg-yellow-900/30 rounded-lg flex items-center justify-center">
                        <i class="fas fa-chart-line text-yellow-600 dark:text-yellow-400"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Active Events</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['active_events'] }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Detailed Statistics -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Event Status Breakdown -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <div class="flex items-center mb-6">
                <div class="flex-shrink-0">
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-cyan-500 rounded-lg flex items-center justify-center">
                        <i class="fas fa-chart-pie text-white text-lg"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Event Status</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Breakdown by status</p>
                </div>
            </div>

            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-3 h-3 bg-blue-500 rounded-full mr-3"></div>
                        <span class="text-sm text-gray-700 dark:text-gray-300">Active Events</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <div class="w-24 bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                            <div class="bg-blue-500 h-2 rounded-full" style="width: {{ $stats['total_events'] > 0 ? ($stats['active_events'] / $stats['total_events']) * 100 : 0 }}%"></div>
                        </div>
                        <span class="text-sm font-medium text-gray-900 dark:text-white">{{ $stats['active_events'] }}</span>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-3 h-3 bg-gray-500 rounded-full mr-3"></div>
                        <span class="text-sm text-gray-700 dark:text-gray-300">Draft Events</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <div class="w-24 bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                            <div class="bg-gray-500 h-2 rounded-full" style="width: {{ $stats['total_events'] > 0 ? ($stats['draft_events'] / $stats['total_events']) * 100 : 0 }}%"></div>
                        </div>
                        <span class="text-sm font-medium text-gray-900 dark:text-white">{{ $stats['draft_events'] }}</span>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-3 h-3 bg-green-500 rounded-full mr-3"></div>
                        <span class="text-sm text-gray-700 dark:text-gray-300">Completed Events</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <div class="w-24 bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                            <div class="bg-green-500 h-2 rounded-full" style="width: {{ $stats['total_events'] > 0 ? ($stats['completed_events'] / $stats['total_events']) * 100 : 0 }}%"></div>
                        </div>
                        <span class="text-sm font-medium text-gray-900 dark:text-white">{{ $stats['completed_events'] }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Invitation Status -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <div class="flex items-center mb-6">
                <div class="flex-shrink-0">
                    <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-pink-500 rounded-lg flex items-center justify-center">
                        <i class="fas fa-envelope-open text-white text-lg"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Invitation Status</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Email and SMS invitations</p>
                </div>
            </div>

            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-3 h-3 bg-green-500 rounded-full mr-3"></div>
                        <span class="text-sm text-gray-700 dark:text-gray-300">Sent</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <div class="w-24 bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                            <div class="bg-green-500 h-2 rounded-full" style="width: {{ $stats['total_invitations'] > 0 ? ($stats['sent_invitations'] / $stats['total_invitations']) * 100 : 0 }}%"></div>
                        </div>
                        <span class="text-sm font-medium text-gray-900 dark:text-white">{{ $stats['sent_invitations'] }}</span>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-3 h-3 bg-yellow-500 rounded-full mr-3"></div>
                        <span class="text-sm text-gray-700 dark:text-gray-300">Pending</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <div class="w-24 bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                            <div class="bg-yellow-500 h-2 rounded-full" style="width: {{ $stats['total_invitations'] > 0 ? ($stats['pending_invitations'] / $stats['total_invitations']) * 100 : 0 }}%"></div>
                        </div>
                        <span class="text-sm font-medium text-gray-900 dark:text-white">{{ $stats['pending_invitations'] }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Monthly Event Creation Chart -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
        <div class="flex items-center mb-6">
            <div class="flex-shrink-0">
                <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-500 rounded-lg flex items-center justify-center">
                    <i class="fas fa-chart-bar text-white text-lg"></i>
                </div>
            </div>
            <div class="ml-4">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Monthly Event Creation</h3>
                <p class="text-sm text-gray-600 dark:text-gray-400">Events created in {{ date('Y') }}</p>
            </div>
        </div>

        <div class="h-64 flex items-end justify-between space-x-2">
            @php
                $months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
                $maxCount = $monthlyEvents->max('count') ?: 1;
            @endphp
            
            @foreach($months as $index => $month)
                @php
                    $monthData = $monthlyEvents->where('month', $index + 1)->first();
                    $count = $monthData ? $monthData->count : 0;
                    $height = $maxCount > 0 ? ($count / $maxCount) * 100 : 0;
                @endphp
                <div class="flex-1 flex flex-col items-center">
                    <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-t-lg relative" style="height: 200px;">
                        <div class="absolute bottom-0 w-full bg-gradient-to-t from-purple-600 to-red-600 rounded-t-lg transition-all duration-300 hover:from-purple-700 hover:to-red-700" 
                             style="height: {{ $height }}%">
                        </div>
                        <div class="absolute -top-8 left-1/2 transform -translate-x-1/2 text-xs text-gray-600 dark:text-gray-400 font-medium">
                            {{ $count }}
                        </div>
                    </div>
                    <span class="text-xs text-gray-500 dark:text-gray-400 mt-2">{{ $month }}</span>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Recent Activity Summary -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
        <div class="flex items-center mb-6">
            <div class="flex-shrink-0">
                <div class="w-10 h-10 bg-gradient-to-br from-orange-500 to-red-500 rounded-lg flex items-center justify-center">
                    <i class="fas fa-clock text-white text-lg"></i>
                </div>
            </div>
            <div class="ml-4">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Recent Activity</h3>
                <p class="text-sm text-gray-600 dark:text-gray-400">Your latest actions in the system</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="text-center">
                <div class="w-16 h-16 mx-auto mb-3 bg-green-100 dark:bg-green-900/30 rounded-full flex items-center justify-center">
                    <i class="fas fa-plus text-green-600 dark:text-green-400 text-xl"></i>
                </div>
                <h4 class="text-lg font-semibold text-gray-900 dark:text-white">{{ $stats['total_events'] }}</h4>
                <p class="text-sm text-gray-600 dark:text-gray-400">Events Created</p>
            </div>

            <div class="text-center">
                <div class="w-16 h-16 mx-auto mb-3 bg-blue-100 dark:bg-blue-900/30 rounded-full flex items-center justify-center">
                    <i class="fas fa-users text-blue-600 dark:text-blue-400 text-xl"></i>
                </div>
                <h4 class="text-lg font-semibold text-gray-900 dark:text-white">{{ $stats['total_guests'] }}</h4>
                <p class="text-sm text-gray-600 dark:text-gray-400">Guests Invited</p>
            </div>

            <div class="text-center">
                <div class="w-16 h-16 mx-auto mb-3 bg-purple-100 dark:bg-purple-900/30 rounded-full flex items-center justify-center">
                    <i class="fas fa-envelope text-purple-600 dark:text-purple-400 text-xl"></i>
                </div>
                <h4 class="text-lg font-semibold text-gray-900 dark:text-white">{{ $stats['total_invitations'] }}</h4>
                <p class="text-sm text-gray-600 dark:text-gray-400">Invitations Sent</p>
            </div>
        </div>
    </div>
</div>
@endsection 
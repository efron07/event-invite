@extends('layouts.app')

@section('title', 'Activity Log')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white flex items-center">
                Activity Log
                <span class="ml-3 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-400">
                    {{ $user->roleLabel }}
                </span>
            </h1>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Track all your activities and actions in the system.</p>
        </div>
        <div class="mt-4 sm:mt-0 flex items-center space-x-3">
            <a href="{{ route('profile.show') }}" 
               class="inline-flex items-center px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 font-medium rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-all duration-200">
                <i class="fas fa-arrow-left mr-2"></i>
                Back to Profile
            </a>
        </div>
    </div>

    <!-- Activity Timeline -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
        <div class="flex items-center mb-6">
            <div class="flex-shrink-0">
                <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-red-500 rounded-lg flex items-center justify-center">
                    <i class="fas fa-history text-white text-lg"></i>
                </div>
            </div>
            <div class="ml-4">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Your Activity Timeline</h3>
                <p class="text-sm text-gray-600 dark:text-gray-400">Showing {{ $activities->count() }} of {{ $activities->total() }} activities</p>
            </div>
        </div>

        <div class="space-y-6">
            @forelse($activities as $activity)
                <div class="flex items-start space-x-4">
                    <!-- Activity Icon -->
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center
                            @if(str_contains(strtolower($activity->description), 'created')) bg-green-100 dark:bg-green-900/30 @endif
                            @if(str_contains(strtolower($activity->description), 'updated')) bg-blue-100 dark:bg-blue-900/30 @endif
                            @if(str_contains(strtolower($activity->description), 'deleted')) bg-red-100 dark:bg-red-900/30 @endif
                            @if(str_contains(strtolower($activity->description), 'logged')) bg-purple-100 dark:bg-purple-900/30 @endif
                            bg-gray-100 dark:bg-gray-700
                        ">
                            <i class="fas 
                                @if(str_contains(strtolower($activity->description), 'created')) fa-plus text-green-600 dark:text-green-400 @endif
                                @if(str_contains(strtolower($activity->description), 'updated')) fa-edit text-blue-600 dark:text-blue-400 @endif
                                @if(str_contains(strtolower($activity->description), 'deleted')) fa-trash text-red-600 dark:text-red-400 @endif
                                @if(str_contains(strtolower($activity->description), 'logged')) fa-sign-in-alt text-purple-600 dark:text-purple-400 @endif
                                fa-circle text-gray-400
                            "></i>
                        </div>
                    </div>

                    <!-- Activity Content -->
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $activity->description }}</p>
                            <span class="text-xs text-gray-500 dark:text-gray-400">{{ $activity->created_at->diffForHumans() }}</span>
                        </div>
                        
                        @if($activity->properties && count($activity->properties) > 0)
                            <div class="mt-2">
                                <details class="group">
                                    <summary class="cursor-pointer text-xs text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300">
                                        <i class="fas fa-chevron-right group-open:rotate-90 transition-transform mr-1"></i>
                                        View Details
                                    </summary>
                                    <div class="mt-2 p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                        <pre class="text-xs text-gray-600 dark:text-gray-300 overflow-x-auto">{{ json_encode($activity->properties, JSON_PRETTY_PRINT) }}</pre>
                                    </div>
                                </details>
                            </div>
                        @endif

                        @if($activity->causer)
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                <i class="fas fa-user mr-1"></i>
                                {{ $activity->causer->name }}
                            </p>
                        @endif
                    </div>
                </div>

                @if(!$loop->last)
                    <div class="border-l-2 border-gray-200 dark:border-gray-700 ml-5 pl-4"></div>
                @endif
            @empty
                <div class="text-center py-12">
                    <div class="w-24 h-24 mx-auto mb-4 bg-gray-100 dark:bg-gray-700 rounded-full flex items-center justify-center">
                        <i class="fas fa-inbox text-gray-400 text-3xl"></i>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">No activity yet</h3>
                    <p class="text-gray-500 dark:text-gray-400 mb-6">Your activity log will appear here as you use the system.</p>
                    <a href="{{ route('dashboard') }}" 
                       class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-purple-600 to-red-600 text-white font-medium rounded-lg hover:from-purple-700 hover:to-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-all duration-200">
                        <i class="fas fa-plus mr-2"></i>
                        Start Creating Events
                    </a>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($activities->hasPages())
            <div class="mt-8">
                {{ $activities->links() }}
            </div>
        @endif
    </div>

    <!-- Activity Summary -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-green-100 dark:bg-green-900/30 rounded-lg flex items-center justify-center">
                        <i class="fas fa-plus text-green-600 dark:text-green-400"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Created Items</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $activities->where('description', 'like', '%created%')->count() }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-blue-100 dark:bg-blue-900/30 rounded-lg flex items-center justify-center">
                        <i class="fas fa-edit text-blue-600 dark:text-blue-400"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Updated Items</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $activities->where('description', 'like', '%updated%')->count() }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-purple-100 dark:bg-purple-900/30 rounded-lg flex items-center justify-center">
                        <i class="fas fa-sign-in-alt text-purple-600 dark:text-purple-400"></i>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Login Sessions</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $activities->where('description', 'like', '%logged%')->count() }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 
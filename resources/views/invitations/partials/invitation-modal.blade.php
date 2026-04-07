<!-- Create/Edit Invitation Modal -->
<div x-data="{ open: false }" x-show="open" x-cloak class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
    <div class="flex items-center justify-center min-h-screen px-4">
        <div x-show="open" class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>

        <div x-show="open" class="bg-white dark:bg-gray-800 rounded-lg shadow-xl transform transition-all w-full max-w-lg p-6 relative z-10">
            <div class="text-center">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-2">Create Invitation</h3>
                <p class="text-gray-600 dark:text-gray-400">This feature is coming soon!</p>
            </div>

            <div class="mt-4 flex justify-end">
                <button @click="open = false" class="px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

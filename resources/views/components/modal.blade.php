@props([
    'id' => '',
    'title' => '',
    'size' => 'md', // sm, md, lg, xl, full
    'closeOnBackdrop' => true,
    'closeOnEscape' => true
])

@php
$sizeClasses = [
    'sm' => 'max-w-md',
    'md' => 'max-w-lg',
    'lg' => 'max-w-2xl',
    'xl' => 'max-w-4xl',
    'full' => 'max-w-7xl'
];
@endphp

<div 
    id="{{ $id }}"
    x-data="{ 
        open: false,
        init() {
            this.$watch('open', value => {
                if (value) {
                    document.body.classList.add('overflow-hidden');
                } else {
                    document.body.classList.remove('overflow-hidden');
                }
            });
        }
    }"
    x-show="open"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    class="fixed inset-0 z-50 overflow-y-auto"
    style="display: none;"
    @keydown.escape.window="if ({{ $closeOnEscape ? 'true' : 'false' }}) open = false"
>
    <!-- Backdrop -->
    <div 
        class="fixed inset-0 bg-gray-600 bg-opacity-75 transition-opacity"
        @click="if ({{ $closeOnBackdrop ? 'true' : 'false' }}) open = false"
    ></div>

    <!-- Modal -->
    <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
        <div 
            x-show="open"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl transition-all w-full {{ $sizeClasses[$size] }}"
        >
            <!-- Header -->
            <div class="bg-gradient-to-r from-purple-600 to-red-600 px-6 py-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-white">{{ $title }}</h3>
                    <button 
                        @click="open = false"
                        class="text-white hover:text-purple-200 transition-colors"
                    >
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
            </div>

            <!-- Content -->
            <div class="px-6 py-4">
                {{ $slot }}
            </div>

            <!-- Footer (if provided) -->
            @if(isset($footer))
                <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
                    {{ $footer }}
                </div>
            @endif
        </div>
    </div>
</div>

<script>
// Global modal functions
window.Modal = {
    open: function(modalId) {
        const modal = document.getElementById(modalId);
        if (modal && modal.__x) {
            modal.__x.$data.open = true;
        }
    },
    
    close: function(modalId) {
        const modal = document.getElementById(modalId);
        if (modal && modal.__x) {
            modal.__x.$data.open = false;
        }
    },
    
    toggle: function(modalId) {
        const modal = document.getElementById(modalId);
        if (modal && modal.__x) {
            modal.__x.$data.open = !modal.__x.$data.open;
        }
    }
};
</script>

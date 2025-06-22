<!-- Guest Modal -->
<div id="guest-modal" class="fixed inset-0 z-50 overflow-y-auto hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:p-0">
        <!-- Background overlay -->
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>

        <!-- This element is to trick the browser into centering the modal contents. -->
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

        <!-- Modal panel -->
        <div class="inline-block align-bottom bg-white dark:bg-gray-800 rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">
            <div class="bg-white dark:bg-gray-800 px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <div class="flex items-center justify-between">
                    <h3 id="modal-title" class="text-lg font-semibold text-gray-900 dark:text-white">Add New Guest</h3>
                    <button onclick="closeGuestModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
            </div>

            <form id="guest-form" action="{{ route('guests.store') }}" method="POST" class="p-6">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Event -->
                    <div class="md:col-span-2">
                        <label for="event_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Event *</label>
                        <select name="event_id" id="event_id" required
                                class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent dark:bg-gray-700 dark:text-white">
                            <option value="">Select an event</option>
                            @foreach($events as $id => $name)
                                <option value="{{ $id }}">{{ $name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Name -->
                    <div class="md:col-span-2">
                        <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Full Name *</label>
                        <input type="text" name="name" id="name" required
                               class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent dark:bg-gray-700 dark:text-white"
                               placeholder="Enter guest's full name">
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Email</label>
                        <input type="email" name="email" id="email"
                               class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent dark:bg-gray-700 dark:text-white"
                               placeholder="Enter email address">
                    </div>

                    <!-- Phone -->
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Phone</label>
                        <input type="tel" name="phone" id="phone"
                               class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent dark:bg-gray-700 dark:text-white"
                               placeholder="Enter phone number">
                    </div>

                    <!-- Invite Type -->
                    <div>
                        <label for="invite_type" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Invite Type *</label>
                        <select name="invite_type" id="invite_type" required
                                class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent dark:bg-gray-700 dark:text-white">
                            <option value="single">Single</option>
                            <option value="double">Double (Plus One)</option>
                        </select>
                    </div>

                    <!-- Platform -->
                    <div>
                        <label for="platform" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Platform *</label>
                        <select name="platform" id="platform" required
                                class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent dark:bg-gray-700 dark:text-white">
                            <option value="email">Email</option>
                            <option value="whatsapp">WhatsApp</option>
                            <option value="sms">SMS</option>
                        </select>
                    </div>

                    <!-- RSVP Status (for edit mode) -->
                    <div id="rsvp-status-field" class="hidden">
                        <label for="rsvp_status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">RSVP Status</label>
                        <select name="rsvp_status" id="rsvp_status"
                                class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent dark:bg-gray-700 dark:text-white">
                            <option value="pending">Pending</option>
                            <option value="confirmed">Confirmed</option>
                            <option value="declined">Declined</option>
                            <option value="maybe">Maybe</option>
                        </select>
                    </div>

                    <!-- Attendance Status (for edit mode) -->
                    <div id="attendance-status-field" class="hidden">
                        <label for="attendance_status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Attendance Status</label>
                        <select name="attendance_status" id="attendance_status"
                                class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent dark:bg-gray-700 dark:text-white">
                            <option value="not_attended">Not Attended</option>
                            <option value="attended">Attended</option>
                            <option value="late">Late</option>
                        </select>
                    </div>

                    <!-- Notes -->
                    <div class="md:col-span-2">
                        <label for="notes" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Notes</label>
                        <textarea name="notes" id="notes" rows="3"
                                  class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent dark:bg-gray-700 dark:text-white"
                                  placeholder="Add any additional notes about this guest"></textarea>
                    </div>
                </div>

                <div class="mt-6 flex justify-end space-x-3">
                    <button type="button" onclick="closeGuestModal()"
                            class="px-4 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 font-medium rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-all duration-200">
                        Cancel
                    </button>
                    <button type="submit" id="modal-submit-btn"
                            class="px-4 py-2 bg-gradient-to-r from-purple-600 to-red-600 text-white font-medium rounded-lg hover:from-purple-700 hover:to-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-all duration-200 transform hover:scale-105">
                        Add Guest
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function closeGuestModal() {
    document.getElementById('guest-modal').classList.add('hidden');
}

// Handle form submission
document.getElementById('guest-form').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const form = this;
    const submitBtn = document.getElementById('modal-submit-btn');
    const originalText = submitBtn.textContent;
    
    // Show loading state
    submitBtn.textContent = 'Saving...';
    submitBtn.disabled = true;
    
    const formData = new FormData(form);
    
    fetch(form.action, {
        method: form.method,
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast(data.message, 'success');
            closeGuestModal();
            loadGuests(); // Refresh the guests list
            
            // If there's a redirect URL, navigate to it
            if (data.redirect) {
                window.location.href = data.redirect;
            }
        } else {
            // Handle validation errors
            if (data.errors) {
                Object.keys(data.errors).forEach(field => {
                    const input = document.getElementById(field);
                    if (input) {
                        input.classList.add('border-red-500');
                        // Add error message
                        let errorDiv = input.parentNode.querySelector('.error-message');
                        if (!errorDiv) {
                            errorDiv = document.createElement('p');
                            errorDiv.className = 'error-message text-red-500 text-sm mt-1';
                            input.parentNode.appendChild(errorDiv);
                        }
                        errorDiv.textContent = data.errors[field][0];
                    }
                });
            }
            showToast('Error saving guest', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Error saving guest', 'error');
    })
    .finally(() => {
        // Reset button state
        submitBtn.textContent = originalText;
        submitBtn.disabled = false;
    });
});

// Remove error styling when user starts typing
document.querySelectorAll('#guest-form input, #guest-form select, #guest-form textarea').forEach(input => {
    input.addEventListener('input', function() {
        this.classList.remove('border-red-500');
        const errorDiv = this.parentNode.querySelector('.error-message');
        if (errorDiv) {
            errorDiv.remove();
        }
    });
});
</script> 
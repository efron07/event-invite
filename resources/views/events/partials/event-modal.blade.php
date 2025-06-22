<!-- Event Modal -->
<div id="event-modal" class="fixed inset-0 z-50 overflow-y-auto hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <!-- Background overlay -->
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>

        <!-- Modal panel -->
        <div class="inline-block align-bottom bg-white dark:bg-gray-800 rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">
            <div class="bg-white dark:bg-gray-800 px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <div class="flex items-center justify-between">
                    <h3 id="modal-title" class="text-lg font-semibold text-gray-900 dark:text-white">Create New Event</h3>
                    <button onclick="closeEventModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
            </div>

            <form id="event-form" action="{{ route('events.store') }}" method="POST" class="p-6">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Event Name -->
                    <div class="md:col-span-2">
                        <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Event Name *</label>
                        <input type="text" name="name" id="name" required
                               class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent dark:bg-gray-700 dark:text-white"
                               placeholder="Enter event name">
                    </div>

                    <!-- Event Type -->
                    <div>
                        <label for="type" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Event Type *</label>
                        <select name="type" id="type" required
                                class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent dark:bg-gray-700 dark:text-white">
                            <option value="">Select event type</option>
                            <option value="wedding">Wedding</option>
                            <option value="corporate">Corporate</option>
                            <option value="birthday">Birthday</option>
                            <option value="anniversary">Anniversary</option>
                            <option value="graduation">Graduation</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <!-- Status -->
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Status *</label>
                        <select name="status" id="status" required
                                class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent dark:bg-gray-700 dark:text-white">
                            <option value="draft">Draft</option>
                            <option value="active">Active</option>
                            <option value="completed">Completed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>

                    <!-- Date -->
                    <div>
                        <label for="date" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Date *</label>
                        <input type="date" name="date" id="date" required
                               class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent dark:bg-gray-700 dark:text-white">
                    </div>

                    <!-- Start Time -->
                    <div>
                        <label for="start_time" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Start Time *</label>
                        <div class="relative">
                            <input type="text" name="start_time" id="start_time" required readonly
                                   class="w-full pl-10 pr-10 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent dark:bg-gray-700 dark:text-white cursor-pointer"
                                   placeholder="Select start time">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-clock text-gray-400"></i>
                            </div>
                            <button type="button" onclick="openTimePicker('start_time')" 
                                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                                <i class="fas fa-chevron-down"></i>
                            </button>
                        </div>
                    </div>

                    <!-- End Time -->
                    <div>
                        <label for="end_time" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">End Time</label>
                        <div class="relative">
                            <input type="text" name="end_time" id="end_time" readonly
                                   class="w-full pl-10 pr-10 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent dark:bg-gray-700 dark:text-white cursor-pointer"
                                   placeholder="Select end time">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-clock text-gray-400"></i>
                            </div>
                            <button type="button" onclick="openTimePicker('end_time')" 
                                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                                <i class="fas fa-chevron-down"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Expected Guests -->
                    <div>
                        <label for="expected_guests" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Expected Guests</label>
                        <input type="number" name="expected_guests" id="expected_guests" min="0"
                               class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent dark:bg-gray-700 dark:text-white"
                               placeholder="Enter expected number of guests">
                    </div>

                    <!-- Location -->
                    <div class="md:col-span-2">
                        <label for="location" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Location *</label>
                        <input type="text" name="location" id="location" required
                               class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent dark:bg-gray-700 dark:text-white"
                               placeholder="Enter event location">
                    </div>

                    <!-- Venue Address -->
                    <div class="md:col-span-2">
                        <label for="venue_address" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Venue Address</label>
                        <input type="text" name="venue_address" id="venue_address"
                               class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent dark:bg-gray-700 dark:text-white"
                               placeholder="Enter venue address">
                    </div>

                    <!-- Venue City -->
                    <div>
                        <label for="venue_city" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">City</label>
                        <input type="text" name="venue_city" id="venue_city"
                               class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent dark:bg-gray-700 dark:text-white"
                               placeholder="Enter city">
                    </div>

                    <!-- Venue State -->
                    <div>
                        <label for="venue_state" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">State/Province</label>
                        <input type="text" name="venue_state" id="venue_state"
                               class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent dark:bg-gray-700 dark:text-white"
                               placeholder="Enter state or province">
                    </div>

                    <!-- Venue Country -->
                    <div>
                        <label for="venue_country" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Country</label>
                        <input type="text" name="venue_country" id="venue_country"
                               class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent dark:bg-gray-700 dark:text-white"
                               placeholder="Enter country">
                    </div>

                    <!-- Venue Zip Code -->
                    <div>
                        <label for="venue_zip_code" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Zip/Postal Code</label>
                        <input type="text" name="venue_zip_code" id="venue_zip_code"
                               class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent dark:bg-gray-700 dark:text-white"
                               placeholder="Enter zip or postal code">
                    </div>

                    <!-- Description -->
                    <div class="md:col-span-2">
                        <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Description</label>
                        <textarea name="description" id="description" rows="4"
                                  class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent dark:bg-gray-700 dark:text-white"
                                  placeholder="Enter event description"></textarea>
                    </div>
                </div>

                <div class="mt-6 flex justify-end space-x-3">
                    <button type="button" onclick="closeEventModal()"
                            class="px-4 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 font-medium rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-all duration-200">
                        Cancel
                    </button>
                    <button type="submit" id="modal-submit-btn"
                            class="px-4 py-2 bg-gradient-to-r from-purple-600 to-red-600 text-white font-medium rounded-lg hover:from-purple-700 hover:to-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-all duration-200 transform hover:scale-105">
                        Create Event
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function closeEventModal() {
    document.getElementById('event-modal').classList.add('hidden');
}

// Remove error styling when user starts typing
document.querySelectorAll('#event-form input, #event-form select, #event-form textarea').forEach(input => {
    input.addEventListener('input', function() {
        this.classList.remove('border-red-500');
        const errorDiv = this.parentNode.querySelector('.error-message');
        if (errorDiv) {
            errorDiv.remove();
        }
    });
});

// Add click handlers for time inputs
document.addEventListener('DOMContentLoaded', function() {
    const startTimeInput = document.getElementById('start_time');
    const endTimeInput = document.getElementById('end_time');
    
    if (startTimeInput) {
        startTimeInput.addEventListener('click', function(e) {
            e.preventDefault();
            openTimePicker('start_time');
        });
    }
    
    if (endTimeInput) {
        endTimeInput.addEventListener('click', function(e) {
            e.preventDefault();
            openTimePicker('end_time');
        });
    }
});

// AM/PM Time picker functionality
function openTimePicker(inputId) {
    const input = document.getElementById(inputId);
    const currentValue = input.value || '12:00 PM';
    
    // Close any existing dropdown first
    closeTimePicker();
    
    // Create modern time picker modal
    const timePickerModal = document.createElement('div');
    timePickerModal.id = 'time-picker-modal';
    timePickerModal.className = 'fixed inset-0 z-50 overflow-y-auto';
    timePickerModal.innerHTML = `
        <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-900 bg-opacity-50 backdrop-blur-sm transition-opacity" aria-hidden="true" onclick="closeTimePicker()"></div>
            
            <div class="relative inline-block align-bottom bg-white dark:bg-gray-800 rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md sm:w-full z-10">
                <div class="bg-gradient-to-r from-purple-600 to-red-600 px-6 py-4">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-white">Select Time</h3>
                        <button onclick="closeTimePicker()" class="text-white hover:text-gray-200 transition-colors">
                            <i class="fas fa-times text-xl"></i>
                        </button>
                    </div>
                </div>
                
                <div class="p-6">
                    <div class="mb-6">
                        <div class="text-center mb-4">
                            <div class="text-3xl font-bold text-gray-900 dark:text-white" id="selected-time-display">${currentValue}</div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">Click on the clock or use the controls below</div>
                        </div>
                        
                        <!-- Modern Clock Face -->
                        <div class="relative w-48 h-48 mx-auto mb-6">
                            <div class="absolute inset-0 rounded-full bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-700 dark:to-gray-800 border-4 border-gray-200 dark:border-gray-600"></div>
                            
                            <!-- Clock Numbers -->
                            ${generateClockNumbers()}
                            
                            <!-- Clock Hands -->
                            <div class="absolute inset-0" id="clock-hands">
                                <div class="absolute top-1/2 left-1/2 w-1 h-16 bg-gray-900 dark:bg-white transform -translate-x-1/2 -translate-y-full origin-bottom" id="hour-hand"></div>
                                <div class="absolute top-1/2 left-1/2 w-0.5 h-20 bg-red-500 transform -translate-x-1/2 -translate-y-full origin-bottom" id="minute-hand"></div>
                                <div class="absolute top-1/2 left-1/2 w-1 h-1 bg-red-500 rounded-full transform -translate-x-1/2 -translate-y-1/2"></div>
                            </div>
                            
                            <!-- Clickable Clock Face -->
                            <div class="absolute inset-0 rounded-full cursor-pointer" onclick="handleClockClick(event, '${inputId}')"></div>
                        </div>
                    </div>
                    
                    <!-- Time Controls -->
                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Hour</label>
                            <div class="relative">
                                <select id="time-hour" class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent dark:bg-gray-700 dark:text-white appearance-none cursor-pointer">
                                    ${generateHourOptions(currentValue.split(' ')[0].split(':')[0])}
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                    <i class="fas fa-chevron-down text-gray-400"></i>
                                </div>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Minute</label>
                            <div class="relative">
                                <select id="time-minute" class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent dark:bg-gray-700 dark:text-white appearance-none cursor-pointer">
                                    ${generateMinuteOptions(currentValue.split(' ')[0].split(':')[1])}
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                    <i class="fas fa-chevron-down text-gray-400"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- AM/PM Toggle -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Period</label>
                        <div class="grid grid-cols-2 gap-2">
                            <button id="am-btn" class="px-4 py-3 rounded-xl border-2 transition-all ${currentValue.includes('AM') ? 'border-purple-500 bg-purple-50 dark:bg-purple-900/20 text-purple-700 dark:text-purple-300' : 'border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 hover:border-purple-300 dark:hover:border-purple-600'}" onclick="setPeriod('AM', '${inputId}')">
                                AM
                            </button>
                            <button id="pm-btn" class="px-4 py-3 rounded-xl border-2 transition-all ${currentValue.includes('PM') ? 'border-purple-500 bg-purple-50 dark:bg-purple-900/20 text-purple-700 dark:text-purple-300' : 'border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 hover:border-purple-300 dark:hover:border-purple-600'}" onclick="setPeriod('PM', '${inputId}')">
                                PM
                            </button>
                        </div>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="flex space-x-3">
                        <button onclick="closeTimePicker()" class="flex-1 px-4 py-3 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 font-medium rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-all duration-200">
                            Cancel
                        </button>
                        <button onclick="confirmTime('${inputId}')" class="flex-1 px-4 py-3 bg-gradient-to-r from-purple-600 to-red-600 text-white font-medium rounded-xl hover:from-purple-700 hover:to-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-all duration-200 transform hover:scale-105">
                            Set Time
                        </button>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    document.body.appendChild(timePickerModal);
    
    // Initialize clock hands
    updateClockHands(currentValue);
    
    // Add event listeners for dropdowns
    document.getElementById('time-hour').addEventListener('change', () => updateTimeDisplay(inputId));
    document.getElementById('time-minute').addEventListener('change', () => updateTimeDisplay(inputId));
}

function generateClockNumbers() {
    const numbers = [];
    for (let i = 1; i <= 12; i++) {
        const angle = (i * 30) - 90; // Start from 12 o'clock
        const radius = 80; // Distance from center
        const x = Math.cos(angle * Math.PI / 180) * radius;
        const y = Math.sin(angle * Math.PI / 180) * radius;
        
        numbers.push(`
            <div class="absolute text-lg font-semibold text-gray-700 dark:text-gray-300 transform -translate-x-1/2 -translate-y-1/2" 
                 style="left: calc(50% + ${x}px); top: calc(50% + ${y}px);">
                ${i}
            </div>
        `);
    }
    return numbers.join('');
}

function updateClockHands(timeString) {
    const [time, period] = timeString.split(' ');
    let [hours, minutes] = time.split(':').map(Number);
    
    // Convert to 24-hour format for calculations
    if (period === 'PM' && hours !== 12) hours += 12;
    if (period === 'AM' && hours === 12) hours = 0;
    
    // Calculate angles
    const hourAngle = (hours % 12) * 30 + (minutes / 60) * 30 - 90;
    const minuteAngle = minutes * 6 - 90;
    
    // Update hands
    const hourHand = document.getElementById('hour-hand');
    const minuteHand = document.getElementById('minute-hand');
    
    if (hourHand && minuteHand) {
        hourHand.style.transform = `translate(-50%, -100%) rotate(${hourAngle}deg)`;
        minuteHand.style.transform = `translate(-50%, -100%) rotate(${minuteAngle}deg)`;
    }
}

function handleClockClick(event, inputId) {
    const rect = event.currentTarget.getBoundingClientRect();
    const centerX = rect.width / 2;
    const centerY = rect.height / 2;
    const clickX = event.clientX - rect.left - centerX;
    const clickY = event.clientY - rect.top - centerY;
    
    // Calculate angle
    const angle = Math.atan2(clickY, clickX) * 180 / Math.PI;
    const normalizedAngle = (angle + 90 + 360) % 360;
    
    // Determine if click is in inner circle (hours) or outer circle (minutes)
    const distance = Math.sqrt(clickX * clickX + clickY * clickY);
    const radius = rect.width / 2;
    
    if (distance < radius * 0.6) {
        // Hour selection
        const hour = Math.round(normalizedAngle / 30) || 12;
        document.getElementById('time-hour').value = hour.toString().padStart(2, '0');
    } else {
        // Minute selection (15-minute intervals)
        const minuteAngle = normalizedAngle;
        const minute = Math.round(minuteAngle / 6);
        const roundedMinute = Math.round(minute / 15) * 15;
        document.getElementById('time-minute').value = roundedMinute.toString().padStart(2, '0');
    }
    
    updateTimeDisplay(inputId);
}

function setPeriod(period, inputId) {
    // Update button styles
    document.getElementById('am-btn').className = `px-4 py-3 rounded-xl border-2 transition-all ${period === 'AM' ? 'border-purple-500 bg-purple-50 dark:bg-purple-900/20 text-purple-700 dark:text-purple-300' : 'border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 hover:border-purple-300 dark:hover:border-purple-600'}`;
    document.getElementById('pm-btn').className = `px-4 py-3 rounded-xl border-2 transition-all ${period === 'PM' ? 'border-purple-500 bg-purple-50 dark:bg-purple-900/20 text-purple-700 dark:text-purple-300' : 'border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 hover:border-purple-300 dark:hover:border-purple-600'}`;
    
    updateTimeDisplay(inputId);
}

function updateTimeDisplay(inputId) {
    const hour = document.getElementById('time-hour').value;
    const minute = document.getElementById('time-minute').value;
    const amBtn = document.getElementById('am-btn');
    const pmBtn = document.getElementById('pm-btn');
    const period = amBtn.classList.contains('border-purple-500') ? 'AM' : 'PM';
    
    const timeString = `${hour}:${minute} ${period}`;
    document.getElementById('selected-time-display').textContent = timeString;
    updateClockHands(timeString);
}

function confirmTime(inputId) {
    const hour = document.getElementById('time-hour').value;
    const minute = document.getElementById('time-minute').value;
    const amBtn = document.getElementById('am-btn');
    const period = amBtn.classList.contains('border-purple-500') ? 'AM' : 'PM';
    
    const timeString = `${hour}:${minute} ${period}`;
    document.getElementById(inputId).value = timeString;
    closeTimePicker();
}

function closeTimePicker() {
    const modal = document.getElementById('time-picker-modal');
    if (modal) {
        modal.remove();
    }
}

function generateHourOptions(selectedHour) {
    let options = '';
    for (let i = 1; i <= 12; i++) {
        const hour = i.toString().padStart(2, '0');
        const selected = i == selectedHour ? 'selected' : '';
        options += `<option value="${hour}" ${selected}>${hour}</option>`;
    }
    return options;
}

function generateMinuteOptions(selectedMinute) {
    let options = '';
    for (let i = 0; i < 60; i += 15) {
        const minute = i.toString().padStart(2, '0');
        const selected = i == selectedMinute ? 'selected' : '';
        options += `<option value="${minute}" ${selected}>${minute}</option>`;
    }
    return options;
}

// Update form submission to convert times
document.getElementById('event-form').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const form = this;
    const submitBtn = document.getElementById('modal-submit-btn');
    const originalText = submitBtn.textContent;
    
    // Convert AM/PM times to 24-hour format
    const startTime = document.getElementById('start_time').value;
    const endTime = document.getElementById('end_time').value;
    
    if (startTime) {
        document.getElementById('start_time').value = convertTo24Hour(startTime);
    }
    if (endTime) {
        document.getElementById('end_time').value = convertTo24Hour(endTime);
    }
    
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
            closeEventModal();
            loadEvents(); // Refresh the events list
            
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
            showToast('Error saving event', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Error saving event', 'error');
    })
    .finally(() => {
        // Reset button state
        submitBtn.textContent = originalText;
        submitBtn.disabled = false;
        
        // Convert back to AM/PM format for display
        if (startTime) {
            document.getElementById('start_time').value = startTime;
        }
        if (endTime) {
            document.getElementById('end_time').value = endTime;
        }
    });
});
</script> 
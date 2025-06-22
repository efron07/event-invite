@props([
    'action' => '',
    'method' => 'POST',
    'id' => '',
    'class' => '',
    'submitText' => 'Submit',
    'loadingText' => 'Processing...',
    'successMessage' => 'Success!',
    'errorMessage' => 'An error occurred. Please try again.'
])

<form 
    action="{{ $action }}" 
    method="{{ $method }}" 
    id="{{ $id }}"
    class="ajax-form {{ $class }}"
    data-success-message="{{ $successMessage }}"
    data-error-message="{{ $errorMessage }}"
>
    @csrf
    
    @if($method !== 'GET' && $method !== 'POST')
        @method($method)
    @endif

    <div class="form-content">
        {{ $slot }}
    </div>

    <div class="form-actions mt-6">
        <button type="submit" class="submit-btn">
            <span class="btn-text">{{ $submitText }}</span>
            <span class="btn-loading hidden">
                <i class="fas fa-spinner fa-spin mr-2"></i>
                {{ $loadingText }}
            </span>
        </button>
    </div>

    <div class="form-messages mt-4"></div>
</form>

<style>
.ajax-form {
    position: relative;
}

.ajax-form.loading {
    pointer-events: none;
    opacity: 0.7;
}

.submit-btn {
    @apply inline-flex items-center px-4 py-2 bg-gradient-to-r from-purple-600 to-red-600 text-white font-medium rounded-md hover:from-purple-700 hover:to-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-all duration-200 transform hover:scale-105;
}

.submit-btn:disabled {
    @apply opacity-50 cursor-not-allowed transform-none;
}

.form-messages .alert {
    @apply p-4 rounded-md mb-4;
}

.form-messages .alert-success {
    @apply bg-green-50 border border-green-200 text-green-800;
}

.form-messages .alert-error {
    @apply bg-red-50 border border-red-200 text-red-800;
}

.form-messages .alert-warning {
    @apply bg-yellow-50 border border-yellow-200 text-yellow-800;
}

.form-messages .alert-info {
    @apply bg-blue-50 border border-blue-200 text-blue-800;
}

.field-error {
    @apply text-red-600 text-sm mt-1;
}

.field-error input,
.field-error select,
.field-error textarea {
    @apply border-red-300 focus:border-red-500 focus:ring-red-500;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle AJAX form submissions
    $(document).on('submit', '.ajax-form', function(e) {
        e.preventDefault();
        
        const form = $(this);
        const formData = new FormData(this);
        const submitBtn = form.find('.submit-btn');
        const btnText = submitBtn.find('.btn-text');
        const btnLoading = submitBtn.find('.btn-loading');
        const messages = form.find('.form-messages');
        
        // Clear previous messages
        messages.empty();
        form.find('.field-error').remove();
        form.find('input, select, textarea').removeClass('border-red-300');
        
        // Show loading state
        form.addClass('loading');
        submitBtn.prop('disabled', true);
        btnText.addClass('hidden');
        btnLoading.removeClass('hidden');
        
        // Submit form via AJAX
        $.ajax({
            url: form.attr('action'),
            method: form.attr('method'),
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                // Show success message
                if (response.message) {
                    showToast(response.message, 'success');
                } else {
                    showToast(form.data('success-message'), 'success');
                }
                
                // Handle redirect if specified
                if (response.redirect) {
                    setTimeout(() => {
                        window.location.href = response.redirect;
                    }, 1000);
                }
                
                // Trigger success event
                form.trigger('ajax:success', [response]);
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    // Validation errors
                    const errors = xhr.responseJSON.errors;
                    Object.keys(errors).forEach(field => {
                        const fieldElement = form.find(`[name="${field}"]`);
                        if (fieldElement.length) {
                            fieldElement.addClass('border-red-300');
                            fieldElement.after(`<div class="field-error">${errors[field][0]}</div>`);
                        }
                    });
                    
                    showToast('Please check the form for errors.', 'error');
                } else {
                    // Other errors
                    showToast(form.data('error-message'), 'error');
                }
                
                // Trigger error event
                form.trigger('ajax:error', [xhr]);
            },
            complete: function() {
                // Reset loading state
                form.removeClass('loading');
                submitBtn.prop('disabled', false);
                btnText.removeClass('hidden');
                btnLoading.addClass('hidden');
            }
        });
    });
});
</script> 
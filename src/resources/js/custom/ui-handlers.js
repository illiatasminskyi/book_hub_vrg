// UI Handlers
window.UIHandlers = {
    /**
     * Show loading state on a form
     * @param {jQuery} form - The form element
     */
    showLoading: function(form) {
        const submitBtn = form.find('[type="submit"]');
        submitBtn.prop('disabled', true);
        
        // Add spinner if not exists
        if (!submitBtn.find('.spinner-border').length) {
            submitBtn.prepend(`
                <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
            `);
        }
    },

    /**
     * Hide loading state on a form
     * @param {jQuery} form - The form element
     */
    hideLoading: function(form) {
        const submitBtn = form.find('[type="submit"]');
        submitBtn.prop('disabled', false);
        submitBtn.find('.spinner-border').remove();
    },

    /**
     * Show a toast message
     * @param {string} message - The message to display
     * @param {string} type - The type of toast (success/error)
     */
    showToast: function(message, type = 'success') {
        const toastEl = $(`.toast.${type}-toast`);
        if (toastEl.length) {
            toastEl.find('.toast-body').text(message);
            const toast = new bootstrap.Toast(toastEl[0]);
            toast.show();
        }
    }
};

// Export toast helpers
window.showSuccessToast = function(message) {
    UIHandlers.showToast(message, 'success');
};

window.showErrorToast = function(message) {
    UIHandlers.showToast(message, 'error');
};

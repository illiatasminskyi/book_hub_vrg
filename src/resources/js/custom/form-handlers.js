/**
 * Handle AJAX form submission
 * @param {jQuery} form - The form jQuery object
 * @param {Function} successCallback - Callback to execute on successful submission
 */
export function handleAjaxSubmit(form, successCallback) {
    // Remove any existing submit handlers to prevent multiple submissions
    form.off('submit.ajaxForm');
    
    // Add new submit handler with namespace
    form.on('submit.ajaxForm', function(e) {
        e.preventDefault();
        
        // Prevent double submission
        if (form.data('submitting')) {
            return false;
        }
        form.data('submitting', true);
        
        // Reset previous errors
        form.find('.is-invalid').removeClass('is-invalid');
        form.find('.invalid-feedback').empty();
        
        const formData = new FormData(this);
        
        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (successCallback) {
                    successCallback(response);
                }
                form.closest('.modal').modal('hide');
                showSuccessToast('Operation completed successfully');
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    Object.keys(errors).forEach(field => {
                        const input = form.find(`[name="${field}"]`);
                        input.addClass('is-invalid');
                        input.siblings('.invalid-feedback').text(errors[field][0]);
                    });
                } else {
                    showErrorToast('An error occurred while processing your request');
                }
            },
            complete: function() {
                form.data('submitting', false);
            }
        });
    });
}

/**
 * Show success toast notification
 * @param {string} message 
 */
export function showSuccessToast(message) {
    // Implementation depends on your toast library
    console.log('Success:', message);
}

/**
 * Show error toast notification
 * @param {string} message 
 */
export function showErrorToast(message) {
    // Implementation depends on your toast library
    console.error('Error:', message);
}

/**
 * Refresh the data table with current search and sort parameters
 * @returns {void}
 */
export function refreshTable() {
    const search = $('#search').val();
    const [sort, direction] = ($('#sort').val() || '').split(',');
    const path = window.location.pathname;
    
    $.get(path, {
        search: search,
        sort: sort,
        direction: direction
    })
    .done(function(data) {
        const tableId = path.includes('books') ? '#books-table' : '#authors-table';
        $(tableId).html(data);

        // Reinitialize select2 for any new select elements
        $(tableId).find('select.form-select[multiple]').each(function() {
            initSelect2(this);
        });
    })
    .fail(function(jqXHR, textStatus, errorThrown) {
        showErrorToast('Error refreshing table: ' + errorThrown);
    });
}

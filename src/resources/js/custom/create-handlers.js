$(document).ready(function() {
    // Handle author creation
    $('#createAuthorForm').on('submit', function(e) {
        e.preventDefault();
        
        const form = $(this);
        
        // Prevent double submission
        if (form.data('submitting')) {
            return false;
        }
        form.data('submitting', true);
        
        // Show loading state
        UIHandlers.showLoading(form);
        
        // Reset previous errors
        form.find('.is-invalid').removeClass('is-invalid');
        form.find('.invalid-feedback').empty();

        const formData = new FormData(this);

        $.ajax({
            url: form.attr('action'),
            method: form.attr('method'),
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                const modal = form.closest('.modal');
                modal.modal('hide');
                
                showSuccessToast('Author created successfully');
                refreshTable();
                ModalHandlers.resetForm(form);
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
                    showErrorToast('An error occurred while creating the author');
                }
            },
            complete: function() {
                form.data('submitting', false);
                UIHandlers.hideLoading(form);
            }
        });
    });
});

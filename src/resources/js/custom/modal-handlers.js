const ModalHandlers = {
    init: function() {
        // Global handler for all modal windows
        $(document).on('hide.bs.modal', '.modal', function () {
            $('.modal-backdrop').remove();
            $('body').removeClass('modal-open');
            $('body').css('padding-right', '');
        });
    },

    handleErrors: function(errors, form) {
        form.find('.is-invalid').removeClass('is-invalid');
        form.find('.invalid-feedback').empty();

        for (let field in errors) {
            const input = form.find(`[name="${field}"]`);
            input.addClass('is-invalid');
            input.siblings('.invalid-feedback').text(errors[field][0]);
        }
    },

    resetForm: function(form) {
        form[0].reset();
        form.find('.is-invalid').removeClass('is-invalid');
        form.find('.invalid-feedback').empty();
    },

    formatDateForInput: function(dateString) {
        const date = new Date(dateString);
        return date.toISOString().split('T')[0];
    },

    showSuccessToast: function(message) {
        const toast = new bootstrap.Toast($('#successToast'));
        $('#successToastBody').text(message);
        toast.show();
    },

    showErrorToast: function(message) {
        const toast = new bootstrap.Toast($('#errorToast'));
        $('#errorToastBody').text(message);
        toast.show();
    },

    handleAjaxSubmit: function(form, successCallback) {
        form.on('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);

            $.ajax({
                url: form.attr('action'),
                type: form.attr('method'),
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        ModalHandlers.resetForm(form);
                        form.closest('.modal').modal('hide');
                        ModalHandlers.showSuccessToast('Operation completed successfully');
                        if (successCallback) successCallback(response);
                    }
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        ModalHandlers.handleErrors(xhr.responseJSON.errors, form);
                    } else {
                        ModalHandlers.showErrorToast('An error occurred. Please try again.');
                    }
                }
            });
        });
    }
};

window.ModalHandlers = ModalHandlers;

// Initialize modal handlers when document is ready
$(document).ready(function() {
    ModalHandlers.init();
});
